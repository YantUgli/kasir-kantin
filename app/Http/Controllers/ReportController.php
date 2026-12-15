<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Laporan penjualan
    public function sales(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $transactions = Transaction::with('items')
            ->when($startDate, function ($query, $date) {
                $query->whereDate('transaction_date', '>=', $date);
            })
            ->when($endDate, function ($query, $date) {
                $query->whereDate('transaction_date', '<=', $date);
            })
            ->latest('transaction_date')
            ->get();

        $totalSales = $transactions->sum('total_amount');
        $totalTransactions = $transactions->count();
        $productsSold = $transactions->sum(
            fn ($transaction) => $transaction->items->sum('quantity')
        );

        return view('reports.sales', compact(
            'transactions',
            'totalSales',
            'totalTransactions',
            'productsSold',
            'startDate',
            'endDate'
        ));
    }

    // Laporan stok
    public function stock()
    {
        $products = Product::with('category')
            ->orderBy('name')
            ->get();

        return view('reports.stock', compact('products'));
    }
}