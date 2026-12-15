<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Indonesia | Jelajahi Sejarah Nusantara</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --dark: #10090c;
            --maroon: #310f19;
            --maroon-light: #571d2b;
            --gold: #d5ad6a;
            --cream: #f5ead8;
            --muted: #b9aeb0;
        }

        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--dark);
            color: var(--cream);
            font-family: 'Poppins', sans-serif;
        }

        a { text-decoration: none; }

        /* NAVBAR */
        .navbar {
            background: rgba(16, 9, 12, .94);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(213,173,106,.2);
            padding: 18px 0;
        }

        .navbar-brand {
            color: var(--gold) !important;
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .nav-link {
            color: #eee2df !important;
            font-size: 12px;
            margin-left: 18px;
            transition: .3s;
        }

        .nav-link:hover { color: var(--gold) !important; }

        .btn-gold {
            background: var(--gold);
            color: #211319;
            border: 1px solid var(--gold);
            border-radius: 4px;
            padding: 12px 23px;
            font-size: 12px;
            font-weight: 700;
            transition: .3s;
        }

        .btn-gold:hover {
            background: #f0d29c;
            color: #211319;
            transform: translateY(-3px);
        }

        /* HERO */
        .hero {
            min-height: 690px;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
            background:
                linear-gradient(90deg, rgba(12,6,8,.96) 0%, rgba(25,8,13,.78) 48%, rgba(15,7,10,.25) 100%),
                url('https://images.unsplash.com/photo-1566127992631-137a642a90f4?auto=format&fit=crop&w=2000&q=90');
            background-size: cover;
            background-position: center;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: auto 0 0;
            height: 140px;
            background: linear-gradient(transparent, var(--dark));
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 750px;
            padding: 110px 0 150px;
        }

        .hero-label {
            color: var(--gold);
            letter-spacing: 5px;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(45px, 7vw, 82px);
            line-height: 1.12;
            font-weight: 700;
            margin: 25px 0;
        }

        .hero h1 span { color: var(--gold); }

        .hero p {
            max-width: 570px;
            color: #e0d3d2;
            font-size: 14px;
            line-height: 2;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 30px;
        }

        .btn-outline-gold {
            color: var(--gold);
            border: 1px solid var(--gold);
            padding: 12px 23px;
            font-size: 12px;
            border-radius: 4px;
            transition: .3s;
        }

        .btn-outline-gold:hover {
            background: var(--gold);
            color: var(--dark);
        }

        .hero-note {
            margin-top: 55px;
            color: #c7b7b7;
            font-size: 11px;
            letter-spacing: 2px;
        }

        /* STATISTIK */
        .stats {
            padding: 25px 0;
            background: #241017;
            border-top: 1px solid rgba(213,173,106,.2);
            border-bottom: 1px solid rgba(213,173,106,.2);
        }

        .stat-item {
            text-align: center;
            padding: 15px;
        }

        .stat-item h3 {
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            margin-bottom: 5px;
        }

        .stat-item p {
            color: var(--muted);
            font-size: 10px;
            letter-spacing: 2px;
            margin: 0;
            text-transform: uppercase;
        }

        /* SECTION */
        .section { padding: 100px 0; }

        .section-label {
            color: var(--gold);
            letter-spacing: 4px;
            font-size: 10px;
            font-weight: 700;
        }

        .section-title {
            color: var(--cream);
            font-family: 'Playfair Display', serif;
            font-size: clamp(30px, 4vw, 45px);
            font-weight: 700;
            margin-top: 12px;
        }

        .section-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.9;
        }

        /* TENTANG MUSEUM - FOTO BAYANGAN */
        .intro-section {
            position: relative;
            isolation: isolate;
            overflow: hidden;
            background: linear-gradient(135deg, #160c10, #241017);
        }

        .intro-section::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -2;
            background:
                url('https://images.unsplash.com/photo-1566127992631-137a642a90f4?auto=format&fit=crop&w=1800&q=90')
                center 45% / cover no-repeat;
            opacity: .20;
            filter: grayscale(35%);
        }

        .intro-section::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background:
                linear-gradient(90deg, rgba(16,9,12,.90), rgba(30,12,19,.82)),
                radial-gradient(circle at 50% 20%, rgba(87,29,43,.28), transparent 65%);
            pointer-events: none;
        }

        .intro-content {
            max-width: 900px;
            margin: 0 auto;
            padding: 15px 10px;
            text-align: center;
        }

        .intro-icon {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            color: var(--gold);
            font-size: 27px;
            border: 1px solid rgba(213,173,106,.5);
            border-radius: 50%;
            margin: 0 auto 25px;
            background: rgba(213,173,106,.08);
        }

        .intro-content .section-title {
            font-size: clamp(32px, 4vw, 48px);
            line-height: 1.2;
        }

        .intro-content p {
            max-width: 780px;
            margin: 20px auto 0;
            color: #e0d3d2;
            font-size: 13px;
            line-height: 2.1;
        }

        .about-features {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 32px;
        }

        .about-feature {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-height: 65px;
            padding: 14px;
            background: rgba(16,9,12,.55);
            border: 1px solid rgba(213,173,106,.28);
            border-radius: 5px;
            transition: .3s;
        }

        .about-feature:hover {
            background: rgba(213,173,106,.12);
            border-color: var(--gold);
            transform: translateY(-4px);
        }

        .about-feature i {
            color: var(--gold);
            font-size: 22px;
        }

        .about-feature span {
            color: var(--cream);
            font-size: 11px;
            font-weight: 500;
        }

        .about-bottom {
            margin-top: 85px;
            padding-top: 55px;
            border-top: 1px solid rgba(213,173,106,.25);
        }

        .about-card {
            height: 100%;
            padding: 35px;
            background: linear-gradient(145deg, rgba(41,21,30,.94), rgba(26,13,18,.94));
            border: 1px solid rgba(213,173,106,.25);
            border-radius: 7px;
            transition: .35s;
        }

        .about-card:hover {
            transform: translateY(-7px);
            border-color: var(--gold);
            box-shadow: 0 15px 35px rgba(0,0,0,.25);
        }

        .about-card i {
            color: var(--gold);
            font-size: 30px;
            margin-bottom: 20px;
        }

        .about-card h4 {
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 17px;
        }

        .about-card p,
        .about-card li {
            color: #c9babe;
            font-size: 12px;
            line-height: 2;
        }

        .about-card ul {
            padding-left: 18px;
            margin-bottom: 0;
        }

        /* KOLEKSI */
        .collection-section { background: var(--dark); }

        .collection-card {
            height: 100%;
            overflow: hidden;
            background: #211319;
            border: 1px solid #44232c;
            border-radius: 6px;
            transition: .35s;
        }

        .collection-card:hover {
            transform: translateY(-9px);
            border-color: var(--gold);
            box-shadow: 0 15px 35px rgba(0,0,0,.35);
        }

        .collection-image {
            height: 250px;
            width: 100%;
            object-fit: cover;
            transition: .5s;
        }

        .collection-card:hover .collection-image {
            transform: scale(1.05);
        }

        .image-wrapper {
            overflow: hidden;
            position: relative;
        }

        .no-image {
            height: 250px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--gold);
            background: #38212a;
            font-size: 13px;
        }

        .card-body { padding: 24px; }

        .badge-category {
            display: inline-block;
            background: #49202b;
            color: var(--gold);
            border: 1px solid #75404d;
            padding: 7px 12px;
            font-size: 9px;
            letter-spacing: 1px;
            border-radius: 2px;
        }

        .collection-card h5 {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--cream);
            margin: 16px 0 12px;
        }

        .collection-card p {
            color: var(--muted);
            font-size: 11px;
        }

        .btn-detail {
            display: inline-block;
            color: var(--gold);
            border-bottom: 1px solid var(--gold);
            font-size: 11px;
            padding-bottom: 5px;
            margin-top: 8px;
            transition: .3s;
        }

        .btn-detail:hover {
            color: white;
            border-color: white;
        }

        .search-box {
            background: #211319;
            border: 1px solid #56313c;
            color: white;
            padding: 14px;
            font-size: 12px;
        }

        .search-box:focus {
            background: #211319;
            color: white;
            border-color: var(--gold);
            box-shadow: none;
        }

        .search-box::placeholder { color: #a99a9e; }

        .pagination .page-link {
            background: #211319;
            color: var(--gold);
            border-color: #56313c;
            font-size: 12px;
        }

        .pagination .active .page-link {
            background: var(--gold);
            color: #211319;
            border-color: var(--gold);
        }

        /* BANNER */
        .quote-section {
            padding: 90px 0;
            text-align: center;
            background:
                linear-gradient(rgba(39,10,19,.91), rgba(39,10,19,.94)),
                url('https://images.unsplash.com/photo-1577083552431-6e5fd01aa342?auto=format&fit=crop&w=1800&q=85') center/cover;
            border-top: 1px solid rgba(213,173,106,.2);
            border-bottom: 1px solid rgba(213,173,106,.2);
        }

        .quote-section h2 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(28px, 4vw, 44px);
            color: var(--gold);
        }

        .quote-section p {
            max-width: 700px;
            margin: 20px auto 30px;
            color: #e2d4d5;
            font-size: 13px;
            line-height: 2;
        }

        /* FOOTER */
        footer {
            background: #0b0709;
            padding: 65px 0 25px;
            border-top: 1px solid #43232d;
        }

        footer h4 {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            letter-spacing: 2px;
        }

        footer p, footer a {
            color: #b9aaad;
            font-size: 11px;
            line-height: 2;
        }

        footer a:hover { color: var(--gold); }

        .footer-bottom {
            border-top: 1px solid #38232a;
            margin-top: 35px;
            padding-top: 20px;
            color: #85777b;
            font-size: 10px;
        }

        /* ANIMASI */
        .fade-up {
            opacity: 0;
            transform: translateY(25px);
            transition: .8s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .back-top {
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 43px;
            height: 43px;
            display: none;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: var(--gold);
            color: var(--dark);
            z-index: 1000;
        }

        @media(max-width: 767px) {
            .hero { min-height: 600px; }
            .hero-content { padding: 90px 15px 130px; }
            .section { padding: 70px 0; }

            .about-features {
                grid-template-columns: repeat(2, 1fr);
            }

            .about-bottom {
                margin-top: 50px;
                padding-top: 35px;
            }

            .about-card { padding: 25px; }
            .nav-link { margin-left: 0; }
            .collection-image, .no-image { height: 220px; }
        }

        @media(max-width: 420px) {
            .about-features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('koleksi.index') }}">
            <i class="bi bi-bank me-2"></i>MUSEUM INDONESIA
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('koleksi.index') }}">BERANDA</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">TENTANG</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#koleksi">KOLEKSI</a>
                </li>
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    @if(auth()->check())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-gold">
                            Dashboard Admin
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-gold">
                            <i class="bi bi-person-lock me-1"></i> Login Admin
                        </a>
                    @endif
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="hero-content fade-up">
            <div class="hero-label">
                <i class="bi bi-stars me-2"></i>Warisan Sejarah dan Budaya Nusantara
            </div>

            <h1>
                Menelusuri Masa Lalu,<br>
                <span>Menjaga Warisan</span>
            </h1>

            <p>
                Selamat datang di Museum Indonesia. Temukan kisah di balik
                peninggalan bersejarah, kekayaan seni, dan budaya Nusantara
                yang menjadi bagian dari identitas bangsa.
            </p>

            <div class="hero-actions">
                <a href="#koleksi" class="btn btn-gold">
                    Jelajahi Koleksi <i class="bi bi-arrow-right ms-2"></i>
                </a>
                <a href="#tentang" class="btn-outline-gold">
                    Tentang Museum
                </a>
            </div>

            <div class="hero-note">
                <i class="bi bi-geo-alt me-2"></i>INDONESIA • SEJARAH • BUDAYA
            </div>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="stats">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-4 stat-item">
                <h3>{{ $koleksis->total() }}+</h3>
                <p>Koleksi Museum</p>
            </div>
            <div class="col-6 col-md-4 stat-item">
                <h3>17.000+</h3>
                <p>Pulau Nusantara</p>
            </div>
            <div class="col-12 col-md-4 stat-item">
                <h3>Beragam</h3>
                <p>Warisan Budaya</p>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG MUSEUM -->
