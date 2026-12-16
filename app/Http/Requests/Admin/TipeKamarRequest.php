<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TipeKamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('manager');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'nama_tipe' => ['required', 'string', 'max:50', Rule::unique('tipe_kamar', 'nama_tipe')->ignore($this->route('tipeKamar'))],
            'ukuran' => ['required', 'string', 'max:30'],
            'harga_bulanan' => ['required', 'integer', 'min:100000', 'max:100000000'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'fasilitas' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['nama_tipe' => 'nama tipe', 'harga_bulanan' => 'harga per bulan'];
    }
}
