@extends('admin.layout')

@section('title', 'Kelola Petugas')

@section('content')
<div class="card" style="background: #f0fdf4;">
    <h3 style="color: #065f46;">🧑‍💼 Kelola Petugas</h3>
    <p style="color: #065f46; margin-bottom: 16px;">Kelola akun petugas perpustakaan — petugas dapat membantu operasional, namun tidak dapat menambahkan akun user.</p>

    <div style="display:flex; gap:12px; align-items:center; margin-bottom:16px;">
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.petugas.create') }}" class="btn btn-primary">➕ Tambah Petugas</a>
        @endif
        <form method="GET" action="" style="margin:0; margin-left:auto; display:flex; gap:8px;">
            <input type="text" name="search" value="{{ $search ?? request('search') }}" placeholder="Cari nama atau email" style="padding:8px;border:1px solid #cbd5e1;border-radius:6px;" />
            <button class="btn btn-secondary" type="submit">Cari</button>
        </form>
    </div>

    <div style="overflow:auto;">
    <table class="table">
        <thead>
            <tr>
                <th style="width:60px;">#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Terdaftar</th>
                <th style="width:160px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($petugas as $p)
                <tr>
                    <td>{{ $loop->iteration + ($petugas->currentPage()-1)*$petugas->perPage() }}</td>
                    <td>{{ $p->name }}</td>
                    <td><code style="background:#f8fafc;padding:4px 6px;border-radius:4px;">{{ $p->email }}</code></td>
                    <td>{{ $p->created_at->format('d M Y') }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.petugas.destroy', $p->id) }}" onsubmit="return confirm('Hapus petugas ini?');" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada petugas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <div style="margin-top:12px;">
        {{ $petugas->withQueryString()->links() }}
    </div>
</div>
@endsection