<section class="section intro-section" id="tentang">
    <div class="container">

        <div class="row justify-content-center fade-up">
            <div class="col-lg-10">
                <div class="intro-content">

                    <div class="intro-icon">
                        <i class="bi bi-bank"></i>
                    </div>

                    <div class="section-label">
                        TENTANG MUSEUM INDONESIA
                    </div>

                    <h2 class="section-title">
                        Mengenal Sejarah,
                        <span style="color:var(--gold)">Menjaga Warisan</span>
                    </h2>

                    <p>
                        Museum Indonesia merupakan ruang untuk mengenal,
                        mempelajari, dan menghargai kekayaan sejarah serta
                        budaya Nusantara.
                    </p>

                    <p>
                        Melalui berbagai koleksi bersejarah, pengunjung dapat
                        melihat jejak perjalanan bangsa dari masa ke masa.
                        Setiap peninggalan memiliki cerita dan nilai tersendiri
                        yang penting untuk dijaga dan diwariskan.
                    </p>

                    <div class="about-features">
                        <div class="about-feature">
                            <i class="bi bi-hourglass-split"></i>
                            <span>Sejarah Nusantara</span>
                        </div>

                        <div class="about-feature">
                            <i class="bi bi-palette"></i>
                            <span>Kekayaan Budaya</span>
                        </div>

                        <div class="about-feature">
                            <i class="bi bi-book"></i>
                            <span>Sarana Edukasi</span>
                        </div>

                        <div class="about-feature">
                            <i class="bi bi-shield-check"></i>
                            <span>Pelestarian Warisan</span>
                        </div>
                    </div>

                    <a href="#koleksi" class="btn btn-gold mt-4">
                        Jelajahi Koleksi
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                </div>
            </div>
        </div>

        <!-- VISI DAN MISI -->
        <div class="about-bottom fade-up">

            <div class="text-center mb-5">
                <div class="section-label">TUJUAN KAMI</div>

                <h2 class="section-title">Visi dan Misi</h2>

                <p class="section-description">
                    Komitmen dalam mengenalkan dan menjaga kekayaan
                    sejarah serta budaya Indonesia.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="about-card">
                        <i class="bi bi-eye"></i>
                        <h4>Visi</h4>
                        <p>
                            Menjadi media informasi dan edukasi yang
                            memperkenalkan kekayaan sejarah serta budaya
                            Indonesia kepada masyarakat luas.
                        </p>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="about-card">
                        <i class="bi bi-bullseye"></i>
                        <h4>Misi</h4>
                        <ul>
                            <li>Menyediakan informasi koleksi sejarah dan budaya.</li>
                            <li>Meningkatkan pengetahuan masyarakat tentang warisan Nusantara.</li>
                            <li>Mendukung pelestarian peninggalan budaya Indonesia.</li>
                            <li>Memanfaatkan teknologi sebagai sarana edukasi.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- KOLEKSI -->
