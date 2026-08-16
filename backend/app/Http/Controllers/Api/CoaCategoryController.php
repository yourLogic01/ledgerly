<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CoaCategory\IndexCoaCategoryRequest;
use App\Http\Requests\CoaCategory\StoreCoaCategoryRequest;
use App\Http\Requests\CoaCategory\UpdateCoaCategoryRequest;
use App\Http\Resources\CoaCategoryResource;
use App\Models\CoaCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

// Dokumentasi OpenAPI: App\OpenApi\Paths\CoaCategoryPaths
class CoaCategoryController extends Controller
{
    public function index(IndexCoaCategoryRequest $request): AnonymousResourceCollection
    {
        $categories = CoaCategory::query()
            ->withCount('accounts')
            ->when($request->filled('search'), function ($query) use ($request) {
                // ILIKE, bukan LIKE: di PostgreSQL LIKE peka huruf besar-kecil.
                $query->where('name', 'ilike', '%' . $request->string('search') . '%');
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->where('type', $request->string('type'));
            })
            ->orderBy('name')
            ->paginate($request->perPage())
            ->withQueryString();

        return CoaCategoryResource::collection($categories)
            ->additional(['message' => 'Daftar kategori COA berhasil diambil.']);
    }

    public function store(StoreCoaCategoryRequest $request): JsonResponse
    {
        $category = CoaCategory::create($request->validated());

        return CoaCategoryResource::make($category->loadCount('accounts'))
            ->additional(['message' => 'Kategori COA berhasil dibuat.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(CoaCategory $coaCategory): CoaCategoryResource
    {
        return CoaCategoryResource::make($coaCategory->loadCount('accounts'))
            ->additional(['message' => 'Detail kategori COA berhasil diambil.']);
    }

    public function update(UpdateCoaCategoryRequest $request, CoaCategory $coaCategory): CoaCategoryResource
    {
        $coaCategory->update($request->validated());

        return CoaCategoryResource::make($coaCategory->loadCount('accounts'))
            ->additional(['message' => 'Kategori COA berhasil diperbarui.']);
    }

    public function destroy(CoaCategory $coaCategory): JsonResponse
    {
        // Tidak bisa diserahkan ke FK: soft delete menjalankan UPDATE, jadi
        // ON DELETE RESTRICT tidak ikut bereaksi.
        if ($coaCategory->accounts()->exists()) {
            return response()->json([
                'message' => 'Kategori masih dipakai oleh Chart of Account dan tidak bisa dihapus.',
            ], 409);
        }

        $coaCategory->delete();

        return response()->json(['message' => 'Kategori COA berhasil dihapus.']);
    }
}
