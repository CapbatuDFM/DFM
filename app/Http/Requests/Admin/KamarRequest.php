<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class KamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('manager');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'kode_kamar' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z0-9-]+$/', Rule::unique('kamar', 'kode_kamar')->ignore($this->route('kamar'))],
            'lantai' => ['required', 'integer', 'min:1', 'max:50'],
            'tipe_kamar_id' => ['required', Rule::exists('tipe_kamar', 'id')],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['kode_kamar' => 'nomor kamar', 'tipe_kamar_id' => 'tipe kamar'];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['kode_kamar.regex' => 'Nomor kamar hanya boleh huruf, angka, dan tanda strip.'];
    }
}
