<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun – RentalMobil</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        /* ── reuse style dari halaman login ── */
        :root { --navy:#0f2044; --navy-mid:#1a3260; --navy-light:#2a4a8a; --gold:#f5a623; --gold-dark:#d4891a; --white:#fff; --gray-100:#eef2f9; --gray-300:#c8d3e8; --gray-500:#7a8db3; --danger:#e53e3e; --success:#38a169; }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--gray-100); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .register-card {
            background: var(--white);
            border-radius: 24px;
            width: 100%; max-width: 440px;
            padding: 40px 40px 36px;
            box-shadow: 0 20px 60px rgba(15,32,68,.13);
            margin: 24px;
        }
        .logo { display: flex; align-items: center; gap: 10px; margin-bottom: 28px; }
        .logo-icon { width: 40px; height: 40px; background: var(--gold); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: var(--navy); }
        .logo-text { font-size: 19px; font-weight: 800; color: var(--navy); }
        .logo-text em { color: var(--gold); font-style: normal; }
        h2 { font-size: 22px; font-weight: 800; color: var(--navy); margin-bottom: 4px; }
        .subtitle { font-size: 13px; color: var(--gray-500); margin-bottom: 28px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 7px; }
        .input-wrap { position: relative; }
        .input-wrap i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--gray-300); font-size: 15px; }
        .form-control { width: 100%; padding: 12px 14px 12px 40px; border: 1.5px solid var(--gray-300); border-radius: 12px; font-size: 14px; font-family: inherit; color: var(--navy); transition: all .18s; }
        .form-control:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(245,166,35,.14); }
        .form-control::placeholder { color: var(--gray-300); }
        .toggle-pw { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--gray-300); }
        .btn-submit { width: 100%; padding: 13px; background: var(--gold); color: var(--navy); font-weight: 800; font-size: 15px; border: none; border-radius: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all .18s; margin-top: 6px; }
        .btn-submit:hover { background: var(--gold-dark); }
        .register-divider { display: flex; align-items: center; gap: 12px; margin: 20px 0 14px; color: var(--gray-500); font-size: 12px; }
        .register-divider::before, .register-divider::after { content: ''; height: 1px; flex: 1; background: var(--gray-300); }
        .btn-google-register { width: 100%; padding: 11px; border: 1.5px solid var(--gray-300); border-radius: 12px; background: var(--white); color: var(--navy); font-size: 14px; font-weight: 700; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 10px; transition: all .18s; }
        .btn-google-register:hover { border-color: var(--navy-light); background: #f8faff; }
        .btn-google-register i { color: #4285f4; font-size: 17px; }
        .to-login { text-align: center; margin-top: 20px; font-size: 13.5px; color: var(--gray-500); }
        .to-login a { color: var(--gold-dark); font-weight: 700; text-decoration: none; }
        .to-login a:hover { text-decoration: underline; }
        .alert { padding: 12px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; margin-bottom: 18px; display: flex; align-items: flex-start; gap: 8px; }
        .alert-danger  { background: rgba(229,62,62,.08); color: var(--danger); border: 1px solid rgba(229,62,62,.2); }
        .alert-success { background: rgba(56,161,105,.1); color: var(--success); border: 1px solid rgba(56,161,105,.2); }
    </style>
</head>
<body>
<div class="register-card">
    <div class="logo">
        <div class="logo-icon"><i class="fa-solid fa-car-side"></i></div>
        <div class="logo-text">Rental<em>Mobil</em></div>
    </div>

    <h2>Buat Akun Baru</h2>
    <div class="subtitle">Daftar sebagai penyewa untuk mulai menyewa mobil.</div>

    @if(session('error'))
        <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i>{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fa-solid fa-circle-xmark"></i>
            <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama Lengkap</label>
            <div class="input-wrap">
                <i class="fa-solid fa-id-card"></i>
                <input type="text" name="nama" class="form-control"
                       placeholder="Masukkan nama lengkap" value="{{ old('nama') }}" required autocomplete="name">
            </div>
        </div>
        <div class="form-group">
            <label>Username</label>
            <div class="input-wrap">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username" class="form-control"
                       placeholder="Masukkan username" value="{{ old('username') }}" required autocomplete="username">
            </div>
        </div>
        <div class="form-group">
            <label>Password</label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" id="pw1" class="form-control"
                       placeholder="Minimal 8 karakter" required>
                <span class="toggle-pw" onclick="togglePw('pw1',this)"><i class="fa-regular fa-eye"></i></span>
            </div>
        </div>
        <div class="form-group">
            <label>Konfirmasi Password</label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password_confirmation" id="pw2" class="form-control"
                       placeholder="Ulangi password" required>
                <span class="toggle-pw" onclick="togglePw('pw2',this)"><i class="fa-regular fa-eye"></i></span>
            </div>
        </div>
        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-user-plus"></i> Daftar Sekarang
        </button>
    </form>

    <div class="register-divider"><span>atau</span></div>

    <a href="{{ route('auth.google.redirect', ['mode' => 'register']) }}" class="btn-google-register">
        <i class="fa-brands fa-google"></i>
        <span>Daftar dengan Google</span>
    </a>

    <div class="to-login">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
</div>
<script>
function togglePw(id, el) {
    const inp = document.getElementById(id);
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    el.innerHTML = show ? '<i class="fa-regular fa-eye-slash"></i>' : '<i class="fa-regular fa-eye"></i>';
}
</script>
</body>
</html>
