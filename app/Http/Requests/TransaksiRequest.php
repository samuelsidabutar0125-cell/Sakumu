<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransaksiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['nominal' => preg_replace('/\D/', '', (string) $this->input('nominal'))]);
    }

    public function rules(): array
    {
        return [
            'kategori_id' => ['required', 'exists:kategori,id'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'nominal' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_id.required' => 'Pilih kategori terlebih dahulu!',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'nominal.required' => 'Isi nominal saldo!',
            'nominal.integer' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal harus lebih dari 0.',
        ];
    }
}
