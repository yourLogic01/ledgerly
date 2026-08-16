<?php

namespace App\Http\Requests\ChartOfAccount;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreChartOfAccountRequest extends FormRequest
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
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('chart_of_accounts', 'code')->whereNull('deleted_at'),
            ],
            'name' => ['required', 'string', 'max:150'],
            // 'integer' harus mendahului 'exists', kalau tidak nilai non-angka
            // ikut dikirim ke query dan ditolak Postgres sebagai error database.
            'coa_category_id' => [
                'required',
                'integer',
                Rule::exists('coa_categories', 'id')->whereNull('deleted_at'),
            ],
        ];
    }
}
