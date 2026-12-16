<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Validator;

class AnalisisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Rentang tanggal kosong/salah -> awal bulan sampai hari ini. */
    protected function prepareForValidation(): void
    {
        $cek = Validator::make($this->query(), [
            'dari' => ['required', 'date_format:Y-m-d'],
            'sampai' => ['required', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ]);

        if ($cek->fails()) {
            $this->merge([
                'dari' => now()->startOfMonth()->toDateString(),
                'sampai' => now()->toDateString(),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'dari' => ['required', 'date_format:Y-m-d'],
            'sampai' => ['required', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ];
    }
}