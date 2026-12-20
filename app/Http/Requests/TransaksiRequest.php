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
        $nominal = $this->input('nominal');
        $this->merge(['nominal' => is_string($nominal) ? str_replace(['.', ' '], '', $nominal) : null]);
    }

    public function rules(): array
    {
        return [
            'kategori_id' => ['bail', 'required', 'integer', 'exists:kategori,id'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'nominal' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_id.required' => 'Mohon pilih kategori dulu sebelum melanjutkan!',
            'kategori_id.integer' => 'Kategori tidak ditemukan.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
            'nominal.required' => 'Isi nominal saldo!',
            'nominal.integer' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal harus lebih dari 0.',
            'nominal.max' => 'Nominal terlalu besar.',
        ];
    }
}
