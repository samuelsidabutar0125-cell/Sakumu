<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaldoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** '1.500.000' -> '1500000'. Huruf / tanda minus sengaja dibiarkan agar ditolak. */
    protected function prepareForValidation(): void
    {
        $nominal = $this->input('nominal');
        $this->merge(['nominal' => is_string($nominal) ? str_replace(['.', ' '], '', $nominal) : null]);
    }

    public function rules(): array
    {
        return [
            // uang saku hanya untuk bulan yang sedang berjalan
            'bulan' => ['required', Rule::in([now()->format('Y-m')])],
            'nominal' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'bulan.required' => 'Pilih bulan terlebih dahulu.',
            'bulan.in' => 'Uang saku hanya bisa diisi untuk bulan berjalan.',
            'nominal.required' => 'Masukkan uang',
            'nominal.integer' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal harus lebih dari 0.',
            'nominal.max' => 'Nominal terlalu besar.',
        ];
    }
}
