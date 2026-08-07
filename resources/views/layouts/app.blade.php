<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentalMobil – @yield('title', 'Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --navy:      #0f2044;
            --navy-mid:  #1a3260;
            --navy-light:#2a4a8a;
            --gold:      #f5a623;
            --gold-dark: #d4891a;
            --white:     #ffffff;
            --gray-50:   #f8faff;
            --gray-100:  #eef2f9;
            --gray-300:  #c8d3e8;
            --gray-500:  #7a8db3;
            --gray-700:  #3d4f73;
            --danger:    #e53e3e;
            --success:   #38a169;
            --sidebar-w: 260px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--gray-50);
            color: var(--navy);
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-mid) 100%);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            z-index: 100;
            box-shadow: 4px 0 24px rgba(15,32,68,.25);
        }
        .sidebar-logo {
            display: flex; align-items: center; gap: 10px;
            padding: 26px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-logo .logo-icon {
            width: 38px; height: 38px;
            background: var(--gold);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: var(--navy);
        }
        .sidebar-logo span { font-size: 17px; font-weight: 800; color: var(--white); }
        .sidebar-logo span em { color: var(--gold); font-style: normal; }

        .sidebar-menu { padding: 18px 0; flex: 1; }
        .menu-label {
            font-size: 10px; font-weight: 700; letter-spacing: .12em;
            color: var(--gray-500); padding: 8px 24px 4px; text-transform: uppercase;
        }
        .menu-item {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 24px;
            color: rgba(255,255,255,.65);
            font-size: 13.5px; font-weight: 600;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all .18s;
        }
        .menu-item i { width: 20px; text-align: center; font-size: 15px; }
        .menu-item:hover { color: var(--white); background: rgba(255,255,255,.05); border-left-color: var(--gold); }
        .menu-item.active { color: var(--gold); background: rgba(245,166,35,.12); border-left-color: var(--gold); }

        .sidebar-footer {
            padding: 18px 24px;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .sidebar-user { display: flex; align-items: center; gap: 10px; }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--gold); display: flex; align-items: center;
            justify-content: center; font-weight: 800; font-size: 14px; color: var(--navy);
        }
        .user-info { flex: 1; }
        .user-name { font-size: 13px; font-weight: 700; color: var(--white); }
        .user-role { font-size: 11px; color: var(--gray-500); }
        .btn-logout {
            margin-top: 12px; width: 100%;
            background: rgba(229,62,62,.15);
            border: 1px solid rgba(229,62,62,.3);
            color: #fc8181; border-radius: 8px;
            padding: 8px; font-size: 13px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center;
            justify-content: center; gap: 8px; text-decoration: none;
            transition: all .18s;
        }
        .btn-logout:hover { background: rgba(229,62,62,.28); color: #fed7d7; }

        /* ── MAIN ── */
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; }

        .topbar {
            background: var(--white);
            padding: 16px 32px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--gray-100);
            position: sticky; top: 0; z-index: 50;
            box-shadow: 0 2px 12px rgba(15,32,68,.06);
        }
        .topbar-title { font-size: 20px; font-weight: 800; color: var(--navy); }
        .topbar-title span { color: var(--gold); }
        .topbar-right { display: flex; align-items: center; gap: 14px; }
        .badge-notif {
            position: relative; width: 38px; height: 38px;
            border-radius: 10px; border: 1.5px solid var(--gray-100);
            display: flex; align-items: center; justify-content: center;
            color: var(--gray-700); cursor: pointer; transition: all .18s;
        }
        .badge-notif:hover { border-color: var(--gold); color: var(--gold); }
        .badge-notif .dot {
            position: absolute; top: 7px; right: 8px;
            width: 7px; height: 7px; background: var(--gold); border-radius: 50%;
        }

        .page-content { padding: 32px; flex: 1; }

        /* ── CARDS & STATS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px,1fr));
            gap: 20px;
            margin-bottom: 28px;
        }
        .stat-card {
            background: var(--white);
            border-radius: 16px;
            padding: 22px 24px;
            border: 1px solid var(--gray-100);
            box-shadow: 0 2px 16px rgba(15,32,68,.05);
            display: flex; align-items: flex-start; gap: 16px;
            transition: transform .2s, box-shadow .2s;
        }
        .stat-card:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(15,32,68,.1); }
        .stat-icon {
            width: 48px; height: 48px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; flex-shrink: 0;
        }
        .stat-icon.gold   { background: rgba(245,166,35,.15);  color: var(--gold-dark); }
        .stat-icon.blue   { background: rgba(26,50,96,.12);    color: var(--navy-light); }
        .stat-icon.green  { background: rgba(56,161,105,.15);  color: var(--success); }
        .stat-icon.red    { background: rgba(229,62,62,.12);   color: var(--danger); }
        .stat-icon.purple { background: rgba(128,90,213,.12);  color: #6b46c1; }

        .stat-label { font-size: 12px; color: var(--gray-500); font-weight: 600; margin-bottom: 4px; }
        .stat-value { font-size: 26px; font-weight: 800; color: var(--navy); line-height: 1; }
        .stat-value.rupiah { font-size: 18px; }
        .stat-sub { font-size: 11px; color: var(--gray-500); margin-top: 4px; }
        .stat-trend {
            display: inline-flex; align-items: center; gap: 3px;
            font-size: 11px; font-weight: 700; margin-top: 5px;
            padding: 2px 7px; border-radius: 20px;
        }
        .trend-up   { background: rgba(56,161,105,.12); color: var(--success); }
        .trend-down { background: rgba(229,62,62,.1);   color: var(--danger); }

        /* ── TABLE ── */
        .card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-100);
            box-shadow: 0 2px 16px rgba(15,32,68,.05);
            overflow: hidden;
        }
        .card-header {
            padding: 20px 24px;
            display: flex; align-items: center; justify-content: space-between;
            border-bottom: 1px solid var(--gray-100);
        }
        .card-title { font-size: 16px; font-weight: 800; color: var(--navy); }
        .card-body { padding: 0; }

        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        thead tr { background: var(--gray-50); }
        th {
            padding: 13px 20px; text-align: left; font-weight: 700;
            color: var(--gray-500); font-size: 11.5px;
            text-transform: uppercase; letter-spacing: .06em; white-space: nowrap;
        }
        td { padding: 14px 20px; border-top: 1px solid var(--gray-100); color: var(--navy); vertical-align: middle; }
        tr:hover td { background: var(--gray-50); }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 18px; border-radius: 10px;
            font-weight: 700; font-size: 13px; cursor: pointer;
            text-decoration: none; border: none; transition: all .18s;
        }
        .btn-primary { background: var(--gold); color: var(--navy); }
        .btn-primary:hover { background: var(--gold-dark); }
        .btn-outline { background: transparent; color: var(--navy); border: 1.5px solid var(--gray-300); }
        .btn-outline:hover { border-color: var(--navy); background: var(--gray-50); }
        .btn-danger { background: rgba(229,62,62,.1); color: var(--danger); border: 1.5px solid rgba(229,62,62,.2); }
        .btn-danger:hover { background: var(--danger); color: var(--white); }
        .btn-sm { padding: 6px 12px; font-size: 12px; border-radius: 8px; }
            .btn-xs { padding: 0.5px 18px; font-size: 12px; border-radius: 10px; gap: 5px; }

        /* ── BADGE STATUS ── */
        .badge {
            display: inline-block; padding: 4px 11px; border-radius: 20px;
            font-size: 11.5px; font-weight: 700;
        }
        .badge-success { background: rgba(56,161,105,.12); color: var(--success); }
        .badge-warning { background: rgba(245,166,35,.15); color: #b7790a; }
        .badge-danger  { background: rgba(229,62,62,.1);  color: var(--danger); }
        .badge-info    { background: rgba(26,50,96,.1);   color: var(--navy-light); }

        /* ── FORM ── */
        .form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-size: 13px; font-weight: 700; color: var(--navy); }
        .form-control {
            padding: 11px 14px; border: 1.5px solid var(--gray-300);
            border-radius: 10px; font-size: 14px; font-family: inherit;
            color: var(--navy); background: var(--white);
            transition: border-color .18s, box-shadow .18s;
        }
        .form-control:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(245,166,35,.15); }
        .form-control::placeholder { color: var(--gray-300); }
        select.form-control { appearance: none; cursor: pointer; }

        /* ── ALERT ── */
        .alert {
            padding: 13px 18px; border-radius: 10px; font-size: 13.5px;
            font-weight: 600; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: rgba(56,161,105,.12); color: var(--success); border: 1px solid rgba(56,161,105,.25); }
        .alert-danger  { background: rgba(229,62,62,.1);  color: var(--danger);  border: 1px solid rgba(229,62,62,.25); }

        /* ── EMPTY STATE ── */
        .empty-state { padding: 60px 24px; text-align: center; color: var(--gray-500); }
        .empty-state i { font-size: 40px; margin-bottom: 14px; opacity: .4; }
        .empty-state p { font-size: 14px; }

        /* ── CAR CARD (penyewa) ── */
        .car-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap: 20px; }
        .car-card {
            background: var(--white); border-radius: 16px;
            border: 1px solid var(--gray-100);
            box-shadow: 0 2px 16px rgba(15,32,68,.05);
            overflow: hidden; transition: transform .2s, box-shadow .2s;
        }
        .car-card:hover { transform: translateY(-3px); box-shadow: 0 10px 32px rgba(15,32,68,.12); }
        .car-card-img {
            height: 150px; background: var(--gray-100);
            display: flex; align-items: center; justify-content: center;
            font-size: 48px; color: var(--gray-300);
        }
        .car-card-img img { width: 100%; height: 100%; object-fit: cover; }
        .car-card-body { padding: 18px; }
        .car-name { font-size: 15px; font-weight: 800; color: var(--navy); margin-bottom: 4px; }
        .car-price { font-size: 18px; font-weight: 800; color: var(--gold-dark); }
        .car-price span { font-size: 12px; font-weight: 600; color: var(--gray-500); }
        .car-meta { display: flex; gap: 10px; margin: 10px 0; flex-wrap: wrap; }
        .car-meta-item { font-size: 12px; color: var(--gray-500); display: flex; align-items: center; gap: 4px; }

        /* ── MODAL ── */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(15,32,68,.55); z-index: 200;
            align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: var(--white); border-radius: 20px;
            width: 100%; max-width: 480px; margin: 20px;
            box-shadow: 0 24px 64px rgba(15,32,68,.2);
            animation: modalIn .22s ease;
        }
        @keyframes modalIn { from { transform: translateY(20px); opacity: 0; } to { transform: none; opacity: 1; } }
        .modal-header { padding: 24px 28px 16px; border-bottom: 1px solid var(--gray-100); }
        .modal-title { font-size: 17px; font-weight: 800; color: var(--navy); }
        .modal-body { padding: 24px 28px; }
        .modal-footer { padding: 16px 28px 24px; display: flex; justify-content: flex-end; gap: 12px; }

        .page-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .page-header-title { font-size: 22px; font-weight: 800; color: var(--navy); }
        .page-header-sub { font-size: 13px; color: var(--gray-500); margin-top: 2px; }
    </style>
    @stack('styles')
</head>
<body>

{{-- ═══ SIDEBAR ═══ --}}
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="fa-solid fa-car-side"></i></div>
        <span>Rental<em>Mobil</em></span>
    </div>
    <nav class="sidebar-menu">
        @yield('sidebar-menu')
    </nav>
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->username ?? 'U', 0, 1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ Auth::user()->username ?? 'User' }}</div>
                <div class="user-role">{{ ucfirst(Auth::user()->role ?? '') }}</div>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;"
              onsubmit="return confirm('Yakin ingin keluar?')">
            @csrf
            <button type="submit" class="btn-logout" style="border:none; cursor:pointer;">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </button>
        </form>
    </div>
</aside>

{{-- ═══ MAIN ═══ --}}
<div class="main-wrap">
    <header class="topbar">
        <div class="topbar-title">{!! $__env->yieldContent('page-title', 'Dashboard') !!}</div>
        <div class="topbar-right">
            <div class="badge-notif">
                <i class="fa-regular fa-bell"></i>
                <span class="dot"></span>
            </div>
        </div>
    </header>

    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">
                <i class="fa-solid fa-circle-xmark"></i>{{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
