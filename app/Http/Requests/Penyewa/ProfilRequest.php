<?php

namespace App\Http\Requests\Penyewa;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isPenyewa();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'no_hp' => ['required', 'regex:/^08\d{8,12}$/', Rule::unique('users', 'no_hp')->ignore($this->user()->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->user()->id)],
            'kontak_darurat' => ['nullable', 'string', 'max:100'],
            'no_darurat' => ['nullable', 'regex:/^0\d{8,13}$/'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'no_hp' => User::normalisasiNoHp($this->input('no_hp')),
            'no_darurat' => $this->filled('no_darurat') ? User::normalisasiNoHp($this->input('no_darurat')) : null,
            'email' => $this->filled('email') ? strtolower(trim((string) $this->input('email'))) : null,
        ]);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'no_hp.regex' => 'No. HP harus nomor Indonesia yang valid, mis. 0812-3456-7890.',
            'no_hp.unique' => 'No. HP ini sudah dipakai akun lain.',
        ];
    }
}