<section class="section collection-section" id="koleksi">
    <div class="container">

        <div class="text-center mb-5 fade-up">
            <div class="section-label">JELAJAHI KEKAYAAN NUSANTARA</div>
            <h2 class="section-title">Koleksi Museum</h2>
            <p class="section-description">
                Kenali berbagai peninggalan sejarah dan budaya yang menyimpan
                cerita perjalanan Indonesia.
            </p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- PENCARIAN -->
        <form action="{{ route('koleksi.index') }}#koleksi" method="GET" class="mb-5">
            <div class="input-group">
                <input type="text"
                       name="cari"
                       class="form-control search-box"
                       placeholder="Cari nama, kategori, atau asal koleksi..."
                       value="{{ request('cari') }}">

                <button type="submit" class="btn btn-gold">
                    <i class="bi bi-search me-1"></i> Cari
                </button>

                @if(request('cari'))
                    <a href="{{ route('koleksi.index') }}" class="btn btn-secondary">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- KARTU KOLEKSI -->
        <div class="row g-4">
            @forelse($koleksis as $koleksi)
                <div class="col-lg-4 col-md-6 fade-up">
                    <div class="collection-card">

                        <div class="image-wrapper">
                            @if($koleksi->gambar)
                                <img src="{{ asset('storage/'.$koleksi->gambar) }}"
                                     class="collection-image"
                                     alt="{{ $koleksi->nama_koleksi }}"
                                     loading="lazy">
                            @else
                                <div class="no-image">
                                    <i class="bi bi-image me-2"></i>
                                    Gambar belum tersedia
                                </div>
                            @endif
                        </div>

                        <div class="card-body">
                            <span class="badge-category">
                                {{ $koleksi->kategori }}
                            </span>

                            <h5>{{ $koleksi->nama_koleksi }}</h5>

                            <p>
                                <i class="bi bi-calendar3 me-2"></i>
                                Tahun: {{ $koleksi->tahun ?? '-' }}
                            </p>

                            <a href="{{ route('koleksi.show', $koleksi->id) }}"
                               class="btn-detail">
                                LIHAT DETAIL
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bi bi-search display-4" style="color:var(--gold)"></i>
                    <h5 class="mt-3" style="color:var(--gold)">Koleksi tidak ditemukan</h5>
                    <p class="section-description">
                        Coba gunakan kata kunci pencarian yang lain.
                    </p>
                    <a href="{{ route('koleksi.index') }}" class="btn btn-gold">
                        Tampilkan Semua Koleksi
                    </a>
                </div>
            @endforelse
        </div>

        <!-- PAGINATION -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-5">
            <small class="text-secondary">
                Menampilkan {{ $koleksis->firstItem() ?? 0 }}
                sampai {{ $koleksis->lastItem() ?? 0 }}
                dari {{ $koleksis->total() }} koleksi
            </small>

            {{ $koleksis->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

<!-- AJAKAN -->
<section class="quote-section">
    <div class="container fade-up">
        <div class="section-label mb-3">WARISAN UNTUK GENERASI</div>

        <h2>Sejarah Bukan Sekadar Masa Lalu</h2>

        <p>
            Sejarah adalah bagian dari identitas kita. Dengan mengenal dan
            menjaga warisan budaya, kita turut melestarikan cerita bangsa
            untuk generasi yang akan datang.
        </p>

        <a href="#koleksi" class="btn btn-gold">
            Jelajahi Koleksi
            <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h4><i class="bi bi-bank me-2"></i>MUSEUM INDONESIA</h4>
                <p class="mt-3">
                    Ruang untuk mengenal sejarah, menghargai budaya,
                    dan menjaga warisan Nusantara.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h6 style="color:var(--gold)">NAVIGASI</h6>
                <p><a href="{{ route('koleksi.index') }}">Beranda</a></p>
                <p><a href="#tentang">Tentang</a></p>
                <p><a href="#koleksi">Koleksi</a></p>
            </div>

            <div class="col-6 col-lg-3">
                <h6 style="color:var(--gold)">INFORMASI</h6>
                <p><a href="{{ route('login') }}">Login Admin</a></p>
                <p><a href="#tentang">Tentang Kami</a></p>
            </div>
        </div>

        <div class="footer-bottom text-center">
            &copy; {{ date('Y') }} Museum Indonesia. All Rights Reserved.
        </div>
    </div>
</footer>

<button class="back-top" id="backTop" onclick="scrollToTop()">
    <i class="bi bi-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Animasi ketika bagian halaman terlihat
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.fade-up').forEach(element => {
        observer.observe(element);
    });

    // Tombol kembali ke atas
    const backTop = document.getElementById('backTop');

    window.addEventListener('scroll', function() {
        backTop.style.display = window.scrollY > 350 ? 'grid' : 'none';
    });

    function scrollToTop() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }
</script>

</body>
</html>