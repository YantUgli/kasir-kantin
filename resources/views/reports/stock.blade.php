@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')
<div class="container-fluid">

    <h2 class="mb-4">Laporan Stok Barang</h2>

    <div class="card p-3 mb-4">
        <h5>Ringkasan Stok</h5>
        <div class="row">
            <div class="col-md-4">
                <small>Total Jenis Barang</small>
                <h4>{{ $products->count() }}</h4>
            </div>

            <div class="col-md-4">
                <small>Total Stok Barang</small>
                <h4>{{ $products->sum('stock') }}</h4>
            </div>

            <div class="col-md-4">
                <small>Stok Menipis</small>
                <h4>
                    {{ $products->filter(fn ($product) => $product->stock <= $product->min_stock)->count() }}
                </h4>
            </div>
        </div>
    </div>

    <div class="card p-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>Daftar Stok Barang</h5>
            <button onclick="window.print()" class="btn btn-success">
                Cetak Laporan
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->code }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? '-' }}</td>
                            <td>{{ $product->stock }} {{ $product->unit }}</td>
                            <td>{{ $product->min_stock }}</td>
                            <td>
                                @if ($product->stock <= $product->min_stock)
                                    <span class="badge bg-danger">Stok Menipis</span>
                                @else
                                    <span class="badge bg-success">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
