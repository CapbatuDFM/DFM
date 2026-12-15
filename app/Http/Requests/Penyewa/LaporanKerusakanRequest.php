<?php

namespace App\Http\Requests\Penyewa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LaporanKerusakanRequest extends FormRequest
{
    public const KATEGORI = ['Listrik', 'Air', 'Perabot', 'Kebersihan', 'Lainnya'];

    public function authorize(): bool
    {
        return $this->user()->isPenyewa();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'kategori' => ['required', Rule::in(self::KATEGORI)],
            'barang' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'min:5', 'max:1000'],
            'foto' => ['nullable', 'image', 'max:4096'],
            'urgensi' => ['required', Rule::in(['biasa', 'mendesak'])],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['deskripsi.required' => 'Ceritakan masalahnya.'];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['deskripsi' => 'cerita masalah', 'barang' => 'barang yang rusak'];
    }
}
