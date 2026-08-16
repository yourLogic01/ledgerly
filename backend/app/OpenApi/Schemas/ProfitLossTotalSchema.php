<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProfitLossTotal',
    title: 'Profit/Loss Total',
    description: 'Baris penjumlahan: Total Income, Total Expense, atau Net Income.',
    properties: [
        new OA\Property(
            property: 'amounts',
            type: 'object',
            additionalProperties: new OA\AdditionalProperties(type: 'number', format: 'float'),
            example: ['2022-01' => 17500000, '2022-02' => 18000000, '2022-03' => 15500000],
        ),
        new OA\Property(property: 'total', type: 'number', format: 'float', example: 51000000),
    ],
    type: 'object',
)]
final class ProfitLossTotalSchema
{
}
