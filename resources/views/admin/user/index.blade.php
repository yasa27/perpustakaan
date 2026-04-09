@extends('admin.layout')

@section('title', 'Data User Aktif')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1>Data User Aktif</h1>
        <p class="text-sm text-gray-500">Menampilkan user yang sudah disetujui oleh admin. User ditolak tidak muncul di daftar aktif.</p>
    </div>
</div>

<!-- Filter Status -->
<div class="mb-4">
    <a href="{{ route('admin.user.index', ['status' => 'pending']) }}" class="btn {{ request('status') == 'pending' ? 'btn-primary' : 'btn-outline-primary' }}">Pending</a>
    <a href="{{ route('admin.user.index', ['status' => 'approved']) }}" class="btn {{ request('status') == 'approved' ? 'btn-primary' : 'btn-outline-primary' }}">Approved</a>
    <a href="{{ route('admin.user.index', ['status' => 'rejected']) }}" class="btn {{ request('status') == 'rejected' ? 'btn-primary' : 'btn-outline-primary' }}">Rejected</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(isset($pendingUsers) && $pendingUsers->count() > 0)
    <div class="card mb-4">
        <div class="card-body">
            <h2 style="margin-top:0; margin-bottom:16px;">🔔 Permintaan Akun Baru</h2>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingUsers as $pendingUser)
                            <tr>
                                <td>{{ $pendingUser->name }}</td>
                                <td>{{ $pendingUser->email }}</td>
                                <td>
                                    {{ $pendingUser->alamat }}
                                    @if(!str_contains(strtolower($pendingUser->alamat), 'bogor'))
                                        <br><small class="text-danger">⚠️ Di luar Bogor</small>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('admin.user.approve', $pendingUser->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui akun ini?')">✓ Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.user.reject', $pendingUser->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak akun ini?')">✗ Tolak</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-body">
        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    {{ $user->alamat }}
                                    @if(!str_contains(strtolower($user->alamat), 'bogor'))
                                        <br><small class="text-danger">⚠️ Di luar Bogor</small>
                                    @endif
                                </td>
                                <td>
                                    @if($user->status == 'pending')
                                        <span class="badge badge-warning">Menunggu</span>
                                    @elseif($user->status == 'approved')
                                        <span class="badge badge-success">Disetujui</span>
                                    @else
                                        <span class="badge badge-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.user.detail', $user->id) }}" class="btn btn-secondary btn-sm">Detail</a>

                                    @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif

                                    @if($user->status == 'pending')
                                        <div style="margin-top: 8px;">
                                            <form action="{{ route('admin.user.approve', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Setujui akun ini?')">✓ Setujui</button>
                                            </form>
                                            <form action="{{ route('admin.user.reject', $user->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tolak akun ini?')">✗ Tolak</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        @else
            <p class="text-center text-muted">Tidak ada user dengan status ini.</p>
        @endif
    </div>
</div>
@endsection
