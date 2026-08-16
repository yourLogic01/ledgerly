<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProfitLossSection',
    title: 'Profit/Loss Section',
    description: 'Satu blok laporan (income atau expense) beserta baris totalnya.',
    properties: [
        new OA\Property(
            property: 'rows',
            type: 'array',
            items: new OA\Items(ref: '#/components/schemas/ProfitLossRow'),
        ),
        new OA\Property(property: 'total', ref: '#/components/schemas/ProfitLossTotal'),
    ],
    type: 'object',
)]
final class ProfitLossSectionSchema
{
}
