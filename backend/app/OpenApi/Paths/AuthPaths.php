<?php

namespace App\OpenApi\Paths;

use OpenApi\Attributes as OA;

/**
 * Dokumentasi OpenAPI untuk endpoint autentikasi.
 * Method-nya sengaja kosong — pemetaan ke endpoint lewat nilai `path:`.
 * Implementasinya di App\Http\Controllers\Api\AuthController.
 */
final class AuthPaths
{
    #[OA\Post(
        path: '/api/login',
        summary: 'Login dan terbitkan token akses',
        description: 'Dibatasi 6 percobaan per menit per IP. Pesan error sengaja tidak membedakan email tidak ditemukan dari password salah, untuk mencegah enumerasi akun.',
        tags: ['Auth'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'admin@ledgerly.test'),
                    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'password'),
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login berhasil',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Login berhasil.'),
                    new OA\Property(property: 'data', properties: [
                        new OA\Property(property: 'token', type: 'string', example: '1|StsAyNhKPBTtxUBVwNJyTWfPVhWIVtySLeOueNOo'),
                        new OA\Property(property: 'user', properties: [
                            new OA\Property(property: 'id', type: 'integer', example: 1),
                            new OA\Property(property: 'name', type: 'string', example: 'Admin Ledgerly'),
                            new OA\Property(property: 'email', type: 'string', example: 'admin@ledgerly.test'),
                        ], type: 'object'),
                    ], type: 'object'),
                ]),
            ),
            new OA\Response(response: 422, description: 'Email atau password salah', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
            new OA\Response(response: 429, description: 'Terlalu banyak percobaan login', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function login(): void
    {
    }

    #[OA\Get(
        path: '/api/me',
        summary: 'Profil pengguna yang sedang login',
        security: [['bearerAuth' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Profil berhasil diambil',
                content: new OA\JsonContent(properties: [
                    new OA\Property(property: 'message', type: 'string', example: 'Profil pengguna berhasil diambil.'),
                    new OA\Property(property: 'data', properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'name', type: 'string', example: 'Admin Ledgerly'),
                        new OA\Property(property: 'email', type: 'string', example: 'admin@ledgerly.test'),
                    ], type: 'object'),
                ]),
            ),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function me(): void
    {
    }

    #[OA\Post(
        path: '/api/logout',
        summary: 'Logout dan cabut token yang sedang dipakai',
        description: 'Hanya token pada perangkat ini yang dihapus; sesi di perangkat lain tetap hidup.',
        security: [['bearerAuth' => []]],
        tags: ['Auth'],
        responses: [
            new OA\Response(response: 200, description: 'Berhasil logout', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 401, description: 'Belum terautentikasi', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
        ],
    )]
    public function logout(): void
    {
    }
}
