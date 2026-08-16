<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transaction\IndexTransactionRequest;
use App\Http\Requests\Transaction\TransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

// Dokumentasi OpenAPI: App\OpenApi\Paths\TransactionPaths
class TransactionController extends Controller
{
    public function index(IndexTransactionRequest $request): AnonymousResourceCollection
    {
        $transactions = Transaction::query()
            ->with('coa.category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('description', 'ilike', '%' . $request->string('search') . '%');
            })
            ->when($request->filled('coa_id'), function ($query) use ($request) {
                $query->where('coa_id', $request->integer('coa_id'));
            })
            ->when($request->filled('coa_category_id'), function ($query) use ($request) {
                $query->whereHas('coa', function ($q) use ($request) {
                    $q->where('coa_category_id', $request->integer('coa_category_id'));
                });
            })
            ->when($request->filled('type'), function ($query) use ($request) {
                $query->whereHas('coa.category', function ($q) use ($request) {
                    $q->where('type', $request->string('type'));
                });
            })
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('transaction_date', '>=', $request->date('date_from'));
            })
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('transaction_date', '<=', $request->date('date_to'));
            })
            ->orderByDesc('transaction_date')
            // Tanpa pengurut kedua, baris bertanggal sama bisa dobel atau terlewat antar halaman.
            ->orderByDesc('id')
            ->paginate($request->perPage())
            ->withQueryString();

        return TransactionResource::collection($transactions)
            ->additional(['message' => 'Daftar transaksi berhasil diambil.']);
    }

    public function store(TransactionRequest $request): JsonResponse
    {
        $transaction = Transaction::create($request->validated());

        return TransactionResource::make($transaction->load('coa.category'))
            ->additional(['message' => 'Transaksi berhasil dicatat.'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Transaction $transaction): TransactionResource
    {
        return TransactionResource::make($transaction->load('coa.category'))
            ->additional(['message' => 'Detail transaksi berhasil diambil.']);
    }

    public function update(TransactionRequest $request, Transaction $transaction): TransactionResource
    {
        $transaction->update($request->validated());

        return TransactionResource::make($transaction->load('coa.category'))
            ->additional(['message' => 'Transaksi berhasil diperbarui.']);
    }

    public function destroy(Transaction $transaction): JsonResponse
    {
        // Tanpa guard: tidak ada tabel lain yang bergantung pada transaksi.
        $transaction->delete();

        return response()->json(['message' => 'Transaksi berhasil dihapus.']);
    }
}
