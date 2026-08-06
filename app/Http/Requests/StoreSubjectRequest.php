<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreSubjectRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'title' => [
                'required',
                'string',
                'max:255',
                'unique:subjects,title',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'level' => [
                'required',
                'in:beginner,intermediate,advanced',
            ],

            'status' => [
                'required',
                'in:draft,published',
            ],

        ];
    }

    public function messages(): array
    {
        return [

            'title.required' => 'Vui lòng nhập tên môn học.',
            'title.unique' => 'Tên môn học đã tồn tại.',
            'title.max' => 'Tên môn học không được vượt quá 255 ký tự.',
            'description.max' => 'Mô tả tối đa 1000 ký tự.',
            'thumbnail.image' => 'File phải là hình ảnh.',
            'thumbnail.mimes' => 'Ảnh phải có định dạng jpg, jpeg, png hoặc webp.',
            'thumbnail.max' => 'Ảnh tối đa 2MB.',
            'level.required' => 'Vui lòng chọn cấp độ.',
            'status.required' => 'Vui lòng chọn trạng thái.',
        ];
    }
}
