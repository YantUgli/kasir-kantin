@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="container-fluid">

    <h2 class="mb-4">Laporan Penjualan</h2>

    {{-- Filter Tanggal --}}
    <form action="{{ route('reports.sales') }}" method="GET" class="card p-3 mb-4">
        <div class="row align-items-end">
            <div class="col-md-4 mb-2">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date"
                    value="{{ $startDate }}" class="form-control">
            </div>

            <div class="col-md-4 mb-2">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date"
                    value="{{ $endDate }}" class="form-control">
            </div>

            <div class="col-md-4 mb-2">
                <button type="submit" class="btn btn-primary">Tampilkan</button>
                <a href="{{ route('reports.sales') }}" class="btn btn-secondary">Reset</a>
            </div>
        </div>
    </form>

    {{-- Ringkasan --}}
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card p-3">
                <small>Total Penjualan</small>
                <h4>Rp {{ number_format($totalSales, 0, ',', '.') }}</h4>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card p-3">
                <small>Total Transaksi</small>
                <h4>{{ $totalTransactions }}</h4>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card p-3">
                <small>Produk Terjual</small>
                <h4>{{ $productsSold }}</h4>
            </div>
        </div>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card p-3">
        <h5 class="mb-3">Rincian Transaksi</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Invoice</th>
                        <th>Tanggal</th>
                        <th>Jumlah Produk</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($transactions as $transaction)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $transaction->invoice_number }}</td>
                            <td>{{ $transaction->transaction_date }}</td>
                            <td>{{ $transaction->items->sum('quantity') }}</td>
                            <td>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <button onclick="window.print()" class="btn btn-success">
            Cetak Laporan
        </button>
    </div>

</div>
@endsection
