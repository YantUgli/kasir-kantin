@extends('layouts.app')

@section('title', 'Tambah Barang - Kasir Kantin')
@section('heading', 'Tambah Barang')

@section('content')

<div class="product-form-container">

    <div class="form-header">
        <div>
            <h2>Tambah Barang Baru</h2>
            <p>Lengkapi informasi barang dan unggah fotonya.</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn-back">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="product-form-grid">

            <div class="form-group image-upload-group">
                <label>Foto Barang</label>

                <div class="image-preview">
                    <img id="preview-image"
                         src=""
                         alt="Preview foto barang"
                         style="display:none;">

                    <div id="image-placeholder">
                        <span>📷</span>
                        <p>Belum ada foto</p>
                    </div>
                </div>

                <input type="file"
                       name="image"
                       id="image"
                       accept="image/jpeg,image/png,image/webp">

                <small>JPG, PNG, WEBP. Maksimal 2 MB.</small>
            </div>

            <div class="form-fields">

                <div class="form-group">
                    <label>Kode Barang</label>
                    <input type="text" name="code"
                           value="{{ old('code') }}"
                           placeholder="Contoh: BRG001" required>
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama barang" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Harga Modal</label>
                    <input type="number" name="cost_price"
                           value="{{ old('cost_price') }}"
                           min="0" placeholder="0" required>
                </div>

                <div class="form-group">
                    <label>Harga Jual</label>
                    <input type="number" name="selling_price"
                           value="{{ old('selling_price') }}"
                           min="0" placeholder="0" required>
                </div>

                <div class="form-group">
                    <label>Jumlah Stok</label>
                    <input type="number" name="stock"
                           value="{{ old('stock', 0) }}"
                           min="0" required>
                </div>

                <div class="form-group">
                    <label>Satuan</label>
                    <input type="text" name="unit"
                           value="{{ old('unit', 'pcs') }}"
                           placeholder="pcs, botol, bungkus" required>
                </div>

                <div class="form-group">
                    <label>Stok Minimum</label>
                    <input type="number" name="min_stock"
                           value="{{ old('min_stock', 5) }}"
                           min="0" required>
                </div>

            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('products.index') }}" class="btn-cancel">
                Batal
            </a>

            <button type="submit" class="btn-save">
                Simpan Barang
            </button>
        </div>

    </form>
</div>

<style>
.product-form-container {
    background: white;
    padding: 28px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,.04);
}

.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.form-header h2 {
    color: #344e41;
    margin: 0 0 7px;
}

.form-header p {
    color: #89958d;
    margin: 0;
}

.product-form-grid {
    display: grid;
    grid-template-columns: 260px 1fr;
    gap: 30px;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #344e41;
    font-weight: 600;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 12px;
    border: 1px solid #dce5df;
    border-radius: 9px;
    box-sizing: border-box;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus {
    outline: none;
    border-color: #729b80;
}

.image-preview {
    width: 100%;
    height: 220px;
    border: 2px dashed #cbd9cf;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #f7faf7;
    margin-bottom: 12px;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

#image-placeholder {
    text-align: center;
    color: #89958d;
}

#image-placeholder span {
    font-size: 40px;
}

#image-placeholder p {
    margin: 5px 0;
}

.image-upload-group small {
    display: block;
    color: #89958d;
    margin-top: 8px;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 25px;
    border-top: 1px solid #edf1ee;
    padding-top: 20px;
}

.btn-save, .btn-cancel, .btn-back {
    padding: 11px 20px;
    border-radius: 9px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    border: none;
    font-family: inherit;
}

.btn-save {
    background: #527c61;
    color: white;
}

.btn-cancel, .btn-back {
    background: #edf3ee;
    color: #527c61;
}

.alert-error {
    padding: 15px;
    background: #fff0f0;
    color: #b42318;
    border-radius: 10px;
    margin-bottom: 20px;
}

@media(max-width: 700px) {
    .product-form-grid {
        grid-template-columns: 1fr;
    }

    .form-header {
        align-items: flex-start;
        gap: 12px;
    }
}
</style>

<script>
document.getElementById('image').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview-image');
    const placeholder = document.getElementById('image-placeholder');

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
        placeholder.style.display = 'none';
    } else {
        preview.style.display = 'none';
        placeholder.style.display = 'block';
    }
});
</script>

@endsection
