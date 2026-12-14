<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $koleksi->nama_koleksi }} | Museum Indonesia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #100d0e;
            color: #f5eeee;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #260d13;
            border-bottom: 1px solid #58313a;
            padding: 16px 0;
        }

        .navbar-brand {
            color: #e4bd78 !important;
            font-weight: bold;
            letter-spacing: 4px;
        }

        .detail-section {
            padding: 65px 0;
        }

        .detail-card {
            background: #21191b;
            border: 1px solid #493037;
            border-radius: 14px;
            overflow: hidden;
        }

        .detail-image {
            width: 100%;
            height: 480px;
            object-fit: cover;
        }

        .no-image {
            height: 480px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #39252a;
            color: #c9a76c;
        }

        .detail-content {
            padding: 35px;
        }

        .page-label {
            color: #c49a58;
            letter-spacing: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        h1 {
            color: #e4bd78;
            font-weight: bold;
        }

        .category {
            display: inline-block;
            background: #57202c;
            color: #e4bd78;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 13px;
        }

        .info-row {
            border-bottom: 1px solid #493037;
            padding: 15px 0;
        }

        .info-label {
            color: #c49a58;
            font-weight: bold;
        }

        .info-value {
            color: #eee0e0;
        }

        .btn-gold {
            background: #c49a58;
            color: #21191b;
            border: none;
            font-weight: bold;
        }

        .btn-gold:hover {
            background: #e0bd80;
            color: #21191b;
        }

        footer {
            background: #10090b;
            padding: 30px 0;
            color: #c9bfc1;
            margin-top: 50px;
        }

        footer h5 {
            color: #e4bd78;
            letter-spacing: 3px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('koleksi.index') }}">
            MUSEUM INDONESIA
        </a>

        <a href="{{ route('koleksi.index') }}" class="btn btn-outline-light btn-sm">
            Kembali ke Beranda
        </a>
    </div>
</nav>

<!-- DETAIL KOLEKSI -->
<section class="detail-section">
    <div class="container">

        <div class="mb-4">
            <span class="page-label">JELAJAHI WARISAN SEJARAH</span>
            <h2 class="mt-2">Detail Koleksi</h2>
        </div>

        <div class="detail-card">

            <div class="row g-0">

                <!-- GAMBAR -->
                <div class="col-lg-6">
                    @if($koleksi->gambar)
                        <img src="{{ asset('storage/'.$koleksi->gambar) }}"
                             alt="{{ $koleksi->nama_koleksi }}"
                             class="detail-image">
                    @else
                        <div class="no-image">
                            Gambar belum tersedia
                        </div>
                    @endif
                </div>

                <!-- INFORMASI -->
                <div class="col-lg-6">
                    <div class="detail-content">

                        <span class="category">
                            {{ $koleksi->kategori }}
                        </span>

                        <h1 class="mt-4">
                            {{ $koleksi->nama_koleksi }}
                        </h1>

                        <p class="text-secondary mt-3">
                            Mengenal lebih dekat salah satu koleksi
                            bersejarah Museum Indonesia.
                        </p>

                        <div class="mt-4">

                            <div class="info-row">
                                <div class="info-label">ID Koleksi</div>
                                <div class="info-value">{{ $koleksi->id }}</div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Tahun</div>
                                <div class="info-value">
                                    {{ $koleksi->tahun ?? '-' }}
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Kategori</div>
                                <div class="info-value">
                                    {{ $koleksi->kategori }}
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Lokasi Penyimpanan</div>
                                <div class="info-value">
                                    {{ $koleksi->lokasi_penyimpanan }}
                                </div>
                            </div>

                            <div class="info-row">
                                <div class="info-label">Asal Koleksi</div>
                                <div class="info-value">
                                    {{ $koleksi->asal_koleksi }}
                                </div>
                            </div>

                        </div>

                        <a href="{{ route('koleksi.index') }}"
                           class="btn btn-gold mt-4 px-4 py-2">
                            Kembali ke Koleksi
                        </a>

                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">
        <h5>MUSEUM INDONESIA</h5>
        <p class="mb-0">
            Menjaga warisan sejarah dan budaya Indonesia.
        </p>
    </div>
</footer>

</body>
</html>
