<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Koleksi - Museum Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#100d0e; color:white; font-family:Arial,sans-serif; }
        .sidebar { min-height:100vh; background:#260d13; padding:25px 18px; }
        .sidebar h4,.page-title { color:#d8b36a; font-weight:bold; }
        .sidebar a { display:block; color:#eee; text-decoration:none; padding:12px; border-radius:8px; margin-bottom:8px; }
        .sidebar a:hover,.sidebar a.active { background:#541d2b; color:#e8c477; }
        .content { padding:35px; }
        .detail-card { background:#21191b; border:1px solid #493037; border-radius:14px; padding:28px; }
        .detail-card img { width:100%; max-height:380px; object-fit:cover; border-radius:10px; }
        .detail-label { color:#d8b36a; font-weight:bold; }
    </style>
</head>
<body>
<div class="container-fluid">
<div class="row">
    <aside class="col-md-2 sidebar">
        <h4>MUSEUM<br>INDONESIA</h4>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.koleksi.index') }}" class="active">Data Koleksi</a>
        <a href="{{ route('admin.profil.edit') }}">Profil Museum</a>
        <a href="{{ route('laporan.pdf') }}">Laporan PDF</a>
    </aside>

    <main class="col-md-10 content">
        <h2 class="page-title">Detail Koleksi</h2>
        <p class="text-secondary mb-4">Informasi lengkap koleksi museum.</p>

        <div class="detail-card">
            @if($koleksi->gambar)
                <img src="{{ asset('storage/'.$koleksi->gambar) }}" alt="{{ $koleksi->nama_koleksi }}" class="mb-4">
            @endif

            <h3 class="page-title">{{ $koleksi->nama_koleksi }}</h3>
            <hr class="border-secondary">

            <p><span class="detail-label">ID Koleksi:</span> {{ $koleksi->id }}</p>
            <p><span class="detail-label">Tahun:</span> {{ $koleksi->tahun ?? '-' }}</p>
            <p><span class="detail-label">Kategori:</span> {{ $koleksi->kategori }}</p>
            <p><span class="detail-label">Lokasi Penyimpanan:</span> {{ $koleksi->lokasi_penyimpanan }}</p>
            <p><span class="detail-label">Asal Koleksi:</span> {{ $koleksi->asal_koleksi }}</p>

            <a href="{{ route('admin.koleksi.index') }}" class="btn btn-secondary mt-3">Kembali</a>
            <a href="{{ route('admin.koleksi.edit',$koleksi->id) }}" class="btn btn-warning mt-3">Edit Koleksi</a>
        </div>
    </main>
</div>
</div>
</body>
</html>
