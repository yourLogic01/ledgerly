<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ProfitLossReport',
    title: 'Profit/Loss Report',
    description: 'Laporan laba rugi berbentuk pivot: baris kategori, kolom bulan. Net Income = Total Income dikurangi Total Expense.',
    properties: [
        new OA\Property(property: 'start_month', type: 'string', example: '2022-01'),
        new OA\Property(property: 'end_month', type: 'string', example: '2022-03'),
        new OA\Property(
            property: 'periods',
            description: 'Daftar bulan yang menjadi kolom laporan, berurutan.',
            type: 'array',
            items: new OA\Items(type: 'string', example: '2022-01'),
        ),
        new OA\Property(
            property: 'sections',
            type: 'object',
            properties: [
                new OA\Property(property: 'income', ref: '#/components/schemas/ProfitLossSection'),
                new OA\Property(property: 'expense', ref: '#/components/schemas/ProfitLossSection'),
            ],
        ),
        new OA\Property(property: 'net_income', ref: '#/components/schemas/ProfitLossTotal'),
    ],
    type: 'object',
)]
final class ProfitLossReportSchema
{
}
