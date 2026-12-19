<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RiwayatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Format bulan salah/kosong -> pakai bulan ini. */
    protected function prepareForValidation(): void
    {
        $bulan = (string) $this->query('bulan', '');

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $this->merge(['bulan' => now()->format('Y-m')]);
        }
    }

    public function rules(): array
    {
        return [
            'bulan' => ['required', 'date_format:Y-m'],
        ];
    }
}
