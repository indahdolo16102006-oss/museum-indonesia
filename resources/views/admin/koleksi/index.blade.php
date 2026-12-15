<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Koleksi - Museum Indonesia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --maroon: #4b101c;
            --maroon-light: #702536;
            --gold: #d9b56d;
            --background: #f5f3f0;
            --text: #30282a;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--background);
            color: var(--text);
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .sidebar {
            background: linear-gradient(180deg, #351019, #5b1420);
            min-height: 100vh;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            color: var(--gold);
            font-size: 19px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }

        .brand i { font-size: 25px; }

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
            transition: .2s;
        }

        .logout-btn:hover {
            background: #efcf8c;
            transform: translateY(-2px);
        }

        .content { padding: 32px; }

        .page-title {
            color: var(--maroon);
            font-weight: 800;
        }

        .subtitle { color: #898185; }

        .summary-card {
            background: linear-gradient(110deg, #42101b, #76283a);
            color: white;
            padding: 22px 25px;
            border-radius: 15px;
            margin-bottom: 27px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 7px 20px rgba(45,10,20,.12);
        }

        .summary-card h3 {
            color: var(--gold);
            font-size: 28px;
            font-weight: 800;
            margin: 0;
        }

        .summary-card i {
            color: var(--gold);
            font-size: 40px;
            opacity: .8;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 22px;
        }

        .search-box {
            max-width: 390px;
            position: relative;
            flex: 1;
        }

        .search-box input {
            border: 1px solid #e2d8d8;
            border-radius: 9px;
            padding: 12px 15px 12px 42px;
            background: white;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 13px;
            color: #987d82;
        }

        .search-box input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(217,181,109,.15);
        }

        .btn-gold {
            background: var(--gold);
            color: #351019;
            border: none;
            font-weight: 700;
            border-radius: 8px;
            padding: 10px 16px;
        }

        .btn-gold:hover {
            background: #c49b4f;
            color: #351019;
        }

        .btn-pdf {
            background: white;
            color: var(--maroon);
            border: 1px solid #d8c3a0;
            border-radius: 8px;
            padding: 10px 16px;
            font-weight: 700;
        }

        .btn-pdf:hover {
            background: #f8efe0;
            color: var(--maroon);
        }

        .collection-card {
            background: white;
            border: none;
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 5px 20px rgba(45,10,20,.06);
            transition: .3s ease;
        }

        .collection-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 28px rgba(45,10,20,.12);
        }

        .image-wrapper {
            position: relative;
            height: 205px;
            background: #eee5e2;
            overflow: hidden;
        }

        .collection-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .5s;
        }

        .collection-card:hover img { transform: scale(1.06); }

        .no-image {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: var(--maroon);
            gap: 8px;
        }

        .no-image i { font-size: 40px; }

        .card-body { padding: 20px; }

        .collection-card h5 {
            color: var(--maroon);
            font-size: 17px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .info {
            font-size: 13px;
            color: #777075;
            margin-bottom: 8px;
        }

        .info i {
            color: #ad884d;
            width: 20px;
        }

        .category-badge {
            display: inline-block;
            background: #f6e9eb;
            color: var(--maroon);
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 13px;
        }

        .btn-edit {
            background: #f3e9d8;
            color: #684a1b;
            border: none;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-edit:hover {
            background: var(--gold);
            color: #351019;
        }

        .btn-delete {
            background: #fae9e9;
            color: #a42e37;
            border: none;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-delete:hover {
            background: #a42e37;
            color: white;
        }

        .empty-state {
            background: white;
            border-radius: 14px;
            padding: 55px 20px;
            text-align: center;
            color: #81777b;
        }

        .empty-state i {
            font-size: 55px;
            color: var(--gold);
        }

        .pagination .page-link {
            color: var(--maroon);
            border-color: #e5dadd;
        }

        .pagination .active .page-link {
            background: var(--maroon);
            border-color: var(--maroon);
            color: white;
        }

        .mobile-toggle {
            display: none;
            background: var(--maroon);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
        }

        .fade-in {
            animation: fadeIn .6s ease both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media(max-width: 767px) {
            .sidebar {
                display: none;
                min-height: auto;
            }

            .sidebar.show { display: block; }

            .mobile-toggle { display: inline-block; }

            .content { padding: 20px 15px; }

            .toolbar { align-items: stretch; }

            .search-box { max-width: none; }

            .toolbar-actions {
                display: flex;
                flex-wrap: wrap;
            }
        }
    </style>
    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>

<body>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <aside class="col-md-2 sidebar" id="sidebar">

        <div class="brand">
            <i class="bi bi-bank"></i> MUSEUM
            <div style="font-size:10px; letter-spacing:4px; margin-left:35px;">
                INDONESIA
            </div>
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

        <div class="mb-4">
            <h2 class="page-title">Data Koleksi Museum</h2>
            <p class="subtitle mb-0">
                Kelola dan perbarui seluruh koleksi Museum Indonesia.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                Ada data yang perlu diperiksa kembali.
            </div>
        @endif

        <!-- RINGKASAN -->
        <div class="summary-card fade-in">
            <div>
                <p class="mb-1">Total Data Koleksi</p>
                <h3 id="totalKoleksi">{{ $koleksis->count() }}</h3>
                <small>Jumlah seluruh data yang terdaftar</small>
            </div>
            <i class="bi bi-bank"></i>
        </div>

        <!-- TOOLBAR -->
        <div class="d-flex justify-content-end gap-2 my-3">
            <a href="{{ route('laporan.pdf') }}" class="btn btn-pdf">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('admin.koleksi.create') }}" class="btn btn-gold">
                <i class="bi bi-plus-lg me-1"></i> Tambah Koleksi
            </a>
        </div>

        <!-- TABEL KOLEKSI (DataTables) -->
        <div class="bg-white text-dark rounded p-3 shadow-sm">
            <div class="table-responsive">
                <table id="tabelKoleksi" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Gambar</th>
                            <th>Nama Koleksi</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Lokasi Penyimpanan</th>
                            <th>Asal Koleksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($koleksis as $koleksi)
                            <tr>
                                <td>{{ $koleksi->id }}</td>
                                <td>
                                    @if($koleksi->gambar)
                                        <img src="{{ asset('storage/'.$koleksi->gambar) }}"
                                             alt="{{ $koleksi->nama_koleksi }}"
                                             width="80" class="rounded">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $koleksi->nama_koleksi }}</td>
                                <td>{{ $koleksi->tahun ?? '-' }}</td>
                                <td>{{ $koleksi->kategori }}</td>
                                <td>{{ $koleksi->lokasi_penyimpanan }}</td>
                                <td>{{ $koleksi->asal_koleksi }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.koleksi.edit', $koleksi->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>
                                    <a href="{{ route('admin.koleksi.hapus', $koleksi->id) }}"
                                       class="btn btn-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-center text-muted small mt-4">
            © {{ date('Y') }} Museum Indonesia. Panel Administrator.
        </div>

    </main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }

    new DataTable('#tabelKoleksi', {
        order: [[0, 'desc']],
        columnDefs: [{ targets: [1, 7], orderable: false, searchable: false }],
        language: { url: 'https://cdn.datatables.net/plug-ins/2.1.8/i18n/id.json' }
    });
</script>

</body>
</html>
