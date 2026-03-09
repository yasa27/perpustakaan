@extends('admin.layout')

@section('title', 'Tambah Petugas')

@section('content')
<div class="card">
    <h3>➕ Tambah Petugas Baru</h3>
    <p style="color:#475569; margin-bottom:12px;">Buat akun petugas yang akan membantu operasional perpustakaan. Petugas tidak dapat membuat akun user.</p>
    <form method="POST" action="{{ route('admin.petugas.store') }}" style="max-width:560px;">
        @csrf
        <div class="form-group">
            <label for="name">Nama</label>
            <input type="text" name="name" id="name" value="{            php artisan migrate{ old('name') }}" required>
            @error('name')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
            @error('email')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
            @error('password')<span class="error-text">{{ $message }}</span>@enderror
        </div>
        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required>
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('admin.petugas.index') }}" class="btn btn-secondary">Batal</a>
            <button class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection
