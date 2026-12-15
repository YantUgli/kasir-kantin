@extends('layouts.app')

@section('title', 'Dashboard - Kasir Kantin')
@section('heading', 'Dashboard')

@section('content')

<div class="welcome">
    <h2>Selamat Datang! 🌿</h2>
    <p>Berikut ringkasan aktivitas kantin hari ini.</p>
</div>

<div class="stats-container">

    <a href="{{ route('transactions.index', ['date' => $today]) }}"
       class="stat-card"
       style="text-decoration:none; color:inherit; display:block;">
        <div class="stat-icon green">💰</div>
        <p>Total Penjualan</p>
        <h2>Rp {{ number_format($totalSales, 0, ',', '.') }}</h2>
        <small>Klik untuk melihat transaksi hari ini</small>
    </a>

    <a href="{{ route('transactions.index', ['date' => $today]) }}"
       class="stat-card"
       style="text-decoration:none; color:inherit; display:block;">
        <div class="stat-icon blue">🧾</div>
        <p>Total Transaksi</p>
        <h2>{{ $totalTransactions }}</h2>
        <small>Klik untuk melihat riwayat transaksi</small>
    </a>

    <a href="#produk-terjual"
       class="stat-card"
       style="text-decoration:none; color:inherit; display:block;">
        <div class="stat-icon orange">🛍️</div>
        <p>Produk Terjual</p>
        <h2>{{ $productsSold }}</h2>
        <small>Klik untuk melihat barang terjual</small>
    </a>

    <a href="{{ route('products.index') }}"
       class="stat-card"
       style="text-decoration:none; color:inherit; display:block;">
        <div class="stat-icon red">⚠️</div>
        <p>Stok Menipis</p>
        <h2>{{ $lowStockProducts }}</h2>
        <small>Klik untuk membuka Data Barang</small>
    </a>

</div>

{{-- Produk yang Terjual --}}
<div class="dashboard-panel" id="produk-terjual" style="margin-top:25px;">

    <div class="panel-header">
        <div>
            <h3>Produk Terjual 🛍️</h3>
            <p>Daftar barang yang terjual hari ini. Klik nama barang untuk melihat detail.</p>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Barang</th>
                    <th>Jumlah Terjual</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($soldProducts as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($product->product_id)
                                <a href="{{ route('products.show', $product->product_id) }}"
                                   style="color:#547b59; font-weight:bold; text-decoration:none;">
                                    {{ $product->product_name }}
                                </a>
                            @else
                                {{ $product->product_name }}
                            @endif
                        </td>

                        <td>{{ $product->total_quantity }} barang</td>

                        <td>
                            @if($product->product_id)
                                <a href="{{ route('products.show', $product->product_id) }}"
                                   style="color:#547b59; text-decoration:none; font-weight:bold;">
                                    Lihat Barang
                                </a>
                            @else
                                <span>Barang sudah tidak tersedia</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; padding:25px;">
                            Belum ada produk terjual hari ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- Transaksi Terbaru --}}
<div class="dashboard-panel transaction-panel" style="margin-top:25px;">

    <div class="panel-header">
        <div>
            <h3>Transaksi Terbaru 🧾</h3>
            <p>Klik nomor invoice untuk melihat detail transaksi.</p>
        </div>

        <a href="{{ route('transactions.index') }}"
           style="color:#547b59; text-decoration:none; font-weight:bold;">
            Lihat Semua
        </a>
    </div>

    <div class="table-wrapper">
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Invoice</th>
                    <th>Tanggal</th>
                    <th>Jumlah Barang</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recentTransactions as $transaction)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <a href="{{ route('transactions.show', $transaction->id) }}"
                               style="color:#547b59; font-weight:bold; text-decoration:none;">
                                {{ $transaction->invoice_number }}
                            </a>
                        </td>

                        <td>
                            {{ $transaction->transaction_date->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $transaction->items->sum('quantity') }} barang
                        </td>

                        <td>
                            Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:25px;">
                            Belum ada transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection