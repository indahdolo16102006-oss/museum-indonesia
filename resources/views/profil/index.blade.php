<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Museum | Museum Indonesia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --maroon: #390d18;
            --maroon-light: #702638;
            --gold: #d9b56d;
            --cream: #f8f4ed;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #faf8f5;
            color: #382d2e;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            background: rgba(49, 9, 19, .97);
            padding: 17px 0;
            box-shadow: 0 5px 25px rgba(0,0,0,.15);
        }

        .navbar-brand {
            color: var(--gold) !important;
            font-family: 'Playfair Display', serif;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 21px;
        }

        .navbar-brand small {
            display: block;
            font-family: 'Poppins', sans-serif;
            font-size: 9px;
            letter-spacing: 5px;
            text-align: center;
        }

        .navbar .nav-link {
            color: #f3e9e8 !important;
            font-size: 12px;
            margin: 0 8px;
            transition: .25s;
        }

        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--gold) !important;
        }

        .btn-admin {
            border: 1px solid var(--gold);
            color: var(--gold);
            border-radius: 30px;
            padding: 9px 19px;
            font-size: 11px;
            text-decoration: none;
            transition: .25s;
        }

        .btn-admin:hover {
            background: var(--gold);
            color: var(--maroon);
        }

        .hero {
            min-height: 350px;
            display: flex;
            align-items: center;
            text-align: center;
            color: white;
            background:
                linear-gradient(rgba(39,7,16,.82), rgba(39,7,16,.88)),
                url('https://images.unsplash.com/photo-1564399579883-451a5d44ec08?auto=format&fit=crop&w=1800&q=85') center/cover;
        }

        .hero-content {
            max-width: 850px;
            margin: auto;
            padding: 65px 20px;
        }

        .eyebrow {
            color: var(--gold);
            letter-spacing: 5px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(38px, 6vw, 62px);
            font-weight: 800;
            margin: 17px 0;
        }

        .hero p {
            color: #e9dfe0;
            font-size: 13px;
            line-height: 1.9;
        }

        .gold-line {
            width: 75px;
            height: 3px;
            background: var(--gold);
            margin: 22px auto;
        }

        .section {
            padding: 75px 0;
        }

        .section-title {
            color: var(--maroon);
            font-family: 'Playfair Display', serif;
            font-size: clamp(27px, 4vw, 38px);
            font-weight: 800;
        }

        .section-subtitle {
            color: #9a8584;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .museum-photo {
            width: 100%;
            max-height: 470px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 15px 15px 0 #eadcc5;
        }

        .photo-placeholder {
            min-height: 300px;
            background: linear-gradient(135deg, #3d101b, #793047);
            border-radius: 15px;
            display: grid;
            place-items: center;
            color: var(--gold);
            font-size: 75px;
        }

        .description {
            color: #726668;
            font-size: 13px;
            line-height: 2;
            white-space: pre-line;
        }

        .info-card {
            height: 100%;
            padding: 30px;
            background: white;
            border: 1px solid #eee5db;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(60,20,25,.04);
            transition: .3s;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(60,20,25,.09);
        }

        .info-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            background: #f5eae7;
            color: var(--maroon-light);
            border-radius: 13px;
            font-size: 22px;
            margin-bottom: 18px;
        }

        .info-card h4 {
            color: var(--maroon);
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            font-size: 21px;
            margin-bottom: 15px;
        }

        .info-card p {
            color: #786d6e;
            font-size: 12px;
            line-height: 2;
            white-space: pre-line;
            margin: 0;
        }

        .contact-section {
            background: linear-gradient(120deg, #350b16, #702638);
            color: white;
            padding: 65px 0;
        }

        .contact-section .section-title { color: white; }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-top: 25px;
        }

        .contact-item i {
            color: var(--gold);
            font-size: 22px;
        }

        .contact-item small {
            display: block;
            color: #d7c1c4;
            font-size: 10px;
            margin-bottom: 5px;
        }

        .contact-item span {
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        footer {
            background: #23070e;
            color: #c8b5b7;
            padding: 25px 0;
            text-align: center;
            font-size: 10px;
        }

        footer strong { color: var(--gold); }

        .back-top {
            position: fixed;
            right: 22px;
            bottom: 22px;
            width: 42px;
            height: 42px;
            display: none;
            place-items: center;
            background: var(--gold);
            color: var(--maroon);
            border: 0;
            border-radius: 50%;
            font-size: 18px;
            box-shadow: 0 5px 15px #0002;
            z-index: 1000;
        }

        @media(max-width: 767px) {
            .hero { min-height: 300px; }
            .section { padding: 50px 0; }
            .museum-photo { margin-bottom: 25px; }
            .btn-admin { display: inline-block; margin-top: 10px; }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">

        <a class="navbar-brand" href="{{ route('koleksi.index') }}">
            MUSEUM
            <small>INDONESIA</small>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('koleksi.index') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('koleksi.index') }}#koleksi">
                        Koleksi
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('profil.index') }}">
                        Tentang Museum
                    </a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a href="{{ route('login') }}" class="btn-admin">
                        <i class="bi bi-person-lock me-1"></i> Admin
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="eyebrow">Mengenal Warisan Budaya Indonesia</div>

        <h1>{{ $profil?->nama_museum ?? 'Museum Indonesia' }}</h1>

        <div class="gold-line"></div>

        <p>
            {{ $profil?->deskripsi ?? 'Tempat mengenal, menjaga, dan melestarikan kekayaan sejarah serta budaya Indonesia.' }}
        </p>
    </div>
