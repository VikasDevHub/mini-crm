<?php

namespace App\Http\Requests;

use App\Models\CustomField;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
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
        $rules = [
        'name'=>'required|string|max:255',
        'email'=>'nullable|email',
        'phone'=>'nullable|string|max:50',
        'gender'=>'nullable|in:male,female,other',
        'profile_image'=>'nullable|file|mimes:jpg,png|max:2048',
        'additional_file'=>'nullable|file|mimes:pdf,doc,docx|max:5120'
        ];
        // dynamic custom fields (required flag)
        foreach(CustomField::all() as $field){
        if($field->validation && data_get($field->validation,'required')) $rules['custom.'.$field->key] = 'required';
        }
        return $rules;
    }
}
