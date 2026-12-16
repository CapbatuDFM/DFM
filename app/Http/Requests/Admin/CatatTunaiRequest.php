<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CatatTunaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manager');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'tagihan_id' => ['required', 'integer', 'exists:tagihan,id'],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['tagihan_id' => 'tagihan', 'tanggal_bayar' => 'tanggal bayar'];
    }
}
