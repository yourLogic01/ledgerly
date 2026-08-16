<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'ChartOfAccount',
    title: 'Chart of Account',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'code', type: 'string', example: '401'),
        new OA\Property(property: 'name', type: 'string', example: 'Gaji Karyawan'),
        new OA\Property(property: 'coa_category_id', type: 'integer', example: 1),
        new OA\Property(property: 'category', ref: '#/components/schemas/CoaCategory'),
        new OA\Property(property: 'transactions_count', description: 'Hanya muncul pada endpoint index dan show.', type: 'integer', example: 3),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
    type: 'object',
)]
final class ChartOfAccountSchema
{
}
