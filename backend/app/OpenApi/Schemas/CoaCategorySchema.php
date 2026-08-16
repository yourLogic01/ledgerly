<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'CoaCategory',
    title: 'COA Category',
    description: 'Kategori Chart of Account. Kolom type menentukan apakah kategori ini masuk blok Income atau Expense pada laporan Profit/Loss.',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'name', type: 'string', example: 'Salary'),
        new OA\Property(property: 'type', type: 'string', enum: ['income', 'expense'], example: 'income'),
        new OA\Property(property: 'accounts_count', description: 'Jumlah COA yang memakai kategori ini. Hanya muncul pada endpoint index dan show.', type: 'integer', example: 2),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
    type: 'object',
)]
final class CoaCategorySchema
{
}
