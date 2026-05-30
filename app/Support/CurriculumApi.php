<?php

namespace App\Support;

use App\Models\Module;
use App\Models\StudentProgress;
use App\Models\Submodule;

class CurriculumApi
{
    public static function storageUrl(?string $path): ?string
    {
        return $path ? asset('storage/'.$path) : null;
    }

    /**
     * @return array<string, mixed>
     */
    public static function submission(StudentProgress $progress): array
    {
        $progress->loadMissing(['module', 'submodule', 'criteria', 'course']);

        return [
            'id' => $progress->id,
            'user_id' => $progress->user_id,
            'course_id' => $progress->course_id,
            'module_id' => $progress->module_id,
            'submodule_id' => $progress->submodule_id,
            'criteria_id' => $progress->criteria_id,
            'status' => $progress->status,
            'submitted_value' => $progress->submitted_value,
            'file_path' => $progress->file_path,
            'proof_url' => self::storageUrl($progress->file_path),
            'admin_note' => $progress->admin_note,
            'submitted_at' => $progress->submitted_at,
            'reviewed_at' => $progress->reviewed_at,
            'module' => $progress->module ? [
                'id' => $progress->module->id,
                'title' => $progress->module->title,
                'use_submodules' => (bool) $progress->module->use_submodules,
            ] : null,
            'submodule' => $progress->submodule ? [
                'id' => $progress->submodule->id,
                'title' => $progress->submodule->title,
                'type' => $progress->submodule->type,
                'type_label' => Submodule::typeOptions()[$progress->submodule->type] ?? $progress->submodule->type,
                'delivery_mode' => $progress->submodule->delivery_mode,
            ] : null,
            'criteria' => $progress->criteria ? [
                'id' => $progress->criteria->id,
                'label' => $progress->criteria->label,
            ] : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function submodule(Submodule $submodule, ?int $userId = null): array
    {
        $submission = null;
        if ($userId) {
            $submission = StudentProgress::query()
                ->where('user_id', $userId)
                ->where('submodule_id', $submodule->id)
                ->latest('id')
                ->first();
        }

        return [
            'id' => $submodule->id,
            'module_id' => $submodule->module_id,
            'title' => $submodule->title,
            'order' => $submodule->order,
            'type' => $submodule->type,
            'type_label' => Submodule::typeOptions()[$submodule->type] ?? $submodule->type,
            'delivery_mode' => $submodule->delivery_mode,
            'delivery_mode_label' => Submodule::deliveryModeOptions()[$submodule->delivery_mode] ?? $submodule->delivery_mode,
            'overview' => $submodule->overview,
            'external_url' => $submodule->external_url,
            'file_path' => self::storageUrl($submodule->file_path),
            'link_visible_time' => $submodule->link_visible_time,
            'requires_proof_upload' => (bool) $submodule->requires_proof_upload,
            'is_completed' => $userId ? $submodule->isCompletedByUser($userId) : false,
            'status' => $submission?->status ?? 'pending',
            'proof_url' => $submission?->file_path ? self::storageUrl($submission->file_path) : null,
            'submitted_at' => $submission?->submitted_at,
            'submission_id' => $submission?->id,
            'mcq_pass_percent' => $submodule->mcq_pass_percent,
            'mcq_max_attempts' => $submodule->mcq_max_attempts,
            'mcq_shuffle' => (bool) $submodule->mcq_shuffle,
            'mcq_time_limit_minutes' => $submodule->mcq_time_limit_minutes,
            'mcq_show_answers' => $submodule->mcq_show_answers,
            'mcq_questions' => $submodule->relationLoaded('mcqQuestions')
                ? $submodule->mcqQuestions->map(function ($question): array {
                    $data = $question->toArray();
                    if (! empty($data['question_image'])) {
                        $data['question_image'] = self::storageUrl($data['question_image']);
                    }

                    return $data;
                })->values()->all()
                : [],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function module(Module $module, ?int $userId = null): array
    {
        $payload = [
            'id' => $module->id,
            'course_id' => $module->course_id,
            'title' => $module->title,
            'order' => $module->order,
            'use_submodules' => (bool) $module->use_submodules,
            'duration_hours' => $module->duration_hours,
            'is_sequential' => (bool) $module->is_sequential,
            'scheduled_from' => $module->scheduled_from?->format('Y-m-d'),
            'scheduled_to' => $module->scheduled_to?->format('Y-m-d'),
            'scheduled_month' => $module->scheduled_month,
            'deadline_date' => $module->deadline_date?->format('Y-m-d'),
            'reminder_days_before' => $module->reminder_days_before,
            'is_completed' => $userId ? $module->isCompletedByUser($userId) : false,
            'submodules' => [],
        ];

        if ($module->use_submodules) {
            $submodules = $module->relationLoaded('submodules')
                ? $module->submodules->sortBy('order')->values()
                : $module->submodules()->orderBy('order')->get();

            $payload['submodules'] = $submodules
                ->map(fn (Submodule $submodule): array => self::submodule($submodule, $userId))
                ->values()
                ->all();
        } else {
            $payload = array_merge($payload, self::standaloneModuleContent($module));
        }

        if ($module->relationLoaded('criterias')) {
            $payload['criterias'] = $module->criterias->map(fn ($criteria): array => [
                'id' => $criteria->id,
                'label' => $criteria->label,
                'input_type' => $criteria->input_type,
                'is_required' => (bool) $criteria->is_required,
                'needs_approval' => (bool) $criteria->needs_approval,
                'order' => $criteria->order,
            ])->values()->all();
        }

        if ($module->relationLoaded('mcqQuestions')) {
            $payload['mcq_questions'] = $module->mcqQuestions->map(function ($question): array {
                $data = $question->toArray();
                if (! empty($data['question_image'])) {
                    $data['question_image'] = self::storageUrl($data['question_image']);
                }

                return $data;
            })->values()->all();
        }

        return $payload;
    }

    /**
     * @return array<string, mixed>
     */
    protected static function standaloneModuleContent(Module $module): array
    {
        return [
            'type' => $module->type,
            'type_label' => $module->type
                ? (Submodule::typeOptions()[$module->type] ?? $module->type)
                : null,
            'overview' => $module->overview,
            'external_url' => $module->external_url,
            'file_path' => self::storageUrl($module->file_path),
            'link_visible_time' => $module->link_visible_time,
            'requires_proof_upload' => (bool) $module->requires_proof_upload,
            'mcq_enabled' => (bool) $module->mcq_enabled,
            'mcq_pass_percent' => $module->mcq_pass_percent,
            'mcq_max_attempts' => $module->mcq_max_attempts,
            'mcq_shuffle' => (bool) $module->mcq_shuffle,
            'mcq_time_limit_minutes' => $module->mcq_time_limit_minutes,
            'mcq_show_answers' => $module->mcq_show_answers,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function courseWithCurriculumRelations(): array
    {
        return [
            'modules' => fn ($query) => $query->orderBy('order'),
            'modules.submodules' => fn ($query) => $query->orderBy('order'),
            'modules.submodules.mcqQuestions.options',
            'modules.criterias',
            'modules.mcqQuestions.options',
        ];
    }
}
