<?php

namespace App\Http\Requests\Penyewa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KebersihanRequest extends FormRequest
{
    public const LAYANAN = ['Sapu dan pel', 'Buang sampah', 'Kamar mandi', 'Ganti sprei'];

    public function authorize(): bool
    {
        return $this->user()->isPenyewa();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'layanan' => ['required', 'array', 'min:1'],
            'layanan.*' => [Rule::in(self::LAYANAN)],
            'tanggal' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.today()->addDays(14)->toDateString()],
            'slot' => ['required', Rule::in(config('renatha.kebersihan.slot'))],
            'boleh_masuk' => ['boolean'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['boleh_masuk' => $this->boolean('boleh_masuk')]);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'layanan.required' => 'Pilih minimal satu yang perlu dibersihkan.',
            'slot.in' => 'Layanan bersih kamar hanya pukul 08.00 sampai 13.00.',
            'tanggal.before_or_equal' => 'Permintaan paling lambat untuk 14 hari ke depan.',
        ];
    }
}
