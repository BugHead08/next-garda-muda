<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Karang Taruna Gardenia</title>
    @vite('resources/css/admin.css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="admin-body admin-login-body">
    <div class="admin-login-card">
        <div class="admin-login-header">
            <span class="admin-kicker">
                <i class="bi bi-shield-lock-fill"></i> Panel Admin
            </span>
            <h1>Login Admin</h1>
            <p>Masuk untuk mengelola data anggota, sponsor, dan jadwal event.</p>
        </div>

        @if (session('error') || $errors->any())
            <div class="admin-alert-error">
                <i class="bi bi-exclamation-circle-fill"></i>
                {{ session('error') ?: $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="admin-login-form">
            @csrf

            <div class="admin-field">
                <label for="id">ID</label>
                <input
                    type="text"
                    id="id"
                    name="id"
                    class="admin-input"
                    value="{{ old('id') }}"
                    placeholder="Masukkan ID"
                    required
                    autofocus
                >
            </div>

            <div class="admin-field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="admin-input"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="admin-btn-filter admin-login-submit">
                <i class="bi bi-box-arrow-in-right"></i> Masuk
            </button>
        </form>

        <div class="admin-login-footer">
            <a href="{{ route('home') }}" class="admin-login-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>