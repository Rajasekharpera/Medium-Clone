<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],

        'username' => [
            'sometimes',
            'required',
            'string',
            'max:255',
            Rule::unique('users')->ignore($this->user()->id),
        ],

        'image' => [
            'sometimes',
            'nullable',
            'image',
            'mimes:jpeg,png,jpg,gif,svg',
            'max:2048'
        ],

        'bio' => ['sometimes', 'nullable', 'string'],

        'email' => [
            'sometimes',
            'required',
            'string',
            'lowercase',
            'email',
            'max:255',
            Rule::unique('users')->ignore($this->user()->id),
        ],
        ];
    }
}
