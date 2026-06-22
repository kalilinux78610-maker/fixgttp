<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Subject;
use App\Models\Syllabus;
use App\Models\TimetableItem;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Models\School;
use App\Models\Student;
use Illuminate\Http\Request;

use Barryvdh\DomPDF\Facade\Pdf;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Common\Entity\Row;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GenericExport;

class DataExportController extends Controller
{
    private function exportData($fileNameBase, $headers_cols, $records, $rowCallback, $format = 'csv')
    {
        if ($format === 'pdf') {
            $data = [
                'title' => ucwords(str_replace('_', ' ', $fileNameBase)),
                'headers' => $headers_cols,
                'records' => $records,
                'rowCallback' => $rowCallback,
            ];
            $orientation = count($headers_cols) > 5 ? 'landscape' : 'portrait';
            $pdf = Pdf::loadView('exports.pdf', $data)->setPaper('a4', $orientation);
            return $pdf->download($fileNameBase . '.pdf');
        }

        if ($format === 'xlsx') {
            return Excel::download(
                new GenericExport($fileNameBase, $headers_cols, $records, $rowCallback),
                $fileNameBase . '.xlsx'
            );
        }

        $writer = new CsvWriter();
        $fileName = $fileNameBase . '.csv';
        $writer->openToBrowser($fileName);
        
        // Add Metadata Header for CSV
        $writer->addRow(Row::fromValues(['The Global Travel and Tourism Partnership']));
        $writer->addRow(Row::fromValues([ucwords(str_replace('_', ' ', $fileNameBase))]));
        $writer->addRow(Row::fromValues([''])); // Spacer row

        // Add headers
        $writer->addRow(Row::fromValues($headers_cols));

        // Add records
        foreach ($records as $record) {
            $mapped = call_user_func($rowCallback, $record);
            foreach ($mapped as &$val) {
                if (is_array($val) || is_object($val)) {
                    $val = json_encode($val);
                } elseif (is_bool($val)) {
                    $val = $val ? 'Yes' : 'No';
                }
            }
            $writer->addRow(Row::fromValues($mapped));
        }

        // Add Metadata at bottom
        $writer->addRow(Row::fromValues(['']));
        $writer->addRow(Row::fromValues(['Export Date:', now()->format('Y-m-d H:i:s')]));
        $writer->addRow(Row::fromValues(['Total Records:', count($records)]));

        $writer->close();
        exit;
    }

   
    public function exportNotices(Request $request)
    {
        $format = $request->get('format', 'csv');
        $query = Notice::with(['createdBy', 'school']);

        $user = auth()->user();
        if ($user) {
            if (! $user->hasAnyRole(['Super Admin', 'Principal'])) {
                $roleToAudience = [
                    'Faculty'     => 'faculty',
                    'Student'     => 'students',
                    'National Coordinator' => 'coordinators',
                ];
                $applied = false;
                foreach ($roleToAudience as $role => $audience) {
                    if ($user->hasRole($role)) {
                        $query->where(function ($q) use ($audience) {
                            $q->where('target_audience', 'all')
                              ->orWhere('target_audience', $audience);
                        });
                        $applied = true;
                        break;
                    }
                }
                if (!$applied) {
                    $query->where('target_audience', 'all');
                }
            }
        }

        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            });
        }

        $rawFilters = $request->get('filters');
        $filters = is_string($rawFilters) ? json_decode($rawFilters, true) : $rawFilters;
        if ($filters) {
            if (!empty($filters['type']['value'])) {
                $query->where('type', $filters['type']['value']);
            }
            if (!empty($filters['target_audience']['value'])) {
                $query->where('target_audience', $filters['target_audience']['value']);
            }
            if (isset($filters['institute_filter'])) {
                $data = $filters['institute_filter'];
                $query->when(!empty($data['type']), fn ($q) => $q->where('institute', $data['type']))
                      ->when(!empty($data['school_id']), fn ($q) => $q->where('school_id', $data['school_id']))
                      ->when(!empty($data['college_id']), fn ($q) => $q->where('school_id', $data['college_id']));
            }
        }

        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 10);

        $records = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        static $schoolNames = null;
        if ($schoolNames === null) {
            $schoolNames = \App\Models\School::pluck('name', 'id');
        }

        $allColumns = [
            'title'           => ['label' => 'Title',          'value' => fn($r) => $r->title ?? '-'],
            'institute'       => ['label' => 'Institute Type', 'value' => fn($r) => ucfirst($r->institute ?? '-')],
            'school_ids'      => ['label' => 'Institutes',     'value' => function($r) use ($schoolNames) {
                if (empty($r->school_ids)) return 'Global';
                return collect($r->school_ids)
                    ->map(fn($id) => $schoolNames[$id] ?? null)
                    ->filter()
                    ->implode(', ');
            }],
            'type'            => ['label' => 'Type',           'value' => fn($r) => ucfirst($r->type ?? '-')],
            'target_audience' => ['label' => 'Target Audience','value' => fn($r) => ucfirst($r->target_audience ?? '-')],
            'publish_at'      => ['label' => 'Publish At',     'value' => fn($r) => $r->publish_at ? $r->publish_at->format('Y-m-d H:i:s') : '-'],
            'expires_at'      => ['label' => 'Expires At',     'value' => fn($r) => $r->expires_at ? $r->expires_at->format('Y-m-d H:i:s') : '-'],
            'createdBy.name'  => ['label' => 'Author',         'value' => fn($r) => $r->createdBy?->name ?? $r->author?->name ?? '-'],
        ];

        $defaultVisibleKeys = ['title', 'institute', 'school_ids', 'type', 'target_audience', 'publish_at', 'createdBy.name'];
        $requestedCols = $request->get('columns');
        $activeKeys = $requestedCols
            ? explode(',', $requestedCols)
            : $defaultVisibleKeys;

        $selectedColumns = array_filter(
            $allColumns,
            fn($key) => in_array($key, $activeKeys),
            ARRAY_FILTER_USE_KEY
        );

        $headers    = array_column($selectedColumns, 'label');
        $valuesFns  = array_column($selectedColumns, 'value');

        return $this->exportData(
            'notices_export',
            $headers,
            $records,
            function ($r) use ($valuesFns) {
                return array_map(fn($fn) => $fn($r), $valuesFns);
            },
            $format
        );
    }

    public function exportClasses(Request $request)
    {
        $format = $request->get('format', 'csv');
        $query = SchoolClass::with(['school']);

        $user = auth()->user();
        if ($user) {
            if (! ($user->hasRole('Super Admin') || $user->hasRole('Admin'))) {
                if ($user->coordinatedSchools()->exists()) {
                    $schoolIds = $user->coordinatedSchools()->pluck('schools.id')->toArray();
                    $query->whereIn('school_id', $schoolIds);
                } else {
                    $query->where('school_id', $user->school_id);
                }
            }
        }

        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('semester', 'like', "%{$search}%")
                  ->orWhere('program', 'like', "%{$search}%")
                  ->orWhere('section', 'like', "%{$search}%")
                  ->orWhereHas('school', function ($q2) use ($search) {
                      $q2->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $rawFilters = $request->get('filters');
        $filters = is_string($rawFilters) ? json_decode($rawFilters, true) : $rawFilters;
        if ($filters && isset($filters['institute_filter'])) {
            $data = $filters['institute_filter'];
            $query->when(!empty($data['type']), fn ($q) => $q->where('institute', $data['type']))
                  ->when(!empty($data['school_id']), fn ($q) => $q->where('school_id', $data['school_id']))
                  ->when(!empty($data['college_id']), fn ($q) => $q->where('school_id', $data['college_id']));
        }

        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 10);

        $records = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $allColumns = [
            'institute'   => ['label' => 'Institute',  'value' => fn($r) => ucfirst($r->institute ?? '-')],
            'school.name' => ['label' => 'Name',       'value' => fn($r) => $r->school?->name ?? '-'],
            'name'        => ['label' => 'Class Name', 'value' => fn($r) => $r->name ?? '-'],
            'section'     => ['label' => 'Section',    'value' => fn($r) => $r->section ?? '-'],
            'program'     => ['label' => 'Program',    'value' => fn($r) => $r->program ?? '-'],
            'department'  => ['label' => 'Department', 'value' => fn($r) => $r->department ?? '-'],
            'semester'    => ['label' => 'Semester',   'value' => fn($r) => $r->semester ?? '-'],
            'created_at'  => ['label' => 'Created At', 'value' => fn($r) => $r->created_at?->format('d M Y, h:i A') ?? '-'],
        ];

        $defaultVisibleKeys = ['institute', 'school.name', 'name', 'section', 'program', 'department', 'semester'];
        $requestedCols = $request->get('columns');
        $activeKeys = $requestedCols
            ? explode(',', $requestedCols)
            : $defaultVisibleKeys;

        $selectedColumns = array_filter(
            $allColumns,
            fn($key) => in_array($key, $activeKeys),
            ARRAY_FILTER_USE_KEY
        );

        $headers    = array_column($selectedColumns, 'label');
        $valuesFns  = array_column($selectedColumns, 'value');

        return $this->exportData(
            'classes_export',
            $headers,
            $records,
            function ($r) use ($valuesFns) {
                return array_map(fn($fn) => $fn($r), $valuesFns);
            },
            $format
        );
    }

 public function exportSchools(Request $request)
{
    $format = $request->get('format', 'csv');
    $query = School::with(['principals', 'nationalCoordinators']);

    $user = auth()->user();
    if ($user) {
        if (!($user->hasRole('Super Admin') || $user->hasRole('Admin'))) {
            if ($user->hasRole('National Coordinator')) {
                $query->whereHas('nationalCoordinators', fn($q) => $q->where('users.id', $user->id));
            } else {
                $query->where('id', $user->school_id);
            }
        }
    }

    $search = $request->get('search');
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->where('institute', 'like', "%{$search}%")
              ->orWhere('name', 'like', "%{$search}%")
              ->orWhere('address', 'like', "%{$search}%")
              ->orWhereHas('principals', fn($q2) => $q2->where('name', 'like', "%{$search}%"))
              ->orWhereHas('nationalCoordinators', fn($q2) => $q2->where('name', 'like', "%{$search}%"));
        });
    }

    $rawFilters = $request->get('filters');
    $filters = is_string($rawFilters) ? json_decode($rawFilters, true) : $rawFilters;
    if (!empty($filters)) {
        // SchoolsTable uses 'institute' directly (SelectFilter)
        if (!empty($filters['institute']['value'])) {
            $query->where('institute', $filters['institute']['value']);
        }
        // Assuming there is an is_active ternary filter
        if (isset($filters['is_active']['value']) && $filters['is_active']['value'] !== '') {
            $query->where('is_active', $filters['is_active']['value']);
        }
        
        // Keep support for institute_filter if other tables use it calling this
        if (isset($filters['institute_filter'])) {
            $data = $filters['institute_filter'];
            $query->when(!empty($data['type']),       fn($q) => $q->where('institute', $data['type']))
                  ->when(!empty($data['school_id']),  fn($q) => $q->where('school_id', $data['school_id']))
                  ->when(!empty($data['college_id']), fn($q) => $q->where('school_id', $data['college_id']));
        }
    }

    $page = (int) $request->get('page', 1);
    $perPage = (int) $request->get('per_page', 10);

    $records = $query
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get();
    // All possible columns — key matches Filament column name
    $allColumns = [
        'institute'              => ['label' => 'Institute',             'value' => fn($r) => ucfirst($r->institute ?? '-')],
        'name'                   => ['label' => 'Name',                  'value' => fn($r) => $r->name ?? '-'],
        'address'                => ['label' => 'Address',               'value' => fn($r) => $r->address ?? '-'],
        'phone'                  => ['label' => 'Phone',                 'value' => fn($r) => $r->phone ?? '-'],
        'email'                  => ['label' => 'Email',                 'value' => fn($r) => $r->email ?? '-'],
        'principals.name'        => ['label' => 'Principal Name',        'value' => fn($r) => $r->principals->pluck('name')->implode(', ') ?: '-'],
        'nationalCoordinators.name' => ['label' => 'National Coordinators','value' => fn($r) => $r->nationalCoordinators->pluck('name')->implode(', ') ?: '-'],
        'created_at'             => ['label' => 'Created At',            'value' => fn($r) => $r->created_at?->format('Y-m-d') ?? '-'],
        'updated_at'             => ['label' => 'Updated At',            'value' => fn($r) => $r->updated_at?->format('Y-m-d') ?? '-'],
    ];

    // Get visible columns from URL — fallback to default-visible only (matches isToggledHiddenByDefault: false)
    $defaultVisibleKeys = ['institute', 'name', 'address', 'phone', 'email', 'principals.name', 'nationalCoordinators.name'];
    $requestedCols = $request->get('columns');
    $activeKeys = $requestedCols
        ? explode(',', $requestedCols)
        : $defaultVisibleKeys;

    // Filter to only valid + requested columns (preserve order)
    $selectedColumns = array_filter(
        $allColumns,
        fn($key) => in_array($key, $activeKeys),
        ARRAY_FILTER_USE_KEY
    );

    $headers    = array_column($selectedColumns, 'label');
    $valuesFns  = array_column($selectedColumns, 'value');

    return $this->exportData(
        'Institutes_export',
        $headers,
        $records,
        function ($r) use ($valuesFns) {
            return array_map(fn($fn) => $fn($r), $valuesFns);
        },
        $format
    );
}
    public function exportStudents(Request $request)
    {
        $format = $request->get('format', 'csv');
        $query = Student::with(['user', 'school', 'schoolClass']);

        $user = auth()->user();
        if ($user) {
            if (! ($user->hasRole('Super Admin') || $user->hasRole('Admin'))) {
                if ($user->coordinatedSchools()->exists()) {
                    $schoolIds = $user->coordinatedSchools()->pluck('schools.id')->toArray();
                    $query->whereIn('school_id', $schoolIds);
                } else {
                    $query->where('school_id', $user->school_id);
                }
            }
        }

        $search = $request->get('search');
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                });
            });
        }

        $rawFilters = $request->get('filters');
        $filters = is_string($rawFilters) ? json_decode($rawFilters, true) : $rawFilters;
        if ($filters && isset($filters['institute_filter'])) {
            $data = $filters['institute_filter'];
            $query->when(!empty($data['type']), fn ($q) => $q->where('institute', $data['type']))
                  ->when(!empty($data['school_id']), fn ($q) => $q->where('school_id', $data['school_id']))
                  ->when(!empty($data['college_id']), fn ($q) => $q->where('school_id', $data['college_id']));
        }

        $page = (int) $request->get('page', 1);
        $perPage = (int) $request->get('per_page', 10);

        $records = $query
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $allColumns = [
            'institute' => ['label' => 'Institute',             'value' => fn($r) => $r->school?->institute ?? '-'],
            'user.name'        => ['label' => 'Name',             'value' => fn($r) => $r->user?->name ?? '-'],
            
            'admission_number' => ['label' => 'Admission Number', 'value' => fn($r) => $r->admission_number ?? '-'],
            'school.name'      => ['label' => 'School',           'value' => fn($r) => $r->school?->name ?? '-'],
            'schoolClass.name' => ['label' => 'Class',            'value' => fn($r) => $r->schoolClass?->name ?? '-'],
            'section' => ['label' => 'Section',            'value' => fn($r) => $r->section ?? '-'],
            'program' => ['label' => 'Program',            'value' => fn($r) => $r->program ?? '-'],
            'department' => ['label' => 'Department',            'value' => fn($r) => $r->department ?? '-'],
            'semester' => ['label' => 'Semester',            'value' => fn($r) => $r->semester ?? '-'],
            'roll_number'      => ['label' => 'Roll Number',      'value' => fn($r) => $r->roll_number ?? '-'],
            'is_active'        => ['label' => 'Active',           'value' => fn($r) => $r->is_active ? 'Yes' : 'No'],
        ];

        $defaultVisibleKeys = ['user.name', 'school.name', 'schoolClass.name','section','program','department','semester','roll_number', 'is_active'];
        $requestedCols = $request->get('columns');
        $activeKeys = $requestedCols
            ? explode(',', $requestedCols)
            : $defaultVisibleKeys;

        $selectedColumns = array_filter(
            $allColumns,
            fn($key) => in_array($key, $activeKeys),
            ARRAY_FILTER_USE_KEY
        );

        $headers    = array_column($selectedColumns, 'label');
        $valuesFns  = array_column($selectedColumns, 'value');

        return $this->exportData(
            'students_export',
            $headers,
            $records,
            function ($r) use ($valuesFns) {
                return array_map(fn($fn) => $fn($r), $valuesFns);
            },
            $format
        );
    }
    public function exportFaculties(Request $request)
{
    $format = $request->get('format', 'csv');
    $query = \App\Models\Faculty::with(['user', 'school']);

    $user = auth()->user();
    if ($user) {
        if (!($user->hasRole('Super Admin') || $user->hasRole('Admin'))) {
            if ($user->coordinatedSchools()->exists()) {
                $schoolIds = $user->coordinatedSchools()->pluck('schools.id')->toArray();
                $query->whereIn('school_id', $schoolIds);
            } else {
                $query->where('school_id', $user->school_id);
            }
        }
    }

    $search = $request->get('search');
    if ($search) {
        $query->where(function ($q) use ($search) {
            $q->whereHas('user', fn($q2) => $q2->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"))
              ->orWhere('department', 'like', "%{$search}%");
        });
    }

    $rawFilters = $request->get('filters');
    $filters = is_string($rawFilters) ? json_decode($rawFilters, true) : $rawFilters;
    if ($filters && isset($filters['institute_filter'])) {
        $data = $filters['institute_filter'];
        $query->when(!empty($data['type']), fn($q) => $q->where('institute', $data['type']))
              ->when(!empty($data['school_id']), fn($q) => $q->where('school_id', $data['school_id']))
              ->when(!empty($data['college_id']), fn($q) => $q->where('school_id', $data['college_id']));
    }

    $page    = (int) $request->get('page', 1);
    $perPage = (int) $request->get('per_page', 10);

    $records = $query
        ->skip(($page - 1) * $perPage)
        ->take($perPage)
        ->get();

    $formatJson = function($val) {
        if (empty($val)) return '-';
        if (is_array($val)) return implode(', ', $val);
        $decoded = json_decode($val, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return implode(', ', $decoded);
        }
        return $val;
    };

    $allColumns = [
        'institute'  => ['label' => 'Institute',      'value' => fn($r) => ucfirst($r->institute ?? '-')],
        'school.name'=> ['label' => 'Institute Name', 'value' => fn($r) => $r->school?->name ?? '-'],
        'user.name'  => ['label' => 'Name',           'value' => fn($r) => $r->user?->name ?? '-'],
        'user.email' => ['label' => 'Email',          'value' => fn($r) => $r->user?->email ?? '-'],
        'class_id'   => ['label' => 'Class',          'value' => function($r) {
            if (empty($r->class_id)) return '-';
            $ids = is_string($r->class_id) ? json_decode($r->class_id, true) : $r->class_id;
            if (!is_array($ids)) $ids = [$r->class_id];
            $classes = \App\Models\SchoolClass::whereIn('id', $ids)->pluck('name')->filter()->implode(', ');
            return $classes ?: '-';
        }],
        'section'    => ['label' => 'Section',        'value' => fn($r) => $formatJson($r->section)],
        'program'    => ['label' => 'Program',        'value' => fn($r) => $formatJson($r->program)],

        'department' => ['label' => 'Department',     'value' => fn($r) => $formatJson($r->department)],
        'semester'   => ['label' => 'Semester',       'value' => fn($r) => $formatJson($r->semester)],
        'is_active'  => ['label' => 'Active',         'value' => fn($r) => $r->is_active ? 'Yes' : 'No'],
    ];

    $defaultVisibleKeys = ['institute', 'school.name', 'user.name', 'user.email', 'class_id', 'section', 'department', 'semester', 'program', 'is_active'];
    $requestedCols = $request->get('columns');
    $activeKeys = $requestedCols ? explode(',', $requestedCols) : $defaultVisibleKeys;

    $selectedColumns = array_filter(
        $allColumns,
        fn($key) => in_array($key, $activeKeys),
        ARRAY_FILTER_USE_KEY
    );

    $headers   = array_column($selectedColumns, 'label');
    $valuesFns = array_column($selectedColumns, 'value');

    return $this->exportData(
        'faculties_export',
        $headers,
        $records,
        fn($r) => array_map(fn($fn) => $fn($r), $valuesFns),
        $format
    );
}
}
