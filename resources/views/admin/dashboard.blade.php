<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Museum Indonesia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --maroon: #4b101c;
            --maroon-light: #702536;
            --gold: #d9b56d;
            --background: #f5f3f0;
            --text: #292329;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--background);
            font-family: 'Segoe UI', Arial, sans-serif;
            color: var(--text);
        }

        .sidebar {
            background: linear-gradient(180deg, #351019, #5b1420);
            min-height: 100vh;
            color: white;
            padding: 28px 18px;
            transition: .3s ease;
        }

        .brand {
            color: var(--gold);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }

        .brand i {
            font-size: 25px;
            margin-right: 8px;
        }

        .menu-label {
            color: #c9aeb3;
            font-size: 10px;
            letter-spacing: 2px;
            margin: 25px 12px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #f5e9eb;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 7px;
            transition: .25s;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: var(--maroon-light);
            color: var(--gold);
            transform: translateX(4px);
        }

        .sidebar a i { font-size: 18px; }

        .logout-btn {
            background: var(--gold);
            color: #351019;
            border: none;
            font-weight: 700;
            padding: 11px;
            border-radius: 9px;
        }

        .logout-btn:hover { background: #efcf8c; }

        .main-content { padding: 30px 35px; }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            color: var(--maroon);
            font-weight: 800;
            margin-bottom: 5px;
        }

        .clock {
            color: var(--maroon);
            font-weight: 700;
            font-size: 14px;
        }

        .welcome-card {
            background: linear-gradient(110deg, #42101b, #76283a);
            color: white;
            border-radius: 17px;
            padding: 28px;
            position: relative;
            overflow: hidden;
            margin-bottom: 28px;
        }

        .welcome-card::after {
            content: "🏛";
            position: absolute;
            right: 35px;
            top: 0;
            font-size: 115px;
            opacity: .12;
        }

        .welcome-card h3 {
            color: var(--gold);
            font-weight: 800;
        }

        .welcome-card p {
            color: #f0dfe2;
            margin-bottom: 0;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 15px;
            padding: 23px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(45, 10, 20, .05);
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(45, 10, 20, .12);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #f6e9eb;
            color: var(--maroon);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            margin-bottom: 17px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: var(--maroon);
        }

        .stat-label {
            color: #858085;
            font-size: 13px;
        }

        .content-card {
            background: white;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(45, 10, 20, .05);
            overflow: hidden;
        }

        .content-header {
            padding: 22px 24px;
            border-bottom: 1px solid #eee;
        }

        .section-title {
            color: var(--maroon);
            font-weight: 800;
        }

        .btn-gold {
            background: var(--gold);
            color: #351019;
            border: none;
            font-weight: 700;
        }

        .btn-gold:hover {
            background: #c49b4f;
            color: #351019;
        }

        .table thead th {
            background: #f8f4f0;
            color: var(--maroon);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 15px;
            white-space: nowrap;
        }

        .table tbody td { padding: 13px 15px; font-size: 13px; }

        .collection-img {
            width: 55px;
            height: 48px;
            object-fit: cover;
            border-radius: 8px;
        }

        .badge-category {
            background: #f5e8e9;
            color: var(--maroon);
            padding: 7px 10px;
            border-radius: 20px;
            font-weight: 600;
        }

        .action-btn {
            border-radius: 7px;
            font-size: 12px;
        }

        .mobile-toggle {
            display: none;
            background: var(--maroon);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
        }

        .footer {
            color: #999;
            font-size: 12px;
            text-align: center;
            padding: 25px 0 5px;
        }

        .fade-in { animation: fadeIn .7s ease both; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (max-width: 767px) {
            .sidebar {
                display: none;
                min-height: auto;
            }

            .sidebar.show { display: block; }
            .mobile-toggle { display: inline-block; }
            .main-content { padding: 20px 15px; }
            .topbar { gap: 12px; align-items: flex-start; }

            .welcome-card::after {
                right: 10px;
                font-size: 75px;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <aside class="col-md-2 sidebar" id="sidebar">

            <div class="brand">
                <i class="bi bi-bank"></i>MUSEUM
                <div style="font-size:10px; letter-spacing:4px; margin-left:35px;">
                    INDONESIA
                </div>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('admin.dashboard') }}" class="active">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>

            <a href="{{ route('admin.koleksi.index') }}">
                <i class="bi bi-collection-fill"></i> Data Koleksi
            </a>

            <div class="menu-label">LAINNYA</div>

            <a href="{{ route('koleksi.index') }}" target="_blank">
                <i class="bi bi-globe"></i> Kembali ke Website
            </a>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="logout-btn w-100">
                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                </button>
            </form>

        </aside>

        <!-- MAIN CONTENT -->
        <main class="col-md-10 main-content">

            <div class="topbar">
                <div>
                    <button class="mobile-toggle mb-2" onclick="toggleSidebar()">
                        <i class="bi bi-list"></i>
                    </button>

                    <h2 class="page-title">Dashboard Admin</h2>
                    <p class="text-muted mb-0">
                        Ringkasan pengelolaan Museum Indonesia.
                    </p>
                </div>

                <div class="text-end">
                    <div class="clock" id="clock">Memuat waktu...</div>
                    <small class="text-muted">Panel Administrator</small>
                </div>
            </div>

            <!-- WELCOME -->
            <section class="welcome-card fade-in">
                <h3>Selamat Datang, {{ auth()->user()->name }}!</h3>
                <p>
                    Kelola dan lestarikan informasi koleksi warisan budaya Indonesia.
                </p>
            </section>

            <!-- STATISTIK -->
            <div class="row g-4 mb-4">

                <div class="col-md-4 col-12 fade-in">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-collection"></i>
                        </div>
                        <div class="stat-number counter" data-target="{{ $totalKoleksi }}">0</div>
                        <div class="stat-label">Total Koleksi Museum</div>
                    </div>
                </div>

                <div class="col-md-4 col-12 fade-in">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-tags"></i>
                        </div>
                        <div class="stat-number counter" data-target="{{ $totalKategori }}">0</div>
                        <div class="stat-label">Total Kategori</div>
                    </div>
                </div>

                <div class="col-md-4 col-12 fade-in">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="stat-number counter" data-target="{{ $koleksiTerbaru }}">0</div>
                        <div class="stat-label">Jumlah Koleksi Terdaftar</div>
                    </div>
                </div>

            </div>

            <!-- DATA KOLEKSI -->
            <section class="content-card fade-in">

                <div class="content-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="section-title mb-1">Data Koleksi Terbaru</h5>
                        <small class="text-muted">Lima koleksi terakhir yang ditambahkan.</small>
                    </div>

                    <a href="{{ route('admin.koleksi.index') }}" class="btn btn-gold btn-sm">
                        <i class="bi bi-collection me-1"></i> Kelola Koleksi
                    </a>
                </div>

                <div class="p-3">

                    <div class="mb-3">
                        <input type="text"
                               id="searchTable"
                               class="form-control"
                               placeholder="Cari nama koleksi atau kategori...">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="collectionTable">

                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Gambar</th>
                                    <th>Nama Koleksi</th>
                                    <th>Tahun</th>
                                    <th>Kategori</th>
                                    <th>Asal Koleksi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($koleksis as $koleksi)
                                    <tr>
                                        <td>#{{ $koleksi->id }}</td>

                                        <td>
                                            @if($koleksi->gambar)
                                                <img src="{{ asset('storage/'.$koleksi->gambar) }}"
                                                     class="collection-img"
                                                     alt="{{ $koleksi->nama_koleksi }}">
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        <td class="fw-semibold">{{ $koleksi->nama_koleksi }}</td>
                                        <td>{{ $koleksi->tahun ?? '-' }}</td>

                                        <td>
                                            <span class="badge-category">
                                                {{ $koleksi->kategori }}
                                            </span>
                                        </td>

                                        <td>{{ $koleksi->asal_koleksi }}</td>

                                        <td>
                                            <div class="d-flex gap-1">
                                                <a href="{{ route('admin.koleksi.edit', $koleksi->id) }}"
                                                   class="btn btn-outline-secondary btn-sm action-btn"
                                                   title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <a href="{{ route('admin.koleksi.hapus', $koleksi->id) }}"
                                                   class="btn btn-outline-danger btn-sm action-btn"
                                                   title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Belum ada data koleksi.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <a href="{{ route('admin.koleksi.index') }}"
                       class="btn btn-gold btn-sm mt-2">
                        Lihat Semua Koleksi
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>

                </div>
            </section>

            <div class="footer">
                © {{ date('Y') }} Museum Indonesia. Panel Administrator.
            </div>

        </main>
    </div>
</div>

<script>
    // SIDEBAR MOBILE
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }

    // JAM DIGITAL
    function updateClock() {
        const now = new Date();

        const time = now.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });

        const date = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });

        document.getElementById('clock').textContent = date + ' • ' + time;
    }

    updateClock();
    setInterval(updateClock, 1000);

    // ANIMASI ANGKA STATISTIK
    document.querySelectorAll('.counter').forEach(counter => {
        const target = Number(counter.dataset.target);
        const duration = 1000;
        const start = performance.now();

        function animateNumber(timestamp) {
            const progress = Math.min((timestamp - start) / duration, 1);
            const current = Math.floor(progress * target);

            counter.textContent = current.toLocaleString('id-ID');

            if (progress < 1) {
                requestAnimationFrame(animateNumber);
            }
        }

        requestAnimationFrame(animateNumber);
    });

    // PENCARIAN TABEL
    document.getElementById('searchTable').addEventListener('input', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#collectionTable tbody tr');

        rows.forEach(row => {
            const content = row.textContent.toLowerCase();
            row.style.display = content.includes(keyword) ? '' : 'none';
        });
    });
</script>

</body>
</html>
