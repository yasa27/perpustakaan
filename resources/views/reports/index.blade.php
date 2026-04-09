@extends('admin.layout')

@section('title', 'Laporan Perpustakaan')

@section('content')
<style>
    .report-section {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 24px;
    }
    .report-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid #667eea;
        padding-bottom: 12px;
        margin-bottom: 16px;
    }
    .report-section-header h3 { margin: 0; font-size: 16px; font-weight: 700; color: #1f2937; }
    .report-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .report-table th, .report-table td { padding: 10px; border: 1px solid #e5e7eb; text-align: left; }
    .report-table thead tr { background: #f1f5f9; }
    .report-table tbody tr:hover { background: #f9fafb; }
    .report-scroll { max-height: 320px; overflow: auto; }
    .btn-print-section {
        padding: 7px 14px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }
    .signature-block {
        margin-top: 100px;
        width: 320px;
    }

    .signature-title {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 100px;
        color: #374151;
    }

    .signature-line {
        border-bottom: 1px solid #374151;
        height: 1px;
        width: 100%;
    }
    /* ===== PRINT STYLES ===== */
    @media print {
        /* Hide everything by default */
        body * { visibility: hidden; }

        /* Show only the section being printed */
        .print-target, .print-target * { visibility: visible; }

        .print-target {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            padding: 20px;
            box-shadow: none;
            border: none;
            border-radius: 0;
        }

        /* Print header */
        .print-header { display: block !important; }

        /* Hide scroll limit */
        .report-scroll { max-height: none; overflow: visible; }

        /* Hide print button inside section */
        .btn-print-section { display: none; }

        .report-table th, .report-table td { font-size: 11px; padding: 7px; }
    }
</style>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin:0;">📊 Laporan Perpustakaan</h2>
    <a href="/admin/dashboard" class="btn btn-secondary">← Kembali ke Dasbor</a>
</div>

{{-- ===== DATA BUKU ===== --}}
<div class="report-section" id="section-buku">
    <div class="report-section-header">
        <h3>📚 Data Buku</h3>
        <button class="btn-print-section" onclick="printSection('section-buku', 'Data Buku')">🖨️ Cetak</button>
    </div>
    <div class="report-scroll">
        <table class="report-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>ISBN</th>
                    <th>Kategori</th>
                    <th>Tersedia</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($booksForPrint as $i => $book)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $book->judul }}</td>
                        <td>{{ $book->pengarang }}</td>
                        <td>{{ $book->penerbit }}</td>
                        <td>{{ $book->isbn }}</td>
                        <td>{{ $book->kategori->nama ?? '-' }}</td>
                        <td>{{ $book->jumlah_tersedia }}</td>
                        <td>{{ $book->jumlah_total }}</td>
                        <td>{{ $book->status === 'approved' ? 'Aktif' : 'Pending' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="signature-block">
            <div class="signature-title">Tanda Tangan Administrasi</div>
            <div class="signature-line"></div>
        </div>
    </div>
</div>

{{-- ===== DATA USER ===== --}}
<div class="report-section" id="section-user">
    <div class="report-section-header">
        <h3>👥 Data User</h3>
        <button class="btn-print-section" onclick="printSection('section-user', 'Data User')">🖨️ Cetak</button>
    </div>
    <div class="report-scroll">
        <table class="report-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                    <th>Total Pinjaman</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usersForPrint as $i => $user)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>{{ $user->pinjaman->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="signature-block">
            <div class="signature-title">Tanda Tangan Administrasi</div>
            <div class="signature-line"></div>
        </div>
    </div>
</div>

{{-- ===== DATA PEMINJAMAN ===== --}}
<div class="report-section" id="section-pinjaman">
    <div class="report-section-header">
        <h3>🧾 Data Peminjaman</h3>
        <button class="btn-print-section" onclick="printSection('section-pinjaman', 'Data Peminjaman')">🖨️ Cetak</button>
    </div>
    <div class="report-scroll">
        <table class="report-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Target Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loansForPrint as $i => $loan)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $loan->user->name }}</td>
                        <td>{{ $loan->buku->judul }}</td>
                        <td>{{ $loan->tanggal_pinjam->format('d M Y') }}</td>
                        <td>{{ $loan->tanggal_kembali_target->format('d M Y') }}</td>
                        <td>
                            @if($loan->status === 'pending') Menunggu Persetujuan
                            @elseif($loan->status === 'dipinjam') Sedang Dipinjam
                            @elseif($loan->status === 'pending_kembali') Menunggu Pengembalian
                            @elseif($loan->status === 'dikembalikan') Dikembalikan
                            @elseif($loan->status === 'ditolak') Ditolak
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="signature-block">
            <div class="signature-title">Tanda Tangan Administrasi</div>
            <div class="signature-line"></div>
        </div>
    </div>
</div>

{{-- ===== DATA PENGEMBALIAN ===== --}}
<div class="report-section" id="section-pengembalian">
    <div class="report-section-header">
        <h3>✅ Data Pengembalian</h3>
        <button class="btn-print-section" onclick="printSection('section-pengembalian', 'Data Pengembalian')">🖨️ Cetak</button>
    </div>
    <div class="report-scroll">
        <table class="report-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>User</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Target Kembali</th>
                    <th>Tgl Dikembalikan</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loansForPrint->where('status', 'dikembalikan') as $i => $loan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $loan->user->name }}</td>
                        <td>{{ $loan->buku->judul }}</td>
                        <td>{{ $loan->tanggal_pinjam->format('d M Y') }}</td>
                        <td>{{ $loan->tanggal_kembali_target->format('d M Y') }}</td>
                        <td>{{ $loan->tanggal_kembali_aktual?->format('d M Y') ?? '-' }}</td>
                        <td>
                            @if($loan->tanggal_kembali_aktual && $loan->tanggal_kembali_aktual->gt($loan->tanggal_kembali_target))
                                Terlambat
                            @else
                                Tepat Waktu
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:#94a3b8; padding:20px;">Belum ada data pengembalian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="signature-block">
            <div class="signature-title">Tanda Tangan Administrasi</div>
            <div class="signature-line"></div>
        </div>
    </div>
</div>

<script>
function printSection(sectionId, title) {
    // Mark the target section
    document.querySelectorAll('.report-section').forEach(el => el.classList.remove('print-target'));
    document.getElementById(sectionId).classList.add('print-target');

    // Set document title for print header
    const originalTitle = document.title;
    document.title = 'Laporan Perpustakaan — ' + title;

    window.print();

    // Cleanup
    document.title = originalTitle;
    document.getElementById(sectionId).classList.remove('print-target');
}
</script>
@endsection
