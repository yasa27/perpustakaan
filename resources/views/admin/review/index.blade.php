@extends('admin.layout')

@section('title', 'Ulasan Pengguna')

@section('content')
<div class="card">
    <h3>🎤 Ulasan Semua Pengguna</h3>
    <form method="GET" action="{{ route('admin.review.index') }}" style="margin-bottom: 16px; display: flex; gap: 8px;">
        <input type="text" name="search" placeholder="Cari pengguna atau judul buku" value="{{ $search ?? request('search') }}" 
               style="flex:1; padding: 8px;border:1px solid #cbd5e1;border-radius:6px;" />
        <button type="submit" class="btn btn-primary" style="padding:8px 16px;">Cari</button>
    </form>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Pengguna</th>
                <th>Buku</th>
                <th>Rating</th>
                <th>Ulasan</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reviews as $rev)
                <tr>
                    <td>{{ $loop->iteration + ($reviews->currentPage()-1)*$reviews->perPage() }}</td>
                    <td>{{ $rev->user->name ?? '—' }}</td>
                    <td>{{ $rev->buku->judul ?? '—' }}</td>
                    <td>{{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }} ({{ $rev->rating }}/5)</td>
                    <td>{{ $rev->review_text ?? '-' }}</td>
                    <td>{{ $rev->created_at->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada ulasan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $reviews->withQueryString()->links() }}
</div>
@endsection
