<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashierController extends Controller
{
    // Menampilkan halaman kasir
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->get();

        return view('cashier.index', compact('products'));
    }

    // Menyimpan transaksi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'paid_amount' => ['required', 'numeric', 'min:0'],
        ]);

        $transaction = DB::transaction(function () use ($validated) {
            $total = 0;
            $cart = [];

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = $item['quantity'];

                if ($product->stock < $quantity) {
                    throw new \RuntimeException(
                        'Stok ' . $product->name . ' tidak mencukupi.'
                    );
                }

                $subtotal = $product->selling_price * $quantity;
                $total += $subtotal;

                $cart[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
            }

            if ($validated['paid_amount'] < $total) {
                throw new \RuntimeException('Uang pembayaran kurang.');
            }

            $transaction = Transaction::create([
                'invoice_number' => 'TRX-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'total_amount' => $total,
                'paid_amount' => $validated['paid_amount'],
                'change_amount' => $validated['paid_amount'] - $total,
                'payment_method' => 'cash',
                'user_id' => auth()->id(),
                'transaction_date' => now(),
            ]);

            foreach ($cart as $item) {
                $product = $item['product'];

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'price' => $product->selling_price,
                    'subtotal' => $item['subtotal'],
                ]);

                $stockBefore = $product->stock;
                $product->decrement('stock', $item['quantity']);

                $product->stockMovements()->create([
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore - $item['quantity'],
                    'description' => 'Penjualan ' . $transaction->invoice_number,
                    'user_id' => auth()->id(),
                ]);
            }

            return $transaction;
        });

        return redirect()->route('cashier.receipt', $transaction->id);
    }

    // Menampilkan struk transaksi
    public function receipt($id)
    {
        $transaction = Transaction::with('items')->findOrFail($id);

        return view('transactions.receipt', compact('transaction'));
    }
}
