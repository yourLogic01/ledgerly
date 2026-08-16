<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

/** Metadata global OpenAPI. Class-nya kosong; swagger-php hanya membaca attribute-nya. */
#[OA\Info(
    version: '1.0.0',
    description: 'REST API Ledgerly: master kategori COA, master Chart of Account, transaksi, dan laporan Profit/Loss beserta export Excel & PDF.',
    title: 'Ledgerly API',
    contact: new OA\Contact(name: 'Ledgerly'),
)]
#[OA\Server(
    url: 'http://localhost:8000',
    description: 'Server pengembangan lokal',
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    description: 'Tempelkan token yang dikembalikan POST /api/login. Cukup tokennya saja, tanpa awalan "Bearer".',
    name: 'Authorization',
    in: 'header',
    scheme: 'bearer',
)]
#[OA\Tag(name: 'Auth', description: 'Login, profil pengguna, dan logout')]
#[OA\Tag(name: 'COA Category', description: 'Master kategori Chart of Account (income / expense)')]
#[OA\Tag(name: 'Chart of Account', description: 'Master Chart of Account')]
#[OA\Tag(name: 'Transaction', description: 'Transaksi debit / credit')]
#[OA\Tag(name: 'Report', description: 'Laporan Profit/Loss dan export-nya')]
final class OpenApiSpec
{
}
