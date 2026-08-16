<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

/**
 * Dokumentasi OpenAPI untuk master Chart of Account.
 * Implementasinya di App\Http\Controllers\Api\ChartOfAccountController.
 */
final class ChartOfAccountPaths
{
    #[OA\Get(
        path: '/api/chart-of-accounts',
        summary: 'Daftar Chart of Account',
        description: 'Berpaginasi. Parameter search mencocokkan kode maupun nama, dan tetap berlaku bersamaan dengan filter lain.',
        security: [['bearerAuth' => []]],
        tags: ['Chart of Account'],
        parameters: [
            new OA\QueryParameter(name: 'search', description: 'Cari pada kode atau nama COA', required: false, schema: new OA\Schema(type: 'string'), example: 'gaji'),
            new OA\QueryParameter(name: 'coa_category_id', description: 'Saring berdasarkan kategori', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
            new OA\QueryParameter(name: 'type', description: 'Saring lewat tipe kategori', required: false, schema: new OA\Schema(type: 'string', enum: ['income', 'expense'])),
            new OA\QueryParameter(name: 'per_page', description: 'Baris per halaman, 1 sampai 100', required: false, schema: new OA\Schema(type: 'integer', default: 10, maximum: 100, minimum: 1)),
            new OA\QueryParameter(name: 'page', required: false, schema: new OA\Schema(type: 'integer', default: 1, minimum: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Daftar berhasil diambil',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Daftar Chart of Account berhasil diambil.'),
                    new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/ChartOfAccount')),
                    new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMeta'),
                ]),
            ),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 422, description: 'Parameter query tidak valid', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function index(): void
    {
    }

    #[OA\Post(
        path: '/api/chart-of-accounts',
        summary: 'Buat COA baru',
        security: [['bearerAuth' => []]],
        tags: ['Chart of Account'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['code', 'name', 'coa_category_id'],
                properties: [
                    new OA\Property(property: 'code', type: 'string', maxLength: 20, example: '404'),
                    new OA\Property(property: 'name', type: 'string', maxLength: 150, example: 'Bonus Tahunan'),
                    new OA\Property(property: 'coa_category_id', type: 'integer', example: 1),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Berhasil dibuat', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Chart of Account berhasil dibuat.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/ChartOfAccount'),
            ])),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 422, description: 'Validasi gagal, misalnya kode duplikat atau kategori tidak ada', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function store(): void
    {
    }

    #[OA\Get(
        path: '/api/chart-of-accounts/{chart_of_account}',
        summary: 'Detail satu COA',
        security: [['bearerAuth' => []]],
        tags: ['Chart of Account'],
        parameters: [
            new OA\PathParameter(name: 'chart_of_account', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detail berhasil diambil', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Detail Chart of Account berhasil diambil.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/ChartOfAccount'),
            ])),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Data tidak ditemukan', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function show(): void
    {
    }

    #[OA\Put(
        path: '/api/chart-of-accounts/{chart_of_account}',
        summary: 'Ubah COA',
        security: [['bearerAuth' => []]],
        tags: ['Chart of Account'],
        parameters: [
            new OA\PathParameter(name: 'chart_of_account', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['code', 'name', 'coa_category_id'],
                properties: [
                    new OA\Property(property: 'code', type: 'string', maxLength: 20, example: '401'),
                    new OA\Property(property: 'name', type: 'string', maxLength: 150, example: 'Gaji Karyawan'),
                    new OA\Property(property: 'coa_category_id', type: 'integer', example: 1),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Berhasil diubah', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Chart of Account berhasil diperbarui.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/ChartOfAccount'),
            ])),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Data tidak ditemukan', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 422, description: 'Validasi gagal', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function update(): void
    {
    }

    #[OA\Delete(
        path: '/api/chart-of-accounts/{chart_of_account}',
        summary: 'Hapus COA',
        description: 'Soft delete. Ditolak dengan 409 bila COA masih memiliki transaksi.',
        security: [['bearerAuth' => []]],
        tags: ['Chart of Account'],
        parameters: [
            new OA\PathParameter(name: 'chart_of_account', required: true, schema: new OA\Schema(type: 'integer'), example: 9),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Berhasil dihapus', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Data tidak ditemukan', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 409, description: 'Masih memiliki transaksi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function destroy(): void
    {
    }
}
