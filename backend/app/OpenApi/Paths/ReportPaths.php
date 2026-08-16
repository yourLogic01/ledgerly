<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

/**
 * Dokumentasi OpenAPI untuk laporan Profit/Loss dan export-nya.
 * Implementasinya di App\Http\Controllers\Api\ReportController.
 */
final class ReportPaths
{
    #[OA\Get(
        path: '/api/reports/profit-loss',
        summary: 'Laporan Profit/Loss',
        description: 'Pivot laba rugi: baris kategori, kolom bulan. Kategori tanpa transaksi tetap tampil bernilai 0. Rentang maksimal 24 bulan.',
        security: [['bearerAuth' => []]],
        tags: ['Report'],
        parameters: [
            new OA\QueryParameter(name: 'start_month', description: 'Bulan awal, format YYYY-MM', required: true, schema: new OA\Schema(type: 'string'), example: '2022-01'),
            new OA\QueryParameter(name: 'end_month', description: 'Bulan akhir, format YYYY-MM', required: true, schema: new OA\Schema(type: 'string'), example: '2022-03'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Laporan berhasil dibuat',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Laporan Profit/Loss berhasil dibuat.'),
                    new OA\Property(property: 'data', ref: '#/components/schemas/ProfitLossReport'),
                ]),
            ),
            new OA\Response(response: 422, description: 'Format bulan salah, urutan terbalik, atau rentang lebih dari 24 bulan', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function profitLoss(): void
    {
    }

    #[OA\Get(
        path: '/api/reports/profit-loss/excel',
        summary: 'Unduh laporan Profit/Loss sebagai Excel',
        description: 'Mengembalikan file .xlsx. Nilai ditulis sebagai angka, bukan teks, sehingga rumus SUM di Excel tetap berfungsi.',
        security: [['bearerAuth' => []]],
        tags: ['Report'],
        parameters: [
            new OA\QueryParameter(name: 'start_month', required: true, schema: new OA\Schema(type: 'string'), example: '2022-01'),
            new OA\QueryParameter(name: 'end_month', required: true, schema: new OA\Schema(type: 'string'), example: '2022-03'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Berkas Excel',
                headers: [
                    new OA\Header(header: 'Content-Disposition', description: 'attachment; filename=profit-loss-2022-01-sd-2022-03.xlsx', schema: new OA\Schema(type: 'string')),
                ],
                content: new OA\MediaType(
                    mediaType: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    schema: new OA\Schema(type: 'string', format: 'binary'),
                ),
            ),
            new OA\Response(response: 422, description: 'Parameter periode tidak valid', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function profitLossExcel(): void
    {
    }

    #[OA\Get(
        path: '/api/reports/profit-loss/pdf',
        summary: 'Unduh laporan Profit/Loss sebagai PDF',
        description: 'Mengembalikan file PDF A4 landscape.',
        security: [['bearerAuth' => []]],
        tags: ['Report'],
        parameters: [
            new OA\QueryParameter(name: 'start_month', required: true, schema: new OA\Schema(type: 'string'), example: '2022-01'),
            new OA\QueryParameter(name: 'end_month', required: true, schema: new OA\Schema(type: 'string'), example: '2022-03'),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Berkas PDF',
                headers: [
                    new OA\Header(header: 'Content-Disposition', description: 'attachment; filename=profit-loss-2022-01-sd-2022-03.pdf', schema: new OA\Schema(type: 'string')),
                ],
                content: new OA\MediaType(
                    mediaType: 'application/pdf',
                    schema: new OA\Schema(type: 'string', format: 'binary'),
                ),
            ),
            new OA\Response(response: 422, description: 'Parameter periode tidak valid', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ],
    )]
    public function profitLossPdf(): void
    {
    }
}
