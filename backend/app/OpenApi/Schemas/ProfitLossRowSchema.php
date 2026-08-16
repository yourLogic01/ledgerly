<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProfitLossRow',
    title: 'Profit/Loss Row',
    description: 'Satu baris kategori pada laporan. Kategori tanpa transaksi tetap muncul dengan nilai 0 agar struktur laporan stabil antar periode.',
    properties: [
        new OA\Property(property: 'category_id', type: 'integer', example: 1),
        new OA\Property(property: 'category', type: 'string', example: 'Salary'),
        new OA\Property(
            property: 'amounts',
            description: 'Peta bulan (YYYY-MM) ke nominal. Untuk kategori income nilainya credit dikurangi debit, untuk expense sebaliknya.',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(type: 'number', format: 'float'),
            example: ['2022-01' => 12000000, '2022-02' => 12000000, '2022-03' => 12000000],
        ),
        new OA\Property(property: 'total', type: 'number', format: 'float', example: 36000000),
    ],
    type: 'object',
)]
final class ProfitLossRowSchema
{
}
