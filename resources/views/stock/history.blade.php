@extends('layouts.app')

@section('title', 'Riwayat Stok - Kasir Kantin')
@section('heading', 'Riwayat Stok')

@section('content')

<div class="stock-page">

    <div class="stock-header">
        <div>
            <h2>Riwayat Pergerakan Stok</h2>
            <p>Semua stok masuk, keluar, dan penjualan.</p>
        </div>

        <a href="{{ route('stock.index') }}" class="btn-history">← Kembali ke Stok</a>
    </div>

    <form action="{{ route('stock.history') }}" method="GET" class="stock-search">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama atau kode barang...">

        <select name="type">
            <option value="">Semua jenis</option>
            <option value="in" @selected(request('type') === 'in')>Masuk</option>
            <option value="out" @selected(request('type') === 'out')>Keluar</option>
        </select>

        <button type="submit">Cari</button>

        @if(request('search') || request('type'))
            <a href="{{ route('stock.history') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrapper">
        <table class="stock-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Barang</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Stok</th>
                    <th>Keterangan</th>
                    <th>Oleh</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movements as $m)
                    <tr>
                        <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td class="stock-name">{{ $m->product->name ?? '(barang dihapus)' }}</td>
                        <td>
                            <span class="{{ $m->type === 'in' ? 'stock-normal' : 'stock-low' }}">
                                {{ $m->type === 'in' ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td>{{ $m->type === 'in' ? '+' : '-' }}{{ $m->quantity }}</td>
                        <td>{{ $m->stock_before }} → {{ $m->stock_after }}</td>
                        <td>{{ $m->description ?? '-' }}</td>
                        <td>{{ $m->user->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-data">
                            <strong>Belum ada riwayat stok</strong>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $movements->links() }}</div>
</div>

<style>
.stock-page { background: white; padding: 25px; border-radius: 16px; }
.stock-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; gap: 15px; }
.stock-header h2 { color: #344e41; margin: 0 0 7px; }
.stock-header p { color: #89958d; margin: 0; }
.btn-history { background: #527c61; color: white; text-decoration: none; padding: 12px 18px; border-radius: 9px; font-weight: 600; }
.stock-search { display: flex; gap: 10px; margin-bottom: 22px; }
.stock-search input { flex: 1; padding: 12px; border: 1px solid #dce5df; border-radius: 9px; }
.stock-search select { padding: 0 12px; border: 1px solid #dce5df; border-radius: 9px; }
.stock-search button { background: #527c61; color: white; border: none; padding: 0 20px; border-radius: 9px; cursor: pointer; }
.stock-search a { color: #527c61; align-self: center; }
.table-wrapper { overflow-x: auto; }
.stock-table { width: 100%; border-collapse: collapse; min-width: 800px; }
.stock-table th { text-align: left; padding: 13px; background: #f1f6f3; color: #344e41; }
.stock-table td { padding: 13px; border-bottom: 1px solid #edf1ee; }
.stock-name { font-weight: 600; color: #344e41; }
.stock-low { color: #b3261e; font-weight: 700; }
.stock-normal { color: #2e7d32; font-weight: 700; }
.empty-data { text-align: center; padding: 35px !important; color: #89958d; }
</style>

@endsection
