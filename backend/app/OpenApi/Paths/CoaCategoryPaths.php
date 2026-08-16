<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

/**
 * Dokumentasi OpenAPI untuk master Kategori COA.
 * Implementasinya di App\Http\Controllers\Api\CoaCategoryController.
 */
final class CoaCategoryPaths
{
    #[OA\Get(
        path: '/api/coa-categories',
        summary: 'Daftar kategori COA',
        description: 'Berpaginasi. Pencarian memakai ILIKE sehingga tidak membedakan huruf besar/kecil.',
        security: [['bearerAuth' => []]],
        tags: ['COA Category'],
        parameters: [
            new OA\QueryParameter(name: 'search', description: 'Cari pada nama kategori', required: false, schema: new OA\Schema(type: 'string'), example: 'expense'),
            new OA\QueryParameter(name: 'type', description: 'Saring berdasarkan tipe', required: false, schema: new OA\Schema(type: 'string', enum: ['income', 'expense'])),
            new OA\QueryParameter(name: 'per_page', description: 'Baris per halaman, 1 sampai 100', required: false, schema: new OA\Schema(type: 'integer', default: 10, maximum: 100, minimum: 1)),
            new OA\QueryParameter(name: 'page', required: false, schema: new OA\Schema(type: 'integer', default: 1, minimum: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Daftar berhasil diambil',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Daftar kategori COA berhasil diambil.'),
                    new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/CoaCategory')),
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
        path: '/api/coa-categories',
        summary: 'Buat kategori COA baru',
        security: [['bearerAuth' => []]],
        tags: ['COA Category'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'type'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 100, example: 'Bonus'),
                    new OA\Property(property: 'type', type: 'string', enum: ['income', 'expense'], example: 'income'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Berhasil dibuat', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Kategori COA berhasil dibuat.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/CoaCategory'),
            ])),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 422, description: 'Validasi gagal', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function store(): void
    {
    }

    #[OA\Get(
        path: '/api/coa-categories/{coa_category}',
        summary: 'Detail satu kategori COA',
        security: [['bearerAuth' => []]],
        tags: ['COA Category'],
        parameters: [
            new OA\PathParameter(name: 'coa_category', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detail berhasil diambil', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Detail kategori COA berhasil diambil.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/CoaCategory'),
            ])),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Data tidak ditemukan', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function show(): void
    {
    }

    #[OA\Put(
        path: '/api/coa-categories/{coa_category}',
        summary: 'Ubah kategori COA',
        security: [['bearerAuth' => []]],
        tags: ['COA Category'],
        parameters: [
            new OA\PathParameter(name: 'coa_category', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'type'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 100, example: 'Salary'),
                    new OA\Property(property: 'type', type: 'string', enum: ['income', 'expense'], example: 'income'),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Berhasil diubah', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Kategori COA berhasil diperbarui.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/CoaCategory'),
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
        path: '/api/coa-categories/{coa_category}',
        summary: 'Hapus kategori COA',
        description: 'Soft delete. Ditolak dengan 409 bila kategori masih dipakai oleh Chart of Account.',
        security: [['bearerAuth' => []]],
        tags: ['COA Category'],
        parameters: [
            new OA\PathParameter(name: 'coa_category', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Berhasil dihapus', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Data tidak ditemukan', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 409, description: 'Masih dipakai oleh Chart of Account', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function destroy(): void
    {
    }
}
