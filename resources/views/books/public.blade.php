<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - Perpustakaan Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background-color: #f8f9fa; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif; }

        .header-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px; padding: 20px; color: white;
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3); margin-bottom: 20px;
        }
        .header-card h1 { font-size: 24px; font-weight: bold; margin-bottom: 8px; }

        .compact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 12px; align-items: start;
        }
        .compact-grid .book-card { border-radius: 8px; overflow: hidden; }
        .compact-grid .book-cover { aspect-ratio: 2 / 3; max-height: 180px; }
        .compact-grid .book-card-content { padding: 6px; }
        .compact-grid .book-title { font-size: 11px; }

        .book-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .book-card:hover { transform: translateY(-8px); box-shadow: 0 12px 24px rgba(102, 126, 234, 0.2); }

        .compact-card {
            background: #fff; border-radius: 8px; overflow: hidden;
            box-shadow: 0 6px 18px rgba(15,23,42,0.04);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .compact-card:hover { box-shadow: 0 14px 32px rgba(15,23,42,0.08); transform: translateY(-6px); }

        .book-cover {
            width: 100%; aspect-ratio: 2 / 3; max-height: 480px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px; display: block; position: relative; overflow: hidden;
        }
        .book-cover img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .book-cover-placeholder {
            width: 100%; height: 100%; display: flex;
            align-items: center; justify-content: center; flex-direction: column;
        }

        .cover-overlay {
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center; padding: 12px;
            background: linear-gradient(180deg, rgba(0,0,0,0.15) 20%, rgba(0,0,0,0.45) 100%);
            opacity: 0; transition: opacity 0.16s ease-in-out, transform 0.18s ease-in-out;
            transform: translateY(6px);
        }
        .book-cover:hover .cover-overlay { opacity: 1; transform: translateY(0); }

        .overlay-title { color: #fff; font-weight: 700; font-size: 18px; margin-bottom: 4px; line-height: 1.2; }
        .overlay-sub { color: #e6e6e6; font-size: 11px; margin-bottom: 8px; }
        .overlay-btn {
            background: rgba(255,255,255,0.12); color: #fff;
            border: 1px solid rgba(255,255,255,0.18);
            padding: 6px 10px; border-radius: 6px; font-size: 12px;
            text-decoration: none; display: inline-block;
        }
        .overlay-btn.primary { background: linear-gradient(90deg,#4f46e5,#7c3aed); border: none; color: #fff; }

        .ribbon-new {
            position: absolute; left: 8px; top: 8px;
            background: linear-gradient(90deg,#ff8a00,#e52e71); color: white;
            padding: 6px 8px; border-radius: 6px; font-size: 11px; font-weight: 700;
            box-shadow: 0 6px 12px rgba(0,0,0,0.12);
        }

        .category-badge {
            display: inline-block; padding: 4px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600; color: white; margin-bottom: 8px;
        }
        .category-badge.fiksi { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .category-badge.nonfiksi { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .category-badge.teknologi { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .category-badge.sejarah { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .category-badge.biografi { background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); }
        .category-badge.default { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #333; }

        .book-card-content {
            padding: 8px; background: white;
            border-radius: 0 0 8px 8px;
        }
        .book-title {
            font-weight: bold; font-size: 11px; margin-bottom: 4px; line-height: 1.2;
            display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        }
        .book-author { color: #666; font-size: 11px; margin-bottom: 2px; }
        .book-status { font-weight: 600; font-size: 11px; margin-bottom: 8px; }
        .book-status.available { color: #28a745; }
        .book-status.unavailable { color: #dc3545; }
        .meta-row { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .star-row { display: flex; gap: 4px; align-items: center; margin-bottom: 6px; }
        .star { color: #f6c23e; font-size: 12px; opacity: .95; }
        .book-btn-outline {
            padding: 6px 8px; border-radius: 6px; border: 1px solid #e6e6e6;
            background: #fff; color: #333; text-decoration: none; font-size: 12px;
        }

        .search-section { background: white; padding: 14px; border-radius: 8px; margin-bottom: 14px; }
        .search-controls { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .search-controls input {
            flex: 1; min-width: 200px; padding: 8px 12px;
            border: 1px solid #e0e0e0; border-radius: 6px; font-size: 13px;
        }
        .search-controls button, .search-controls a, .search-controls select {
            padding: 8px 12px; border-radius: 6px; font-size: 13px;
            border: none; cursor: pointer; white-space: nowrap;
        }
        .search-controls button { background: #667eea; color: white; font-weight: 600; }
        .search-controls button:hover { background: #5568d3; }
        .search-controls a { background: #f0f0f0; color: #333; text-decoration: none; display: inline-block; }
        .search-controls select { background: white; border: 1px solid #e0e0e0; color: #333; }

        .quick-filter {
            display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 0;
            padding: 12px; background: #f8f9fa; border-radius: 8px; margin-top: 10px;
        }
        .quick-filter-btn {
            padding: 6px 14px; border: 2px solid #e0e0e0; background: white;
            border-radius: 20px; cursor: pointer; font-size: 12px; font-weight: 600;
            transition: all 0.3s; text-decoration: none; color: #333;
        }
        .quick-filter-btn:hover { border-color: #667eea; color: #667eea; }
        .quick-filter-btn.active { background: #667eea; color: white; border-color: #667eea; }

        .collection-section {
            background: white; border-radius: 12px; padding: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .collection-section h2 { font-size: 16px; margin-bottom: 14px; color: #333; }

        .info-banner {
            background: #fef3c7; border-left: 4px solid #f59e0b;
            padding: 12px 16px; border-radius: 8px; margin-bottom: 14px; font-size: 13px;
        }
        .info-banner strong { color: #d97706; }

        .nav-buttons { display: flex; gap: 8px; }
        .btn-login {
            padding: 8px 16px; background: white; color: #667eea;
            text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 13px;
        }
        .btn-register {
            padding: 8px 16px; background: rgba(255,255,255,0.2); color: white;
            text-decoration: none; border-radius: 6px; font-weight: 600; font-size: 13px;
            border: 2px solid white;
        }
        .btn-register:hover { background: white; color: #667eea; }
    </style>
</head>
<body>

<!-- Header -->
<div class="max-w-7xl mx-auto px-4" style="padding-top: 12px; padding-bottom: 12px;">
    <div class="header-card">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px;">
            <div>
                <h1>📚 Perpustakaan Digital</h1>
                <div style="font-size: 13px; opacity: 0.95;">Jelajahi koleksi buku kami yang lengkap dan menarik</div>
            </div>
            <div class="nav-buttons">
                <a href="/login" class="btn-login">🔐 Login</a>
                <a href="/register" class="btn-register">📝 Daftar</a>
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter -->
<div class="max-w-7xl mx-auto px-4">
    <div class="search-section">
        <form method="GET" action="/" id="filterForm">
            <div class="search-controls">
                <input type="text" name="q" value="{{ $q ?? request('q') }}" placeholder="🔍 Cari judul, pengarang, penerbit..." />
                <button type="submit">Cari</button>
                @if((isset($q) && $q) || request('q'))
                    <a href="/">Atur Ulang</a>
                @endif
                <select name="kategori_id" onchange="document.getElementById('filterForm').submit()">
                    <option value="">📚 Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ (isset($kategori_id) && $kategori_id == $kat->id) || request('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="quick-filter">
                <a href="/" class="quick-filter-btn {{ !request('kategori_id') ? 'active' : '' }}">📚 Semua</a>
                @foreach($kategoris->take(4) as $kat)
                    <a href="{{ url('/') }}?kategori_id={{ $kat->id }}"
                       class="quick-filter-btn {{ request('kategori_id') == $kat->id ? 'active' : '' }}">
                        {{ $kat->nama }}
                    </a>
                @endforeach
            </div>
        </form>
    </div>
</div>

<!-- Info Banner -->
<div class="max-w-7xl mx-auto px-4">
    <div class="info-banner">
        <strong>💡 Catatan:</strong> Anda sedang melihat sebagai tamu. Silakan <strong>Login atau Daftar</strong> untuk meminjam buku!
    </div>
</div>

<!-- Koleksi Buku -->
<div class="max-w-7xl mx-auto px-4" style="padding-bottom: 24px;">
    <div class="collection-section">
        <h2>📚 SEMUA KOLEKSI BUKU</h2>

        @if ($bukus->count() > 0)
            <div class="compact-grid">
                @foreach ($bukus as $buku)
                    <div class="book-card compact-card">
                        <div class="book-cover">
                            @if($buku->cover_image)
                                <img src="/{{ $buku->cover_image }}" alt="{{ $buku->judul }}">
                            @else
                                <div class="book-cover-placeholder">
                                    <div style="font-size: 20px;">📖</div>
                                </div>
                            @endif

                            @if(isset($buku->created_at) && $buku->created_at->gt(\Carbon\Carbon::now()->subDays(30)))
                                <div class="ribbon-new">BARU</div>
                            @endif

                            <div style="position:absolute; left:8px; bottom:8px;">
                                @if($buku->kategori)
                                    <div class="category-badge {{ strtolower(str_replace([' ', '-', '&'], '', $buku->kategori->nama)) }}">
                                        {{ $buku->kategori->nama }}
                                    </div>
                                @endif
                            </div>

                            <div class="cover-overlay">
                                <div style="text-align:center; width:100%;">
                                    <div class="overlay-title">{{ \Illuminate\Support\Str::limit($buku->judul, 40) }}</div>
                                    <div class="overlay-sub">{{ $buku->pengarang }}</div>
                                    <div style="display:flex; gap:8px; justify-content:center; margin-top:8px;">
                                        <a href="/login" class="overlay-btn primary">🔐 Login untuk Pinjam</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="book-card-content">
                            <h3 class="book-title">{{ \Illuminate\Support\Str::limit($buku->judul, 60) }}</h3>
                            <div class="meta-row" style="margin-top:6px;">
                                <div class="book-author">{{ $buku->pengarang }}</div>
                                <div class="star-row"><span class="star">★ ★ ★ ★ ☆</span></div>
                            </div>
                            <div style="margin-top:8px; display:flex; justify-content:space-between; align-items:center; gap:8px;">
                                <div class="book-status {{ $buku->jumlah_tersedia > 0 ? 'available' : 'unavailable' }}">
                                    {{ $buku->jumlah_tersedia > 0 ? '✓ Tersedia' : '✗ Tidak tersedia' }}
                                </div>
                                <a href="/login" class="book-btn-outline">Pinjam</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="color: #999; text-align: center; padding: 32px 0; font-size: 14px;">Belum ada buku dalam koleksi perpustakaan.</p>
        @endif
    </div>
</div>

<!-- Footer -->
<div style="background: white; border-top: 1px solid #e5e7eb;">
    <div class="max-w-7xl mx-auto px-4 py-8">
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 32px; text-align: center;">
            <div>
                <div style="font-size: 2rem; margin-bottom: 8px;">📚</div>
                <h3 style="font-weight: bold; margin-bottom: 8px;">Koleksi Lengkap</h3>
                <p style="color: #6b7280; font-size: 14px;">Ribuan buku dari berbagai genre</p>
            </div>
            <div>
                <div style="font-size: 2rem; margin-bottom: 8px;">⚡</div>
                <h3 style="font-weight: bold; margin-bottom: 8px;">Proses Cepat</h3>
                <p style="color: #6b7280; font-size: 14px;">Daftar dan mulai pinjam dalam hitungan menit</p>
            </div>
            <div>
                <div style="font-size: 2rem; margin-bottom: 8px;">🎁</div>
                <h3 style="font-weight: bold; margin-bottom: 8px;">Gratis</h3>
                <p style="color: #6b7280; font-size: 14px;">Layanan perpustakaan tanpa biaya admin</p>
            </div>
        </div>
    </div>
</div>

</body>
</html>
