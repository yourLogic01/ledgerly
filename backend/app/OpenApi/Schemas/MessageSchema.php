<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Message',
    title: 'Message',
    description: 'Respons sederhana berisi satu pesan.',
    properties: [
        new OA\Property(property: 'message', type: 'string', example: 'Transaksi dihapus.'),
    ],
    type: 'object',
)]
final class MessageSchema
{
}
