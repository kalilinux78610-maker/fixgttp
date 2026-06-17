<?php

namespace Modules\CertificateBuilder\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CertificateUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $isCreate = $this->isMethod('post');
        return [
            'background' => [$isCreate ? 'required' : 'nullable', 'image', 'max:2048'],
            'title' => ['required', 'string', 'max:255'],
            'sub_title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:600'],
            'signature' => [$isCreate ? 'required' : 'nullable', 'image', 'max:2048'],   
            'courses' => ['nullable', 'array'],
            'courses.*' => ['exists:courses,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'background.required' => __('The background image is required.'),
            'background.image' => __('The background must be an image.'),
            'background.max' => __('The background image file size must not exceed 2MB.'),
            'background.uploaded' => __('The background image file size must not exceed 2MB.'),
            'title.required' => __('The title is required.'),
            'title.string' => __('The title must be a string with a maximum of 255 characters.'),
            'sub_title.string' => __('The sub title must be a string with a maximum of 255 characters.'),
            'description.string' => __('The description must be a string with a maximum of 600 characters.'),
            'signature.required' => __('The signature image is required.'),
            'signature.image' => __('The signature must be an image.'),
            'signature.max' => __('The signature image file size must not exceed 2MB.'),
            'signature.uploaded' => __('The signature image file size must not exceed 2MB.'),
        ];
    }
}
