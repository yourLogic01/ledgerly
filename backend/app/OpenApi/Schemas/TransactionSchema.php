<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Transaction',
    title: 'Transaction',
    description: 'Satu baris transaksi. Tepat satu dari debit atau credit harus lebih besar dari nol.',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'transaction_date', type: 'string', format: 'date', example: '2022-01-01'),
        new OA\Property(property: 'coa_id', type: 'integer', example: 1),
        new OA\Property(property: 'coa', ref: '#/components/schemas/ChartOfAccount'),
        new OA\Property(property: 'description', type: 'string', example: 'Gaji Di Perusahaan A', nullable: true),
        new OA\Property(property: 'debit', type: 'number', format: 'float', example: 0),
        new OA\Property(property: 'credit', type: 'number', format: 'float', example: 5000000),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time'),
    ],
    type: 'object',
)]
final class TransactionSchema
{
}
