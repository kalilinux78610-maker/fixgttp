<?php

namespace Modules\CertificateBuilder\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\CertificateBuilder\app\Http\Requests\CertificateUpdateRequest;
use Modules\CertificateBuilder\app\Models\CertificateBuilder;
use Modules\CertificateBuilder\app\Models\CertificateBuilderItem;
use App\Models\Course;
use File;

class CertificateBuilderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $certificates = CertificateBuilder::with('courses')->get();
        return view('certificatebuilder::list', compact('certificates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $certificate = CertificateBuilder::create([
            'title' => __('New Certificate Template'),
            'background' => 'uploads/website-images/certificate.png',
        ]);

        $default_items = [
            [
                'element_id' => 'title',
                'element_type' => 'text',
                'text_content' => 'CERTIFICATE OF COMPLETION',
                'font_family' => "'Outfit', sans-serif",
                'font_size' => 28,
                'font_style' => 'normal',
                'font_weight' => 'bold',
                'color' => '#1f2937',
                'text_align' => 'center',
                'x_position' => 100,
                'y_position' => 100,
                'width' => 730,
                'height' => 45,
            ],
            [
                'element_id' => 'subtitle',
                'element_type' => 'text',
                'text_content' => 'This is proudly presented to',
                'font_family' => "'Outfit', sans-serif",
                'font_size' => 16,
                'font_style' => 'italic',
                'font_weight' => 'normal',
                'color' => '#4b5563',
                'text_align' => 'center',
                'x_position' => 100,
                'y_position' => 180,
                'width' => 730,
                'height' => 30,
            ],
            [
                'element_id' => 'student_name',
                'element_type' => 'text',
                'text_content' => '[student_name]',
                'font_family' => "'Playfair Display', serif",
                'font_size' => 36,
                'font_style' => 'normal',
                'font_weight' => 'bold',
                'color' => '#1a73e8',
                'text_align' => 'center',
                'x_position' => 100,
                'y_position' => 220,
                'width' => 730,
                'height' => 60,
            ],
            [
                'element_id' => 'description',
                'element_type' => 'text',
                'text_content' => 'For successfully completing the course [course] on [platform_name].',
                'font_family' => "'Outfit', sans-serif",
                'font_size' => 14,
                'font_style' => 'normal',
                'font_weight' => 'normal',
                'color' => '#4b5563',
                'text_align' => 'center',
                'x_position' => 100,
                'y_position' => 300,
                'width' => 730,
                'height' => 40,
            ],
            [
                'element_id' => 'date',
                'element_type' => 'text',
                'text_content' => 'Date: [date]',
                'font_family' => "'Outfit', sans-serif",
                'font_size' => 14,
                'font_style' => 'normal',
                'font_weight' => 'normal',
                'color' => '#1f2937',
                'text_align' => 'left',
                'x_position' => 150,
                'y_position' => 450,
                'width' => 250,
                'height' => 30,
            ],
            [
                'element_id' => 'cert_num',
                'element_type' => 'text',
                'text_content' => 'No: [certificate_number]',
                'font_family' => "'Outfit', sans-serif",
                'font_size' => 14,
                'font_style' => 'normal',
                'font_weight' => 'normal',
                'color' => '#1f2937',
                'text_align' => 'right',
                'x_position' => 530,
                'y_position' => 450,
                'width' => 250,
                'height' => 30,
            ]
        ];

        foreach ($default_items as $item) {
            $item['certificate_id'] = $certificate->id;
            CertificateBuilderItem::create($item);
        }

        return redirect()->route('admin.certificate-builder.design', $certificate->id)->with([
            'messege' => __('New template created successfully.'),
            'alert-type' => 'success'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Not used anymore as create redirects straight to design,
        // but kept for interface completeness.
        return redirect()->route('admin.certificate-builder.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        // Redirect edit option directly to design
        return redirect()->route('admin.certificate-builder.design', $id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        return redirect()->route('admin.certificate-builder.design', $id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $certificate = CertificateBuilder::findOrFail($id);
        
        // Delete files
        if ($certificate->background && File::exists(public_path($certificate->background)) && $certificate->background !== 'uploads/website-images/certificate.png') {
            File::delete(public_path($certificate->background));
        }
        if ($certificate->signature && File::exists(public_path($certificate->signature))) {
            File::delete(public_path($certificate->signature));
        }

        $certificate->delete();

        return redirect()->route('admin.certificate-builder.index')->with([
            'messege' => __('Deleted successfully'),
            'alert-type' => 'success'
        ]);
    }

    /**
     * Render the drag and drop certificate designer interface.
     */
    public function design($id)
    {
        $certificate = CertificateBuilder::findOrFail($id);
        $certificateItems = $certificate->items;
        $courses = Course::orderBy('title')->get();
        $selectedCourseIds = $certificate->courses->pluck('id')->toArray();
        return view('certificatebuilder::design', compact('certificate', 'certificateItems', 'courses', 'selectedCourseIds'));
    }

    /**
     * Update coordinates of elements in the drag and drop interface.
     */
    public function updateItem(Request $request, $id)
    {
        CertificateBuilderItem::updateOrCreate(
            ['certificate_id' => $id, 'element_id' => $request->element_id],
            [
                'x_position' => $request->x_position,
                'y_position' => $request->y_position
            ]
        );

        return response(['status' => 'success', 'message' => __('Updated successfully')]);
    }

    /**
     * Upload custom image/signature from the designer interface.
     */
    public function uploadImage(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,svg,webp|max:2048'
        ], [
            'image.required' => __('Please select an image file to upload.'),
            'image.image' => __('The uploaded file must be an image.'),
            'image.mimes' => __('The image must be a file of type: jpeg, png, jpg, svg, webp.'),
            'image.max' => __('The image file size must not exceed 2MB.'),
            'image.uploaded' => __('The image file size must not exceed 2MB.')
        ]);

        if ($request->hasFile('image')) {
            $file_name = file_upload($request->image, 'uploads/custom-images/');
            return response()->json([
                'status' => 'success',
                'url' => asset($file_name),
                'relative_path' => $file_name
            ]);
        }

        return response()->json(['status' => 'error', 'message' => __('Upload failed')], 400);
    }

    /**
     * Upload custom background from the designer interface.
     */
    public function uploadBackground(Request $request, $id)
    {
        $request->validate([
            'background' => 'required|image|mimes:jpeg,png,jpg,svg,webp|max:2048'
        ], [
            'background.required' => __('Please select a background image file to upload.'),
            'background.image' => __('The uploaded file must be an image.'),
            'background.mimes' => __('The background must be a file of type: jpeg, png, jpg, svg, webp.'),
            'background.max' => __('The background image file size must not exceed 2MB.'),
            'background.uploaded' => __('The background image file size must not exceed 2MB.')
        ]);

        $certificate = CertificateBuilder::findOrFail($id);

        if ($request->hasFile('background')) {
            $file_name = file_upload($request->background, 'uploads/custom-images/', ($certificate->background !== 'uploads/website-images/certificate.png' ? $certificate->background : null));
            $certificate->background = $file_name;
            $certificate->save();

            return response()->json([
                'status' => 'success',
                'url' => asset($file_name),
                'relative_path' => $file_name
            ]);
        }

        return response()->json(['status' => 'error', 'message' => __('Upload failed')], 400);
    }

    /**
     * Preview the certificate template with mock data using Fabric.js.
     */
    public function preview($id)
    {
        $certificate = CertificateBuilder::findOrFail($id);

        $mockData = [
            '[student_name]' => 'Jane Doe',
            '[student_email]' => 'janedoe@example.com',
            '[platform_name]' => \Cache::get('setting')->app_name ?? 'LMS Platform',
            '[course]' => 'Introduction to Modern Design',
            '[date]' => date('Y-m-d'),
            '[date_formal]' => date('jS F, Y'),
            '[instructor_name]' => 'John Smith',
            '[certificate_number]' => 'CERT-E8C9D3A1',
            '[course_duration]' => '12 ' . __('hours'),
        ];

        return view('certificatebuilder::fabric-preview', compact('certificate', 'mockData'));
    }

    /**
     * Save the entire certificate builder layout including styles, positions, name, and course selection.
     */
    public function saveLayout(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'courses' => 'nullable|array',
            'courses.*' => 'integer|exists:courses,id',
            'canvas_json' => 'nullable|string',
            'thumbnail' => 'nullable|string',
            'orientation' => 'nullable|string|in:landscape,portrait',
        ]);

        $certificate = CertificateBuilder::findOrFail($id);
        
        // Save title/name
        if ($request->has('title')) {
            $certificate->title = $request->input('title');
        }

        if ($request->has('canvas_json')) {
            $certificate->canvas_json = $request->input('canvas_json');
        }

        if ($request->has('orientation')) {
            $certificate->orientation = $request->input('orientation');
        }

        if ($request->has('thumbnail') && !empty($request->input('thumbnail'))) {
            // Save base64 thumbnail
            $thumbnailData = $request->input('thumbnail');
            if (preg_match('/^data:image\/(\w+);base64,/', $thumbnailData, $type)) {
                $thumbnailData = substr($thumbnailData, strpos($thumbnailData, ',') + 1);
                $type = strtolower($type[1]); 
                if (in_array($type, [ 'jpg', 'jpeg', 'gif', 'png', 'webp' ])) {
                    $thumbnailData = base64_decode($thumbnailData);
                    $fileName = 'thumb_' . time() . '.' . $type;
                    $path = public_path('uploads/custom-images/');
                    if (!File::isDirectory($path)) {
                        File::makeDirectory($path, 0777, true, true);
                    }
                    File::put($path . $fileName, $thumbnailData);
                    
                    // delete old thumbnail
                    if ($certificate->thumbnail && File::exists(public_path($certificate->thumbnail))) {
                        File::delete(public_path($certificate->thumbnail));
                    }

                    $certificate->thumbnail = 'uploads/custom-images/' . $fileName;
                }
            }
        }

        $certificate->save();

        // Save course assignment
        if ($request->has('courses') && is_array($request->courses)) {
            // Disassociate previously associated courses
            Course::where('certificate_id', $certificate->id)->update(['certificate_id' => null]);
            // Associate newly selected ones
            Course::whereIn('id', $request->courses)->update(['certificate_id' => $certificate->id]);
        } else {
            // If courses select was empty/cleared
            Course::where('certificate_id', $certificate->id)->update(['certificate_id' => null]);
        }

        return response()->json(['status' => 'success', 'message' => __('Certificate layout saved successfully!')]);
    }
}
