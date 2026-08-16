<?php

namespace App\Http\Requests\Report;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Carbon\CarbonImmutable;
use Illuminate\Validation\Validator;

class ProfitLossRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'start_month' => ['required', 'date_format:Y-m'],
            'end_month' => ['required', 'date_format:Y-m'],
        ];
    }
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $start = CarbonImmutable::createFromFormat('Y-m', $this->input('start_month'))->startOfMonth();
                $end = CarbonImmutable::createFromFormat('Y-m', $this->input('end_month'))->startOfMonth();

                if ($end->lessThan($start)) {
                    $validator->errors()->add('end_month', 'Bulan akhir tidak boleh sebelum bulan awal.');
                } elseif ($start->diffInMonths($end) > 23) {
                    $validator->errors()->add('end_month', 'Rentang laporan maksimal 24 bulan.');
                }
            },
        ];
    }
}
