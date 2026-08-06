<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Rental Mobil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

    {{-- Panel kiri: ilustrasi / branding --}}
    <div class="panel-left">
        <div class="panel-left__overlay"></div>

        <div class="brand">
            <div class="brand__logo">
                <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <rect width="32" height="32" rx="8" fill="#F5A623"/>
                    <path d="M6 20l3-7h14l3 7H6z" fill="#1a3c7a" stroke="#1a3c7a" stroke-width="1" stroke-linejoin="round"/>
                    <circle cx="10" cy="21" r="2.5" fill="#fff"/>
                    <circle cx="22" cy="21" r="2.5" fill="#fff"/>
                    <path d="M9 13l2-4h10l2 4" stroke="#fff" stroke-width="1.5" fill="none" stroke-linecap="round"/>
                    <rect x="14" y="10" width="4" height="3" rx="0.5" fill="#F5A623"/>
                </svg>
            </div>
            <span class="brand__name">Rental<strong>Mobil</strong></span>
        </div>

        <div class="panel-left__content">
            <h1 class="panel-left__heading">Teman di Setiap<br>Perjalanan</h1>
            <p class="panel-left__sub">Kelola armada, sewa kendaraan, dan pantau semua transaksi dalam satu platform.</p>

            <div class="features">
                <div class="feature">
                    <div class="feature__icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                    </div>
                    <span>Kelola armada mobil dengan mudah</span>
                </div>
                <div class="feature">
                    <div class="feature__icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                    </div>
                    <span>Stok otomatis berkurang saat penyewaan</span>
                </div>
                <div class="feature">
                    <div class="feature__icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg>
                    </div>
                    <span>Laporan & denda keterlambatan real-time</span>
                </div>
            </div>
        </div>

        <div class="panel-left__deco">
            <div class="deco-circle deco-circle--1"></div>
            <div class="deco-circle deco-circle--2"></div>
        </div>
    </div>

    {{-- Panel kanan: form login --}}
    <div class="panel-right">
        <div class="login-card">

            <div class="login-card__header">
                <h2 class="login-card__title">Selamat Datang</h2>
                <p class="login-card__sub">Masuk ke akun kamu untuk melanjutkan</p>
            </div>

            {{-- Tampilkan error validasi --}}
            @if ($errors->any())
                <div class="alert alert--error">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Tampilkan pesan session --}}
            @if (session('error'))
                <div class="alert alert--error">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if (session('success'))
                <div class="alert alert--success">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 6L9 17l-5-5"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST" class="login-form">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-input @error('username') form-input--error @enderror"
                            placeholder="Masukkan username"
                            value="{{ old('username') }}"
                            autocomplete="username"
                            required
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">
                        Password
                    </label>
                    <div class="input-wrap">
                        <span class="input-icon">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input @error('password') form-input--error @enderror"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <button type="button" class="toggle-password" onclick="togglePass()" title="Tampilkan password">
                            <svg id="eye-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <span>Masuk</span>
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>

            <div class="login-divider"><span>atau</span></div>

            <a href="{{ route('auth.google.redirect') }}" class="btn-google">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M21.35 12.23c0-.79-.07-1.55-.22-2.27H12v4.3h5.24a4.48 4.48 0 0 1-1.94 2.94v2.45h3.14c1.84-1.69 2.91-4.18 2.91-7.42Z"/>
                    <path fill="#34A853" d="M12 21.5c2.63 0 4.84-.87 6.45-2.35l-3.14-2.45c-.87.58-1.98.92-3.31.92-2.54 0-4.69-1.72-5.46-4.03H3.3v2.53A9.74 9.74 0 0 0 12 21.5Z"/>
                    <path fill="#FBBC05" d="M6.54 13.59A5.85 5.85 0 0 1 6.23 12c0-.55.11-1.09.31-1.59V7.88H3.3A9.5 9.5 0 0 0 2.25 12c0 1.53.37 2.98 1.05 4.12l3.24-2.53Z"/>
                    <path fill="#EA4335" d="M12 6.38c1.43 0 2.71.49 3.72 1.45l2.79-2.79C16.84 3.5 14.63 2.5 12 2.5a9.74 9.74 0 0 0-8.7 5.38l3.24 2.53c.77-2.31 2.92-4.03 5.46-4.03Z"/>
                </svg>
                <span>Masuk dengan Google</span>
            </a>

            <div class="login-card__footer">
                <span>Belum punya akun?</span>
                <a href="{{ url('/register') }}" class="link-register">Daftar di sini</a>
            </div>

            <div class="role-hint">
                <div class="role-hint__item">
                    <span class="role-badge role-badge--admin">Admin</span>
                    <span>Kelola mobil &amp; penyewaan</span>
                </div>
                <div class="role-hint__item">
                    <span class="role-badge role-badge--penyewa">Penyewa</span>
                    <span>Lihat &amp; sewa kendaraan</span>
                </div>
            </div>

        </div>
    </div>

<script>
function togglePass() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eye-icon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
    }
}
</script>
</body>
</html>
