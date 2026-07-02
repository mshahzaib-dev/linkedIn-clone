<?php

namespace App\Http\Requests\Profile;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProfileStoreRequest extends FormRequest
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
            'headline'      => 'nullable|string|min:25|max:1000',
            'about'         => 'nullable|string|min:25|max:1000',
            'phone'         => 'nullable|digits_between:10,15',
            'country'       => 'nullable|string|max:100',
            'city'          => 'nullable|string|max:100',
            'address'       => 'nullable|string|min:25|max:100',
            'website'       => 'nullable|url|max:255',
            'date_of_birth' => [
                'nullable',
                'date',
                'after:' . now()->subYears(100)->format('Y-m-d'),
                'before:today',
            ],
            'gender'        => 'nullable|string|in:male,female,other',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'cover_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
        ];
    }
}
