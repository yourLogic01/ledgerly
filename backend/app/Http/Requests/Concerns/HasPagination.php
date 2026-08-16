<?php

namespace App\Http\Requests\Concerns;

trait HasPagination
{
    /** @return array<string, array<int, string>> */
    protected function paginationRules(): array
    {
        return [
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    /**
     * Batas 1–100 ditegakkan paginationRules(), bukan min()/max() di controller —
     * nilai di luar rentang ditolak 422, bukan diam-diam dipaksa.
     */
    public function perPage(): int
    {
        return $this->integer('per_page', 10);
    }
}
