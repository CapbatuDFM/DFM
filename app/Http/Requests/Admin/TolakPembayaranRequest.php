<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TolakPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('pemilik');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return ['alasan_tolak' => ['required', 'string', 'max:255']];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['alasan_tolak' => 'alasan penolakan'];
    }
}
