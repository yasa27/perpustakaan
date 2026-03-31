@extends('admin.layout')

@section('title', 'Permintaan Pending')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0;">🔔 Permintaan Pending ({{ $pendingRequests->total() }})</h2>
    <a href="{{ route('admin.pinjaman.index') }}" class="btn btn-secondary" style="padding: 10px 18px;">
        ← Semua Peminjaman
    </a>
</div>

@if(session('success'))
    <div style="background:#d1fae5; border:1px solid #6ee7b7; color:#065f46; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
        ✓ {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div style="background:#fee2e2; border:1px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:8px; margin-bottom:16px;">
        ✗ {{ session('error') }}
    </div>
@endif

@if($pendingRequests->count())
    <table class="table">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 18%;">User</th>
                <th style="width: 22%;">Buku</th>
                <th style="width: 13%;">Tgl Pinjam</th>
                <th style="width: 13%;">Target Kembali</th>
                <th style="width: 14%;">Jenis Permintaan</th>
                <th style="width: 16%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendingRequests as $pinjaman)
                <tr>
                    <td>{{ ($pendingRequests->currentPage() - 1) * $pendingRequests->perPage() + $loop->iteration }}</td>
                    <td>
                        <strong>{{ $pinjaman->user->name }}</strong><br>
                        <small style="color:#94a3b8;">{{ $pinjaman->user->email }}</small>
                    </td>
                    <td>{{ $pinjaman->buku->judul }}</td>
                    <td><small>{{ $pinjaman->tanggal_pinjam->format('d M Y') }}</small></td>
                    <td><small>{{ $pinjaman->tanggal_kembali_target->format('d M Y') }}</small></td>
                    <td>
                        @if($pinjaman->status === 'pending')
                            <span class="badge badge-info">⏳ Peminjaman Baru</span>
                        @else
                            <span class="badge badge-warning">🔄 Pengembalian</span>
                        @endif
                    </td>
                    <td style="white-space: nowrap;">
                        <a href="{{ route('admin.pinjaman.detail', $pinjaman->id) }}" class="btn btn-secondary btn-sm">👁️ Detail</a>
                        <form action="{{ route('admin.pinjaman.approve', $pinjaman->id) }}" method="POST" style="display:inline; margin-left:4px;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">✓ Setujui</button>
                        </form>
                        <form action="{{ route('admin.pinjaman.reject', $pinjaman->id) }}" method="POST" style="display:inline; margin-left:4px;">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak permintaan ini?')">✗ Tolak</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($pendingRequests->hasPages())
        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
            {{ $pendingRequests->links() }}
        </div>
    @endif
@else
    <div style="text-align: center; padding: 60px 20px; color: #64748b;">
        <div style="font-size: 48px; margin-bottom: 12px;">✅</div>
        <p style="font-size: 16px; font-weight: 600;">Tidak ada permintaan yang menunggu konfirmasi.</p>
    </div>
@endif
@endsection
