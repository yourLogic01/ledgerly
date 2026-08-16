<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

/**
 * Dokumentasi OpenAPI untuk transaksi.
 * Implementasinya di App\Http\Controllers\Api\TransactionController.
 */
final class TransactionPaths
{
    #[OA\Get(
        path: '/api/transactions',
        summary: 'Daftar transaksi',
        description: 'Berpaginasi, diurutkan tanggal menurun. Kombinasi coa_category_id + date_from + date_to dipakai frontend untuk drill-down dari sel laporan Profit/Loss.',
        security: [['bearerAuth' => []]],
        tags: ['Transaction'],
        parameters: [
            new OA\QueryParameter(name: 'search', description: 'Cari pada deskripsi transaksi', required: false, schema: new OA\Schema(type: 'string'), example: 'bensin'),
            new OA\QueryParameter(name: 'coa_id', description: 'Saring berdasarkan satu COA', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
            new OA\QueryParameter(name: 'coa_category_id', description: 'Saring berdasarkan kategori COA', required: false, schema: new OA\Schema(type: 'integer', minimum: 1)),
            new OA\QueryParameter(name: 'type', description: 'Saring lewat tipe kategori', required: false, schema: new OA\Schema(type: 'string', enum: ['income', 'expense'])),
            new OA\QueryParameter(name: 'date_from', description: 'Tanggal awal inklusif, format YYYY-MM-DD', required: false, schema: new OA\Schema(type: 'string', format: 'date'), example: '2022-02-01'),
            new OA\QueryParameter(name: 'date_to', description: 'Tanggal akhir inklusif, format YYYY-MM-DD', required: false, schema: new OA\Schema(type: 'string', format: 'date'), example: '2022-02-28'),
            new OA\QueryParameter(name: 'per_page', description: 'Baris per halaman, 1 sampai 100', required: false, schema: new OA\Schema(type: 'integer', default: 10, maximum: 100, minimum: 1)),
            new OA\QueryParameter(name: 'page', required: false, schema: new OA\Schema(type: 'integer', default: 1, minimum: 1)),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Daftar berhasil diambil',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Daftar transaksi berhasil diambil.'),
                    new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Transaction')),
                    new OA\Property(property: 'meta', ref: '#/components/schemas/PaginationMeta'),
                ]),
            ),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 422, description: 'Parameter query tidak valid, misalnya format tanggal salah', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function index(): void
    {
    }

    #[OA\Post(
        path: '/api/transactions',
        summary: 'Catat transaksi baru',
        description: 'Tepat satu dari debit atau credit harus lebih besar dari nol. Aturan ini juga ditegakkan CHECK constraint di database.',
        security: [['bearerAuth' => []]],
        tags: ['Transaction'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['transaction_date', 'coa_id', 'debit', 'credit'],
                properties: [
                    new OA\Property(property: 'transaction_date', type: 'string', format: 'date', example: '2022-04-05'),
                    new OA\Property(property: 'coa_id', type: 'integer', example: 5),
                    new OA\Property(property: 'description', type: 'string', maxLength: 255, example: 'Bensin April', nullable: true),
                    new OA\Property(property: 'debit', type: 'number', format: 'float', maximum: 9999999999999999.99, minimum: 0, example: 300000),
                    new OA\Property(property: 'credit', type: 'number', format: 'float', maximum: 9999999999999999.99, minimum: 0, example: 0),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Berhasil dicatat', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Transaksi berhasil dicatat.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/Transaction'),
            ])),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 422, description: 'Validasi gagal, termasuk debit dan credit terisi bersamaan atau kosong dua-duanya', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function store(): void
    {
    }

    #[OA\Get(
        path: '/api/transactions/{transaction}',
        summary: 'Detail satu transaksi',
        security: [['bearerAuth' => []]],
        tags: ['Transaction'],
        parameters: [
            new OA\PathParameter(name: 'transaction', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Detail berhasil diambil', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Detail transaksi berhasil diambil.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/Transaction'),
            ])),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Data tidak ditemukan', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function show(): void
    {
    }

    #[OA\Put(
        path: '/api/transactions/{transaction}',
        summary: 'Ubah transaksi',
        security: [['bearerAuth' => []]],
        tags: ['Transaction'],
        parameters: [
            new OA\PathParameter(name: 'transaction', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['transaction_date', 'coa_id', 'debit', 'credit'],
                properties: [
                    new OA\Property(property: 'transaction_date', type: 'string', format: 'date', example: '2022-04-05'),
                    new OA\Property(property: 'coa_id', type: 'integer', example: 5),
                    new OA\Property(property: 'description', type: 'string', maxLength: 255, example: 'Bensin April (revisi)', nullable: true),
                    new OA\Property(property: 'debit', type: 'number', format: 'float', maximum: 9999999999999999.99, minimum: 0, example: 325000),
                    new OA\Property(property: 'credit', type: 'number', format: 'float', maximum: 9999999999999999.99, minimum: 0, example: 0),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Berhasil diubah', content: new OA\JsonContent(properties: [
                new OA\Property(property: 'message', type: 'string', example: 'Transaksi berhasil diperbarui.'),
                new OA\Property(property: 'data', ref: '#/components/schemas/Transaction'),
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
        path: '/api/transactions/{transaction}',
        summary: 'Hapus transaksi',
        description: 'Soft delete. Tidak ada data lain yang bergantung pada transaksi, jadi tidak ada pemeriksaan tambahan.',
        security: [['bearerAuth' => []]],
        tags: ['Transaction'],
        parameters: [
            new OA\PathParameter(name: 'transaction', required: true, schema: new OA\Schema(type: 'integer'), example: 1),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Berhasil dihapus', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Data tidak ditemukan', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function destroy(): void
    {
    }
}
