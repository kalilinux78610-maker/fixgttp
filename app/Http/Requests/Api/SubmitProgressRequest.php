<?php

namespace App\Http\Requests\Api;

class SubmitProgressRequest extends BaseApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'course_id'       => ['required', 'integer', 'exists:courses,id'],
            'module_id'       => ['required', 'integer', 'exists:modules,id'],
            'submodule_id'    => ['nullable', 'integer', 'exists:submodules,id'],
            'criteria_id'     => ['nullable', 'integer', 'exists:module_criterias,id'],
            'submitted_value' => ['nullable', 'string', 'max:65535'],
            'file'            => ['nullable', 'file', 'max:10240'],
        ];
    }
}
