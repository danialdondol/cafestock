<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileRequest extends FormRequest
{
    /**
     * Only a signed-in user may change an account.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Name and email are always required. The password is optional: an empty
     * password box means "keep the current password".
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                // Unique, but ignore this user's own row so keeping your
                // current email is not reported as "already taken".
                Rule::unique('users', 'email')->ignore($this->user()->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }
}
