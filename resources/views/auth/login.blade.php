<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Museum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f7f5f2;
            font-family: Arial, sans-serif;
        }
        .login-card {
            max-width: 420px;
            margin: 60px auto;
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,.1);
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

<div class="container">
    <div class="card login-card">
        <div class="card-body p-4">
            <h3 class="text-center mb-2" style="color:#5b1420;">MUSEUM</h3>
            <p class="text-center text-muted mb-4">Login Administrator</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control"
                           value="{{ old('username') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-maroon w-100">
                    Login
                </button>
            </form>

            <!-- Informasi akun demo -->
            <div class="alert alert-warning mt-4 mb-0">
                <h6 class="fw-bold">Informasi Login Admin</h6>
                <hr>
                <p class="mb-1">
                    <strong>Username:</strong> indah
                </p>
                <p class="mb-0">
                    <strong>Password:</strong> indah123
                </p>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('koleksi.index') }}" class="text-muted">
                    Kembali ke halaman museum
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
