@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="container">
    <h2>Edit Kategori</h2>
    <p>Ubah informasi kategori barang.</p>

    <div style="background:white; padding:25px; border-radius:12px; max-width:650px;">
        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:18px;">
                <label>Nama Kategori</label>
                <input type="text" name="name"
                    value="{{ old('name', $category->name) }}"
                    required
                    style="width:100%; padding:12px; margin-top:8px; border:1px solid #ddd; border-radius:8px;">

                @error('name')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <div style="margin-bottom:20px;">
                <label>Deskripsi</label>
                <textarea name="description" rows="4"
                    style="width:100%; padding:12px; margin-top:8px; border:1px solid #ddd; border-radius:8px;">{{ old('description', $category->description) }}</textarea>

                @error('description')
                    <small style="color:red;">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit"
                style="background:#789477; color:white; padding:12px 20px; border:0; border-radius:8px; cursor:pointer;">
                Simpan Perubahan
            </button>

            <a href="{{ route('categories.index') }}"
                style="margin-left:10px; color:#666; text-decoration:none;">
                Kembali
            </a>
        </form>
    </div>
</div>
@endsection
