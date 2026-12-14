<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Koleksi | Museum Indonesia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --maroon: #45101b;
            --maroon2: #702536;
            --gold: #d9b56d;
            --background: #f4f1ed;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--background);
            color: #30282a;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            padding: 28px 18px;
            background: linear-gradient(160deg, #2d0b13, #641d2c);
            color: white;
        }

        .brand {
            color: var(--gold);
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 19px;
            margin-bottom: 42px;
        }

        .brand small {
            display: block;
            margin-left: 35px;
            font-size: 10px;
            letter-spacing: 5px;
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
            color: #f4e9eb;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: .25s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(217,181,109,.16);
            color: var(--gold);
            transform: translateX(4px);
        }

        .sidebar a i { font-size: 18px; }

        .logout-btn {
            background: var(--gold);
            color: var(--maroon);
            border: 0;
            padding: 11px;
            border-radius: 9px;
            font-weight: 700;
        }

        .content { padding: 35px; }

        .top-label {
            color: #a27c43;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            color: var(--maroon);
            font-size: clamp(27px, 4vw, 38px);
            font-weight: 800;
            margin: 7px 0;
        }

        .subtitle {
            color: #887d7e;
            font-size: 13px;
        }

        .confirm-card {
            max-width: 720px;
            margin: 35px auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(45,10,20,.08);
            animation: appear .5s ease both;
        }

        .confirm-header {
            background: linear-gradient(110deg, #45101b, #78283a);
            color: white;
            text-align: center;
            padding: 32px 20px;
        }

        .warning-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
            color: #f0c77b;
            display: grid;
            place-items: center;
            font-size: 34px;
            margin: 0 auto 15px;
            border: 1px solid rgba(217,181,109,.45);
        }

        .confirm-header h3 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 8px;
        }

        .confirm-header p {
            color: #f0e2e4;
            font-size: 12px;
            margin: 0;
        }

        .confirm-body { padding: 30px; }

        .collection-preview {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 17px;
            background: #fcf9f6;
            border: 1px solid #eee4dd;
            border-radius: 14px;
        }

        .collection-image {
            width: 115px;
            height: 115px;
            flex-shrink: 0;
            object-fit: cover;
            border-radius: 11px;
            background: #eee5e2;
        }

        .no-image {
            width: 115px;
            height: 115px;
            flex-shrink: 0;
            border-radius: 11px;
            display: grid;
            place-items: center;
            background: #f0e6e3;
            color: #8b6234;
            font-size: 35px;
        }

        .collection-info h5 {
            color: var(--maroon);
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 9px;
        }

        .collection-info p {
            color: #82777a;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .warning-note {
            background: #fff6e9;
            border-left: 4px solid #d9a44c;
            border-radius: 8px;
            padding: 14px;
            color: #795c30;
            font-size: 11px;
            margin-top: 22px;
        }

        .warning-note i { font-size: 16px; }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn-cancel {
            background: #f1eded;
            color: var(--maroon);
            border: 0;
            border-radius: 9px;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-delete {
            background: #a52c3b;
            color: white;
            border: 0;
            border-radius: 9px;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .btn-delete:hover {
            background: #7e1928;
            color: white;
            transform: translateY(-2px);
        }

        .mobile-toggle {
            display: none;
            background: var(--maroon);
            color: white;
            border: 0;
            padding: 9px 13px;
            border-radius: 8px;
        }

        .footer {
            text-align: center;
            color: #a59a9a;
            font-size: 10px;
            padding: 15px;
        }

        @keyframes appear {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media(max-width: 767px) {
            .sidebar { display: none; min-height: auto; }
            .sidebar.show { display: block; }
            .mobile-toggle { display: inline-block; }
            .content { padding: 20px 15px; }
            .confirm-body { padding: 20px; }
            .collection-preview { align-items: flex-start; gap: 12px; }
            .collection-image, .no-image {
                width: 85px;
                height: 85px;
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
            <i class="bi bi-bank"></i> MUSEUM
            <small>INDONESIA</small>
        </div>

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <a href="{{ route('admin.koleksi.index') }}" class="active">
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

    <!-- KONTEN -->
    <main class="col-md-10 content">

        <button class="mobile-toggle mb-3" onclick="toggleSidebar()">
            <i class="bi bi-list"></i> Menu
        </button>

        <div class="top-label">Panel Administrator / Data Koleksi</div>
        <h1 class="page-title">Hapus Koleksi</h1>
        <p class="subtitle">Periksa kembali data sebelum melakukan penghapusan.</p>

        <div class="confirm-card">

            <div class="confirm-header">
                <div class="warning-icon">
                    <i class="bi bi-trash3"></i>
                </div>

                <h3>Konfirmasi Penghapusan</h3>
                <p>Apakah kamu yakin ingin menghapus koleksi ini?</p>
            </div>

            <div class="confirm-body">

                <div class="collection-preview">

                    @if($koleksi->gambar)
                        <img src="{{ asset('storage/'.$koleksi->gambar) }}"
                             class="collection-image"
                             alt="{{ $koleksi->nama_koleksi }}">
                    @else
                        <div class="no-image">
                            <i class="bi bi-image"></i>
                        </div>
                    @endif

                    <div class="collection-info">
                        <h5>{{ $koleksi->nama_koleksi }}</h5>

                        <p>
                            <i class="bi bi-calendar3 me-1"></i>
                            Tahun: {{ $koleksi->tahun ?? '-' }}
                        </p>

                        <p>
                            <i class="bi bi-tag me-1"></i>
                            Kategori: {{ $koleksi->kategori }}
                        </p>

                        <p>
                            <i class="bi bi-geo-alt me-1"></i>
                            Asal: {{ $koleksi->asal_koleksi }}
                        </p>
                    </div>

                </div>

                <div class="warning-note">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Perhatian!</strong>
                    Data koleksi yang dihapus tidak dapat dikembalikan.
                    Pastikan kamu sudah memilih koleksi yang benar.
                </div>

                <div class="actions">

                    <a href="{{ route('admin.koleksi.index') }}" class="btn btn-cancel">
                        <i class="bi bi-arrow-left me-1"></i> Batal
                    </a>

                    <form action="{{ route('admin.koleksi.destroy', $koleksi->id) }}"
                          method="POST"
                          id="deleteForm">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-delete">
                            <i class="bi bi-trash3 me-1"></i> Ya, Hapus Koleksi
                        </button>
                    </form>

                </div>

            </div>
        </div>

        <div class="footer">
            © {{ date('Y') }} Museum Indonesia · Panel Administrator
        </div>

    </main>
</div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }

    document.getElementById('deleteForm').addEventListener('submit', function(event) {
        const yakin = confirm('Apakah kamu benar-benar yakin ingin menghapus koleksi ini?');

        if (!yakin) {
            event.preventDefault();
        }
    });
</script>

</body>
</html>
