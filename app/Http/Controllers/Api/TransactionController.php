<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Resources\TransactionResource;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // 1. GET: Ambil semua transaksi (dengan fitur filter bulan/tipe opsional)
    public function index(Request $request)
    {
        $query = Transaction::with('category') // Eager loading relasi kategori
            ->where('user_id', $request->user()->id);

        // Contoh fitur filter ringan dari URL: /api/transactions?type=expense
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->get();

        // Gunakan TransactionResource yang sudah kita buat sebelumnya
        return $this->successResponse(TransactionResource::collection($transactions), 'Data transaksi berhasil diambil');
    }

    // 2. POST: Simpan transaksi baru
    public function store(StoreTransactionRequest $request)
    {
        $validatedData = $request->validated();

        // PASTI AMAN: Paksa user_id sesuai dengan token yang login, bukan dari inputan user
        $validatedData['user_id'] = $request->user()->id;

        $transaction = Transaction::create($validatedData);

        // Load category agar Resource bisa memformat datanya
        $transaction->load('category');

        return $this->successResponse(new TransactionResource($transaction), 'Transaksi berhasil ditambahkan', 201);
    }

    // 3. GET: Lihat detail 1 transaksi
    public function show(Request $request, Transaction $transaction)
    {
        // Cek keamanan: Apakah transaksi ini milik user yang login?
        if ($transaction->user_id !== $request->user()->id) {
            return $this->errorResponse('Anda tidak memiliki akses ke data ini', 403);
        }

        $transaction->load('category');
        return $this->successResponse(new TransactionResource($transaction), 'Detail transaksi');
    }

    // 4. DELETE: Hapus transaksi
    public function destroy(Request $request, Transaction $transaction)
    {
        // Cek keamanan
        if ($transaction->user_id !== $request->user()->id) {
            return $this->errorResponse('Anda tidak memiliki akses ke data ini', 403);
        }

        $transaction->delete();

        return $this->successResponse(null, 'Transaksi berhasil dihapus');
    }
}
