@extends('admin.layout')

@section('title', 'Kelola Peminjaman')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0;">📚 Daftar Peminjaman</h2>
    <a href="{{ route('admin.pinjaman.pending') }}" class="btn btn-primary" style="padding: 10px 18px; position: relative;">
        🔔 Permintaan Pending
        @if($counts['pending'] + $counts['pending_kembali'] > 0)
            <span style="position: absolute; top: -6px; right: -6px; background: #ef4444; color: white; border-radius: 50%; width: 20px; height: 20px; font-size: 11px; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                {{ $counts['pending'] + $counts['pending_kembali'] }}
            </span>
        @endif
    </a>
</div>

{{-- Filter Tabs --}}
<div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px;">
    @php
        $tabs = [
            'all'             => ['label' => 'Semua',                    'count' => $counts['all']],
            'pending'         => ['label' => '⏳ Menunggu Persetujuan',   'count' => $counts['pending']],
            'dipinjam'        => ['label' => '📖 Sedang Dipinjam',        'count' => $counts['dipinjam']],
            'pending_kembali' => ['label' => '🔄 Permintaan Pengembalian','count' => $counts['pending_kembali']],
            'dikembalikan'    => ['label' => '✓ Dikembalikan',            'count' => $counts['dikembalikan']],
            'ditolak'         => ['label' => '✗ Ditolak',                 'count' => $counts['ditolak']],
        ];
    @endphp

    @foreach($tabs as $key => $tab)
        <a href="{{ route('admin.pinjaman.index', ['status' => $key]) }}"
           style="padding: 8px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; border: 2px solid {{ $status === $key ? '#667eea' : '#e2e8f0' }}; background: {{ $status === $key ? 'linear-gradient(135deg,#667eea,#764ba2)' : 'white' }}; color: {{ $status === $key ? 'white' : '#64748b' }}; display: inline-flex; align-items: center; gap: 6px;">
            {{ $tab['label'] }}
            <span style="background: {{ $status === $key ? 'rgba(255,255,255,0.3)' : '#e2e8f0' }}; color: {{ $status === $key ? 'white' : '#374151' }}; border-radius: 12px; padding: 1px 7px; font-size: 12px;">
                {{ $tab['count'] }}
            </span>
        </a>
    @endforeach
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

<table class="table">
    <thead>
        <tr>
            <th style="width: 4%;">No</th>
            <th style="width: 16%;">User</th>
            <th style="width: 22%;">Buku</th>
            <th style="width: 12%;">Tgl Pinjam</th>
            <th style="width: 12%;">Target Kembali</th>
            <th style="width: 12%;">Tgl Dikembalikan</th>
            <th style="width: 12%;">Status</th>
            <th style="width: 10%;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pinjamans as $pinjaman)
            <tr>
                <td>{{ ($pinjamans->currentPage() - 1) * $pinjamans->perPage() + $loop->iteration }}</td>
                <td>
                    <strong>{{ $pinjaman->user->name }}</strong><br>
                    <small style="color:#94a3b8;">{{ $pinjaman->user->email }}</small>
                </td>
                <td>{{ $pinjaman->buku->judul }}</td>
                <td><small>{{ $pinjaman->tanggal_pinjam->format('d M Y') }}</small></td>
                <td><small>{{ $pinjaman->tanggal_kembali_target->format('d M Y') }}</small></td>
                <td>
                    @if($pinjaman->tanggal_kembali_aktual)
                        <small>{{ $pinjaman->tanggal_kembali_aktual->format('d M Y') }}</small>
                    @else
                        <small style="color:#cbd5e1;">—</small>
                    @endif
                </td>
                <td>
                    @if($pinjaman->status === 'pending')
                        <span class="badge badge-info">⏳ Menunggu</span>
                    @elseif($pinjaman->status === 'dipinjam')
                        @php $terlambat = $pinjaman->tanggal_kembali_target->isPast(); @endphp
                        <span class="badge {{ $terlambat ? 'badge-danger' : 'badge-warning' }}">
                            {{ $terlambat ? '⚠️ Terlambat' : '📖 Dipinjam' }}
                        </span>
                    @elseif($pinjaman->status === 'pending_kembali')
                        <span class="badge badge-info">🔄 Minta Kembali</span>
                    @elseif($pinjaman->status === 'ditolak')
                        <span class="badge badge-danger">✗ Ditolak</span>
                    @else
                        <span class="badge badge-success">✓ Dikembalikan</span>
                    @endif
                </td>
                <td style="white-space: nowrap;">
                    <a href="{{ route('admin.pinjaman.detail', $pinjaman->id) }}" class="btn btn-secondary btn-sm">👁️</a>

                    @if(in_array($pinjaman->status, ['pending', 'pending_kembali']))
                        <form action="{{ route('admin.pinjaman.approve', $pinjaman->id) }}" method="POST" style="display:inline; margin-left:4px;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">✓</button>
                        </form>
                        <form action="{{ route('admin.pinjaman.reject', $pinjaman->id) }}" method="POST" style="display:inline; margin-left:4px;">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak permintaan ini?')">✗</button>
                        </form>
                    @elseif($pinjaman->status === 'dipinjam')
                        <form action="{{ route('admin.pinjaman.kembalikan', $pinjaman->id) }}" method="POST" style="display:inline; margin-left:4px;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Tandai sudah dikembalikan?')">↩️</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                    <div style="font-size: 32px; margin-bottom: 8px;">📭</div>
                    Tidak ada data peminjaman.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

@if($pinjamans->hasPages())
    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #e2e8f0;">
        {{ $pinjamans->links() }}
    </div>
@endif
@endsection
