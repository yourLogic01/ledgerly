<?php

namespace App\Http\Requests\ChartOfAccount;

use App\Http\Requests\Concerns\HasPagination;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class IndexChartOfAccountRequest extends FormRequest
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
            'search' => ['nullable', 'string', 'max:150'],
            'coa_category_id' => ['nullable', 'integer', 'min:1'],
            'type' => ['nullable', Rule::in(['income', 'expense'])],
        ], $this->paginationRules());
    }
}
