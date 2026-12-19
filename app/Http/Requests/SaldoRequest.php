<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaldoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** '1.500.000' -> '1500000' */
    protected function prepareForValidation(): void
    {
        $this->merge(['nominal' => preg_replace('/\D/', '', (string) $this->input('nominal'))]);
    }

    public function rules(): array
    {
        return [
            'bulan' => ['required', 'date_format:Y-m'],
            'nominal' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'bulan.required' => 'Pilih bulan terlebih dahulu.',
            'bulan.date_format' => 'Format bulan tidak valid.',
            'nominal.required' => 'Masukkan uang.',
            'nominal.integer' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal harus lebih dari 0.',
        ];
    }
}
