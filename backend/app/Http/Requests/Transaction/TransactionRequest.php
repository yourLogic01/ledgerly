<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TransactionRequest extends FormRequest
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
            'transaction_date' => ['required', 'date'],
            // 'integer' harus mendahului 'exists', kalau tidak nilai non-angka
            // ikut dikirim ke query dan ditolak Postgres sebagai error database.
            'coa_id' => ['required', 'integer', Rule::exists('chart_of_accounts', 'id')->whereNull('deleted_at')],
            'description' => ['nullable', 'string', 'max:255'],
            // Batas atas mengikuti kapasitas decimal(18,2).
            'debit' => ['required', 'numeric', 'min:0', 'max:9999999999999999.99'],
            'credit' => ['required', 'numeric', 'min:0', 'max:9999999999999999.99'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'debit.max' => 'Nilai debit melebihi batas yang didukung.',
            'credit.max' => 'Nilai credit melebihi batas yang didukung.',
            'coa_id.exists' => 'COA yang dipilih tidak ditemukan.',
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $debit = (float) $this->input('debit', 0);
                $credit = (float) $this->input('credit', 0);

                if ($debit > 0 && $credit > 0) {
                    $validator->errors()->add('debit', 'Debit dan credit tidak boleh diisi bersamaan.');
                }

                if ($debit <= 0 && $credit <= 0) {
                    $validator->errors()->add('debit', 'Salah satu dari debit atau credit harus diisi.');
                }
            },
        ];
    }
}
