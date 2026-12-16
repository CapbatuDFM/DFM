<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SelesaiKebersihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPengelola();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'barang' => ['nullable', 'array'],
            'barang.*' => ['nullable', 'integer', 'min:0', 'max:100'],
        ];
    }

    /** @return array<int, int> [barang_id => jumlah] */
    public function barangTerpakai(): array
    {
        return collect($this->validated('barang') ?? [])
            ->mapWithKeys(fn ($jumlah, $id) => [(int) $id => (int) $jumlah])
            ->filter()
            ->all();
    }
}
