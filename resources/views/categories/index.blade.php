@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:25px;">
        <div>
            <h2>Data Kategori</h2>
            <p>Kelola kategori barang kantin.</p>
        </div>

        <a href="{{ route('categories.create') }}"
           style="background:#789477; color:white; padding:12px 18px; border-radius:8px; text-decoration:none;">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div style="background:#d1fae5; padding:12px; border-radius:8px; margin-bottom:15px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#fee2e2; padding:12px; border-radius:8px; margin-bottom:15px;">
            {{ session('error') }}
        </div>
    @endif

    <div style="background:white; padding:20px; border-radius:12px; overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#f1f5ef; text-align:left;">
                    <th style="padding:13px;">No</th>
                    <th style="padding:13px;">Nama Kategori</th>
                    <th style="padding:13px;">Deskripsi</th>
                    <th style="padding:13px;">Jumlah Barang</th>
                    <th style="padding:13px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                    <tr style="border-bottom:1px solid #eee;">
                        <td style="padding:13px;">
                            {{ $categories->firstItem() + $loop->index }}
                        </td>
                        <td style="padding:13px;">{{ $category->name }}</td>
                        <td style="padding:13px;">{{ $category->description ?? '-' }}</td>
                        <td style="padding:13px;">{{ $category->products_count }}</td>
                        <td style="padding:13px; white-space:nowrap;">
                            <a href="{{ route('categories.edit', $category->id) }}"
                               style="color:#527b55; text-decoration:none;">Edit</a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST" style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    style="border:0; background:none; color:#dc5555; cursor:pointer; margin-left:10px;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:25px; text-align:center;">
                            Belum ada kategori. Klik Tambah Kategori untuk membuat kategori pertama.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:20px;">
            {{ $categories->links() }}
        </div>
    </div>
</div>
@endsection
