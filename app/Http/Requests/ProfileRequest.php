<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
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
          'first_name' => 'nullable|string|max:255',
          'last_name' => 'nullable|string|max:255',
          'name' => 'required|string|max:255',
          'email' => 'required|email|unique:users,email,' . $this->user()->id,
          'phone' => 'nullable|string|max:255',
          'address' => 'nullable|string|max:255',
          'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
          'bio' => 'nullable|string|max:255',
          'city' => 'nullable|string|max:255',
          'country' => 'nullable|string|max:255',
            'gender' => 'nullable',
            'experience' => 'nullable',

        ];
    }
}
