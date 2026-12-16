<?php

namespace App\Http\Requests\Penyewa;

use Illuminate\Foundation\Http\FormRequest;

class UnggahBuktiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('bayar', $this->route('tagihan'));
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'bukti_transfer' => ['required', 'image', 'max:4096'],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.now()->subDays(60)->toDateString()],
            'jumlah' => ['required', 'integer', 'min:1000', 'max:100000000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['jumlah' => preg_replace('/\D+/', '', (string) $this->input('jumlah'))]);
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'bukti_transfer.required' => 'Pilih foto bukti transfer.',
            'bukti_transfer.image' => 'Bukti transfer harus berupa foto (JPG/PNG).',
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['tanggal_bayar' => 'tanggal transfer', 'jumlah' => 'nominal ditransfer'];
    }
}
