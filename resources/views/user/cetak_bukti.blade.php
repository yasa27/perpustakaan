<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Peminjaman #{{ $pinjaman->id }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 14px; color: #1f2937; background: #f3f4f6; }

        .page-wrapper { max-width: 700px; margin: 30px auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }

        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 28px 32px; text-align: center; }
        .header h1 { font-size: 22px; margin-bottom: 4px; }
        .header p { font-size: 13px; opacity: 0.85; }

        .badge { display: inline-block; margin-top: 12px; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700; letter-spacing: 0.5px; }
        .badge-dipinjam    { background: #fef3c7; color: #92400e; }
        .badge-pending     { background: #e0e7ff; color: #3730a3; }
        .badge-dikembalikan{ background: #d1fae5; color: #065f46; }
        .badge-ditolak     { background: #fee2e2; color: #991b1b; }
        .badge-pending_kembali { background: #fef3c7; color: #92400e; }

        .body { padding: 28px 32px; }

        .section-title { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #9ca3af; margin-bottom: 12px; }

        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; }
        .info-item { border-left: 3px solid #667eea; padding-left: 12px; }
        .info-label { font-size: 11px; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 3px; }
        .info-value { font-size: 15px; font-weight: 600; color: #1f2937; }

        .book-box { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
        .book-title { font-size: 17px; font-weight: 700; color: #1f2937; margin-bottom: 6px; }
        .book-meta { font-size: 13px; color: #6b7280; }

        .divider { border: none; border-top: 1px dashed #d1d5db; margin: 20px 0; }

        .note { background: #fffbeb; border: 1px solid #fcd34d; border-radius: 8px; padding: 12px 16px; font-size: 13px; color: #92400e; margin-bottom: 24px; }

        .signature-section { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin: 24px 0 8px; }
        .signature-box { text-align: center; }
        .signature-label { font-size: 12px; color: #6b7280; margin-bottom: 4px; }
        .signature-name { font-size: 13px; font-weight: 700; color: #1f2937; text-transform: uppercase; letter-spacing: 0.5px; }
        .signature-line { border-bottom: 1px solid #374151; margin: 60px 16px 8px; }

        .footer { text-align: center; font-size: 12px; color: #9ca3af; padding: 16px 32px 24px; }

        .print-actions { display: flex; gap: 12px; justify-content: center; padding: 0 32px 28px; }
        .btn { padding: 10px 24px; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-print { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-back  { background: #e5e7eb; color: #374151; }

        @media print {
            body { background: white; }
            .page-wrapper { box-shadow: none; border-radius: 0; margin: 0; }
            .print-actions { display: none; }
        }
    </style>
</head>
<body>
<div class="page-wrapper">

    <div class="header">
        <h1>📚 Bukti Peminjaman Buku</h1>
        <p>Perpustakaan Digital</p>
        <div>
            <span class="badge badge-{{ $pinjaman->status }}">
                @if($pinjaman->status === 'pending') ⏳ Menunggu Persetujuan
                @elseif($pinjaman->status === 'dipinjam') 📖 Sedang Dipinjam
                @elseif($pinjaman->status === 'pending_kembali') ⏳ Menunggu Konfirmasi Pengembalian
                @elseif($pinjaman->status === 'dikembalikan') ✓ Dikembalikan
                @elseif($pinjaman->status === 'ditolak') ✗ Ditolak
                @endif
            </span>
        </div>
    </div>

    <div class="body">

        <div class="section-title">Informasi Buku</div>
        <div class="book-box">
            <div class="book-title">{{ $pinjaman->buku->judul }}</div>
            <div class="book-meta">
                Pengarang: {{ $pinjaman->buku->pengarang }} &nbsp;|&nbsp;
                Penerbit: {{ $pinjaman->buku->penerbit }} &nbsp;|&nbsp;
                Tahun: {{ $pinjaman->buku->tahun_terbit }}
            </div>
            @if($pinjaman->buku->isbn)
                <div class="book-meta" style="margin-top:4px;">ISBN: {{ $pinjaman->buku->isbn }}</div>
            @endif
        </div>

        <div class="section-title">Detail Peminjaman</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">No. Peminjaman</div>
                <div class="info-value">#{{ str_pad($pinjaman->id, 6, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Nama Peminjam</div>
                <div class="info-value">{{ $pinjaman->user->name }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Tanggal Pinjam</div>
                <div class="info-value">{{ $pinjaman->tanggal_pinjam->format('d M Y') }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Target Pengembalian</div>
                <div class="info-value">{{ $pinjaman->tanggal_kembali_target->format('d M Y') }}</div>
            </div>
            @if($pinjaman->tanggal_kembali_aktual)
            <div class="info-item">
                <div class="info-label">Tanggal Dikembalikan</div>
                <div class="info-value">{{ $pinjaman->tanggal_kembali_aktual->format('d M Y') }}</div>
            </div>
            @endif
            <div class="info-item">
                <div class="info-label">Dicetak Pada</div>
                <div class="info-value">{{ now()->format('d M Y H:i') }}</div>
            </div>
        </div>

        <hr class="divider">

        <div class="section-title">Tanda Tangan</div>
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-label">Peminjam</div>
                <div class="signature-line"></div>
                <div class="signature-name">{{ $pinjaman->user->name }}</div>
            </div>
            <div class="signature-box">
                <div class="signature-label">Petugas yang Menyetujui</div>
                <div class="signature-line"></div>
                <div class="signature-name">
                    @if($pinjaman->approvedBy)
                        {{ $pinjaman->approvedBy->name }}
                    @else
                        ___________________
                    @endif
                </div>
            </div>
        </div>

    </div>

    <div class="footer">
        Dokumen ini dicetak secara otomatis oleh sistem Perpustakaan Digital.
    </div>

    <div class="print-actions">
        <a href="{{ route('my.pinjaman') }}" class="btn btn-back">← Kembali</a>
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Bukti</button>
    </div>

</div>
</body>
</html>
