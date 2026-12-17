<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manager');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'barang' => ['nullable', 'integer', 'exists:barang,id'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['dari' => 'tanggal awal', 'sampai' => 'tanggal akhir', 'tahun' => 'tahun grafik', 'barang' => 'barang'];
    }

    /** Default: bulan berjalan. */
    public function dari(): Carbon
    {
        return $this->filled('dari') ? Carbon::parse($this->validated('dari'))->startOfDay() : now()->startOfMonth();
    }

    /** Tahun grafik pemakaian stok. Default: tahun dari tanggal awal laporan. */
    public function tahunGrafik(): int
    {
        return $this->filled('tahun') ? (int) $this->validated('tahun') : $this->dari()->year;
    }

    public function barangGrafik(): ?int
    {
        return $this->filled('barang') ? (int) $this->validated('barang') : null;
    }

    public function sampai(): Carbon
    {
        return $this->filled('sampai') ? Carbon::parse($this->validated('sampai'))->endOfDay() : now()->endOfMonth();
    }
}
