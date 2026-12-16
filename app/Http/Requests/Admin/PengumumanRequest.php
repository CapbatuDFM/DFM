<?php

namespace App\Http\Requests\Admin;

use App\Models\Kamar;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('pengelola');
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $lantai = Kamar::query()->distinct()->pluck('lantai')->map(fn ($l) => (string) $l)->all();

        return [
            'target' => ['required', Rule::in(['semua', ...$lantai])],
            'judul' => ['required', 'string', 'max:100'],
            'pesan' => ['required', 'string', 'max:500'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['target' => 'penerima'];
    }

    /** Lantai tujuan, null berarti semua penghuni. */
    public function lantai(): ?int
    {
        return $this->input('target') === 'semua' ? null : (int) $this->input('target');
    }
}
