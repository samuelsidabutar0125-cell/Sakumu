<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AnalisisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Tanpa filter -> tampilkan bulan berjalan penuh. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'dari' => $this->query('dari') ?: now()->startOfMonth()->toDateString(),
            'sampai' => $this->query('sampai') ?: now()->endOfMonth()->toDateString(),
        ]);
    }

    public function rules(): array
    {
        return [
            'dari' => ['bail', 'required', 'date_format:Y-m-d'],
            'sampai' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ];
    }

    public function messages(): array
    {
        return [
            'dari.date_format' => 'Format tanggal tidak valid.',
            'sampai.date_format' => 'Format tanggal tidak valid.',
            'sampai.after_or_equal' => "Tanggal 'Dari' tidak boleh melewati tanggal 'Sampai'!",
        ];
    }

    /** Kalau filter salah, kembali ke analisis tanpa filter (hindari redirect berulang). */
    protected function getRedirectUrl(): string
    {
        return route('analisis.index');
    }
}
