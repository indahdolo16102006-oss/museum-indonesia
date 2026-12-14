<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Koleksi - MUSEUM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7f5f2;
        }
        .navbar {
            background: #5b1420;
        }
        .navbar-brand {
            color: white;
            font-weight: bold;
            letter-spacing: 3px;
        }
        .form-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,.08);
        }
        .btn-maroon {
            background: #5b1420;
            color: white;
        }
        .btn-maroon:hover {
            background: #3d0d15;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="container">
        <a class="navbar-brand text-decoration-none" href="/">MUSEUM</a>
        <a href="{{ route('koleksi.index') }}" class="btn btn-light btn-sm">
            Kembali
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="form-card">
                <h3 class="mb-2">Tambah Koleksi Museum</h3>
                <p class="text-muted mb-4">Masukkan informasi koleksi museum.</p>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('koleksi.store') }}" method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Gambar Koleksi</label>
                        <input type="file" name="gambar" class="form-control"
                               accept="image/*">
                        <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Koleksi</label>
                        <input type="text" name="nama_koleksi" class="form-control"
                               value="{{ old('nama_koleksi') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tahun</label>
                        <input type="number" name="tahun" class="form-control"
                               value="{{ old('tahun') }}" min="1000"
                               max="{{ date('Y') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <input type="text" name="kategori" class="form-control"
                               value="{{ old('kategori') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Lokasi Penyimpanan</label>
                        <input type="text" name="lokasi_penyimpanan" class="form-control"
                               value="{{ old('lokasi_penyimpanan') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Asal Koleksi</label>
                        <input type="text" name="asal_koleksi" class="form-control"
                               value="{{ old('asal_koleksi') }}" required>
                    </div>

                    <button type="submit" class="btn btn-maroon">
                        Simpan Koleksi
                    </button>
                    <a href="{{ route('koleksi.index') }}"
                       class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
