<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class FotoLandingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('manager');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return ['foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']];
    }
}
