<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChartOfAccount\IndexChartOfAccountRequest;
use App\Http\Requests\ChartOfAccount\StoreChartOfAccountRequest;
use App\Http\Requests\ChartOfAccount\UpdateChartOfAccountRequest;
use App\Http\Resources\ChartOfAccountResource;
use App\Models\ChartOfAccount;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

// Dokumentasi OpenAPI: App\OpenApi\Paths\ChartOfAccountPaths
class ChartOfAccountController extends Controller
{
    public function index(IndexChartOfAccountRequest $request): AnonymousResourceCollection
    {
        $accounts = ChartOfAccount::query()
            ->with('category')
            ->withCount('transactions')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = '%' . $request->string('search') . '%';

                // Pembungkus wajib: tanpa itu OR mengikat lebih longgar daripada AND,
                // sehingga filter kategori tidak berlaku untuk hasil yang cocok lewat kode.
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'ilike', $search)
                        ->orWhere('name', 'ilike', $search);
                });
            })
            ->when($request->filled('coa_category_id'), function ($query) use ($request) {
                $query->where('coa_category_id', $request->integer('coa_category_id'));
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->whereHas('category', function ($q) use ($request) {
                    $q->where('type', $request->string('type'));
                });
            })
            ->orderBy('code')
            ->paginate($request->perPage())
            ->withQueryString();

        return ChartOfAccountResource::collection($accounts)
            ->additional(['message' => 'Daftar Chart of Account berhasil diambil.']);
    }

    public function store(StoreChartOfAccountRequest $request): JsonResponse
    {
        $account = ChartOfAccount::create($request->validated());

        return ChartOfAccountResource::make($account->load('category')->loadCount('transactions'))
            ->additional(['message' => 'Chart of Account berhasil dibuat.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(ChartOfAccount $chartOfAccount): ChartOfAccountResource
    {
        return ChartOfAccountResource::make(
            $chartOfAccount->load('category')->loadCount('transactions')
        )->additional(['message' => 'Detail Chart of Account berhasil diambil.']);
    }

    public function update(UpdateChartOfAccountRequest $request, ChartOfAccount $chartOfAccount): ChartOfAccountResource
    {
        $chartOfAccount->update($request->validated());

        return ChartOfAccountResource::make($chartOfAccount->load('category')->loadCount('transactions'))
            ->additional(['message' => 'Chart of Account berhasil diperbarui.']);
    }

    public function destroy(ChartOfAccount $chartOfAccount): JsonResponse
    {
        if ($chartOfAccount->transactions()->exists()) {
            return response()->json([
                'message' => 'COA masih memiliki transaksi dan tidak bisa dihapus.',
            ], 409);
        }

        $chartOfAccount->delete();

        return response()->json(['message' => 'Chart of Account berhasil dihapus.']);
    }
}
