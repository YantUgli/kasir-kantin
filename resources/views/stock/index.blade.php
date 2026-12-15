@extends('layouts.app')

@section('title', 'Stok Barang - Kasir Kantin')
@section('heading', 'Stok Barang')

@section('content')

<div class="stock-page">

    <div class="stock-header">
        <div>
            <h2>Stok Barang</h2>
            <p>Tambah atau kurangi stok, setiap perubahan tercatat di riwayat.</p>
        </div>

        <a href="{{ route('stock.history') }}" class="btn-history">🕘 Riwayat Stok</a>
    </div>

    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('stock.index') }}" method="GET" class="stock-search">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari nama atau kode barang...">

        <select name="filter">
            <option value="">Semua stok</option>
            <option value="low" @selected(request('filter') === 'low')>Stok menipis</option>
        </select>

        <button type="submit">Cari</button>

        @if(request('search') || request('filter'))
            <a href="{{ route('stock.index') }}">Reset</a>
        @endif
    </form>

    <div class="table-wrapper">
        <table class="stock-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Min.</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->code }}</td>
                        <td class="stock-name">{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>
                            <span class="{{ $product->stock <= $product->min_stock ? 'stock-low' : 'stock-normal' }}">
                                {{ $product->stock }} {{ $product->unit }}
                            </span>
                        </td>
                        <td>{{ $product->min_stock }}</td>
                        <td>
                            <button type="button" class="btn-adjust"
                                    data-action="{{ route('stock.adjust', $product) }}"
                                    data-name="{{ $product->name }}"
                                    data-stock="{{ $product->stock }} {{ $product->unit }}">
                                Atur Stok
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty-data">
                            <strong>Tidak ada barang ditemukan</strong>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">{{ $products->links() }}</div>
</div>

<dialog id="adjustDialog" class="adjust-dialog">
    <form method="POST" id="adjustForm">
        @csrf
        <h3 id="adjustTitle"></h3>
        <p id="adjustCurrent" class="adjust-current"></p>

        <label>Jenis
            <select name="type" required>
                <option value="in">Stok masuk (tambah)</option>
                <option value="out">Stok keluar (kurangi)</option>
            </select>
        </label>

        <label>Jumlah
            <input type="number" name="quantity" min="1" required>
        </label>

        <label>Keterangan
            <input type="text" name="description" maxlength="255"
                   placeholder="Contoh: Belanja grosir, barang rusak">
        </label>

        <div class="adjust-actions">
            <button type="button" id="adjustCancel" class="btn-cancel">Batal</button>
            <button type="submit" class="btn-save">Simpan</button>
        </div>
    </form>
</dialog>

<script>
const dialog = document.getElementById('adjustDialog');
const form = document.getElementById('adjustForm');

document.querySelectorAll('.btn-adjust').forEach(btn => {
    btn.addEventListener('click', () => {
        form.action = btn.dataset.action;
        form.reset();
        document.getElementById('adjustTitle').textContent = btn.dataset.name;
        document.getElementById('adjustCurrent').textContent = 'Stok saat ini: ' + btn.dataset.stock;
        dialog.showModal();
    });
});

document.getElementById('adjustCancel').addEventListener('click', () => dialog.close());
</script>

<style>
.stock-page { background: white; padding: 25px; border-radius: 16px; }
.stock-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; gap: 15px; }
.stock-header h2 { color: #344e41; margin: 0 0 7px; }
.stock-header p { color: #89958d; margin: 0; }
.btn-history { background: #527c61; color: white; text-decoration: none; padding: 12px 18px; border-radius: 9px; font-weight: 600; }
.alert-error { background: #fdecea; color: #b3261e; padding: 12px 15px; border-radius: 9px; margin-bottom: 18px; }
.stock-search { display: flex; gap: 10px; margin-bottom: 22px; }
.stock-search input { flex: 1; padding: 12px; border: 1px solid #dce5df; border-radius: 9px; }
.stock-search select { padding: 0 12px; border: 1px solid #dce5df; border-radius: 9px; }
.stock-search button { background: #527c61; color: white; border: none; padding: 0 20px; border-radius: 9px; cursor: pointer; }
.stock-search a { color: #527c61; align-self: center; }
.table-wrapper { overflow-x: auto; }
.stock-table { width: 100%; border-collapse: collapse; min-width: 650px; }
.stock-table th { text-align: left; padding: 13px; background: #f1f6f3; color: #344e41; }
.stock-table td { padding: 13px; border-bottom: 1px solid #edf1ee; }
.stock-name { font-weight: 600; color: #344e41; }
.stock-low { color: #b3261e; font-weight: 700; }
.stock-normal { color: #2e7d32; font-weight: 700; }
.empty-data { text-align: center; padding: 35px !important; color: #89958d; }
.btn-adjust { background: #527c61; color: white; border: none; padding: 8px 14px; border-radius: 8px; cursor: pointer; font-weight: 600; }
.adjust-dialog { border: none; border-radius: 16px; padding: 26px; width: 380px; max-width: 92vw; }
.adjust-dialog::backdrop { background: rgba(0,0,0,.4); }
.adjust-dialog h3 { margin: 0 0 4px; color: #344e41; }
.adjust-current { color: #89958d; margin: 0 0 16px; }
.adjust-dialog label { display: block; font-weight: 600; color: #344e41; margin-bottom: 14px; }
.adjust-dialog input, .adjust-dialog select { display: block; width: 100%; margin-top: 6px; padding: 11px; border: 1px solid #dce5df; border-radius: 9px; box-sizing: border-box; font: inherit; }
.adjust-actions { display: flex; justify-content: flex-end; gap: 10px; }
.btn-cancel { background: #edf1ee; color: #344e41; border: none; padding: 10px 18px; border-radius: 9px; cursor: pointer; }
.btn-save { background: #527c61; color: white; border: none; padding: 10px 18px; border-radius: 9px; cursor: pointer; font-weight: 600; }
</style>

@endsection
