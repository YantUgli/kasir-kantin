<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    // Menampilkan riwayat transaksi
    public function index(Request $request)
    {
        $transactions = Transaction::with('items')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('items', function ($itemQuery) use ($search) {
                            $itemQuery->where('product_name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->date, function ($query, $date) {
                $query->whereDate('transaction_date', $date);
            })
            ->latest('transaction_date')
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    // Melihat detail transaksi
    public function show($id)
    {
        $transaction = Transaction::with('items')->findOrFail($id);

        return view('transactions.show', compact('transaction'));
    }

    // Menghapus transaksi dan mengembalikan stok
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $transaction = Transaction::with('items')
                ->lockForUpdate()
                ->findOrFail($id);

            foreach ($transaction->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)
                        ->increment('stock', $item->quantity);
                }
            }

            StockMovement::where(
                'description',
                'Penjualan ' . $transaction->invoice_number
            )->delete();

            $transaction->items()->delete();
            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');
    }
}
