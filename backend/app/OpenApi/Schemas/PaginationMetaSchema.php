<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'PaginationMeta',
    title: 'Pagination Meta',
    description: 'Blok meta bawaan Laravel API Resource untuk hasil berpaginasi.',
    properties: [
        new OA\Property(property: 'current_page', type: 'integer', example: 1),
        new OA\Property(property: 'from', type: 'integer', example: 1),
        new OA\Property(property: 'last_page', type: 'integer', example: 3),
        new OA\Property(property: 'path', type: 'string', example: 'http://localhost:8000/api/transactions'),
        new OA\Property(property: 'per_page', type: 'integer', example: 10),
        new OA\Property(property: 'to', type: 'integer', example: 10),
        new OA\Property(property: 'total', type: 'integer', example: 24),
    ],
    type: 'object',
)]
final class PaginationMetaSchema
{
}
