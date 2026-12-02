<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Daydream</title>
    <meta name="theme-color" content="#142b39">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/daydream-mark.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body class="auth-page">
    <main class="login-shell">
        <section class="login-intro">
            <a class="login-brand" href="{{ route('login') }}">
                <img class="brand-icon" src="{{ asset('images/daydream-mark.svg') }}" alt="">
                <span class="login-wordmark">Daydream</span>
            </a>
            <div class="login-copy">
                <div class="eyebrow">Pembukuan usaha yang lebih tertata</div>
                <h1>Angka jelas.<br>Keputusan lebih yakin.</h1>
                <p>Catat transaksi, pantau saldo, dan pahami kondisi keuangan usaha dalam satu ruang kerja.</p>
            </div>
            <div class="login-footnote">Daydream Accounting · Untuk usaha yang terus bertumbuh</div>
        </section>

        <section class="login-form-panel">
            <div>
                <h2>Selamat datang kembali</h2>
                <p class="intro">Masuk untuk melanjutkan pengelolaan keuangan usaha Anda.</p>
            </div>
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input id="username" class="form-control" name="username" value="{{ old('username') }}"
                        autocomplete="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" class="form-control" name="password"
                        autocomplete="current-password" required>
                </div>
                @if ($errors->any())
                <div class="alert alert-danger py-2" role="alert">
                    Username atau password tidak sesuai. Periksa kembali lalu coba lagi.
                </div>
                @endif
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" value="1" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                </div>
                <button class="btn btn-primary w-100" type="submit">Masuk ke akun</button>
            </form>
        </section>
    </main>
</body>

</html>