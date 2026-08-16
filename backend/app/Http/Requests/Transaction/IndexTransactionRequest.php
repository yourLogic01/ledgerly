<?php

namespace App\Http\Requests\Transaction;

use App\Http\Requests\Concerns\HasPagination;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexTransactionRequest extends FormRequest
{
    use HasPagination;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge([
            'search' => ['nullable', 'string', 'max:255'],
            'coa_id' => ['nullable', 'integer', 'min:1'],
            'coa_category_id' => ['nullable', 'integer', 'min:1'],
            'type' => ['nullable', Rule::in(['income', 'expense'])],

            // Lebih ketat daripada 'date': tanpa ini ?date_from=abc lolos lalu jadi 500.
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
        ], $this->paginationRules());
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_from.date_format' => 'Tanggal awal harus berformat YYYY-MM-DD.',
            'date_to.date_format' => 'Tanggal akhir harus berformat YYYY-MM-DD.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ];
    }
}
