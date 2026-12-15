@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="page-header">
    <div>
        <h1>Profil Saya</h1>
        <p>Kelola informasi akun kasir kamu.</p>
    </div>
</div>

<div class="form-container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Pengguna</label>
            <input
                type="text"
                name="name"
                value="{{ old('name', auth()->user()->name) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                value="{{ auth()->user()->email }}"
                disabled
            >
            <small>Email tidak dapat diubah dari halaman ini.</small>
        </div>

        <hr>

        <h3>Ganti Password</h3>
        <p>Kosongkan jika tidak ingin mengganti password.</p>

        <div class="form-group">
            <label>Password Baru</label>
            <input
                type="password"
                name="password"
                placeholder="Minimal 8 karakter"
            >
        </div>

        <div class="form-group">
            <label>Konfirmasi Password Baru</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password baru"
            >
        </div>

        <button type="submit" class="btn-primary">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
