@extends('layouts.app')

@section('title', 'Data Barang - Kasir Kantin')
@section('heading', 'Data Barang')

@section('content')

<div class="product-page">

    <div class="product-header">
        <div>
            <h2>Daftar Barang</h2>
            <p>Kelola barang dan foto produk kantin.</p>
        </div>

        <a href="{{ route('products.create') }}" class="btn-add">
            + Tambah Barang
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('products.index') }}" method="GET"
          class="search-form">
        <input type="text" name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama atau kode barang...">

        <button type="submit">Cari</button>

        @if(request('search'))
            <a href="{{ route('products.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrapper">
        <table class="product-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $index => $product)
                    <tr>
                        <td>{{ $products->firstItem() + $index }}</td>

                        <td>
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     class="product-image"
                                     alt="{{ $product->name }}">
                            @else
                                <div class="no-image">📦</div>
                            @endif
                        </td>

                        <td>{{ $product->code }}</td>
                        <td class="product-name">{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>

                        <td>
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </td>

                        <td>
                            @if ($product->stock <= $product->min_stock)
                                <span class="stock-low">
                                    {{ $product->stock }} {{ $product->unit }}
                                </span>
                            @else
                                <span class="stock-normal">
                                    {{ $product->stock }} {{ $product->unit }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-data">
                            <div>📦</div>
                            <strong>Belum ada data barang</strong>
                            <p>Silakan tambahkan barang terlebih dahulu.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $products->links() }}
    </div>

</div>

<style>
.product-page {
    background: white;
    padding: 25px;
    border-radius: 16px;
}

.product-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    gap: 15px;
}

.product-header h2 {
    color: #344e41;
    margin: 0 0 7px;
}

.product-header p {
    color: #89958d;
    margin: 0;
}

.btn-add {
    background: #527c61;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 9px;
    font-weight: 600;
}

.search-form {
    display: flex;
    gap: 10px;
    margin-bottom: 22px;
}

.search-form input {
    flex: 1;
    padding: 12px;
    border: 1px solid #dce5df;
    border-radius: 9px;
}

.search-form button {
    background: #527c61;
    color: white;
    border: none;
    padding: 0 20px;
    border-radius: 9px;
    cursor: pointer;
}

.search-form a {
    color: #527c61;
    align-self: center;
}

.table-wrapper {
    overflow-x: auto;
}

.product-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.product-table th {
    background: #f3f7f3;
    color: #52675a;
    padding: 14px 12px;
    text-align: left;
    font-size: 13px;
}

.product-table td {
    padding: 13px 12px;
    border-bottom: 1px solid #edf1ee;
    color: #526057;
    font-size: 13px;
}

.product-image, .no-image {
    width: 55px;
    height: 55px;
    border-radius: 9px;
    object-fit: cover;
}

.no-image {
    background: #f1f5f1;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 25px;
}

.product-name {
    font-weight: 600;
    color: #344e41 !important;
}

.stock-low {
    display: inline-block;
    white-space: nowrap;
    color: #d97706;
    background: #fff7e6;
    padding: 6px 9px;
    border-radius: 7px;
}

.stock-normal {
    display: inline-block;
    white-space: nowrap;
    color: #36734c;
    background: #edf7ef;
    padding: 6px 9px;
    border-radius: 7px;
}

.action-buttons {
    display: flex;
    gap: 7px;
}

.btn-edit, .btn-delete {
    padding: 7px 10px;
    border-radius: 7px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 12px;
}

.btn-edit {
    background: #edf3ee;
    color: #527c61;
}

.btn-delete {
    background: #fff0f0;
    color: #c0392b;
}

.empty-data {
    text-align: center;
    padding: 45px !important;
}

.empty-data div {
    font-size: 35px;
}

.empty-data p {
    color: #89958d;
}

.alert-success {
    background: #edf7ef;
    color: #36734c;
    padding: 13px;
    border-radius: 9px;
    margin-bottom: 18px;
}

.pagination {
    margin-top: 20px;
}

@media(max-width: 600px) {
    .product-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .search-form {
        flex-wrap: wrap;
    }
}
</style>

@endsection
