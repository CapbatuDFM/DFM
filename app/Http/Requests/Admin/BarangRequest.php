<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $baru = $this->isMethod('post');

        return [
            'nama_barang' => ['required', 'string', 'max:100', Rule::unique('barang', 'nama_barang')->ignore($this->route('barang'))],
            'kategori' => ['required', 'string', 'max:50'],
            'satuan' => ['required', 'string', 'max:30'],
            'stok' => [$baru ? 'required' : 'prohibited', 'integer', 'min:0', 'max:100000'],
            'stok_minimum' => ['required', 'integer', 'min:0', 'max:100000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['nama_barang.unique' => 'Barang dengan nama ini sudah ada.'];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['stok' => 'stok awal'];
    }
}
