<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class StudentFormRequest extends FormRequest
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
        $retreivedId =  $this->route('student');

        Log::info($retreivedId);

        return [
            'name'=> 'required|min:2|max:50|string|regex:/^[a-zA-Z\s\-]+$/',
            // 'phone'=>'required|string|digits:11',
            'phone'=>['required','string','digits:11',
            Rule::unique('studentNew','phone')->ignore($retreivedId)->whereNull('deleted_at'),

            ],
            // 'email'=>'required|email|unique:studentNew,email'
            'email'=> [
                'required',
                'email',
                Rule::unique('studentNew','email')->ignore($retreivedId)->whereNull('deleted_at'),
            ],
        ];
    }


    public function messages(): array
    {
        return [
            'name.regex'=>'Please enter a valid name',
            'name.required' => 'Please enter the student name.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'phone.required' => 'Phone number is required.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
        ];
    }
}
