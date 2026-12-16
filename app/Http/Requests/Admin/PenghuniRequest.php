<?php

namespace App\Http\Requests\Admin;

use App\Models\Penghuni;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Tambah (POST) dan ubah (PUT) data penghuni. */
class PenghuniRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'no_hp' => User::normalisasiNoHp($this->input('no_hp')),
            'no_darurat' => User::normalisasiNoHp($this->input('no_darurat')),
            'email' => $this->filled('email') ? strtolower(trim((string) $this->input('email'))) : null,
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        /** @var Penghuni|null $penghuni */
        $penghuni = $this->route('penghuni');
        $userId = $penghuni?->user_id;
        $baru = $penghuni === null;

        return [
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'regex:/^08\d{8,12}$/', Rule::unique('users', 'no_hp')->ignore($userId)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'nik' => ['nullable', 'digits:16'],
            'alamat_asal' => ['nullable', 'string', 'max:255'],
            'kontak_darurat' => ['nullable', 'string', 'max:100'],
            'no_darurat' => ['nullable', 'string', 'regex:/^08\d{8,12}$/'],
            'foto_ktp' => ['nullable', 'image', 'max:4096'],
            'kamar_id' => [$baru ? 'required' : 'prohibited', 'integer', 'exists:kamar,id'],
            'tanggal_masuk' => [$baru ? 'required' : 'prohibited', 'date', 'after_or_equal:'.now()->subMonth()->toDateString()],
            'lama_bulan' => [$baru ? 'required' : 'prohibited', 'integer', Rule::in([1, 3, 6, 12])],
            'calon_penghuni_id' => ['nullable', 'integer', 'exists:calon_penghuni,id'],
            'tanggal_berakhir' => [$baru ? 'prohibited' : 'required', 'date'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'no_hp.regex' => 'No. HP harus nomor Indonesia yang valid, mis. 0812-3456-7890.',
            'no_hp.unique' => 'No. HP ini sudah dipakai akun lain.',
            'no_darurat.regex' => 'No. HP darurat harus nomor Indonesia yang valid.',
            'nik.digits' => 'NIK harus 16 digit.',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['lama_bulan' => 'lama sewa', 'tanggal_berakhir' => 'kontrak habis'];
    }
}
