<?php

namespace App\Filament\Widgets;

use App\Models\School;
use App\Models\User;
use App\Models\Faculty;
use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

/**
 * Tier 1 — 3 Hero KPIs only.
 * Secondary metrics (Courses, Modules, Events, Notices) live in SystemActivityWidget.
 */
class SchoolStats extends BaseWidget
{
    // Non-static — matches CanPoll trait in Filament 5
    protected ?string $pollingInterval = null;

    protected static ?int $sort = 1;

    protected string $view = 'filament.widgets.custom-stats-overview';

    /**
     * Build a 6-month monthly sparkline for a given model.
     */
    private function sparkline(string $model, array $where = []): array
    {
        $data = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $q = $model::whereYear('created_at', $m->year)->whereMonth('created_at', $m->month);
            foreach ($where as $col => $val) {
                $q->where($col, $val);
            }
            $data[] = $q->count();
        }
        return $data;
    }

    /** Month-over-month trend percentage for a model count. */
    private function trend(string $model, array $where = []): int
    {
        $this_m = $model::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        $last_m = $model::whereMonth('created_at', now()->subMonth()->month)->whereYear('created_at', now()->subMonth()->year);
        foreach ($where as $col => $val) {
            $this_m->where($col, $val);
            $last_m->where($col, $val);
        }
        $current  = $this_m->count();
        $previous = $last_m->count();
        return $previous > 0 ? (int) round((($current - $previous) / $previous) * 100) : ($current > 0 ? 100 : 0);
    }

    protected function getStats(): array
    {
        /** @var User $user */
        $user = \Illuminate\Support\Facades\Auth::user();

        /* ─────────────────────────────────────────
           SUPER ADMIN / ADMIN — platform-wide view
        ───────────────────────────────────────── */
        if ($user->hasRole('Super Admin') || $user->hasRole('Admin')) {
            $institutes = School::count();
            $students   = Student::count();
            $staff      = User::role('Principal')->count() + Faculty::count();

            $studentTrend = $this->trend(Student::class);

            return [
                Stat::make('Total Institutes', $institutes)
                    ->description('Active on platform')
                    ->descriptionIcon('phosphor-buildings-fill')
                    ->color('warning')   
                    ->icon('phosphor-buildings'),

                Stat::make('Active Students', $students)
                    ->description(($studentTrend >= 0 ? '↑ ' : '↓ ') . abs($studentTrend) . '% vs last month')
                    ->descriptionIcon($studentTrend >= 0 ? 'phosphor-trend-up' : 'phosphor-trend-down')
                    ->color('success')   
                    ->icon('phosphor-graduation-cap'),

                Stat::make('Teaching Staff', $staff)
                    ->description('Principals + Faculties combined')
                    ->descriptionIcon('phosphor-users-fill')
                    ->color('primary')   
                    ->icon('phosphor-users'),
            ];
        }

        /* ─────────────────────────────────────────
           PRINCIPAL — own institute view
        ───────────────────────────────────────── */
        if ($user->hasRole('Principal')) {
            $sid      = $user->school_id;
            $students = Student::where('school_id', $sid)->count();
            $faculty  = Faculty::where('school_id', $sid)->count();
            $trend    = $this->trend(Student::class, ['school_id' => $sid]);

            return [
                Stat::make('Your Institute', School::where('id', $sid)->count())
                    ->description('Institute record')
                    ->descriptionIcon('phosphor-buildings-fill')
                    ->color('primary')
                    ->icon('phosphor-buildings'),

                Stat::make('Active Students', $students)
                    ->description(($trend >= 0 ? '↑ ' : '↓ ') . abs($trend) . '% vs last month')
                    ->descriptionIcon($trend >= 0 ? 'phosphor-trend-up' : 'phosphor-trend-down')
                    ->color('success')
                    ->icon('phosphor-graduation-cap'),

                Stat::make('Teaching Staff', $faculty)
                    ->description('Faculty members in your institute')
                    ->descriptionIcon('phosphor-users-fill')
                    ->color('primary')
                    ->icon('phosphor-users'),
            ];
        }

        /* ─────────────────────────────────────────
           NATIONAL COORDINATOR — coordinated institutes
        ───────────────────────────────────────── */
        if ($user->hasRole('National Coordinator')) {
            $schoolIds = $user->coordinatedSchools()->pluck('schools.id');
            $students  = Student::whereIn('school_id', $schoolIds)->count();
            $staff     = Faculty::whereIn('school_id', $schoolIds)->count();

            return [
                Stat::make('Allocated Institutes', $schoolIds->count())
                    ->description('Under your coordination')
                    ->descriptionIcon('phosphor-buildings-fill')
                    ->color('primary')
                    ->icon('phosphor-buildings'),

                Stat::make('Active Students', $students)
                    ->description('Across your institutes')
                    ->descriptionIcon('phosphor-graduation-cap-fill')
                    ->color('success')
                    ->icon('phosphor-graduation-cap'),

                Stat::make('Teaching Staff', $staff)
                    ->description('Faculties across your institutes')
                    ->descriptionIcon('phosphor-users-fill')
                    ->color('primary')
                    ->icon('phosphor-users'),
            ];
        }

        return [];
    }
}