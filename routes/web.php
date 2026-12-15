<?php

use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;

use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', function () {
        $today = now()->toDateString();

        $totalSales = Transaction::whereDate('transaction_date', $today)
            ->sum('total_amount');

        $totalTransactions = Transaction::whereDate('transaction_date', $today)
            ->count();

        $productsSold = TransactionItem::whereHas('transaction', function ($query) use ($today) {
            $query->whereDate('transaction_date', $today);
        })->sum('quantity');

        $soldProducts = TransactionItem::select('product_id', 'product_name')
            ->selectRaw('SUM(quantity) as total_quantity')
            ->whereHas('transaction', function ($query) use ($today) {
                $query->whereDate('transaction_date', $today);
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_quantity')
            ->get();

        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->count();

        $recentTransactions = Transaction::with('items')
            ->latest('transaction_date')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalSales',
            'totalTransactions',
            'productsSold',
            'soldProducts',
            'lowStockProducts',
            'recentTransactions',
            'today'
        ));
    })->name('dashboard');

    // Profil
    Route::get('/profil', [AuthController::class, 'profile'])
        ->name('profile');

    Route::put('/profil', [AuthController::class, 'updateProfile'])
        ->name('profile.update');

    // Data Barang
    Route::resource('barang', ProductController::class)
        ->parameters(['barang' => 'product'])
        ->names('products');

    // Stok Barang
    Route::get('/stok', [StockController::class, 'index'])
        ->name('stock.index');

    Route::get('/stok/riwayat', [StockController::class, 'history'])
        ->name('stock.history');

    Route::post('/stok/{product}', [StockController::class, 'adjust'])
        ->name('stock.adjust');

    // Kasir
    Route::get('/kasir', [CashierController::class, 'index'])
        ->name('cashier.index');

    Route::post('/kasir', [CashierController::class, 'store'])
        ->name('cashier.store');

    // Cetak Struk
    Route::get('/kasir/struk/{id}', [CashierController::class, 'receipt'])
        ->name('cashier.receipt');

    // Riwayat Transaksi
    Route::resource('transaksi', TransactionController::class)
        ->only(['index', 'show', 'destroy'])
        ->names('transactions');

    // Kategori
    Route::resource('kategori', CategoryController::class)
        ->parameters(['kategori' => 'category'])
        ->names('categories');

    // Laporan Penjualan
    Route::get('/laporan-penjualan', [ReportController::class, 'sales'])
        ->name('reports.sales');

    // Laporan Stok
    Route::get('/laporan-stok', [ReportController::class, 'stock'])
        ->name('reports.stock');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
