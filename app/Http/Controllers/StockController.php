<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    // Daftar stok barang + form penyesuaian
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->when($request->filter === 'low', function ($query) {
                $query->whereColumn('stock', '<=', 'min_stock');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('stock.index', compact('products'));
    }

    // Tambah / kurangi stok dan catat pergerakannya
    public function adjust(Request $request, Product $product)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:in,out'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $product) {
            $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();

            $before = $locked->stock;
            $after = $validated['type'] === 'in'
                ? $before + $validated['quantity']
                : $before - $validated['quantity'];

            if ($after < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok {$locked->name} hanya {$before} {$locked->unit}, tidak bisa dikurangi {$validated['quantity']}.",
                ]);
            }

            $locked->update(['stock' => $after]);

            $locked->stockMovements()->create([
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'stock_before' => $before,
                'stock_after' => $after,
                'description' => ($validated['description'] ?? null) ?: ($validated['type'] === 'in' ? 'Stok masuk' : 'Stok keluar'),
                'user_id' => auth()->id(),
            ]);
        });

        return redirect()->back()->with('success', 'Stok ' . $product->name . ' berhasil diperbarui.');
    }

    // Riwayat pergerakan stok
    public function history(Request $request)
    {
        $movements = StockMovement::with(['product', 'user'])
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->search, function ($query, $search) {
                $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('stock.history', compact('movements'));
    }
}
