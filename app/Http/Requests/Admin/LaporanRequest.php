<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('pemilik');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['dari' => 'tanggal awal', 'sampai' => 'tanggal akhir'];
    }

    /** Default: bulan berjalan. */
    public function dari(): Carbon
    {
        return $this->filled('dari') ? Carbon::parse($this->validated('dari'))->startOfDay() : now()->startOfMonth();
    }

    public function sampai(): Carbon
    {
        return $this->filled('sampai') ? Carbon::parse($this->validated('sampai'))->endOfDay() : now()->endOfMonth();
    }
}