</section>

@if($profil)

    <!-- SEJARAH -->
    <section class="section">
        <div class="container">

            <div class="text-center mb-5">
                <div class="section-subtitle">Tentang Kami</div>
                <h2 class="section-title mt-2">Mengenal Museum Kami</h2>
                <div class="gold-line"></div>
            </div>

            <div class="row align-items-center g-5">

                <div class="col-lg-5">
                    @if($profil->foto)
                        <img
                            src="{{ asset('storage/'.$profil->foto) }}"
                            class="museum-photo"
                            alt="Foto {{ $profil->nama_museum }}">
                    @else
                        <div class="photo-placeholder">
                            <i class="bi bi-bank"></i>
                        </div>
                    @endif
                </div>

                <div class="col-lg-7">
                    <div class="section-subtitle">Sejarah Museum</div>

                    <h2 class="section-title mb-4">
                        {{ $profil->nama_museum }}
                    </h2>

                    <p class="description">
                        {{ $profil->sejarah ?: 'Informasi sejarah museum belum tersedia.' }}
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- VISI MISI -->
    <section class="section" style="background:#f2ede6;">
        <div class="container">

            <div class="text-center mb-5">
                <div class="section-subtitle">Tujuan dan Arah</div>
                <h2 class="section-title mt-2">Visi dan Misi</h2>
                <div class="gold-line"></div>
            </div>

            <div class="row g-4">

                <div class="col-md-6">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="bi bi-eye"></i>
                        </div>

                        <h4>Visi Museum</h4>

                        <p>
                            {{ $profil->visi ?: 'Informasi visi museum belum tersedia.' }}
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="bi bi-bullseye"></i>
                        </div>

                        <h4>Misi Museum</h4>

                        <p>
                            {{ $profil->misi ?: 'Informasi misi museum belum tersedia.' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section class="contact-section">
        <div class="container">

            <div class="text-center mb-4">
                <div class="eyebrow">Hubungi Kami</div>
                <h2 class="section-title mt-2">Informasi Museum</h2>
                <div class="gold-line"></div>
            </div>

            <div class="row justify-content-center">

                @if($profil->alamat)
                    <div class="col-md-4">
                        <div class="contact-item">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <small>Alamat</small>
                                <span>{{ $profil->alamat }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if($profil->email)
                    <div class="col-md-4">
                        <div class="contact-item">
                            <i class="bi bi-envelope"></i>
                            <div>
                                <small>Email</small>
                                <span>{{ $profil->email }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if($profil->telepon)
                    <div class="col-md-4">
                        <div class="contact-item">
                            <i class="bi bi-telephone"></i>
                            <div>
                                <small>Telepon</small>
                                <span>{{ $profil->telepon }}</span>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </section>

@else

    <section class="section text-center">
        <div class="container">
            <i class="bi bi-bank display-1" style="color:#8b6234;"></i>
            <h2 class="section-title mt-4">Profil Museum Belum Tersedia</h2>
            <p class="description">
                Informasi museum sedang disiapkan oleh administrator.
            </p>
            <a href="{{ route('koleksi.index') }}" class="btn-admin d-inline-block mt-3">
                Kembali ke Beranda
            </a>
        </div>
    </section>

@endif

<!-- FOOTER -->
<footer>
    <div class="container">
        © {{ date('Y') }}
        <strong>{{ $profil?->nama_museum ?? 'Museum Indonesia' }}</strong>.
        Menjaga Warisan, Mengenal Sejarah.
    </div>
</footer>

<button class="back-top" id="backTop" onclick="scrollToTop()">
    <i class="bi bi-arrow-up"></i>
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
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

    // Animasi kemunculan bagian halaman
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('.info-card, .museum-photo').forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(20px)';
        item.style.transition = 'opacity .7s ease, transform .7s ease';
        observer.observe(item);
    });
</script>

</body>
</html>
