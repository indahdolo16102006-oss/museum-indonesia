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
            --maroon: #45101b;
            --maroon2: #702536;
            --gold: #d9b56d;
            --background: #f4f1ed;
        }

        * { box-sizing: border-box; }

        body {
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

        .hero {
            background: linear-gradient(110deg, #3b0d18, #74283a);
            color: white;
            border-radius: 18px;
            padding: 27px 30px;
            margin: 25px 0;
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '✦';
            position: absolute;
            right: 35px;
            top: -35px;
            color: rgba(217,181,109,.15);
            font-size: 150px;
        }

        .hero h4 {
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            position: relative;
            z-index: 1;
        }

        .hero p {
            color: #eadfe0;
            font-size: 12px;
            margin: 7px 0 0;
            position: relative;
            z-index: 1;
        }

        .form-card {
            background: white;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 8px 30px rgba(45,10,20,.055);
            border: 1px solid #eee7e1;
            margin-bottom: 25px;
        }

        .section-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 20px;
            margin-bottom: 24px;
            border-bottom: 1px solid #eee8e5;
        }

        .section-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #f5e9e8;
            color: var(--maroon);
            font-size: 20px;
        }

        .section-heading h5 {
            color: var(--maroon);
            font-weight: 700;
            font-size: 16px;
            margin: 0;
        }

        .section-heading p {
            color: #998e8e;
            font-size: 11px;
            margin: 4px 0 0;
        }

        .form-label {
            color: #514448;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control {
            border: 1px solid #e7dede;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 12px;
            background: #fffdfc;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(217,181,109,.15);
        }

        textarea.form-control {
            min-height: 115px;
            resize: vertical;
        }

        .field-help {
            color: #9b9091;
            font-size: 10px;
            margin-top: 6px;
        }

        .current-photo {
            width: 100%;
            max-height: 270px;
            object-fit: cover;
            border-radius: 12px;
            background: #f4f0eb;
            padding: 5px;
        }

        .photo-box {
            background: #fffdf9;
            border: 1px solid #eadfd6;
            border-radius: 14px;
            padding: 15px;
            margin-bottom: 18px;
        }

        .upload-area {
            border: 2px dashed #d8c5b3;
            background: linear-gradient(145deg, #fffdf9, #f9f3eb);
            border-radius: 15px;
            padding: 25px 20px;
            text-align: center;
        }

        .upload-icon {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            margin: 0 auto 13px;
            background: #f0e2d2;
            color: #8b6234;
            font-size: 27px;
        }

        .upload-area h6 {
            color: var(--maroon);
            font-weight: 700;
            font-size: 13px;
        }

        .upload-area p {
            color: #95898a;
            font-size: 11px;
        }

        .upload-area input {
            max-width: 420px;
            margin: 12px auto 0;
            background: white;
        }

        .preview-container {
            display: none;
            margin-top: 18px;
            padding: 14px;
            border-radius: 13px;
            background: white;
            border: 1px solid #eadfd6;
        }

        .preview-container img {
            width: 100%;
            max-height: 280px;
            object-fit: contain;
            border-radius: 9px;
            background: #f4f0eb;
        }

        .preview-caption {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            margin-top: 12px;
            font-size: 11px;
            color: #75696a;
        }

        .remove-image {
            color: #ad3540;
            background: #fbecee;
            border: 0;
            border-radius: 7px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 600;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 25px;
        }

        .btn-save {
            background: linear-gradient(110deg, #c69b53, #e2c17f);
            color: #351019;
            border: 0;
            border-radius: 9px;
            padding: 12px 23px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-save:hover { background: #e8c986; }

        .btn-back {
            background: #f2eeee;
            color: var(--maroon);
            border: 0;
            border-radius: 9px;
            padding: 12px 20px;
            font-size: 12px;
            font-weight: 700;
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
            color: #a59a9a;
            text-align: center;
            font-size: 10px;
            padding: 15px;
        }

        @media(max-width: 767px) {
            .sidebar { display: none; min-height: auto; }
            .sidebar.show { display: block; }
            .mobile-toggle { display: inline-block; }
            .content { padding: 20px 15px; }
            .form-card { padding: 20px; }
            .hero { padding: 23px 20px; }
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

        <a href="{{ route('admin.koleksi.index') }}">
            <i class="bi bi-collection-fill"></i> Data Koleksi
        </a>

        <a href="{{ route('admin.profil.edit') }}" class="active">
            <i class="bi bi-building"></i> Profil Museum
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

        <div class="top-label">Panel Administrator / Profil Museum</div>
        <h1 class="page-title">Profil Museum</h1>
        <p class="subtitle">Kelola informasi dan identitas Museum Indonesia.</p>

        <div class="hero">
            <h4><i class="bi bi-bank me-2"></i>Identitas Museum Indonesia</h4>
            <p>Perkenalkan sejarah, visi, misi, dan informasi museum kepada pengunjung.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger rounded-3">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profil.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <!-- IDENTITAS -->
            <div class="form-card">

                <div class="section-heading">
                    <div class="section-icon"><i class="bi bi-info-circle"></i></div>
                    <div>
                        <h5>Identitas Museum</h5>
                        <p>Informasi dasar tentang museum.</p>
                    </div>
                </div>

                <div class="row g-4">

                    <div class="col-12">
                        <label class="form-label">Nama Museum</label>
                        <input type="text"
                               name="nama_museum"
                               class="form-control"
                               value="{{ old('nama_museum', $profil->nama_museum ?? '') }}"
                               placeholder="Masukkan nama museum"
                               required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi Museum</label>
                        <textarea name="deskripsi"
                                  class="form-control"
                                  placeholder="Ceritakan secara singkat tentang museum">{{ old('deskripsi', $profil->deskripsi ?? '') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Sejarah Museum</label>
                        <textarea name="sejarah"
                                  class="form-control"
                                  placeholder="Tuliskan sejarah berdirinya museum">{{ old('sejarah', $profil->sejarah ?? '') }}</textarea>
                    </div>

                </div>
            </div>

            <!-- VISI MISI -->
            <div class="form-card">

                <div class="section-heading">
                    <div class="section-icon"><i class="bi bi-bullseye"></i></div>
                    <div>
                        <h5>Visi dan Misi</h5>
                        <p>Arah dan tujuan pengelolaan museum.</p>
                    </div>
                </div>

                <div class="row g-4">

                    <div class="col-12">
                        <label class="form-label">Visi Museum</label>
                        <textarea name="visi"
                                  class="form-control"
                                  placeholder="Tuliskan visi museum">{{ old('visi', $profil->visi ?? '') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Misi Museum</label>
                        <textarea name="misi"
                                  class="form-control"
                                  placeholder="Tuliskan misi museum">{{ old('misi', $profil->misi ?? '') }}</textarea>
                    </div>

                </div>
            </div>

            <!-- KONTAK -->
            <div class="form-card">

                <div class="section-heading">
                    <div class="section-icon"><i class="bi bi-telephone"></i></div>
                    <div>
                        <h5>Informasi Kontak</h5>
                        <p>Informasi yang dapat dihubungi pengunjung.</p>
                    </div>
                </div>

                <div class="row g-4">

                    <div class="col-12">
                        <label class="form-label">Alamat Museum</label>
                        <input type="text"
                               name="alamat"
                               class="form-control"
                               value="{{ old('alamat', $profil->alamat ?? '') }}"
                               placeholder="Masukkan alamat museum">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $profil->email ?? '') }}"
                               placeholder="contoh@email.com">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text"
                               name="telepon"
                               class="form-control"
                               value="{{ old('telepon', $profil->telepon ?? '') }}"
                               placeholder="Masukkan nomor telepon">
                    </div>

                </div>
            </div>

            <!-- FOTO -->
            <div class="form-card">

                <div class="section-heading">
                    <div class="section-icon"><i class="bi bi-images"></i></div>
                    <div>
                        <h5>Foto Museum</h5>
                        <p>Gunakan foto bangunan atau suasana museum.</p>
                    </div>
                </div>

                @if(!empty($profil?->foto))
                    <div class="photo-box">
                        <label class="form-label">Foto Saat Ini</label>
                        <img src="{{ asset('storage/'.$profil->foto) }}"
                             class="current-photo"
                             alt="Foto Museum">
                    </div>
                @endif

                <div class="upload-area">

                    <div class="upload-icon">
                        <i class="bi bi-cloud-arrow-up"></i>
                    </div>

                    <h6>Ganti Foto Museum</h6>
                    <p>Format JPG, JPEG, PNG atau WEBP. Maksimal 2 MB.</p>

                    <input type="file"
                           name="foto"
                           id="foto"
                           class="form-control"
                           accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                    <div class="preview-container" id="previewContainer">
                        <img id="preview" alt="Preview foto museum">

                        <div class="preview-caption">
                            <span id="fileName"></span>
                            <button type="button" class="remove-image" id="removeImage">
                                <i class="bi bi-trash me-1"></i>Batalkan foto baru
                            </button>
                        </div>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-circle me-1"></i> Simpan Profil Museum
                    </button>
                </div>

            </div>

        </form>

        <div class="footer">
            © {{ date('Y') }} Museum Indonesia · Panel Administrator
        </div>

    </main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }

    const inputFoto = document.getElementById('foto');
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('previewContainer');
    const fileName = document.getElementById('fileName');
    const removeImage = document.getElementById('removeImage');

    let previewUrl = null;

    inputFoto.addEventListener('change', function() {
        const file = this.files[0];

        if (!file) return;

        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Pilih gambar dengan format JPG, PNG, atau WEBP.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            return;
        }

        if (previewUrl) URL.revokeObjectURL(previewUrl);

        previewUrl = URL.createObjectURL(file);
        preview.src = previewUrl;
        fileName.textContent = file.name;
        previewContainer.style.display = 'block';
    });

    removeImage.addEventListener('click', function() {
        inputFoto.value = '';
        previewContainer.style.display = 'none';

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        preview.removeAttribute('src');
    });
</script>

</body>
</html>
