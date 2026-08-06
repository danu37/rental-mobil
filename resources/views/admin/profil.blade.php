@extends('layouts.app')

@section('title', 'Profil')
@section('page-title', 'Profil')

@section('sidebar-menu')
    <div class="menu-label">Menu Utama</div>
    @if(Auth::user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="menu-item">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="{{ route('admin.mobil') }}" class="menu-item">
            <i class="fa-solid fa-car"></i> Kelola Mobil
        </a>
        <a href="{{ route('admin.booking') }}" class="menu-item">
            <i class="fa-solid fa-calendar-check"></i> Data Booking
        </a>
        <a href="{{ route('admin.penyewaan') }}" class="menu-item">
            <i class="fa-solid fa-clipboard-list"></i> Penyewaan
        </a>
    @else
        <a href="{{ route('penyewa.dashboard') }}" class="menu-item">
            <i class="fa-solid fa-car"></i> Cari & Sewa Mobil
        </a>
        <a href="{{ route('penyewa.booking-saya.index') }}" class="menu-item">
            <i class="fa-solid fa-calendar-check"></i> Booking Saya
        </a>
        <a href="{{ route('penyewa.riwayat') }}" class="menu-item">
            <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Sewa
        </a>
    @endif

    <div class="menu-label" style="margin-top:10px;">Akun</div>
    <a href="{{ route('profil') }}" class="menu-item active">
        <i class="fa-solid fa-circle-user"></i> Profil Saya
    </a>
@endsection

@section('content')

@php
    $user     = Auth::user();
    $initial  = strtoupper(substr($user->username, 0, 1));
    $roleLabel = $user->role === 'admin' ? 'Super Admin' : 'Penyewa';
@endphp

{{-- ── HERO CARD ── --}}
<div style="background:linear-gradient(135deg, var(--navy) 0%, var(--navy-light) 100%);
            border-radius:20px;padding:32px;margin-bottom:24px;position:relative;overflow:hidden;">

    {{-- dekorasi lingkaran --}}
    <div style="position:absolute;right:-40px;top:-40px;width:200px;height:200px;
                border-radius:50%;background:rgba(245,166,35,.08);pointer-events:none;"></div>
    <div style="position:absolute;right:60px;bottom:-60px;width:150px;height:150px;
                border-radius:50%;background:rgba(255,255,255,.04);pointer-events:none;"></div>

    <div style="display:flex;align-items:center;gap:24px;flex-wrap:wrap;position:relative;z-index:1;">
        {{-- Avatar --}}
        <div style="width:80px;height:80px;border-radius:50%;overflow:hidden;
                    border:4px solid rgba(255,255,255,.2);display:flex;align-items:center;
                    justify-content:center;background:var(--gold);flex-shrink:0;">
            @if($user->foto)
                <img src="{{ asset('storage/'.$user->foto) }}" alt="Foto {{ $user->username }}"
                     style="width:100%;height:100%;object-fit:cover;">
            @else
                <span style="font-size:32px;font-weight:800;color:var(--navy);">{{ $initial }}</span>
            @endif
        </div>

        {{-- Nama & Role --}}
        <div style="flex:1;">
            <div style="font-size:24px;font-weight:800;color:var(--white);">{{ $user->username }}</div>
            <div style="font-size:13px;color:rgba(255,255,255,.6);margin-top:3px;">{{ $user->email ?? $user->username.'@rentalmobil.id' }}</div>
            <div style="margin-top:10px;">
                <span style="background:var(--gold);color:var(--navy);font-size:11px;font-weight:800;
                             padding:4px 12px;border-radius:20px;letter-spacing:.04em;">
                    {{ $roleLabel }}
                </span>
            </div>
        </div>

        {{-- Statistik --}}
        <div style="display:flex;gap:28px;flex-wrap:wrap;">
            @if($user->role === 'admin')
            <div style="text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--white);">{{ $totalMobil ?? 0 }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);font-weight:600;">Unit Armada</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--gold);">{{ $totalAktif ?? 0 }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);font-weight:600;">Aktif Disewa</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--white);">{{ $totalTransaksi ?? 0 }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);font-weight:600;">Total Transaksi</div>
            </div>
            @else
            <div style="text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--white);">{{ $totalSewa ?? 0 }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);font-weight:600;">Total Sewa</div>
            </div>
            <div style="text-align:center;">
                <div style="font-size:26px;font-weight:800;color:var(--gold);">{{ $totalAktif ?? 0 }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);font-weight:600;">Sedang Aktif</div>
            </div>
            @endif
            <div style="text-align:center;">
                <div style="font-size:18px;font-weight:800;color:var(--gold);">
                    {{ $user->created_at ? $user->created_at->translatedFormat('M Y') : 'Jan 2025' }}
                </div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);font-weight:600;">Bergabung Sejak</div>
            </div>
        </div>
    </div>
</div>

{{-- ── GRID UTAMA ── --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

    {{-- ── KIRI ATAS: Informasi Akun ── --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-circle-user" style="color:var(--gold);margin-right:8px;"></i>
                Informasi Akun
            </div>
        </div>
        <div style="padding:24px;display:flex;flex-direction:column;gap:18px;">

            {{-- Username --}}
            <div style="display:flex;align-items:center;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--gray-100);">
                <div style="width:38px;height:38px;border-radius:10px;background:var(--gray-100);
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-user" style="color:var(--gray-500);font-size:15px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--gray-500);font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Username</div>
                    <div style="font-size:14px;font-weight:700;color:var(--navy);margin-top:2px;">{{ $user->username }}</div>
                </div>
            </div>

            {{-- Email --}}
            <div style="display:flex;align-items:center;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--gray-100);">
                <div style="width:38px;height:38px;border-radius:10px;background:var(--gray-100);
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-envelope" style="color:var(--gray-500);font-size:15px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--gray-500);font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Email</div>
                    <div style="font-size:14px;font-weight:700;color:var(--navy);margin-top:2px;">
                        {{ $user->email ?? $user->username.'@rentalmobil.id' }}
                    </div>
                </div>
            </div>

            {{-- Role --}}
            <div style="display:flex;align-items:center;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--gray-100);">
                <div style="width:38px;height:38px;border-radius:10px;background:rgba(245,166,35,.12);
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-shield-halved" style="color:var(--gold-dark);font-size:15px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--gray-500);font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Role</div>
                    <div style="font-size:14px;font-weight:700;color:var(--navy);margin-top:2px;">{{ $roleLabel }}</div>
                </div>
            </div>

            {{-- Bergabung --}}
            <div style="display:flex;align-items:center;gap:14px;padding-bottom:16px;border-bottom:1px solid var(--gray-100);">
                <div style="width:38px;height:38px;border-radius:10px;background:var(--gray-100);
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-calendar-plus" style="color:var(--gray-500);font-size:15px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--gray-500);font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Bergabung</div>
                    <div style="font-size:14px;font-weight:700;color:var(--navy);margin-top:2px;">
                        {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}
                    </div>
                </div>
            </div>

            {{-- Login Terakhir --}}
            <div style="display:flex;align-items:center;gap:14px;">
                <div style="width:38px;height:38px;border-radius:10px;background:rgba(56,161,105,.1);
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fa-solid fa-clock" style="color:var(--success);font-size:15px;"></i>
                </div>
                <div>
                    <div style="font-size:11px;color:var(--gray-500);font-weight:700;text-transform:uppercase;letter-spacing:.06em;">Login Terakhir</div>
                    <div style="font-size:14px;font-weight:700;color:var(--navy);margin-top:2px;">
                        {{ $user->updated_at ? $user->updated_at->diffForHumans() : 'Baru saja' }}
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ── KANAN ATAS: Ubah Profil ── --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-pen-to-square" style="color:var(--gold);margin-right:8px;"></i>
                Ubah Profil
            </div>
        </div>
        <div style="padding:24px;">
            @if(session('success_profil'))
                <div class="alert alert-success" style="margin-bottom:20px;">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success_profil') }}
                </div>
            @endif
            @if(session('error_profil'))
                <div class="alert alert-danger" style="margin-bottom:20px;">
                    <i class="fa-solid fa-circle-xmark"></i> {{ session('error_profil') }}
                </div>
            @endif

            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div class="form-group" style="margin-bottom:16px;">
                    <label style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.08em;">Username</label>
                    <div class="input-wrap" style="position:relative;margin-top:6px;">
                        <input type="text" name="username" class="form-control"
                               value="{{ old('username', $user->username) }}"
                               placeholder="Username baru" required
                               style="padding-left:14px;">
                    </div>
                    @error('username')
                        <div style="font-size:12px;color:var(--danger);margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:24px;">
                    <label style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.08em;">Email</label>
                    <div style="margin-top:6px;">
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $user->email) }}"
                               placeholder="email@contoh.com"
                               style="padding-left:14px;">
                    </div>
                    @error('email')
                        <div style="font-size:12px;color:var(--danger);margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:24px;">
                    <label style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.08em;">Foto Profil</label>
                    <div style="margin-top:6px;">
                        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                    </div>
                    @error('foto')
                        <div style="font-size:12px;color:var(--danger);margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:6px;">
                    <label style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.08em;">Role</label>
                    <div style="margin-top:6px;padding:12px 14px;background:var(--gray-100);
                                border-radius:10px;font-size:14px;font-weight:700;color:var(--gray-500);">
                        {{ $roleLabel }}
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:20px;padding:12px;">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    {{-- ── KIRI BAWAH: Ganti Password ── --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-lock" style="color:var(--gold);margin-right:8px;"></i>
                Ganti Password
            </div>
        </div>
        <div style="padding:24px;">
            @if(session('success_pw'))
                <div class="alert alert-success" style="margin-bottom:20px;">
                    <i class="fa-solid fa-circle-check"></i> {{ session('success_pw') }}
                </div>
            @endif
            @if(session('error_pw'))
                <div class="alert alert-danger" style="margin-bottom:20px;">
                    <i class="fa-solid fa-circle-xmark"></i> {{ session('error_pw') }}
                </div>
            @endif

            <form action="{{ route('profil.password') }}" method="POST">
                @csrf @method('PUT')

                <div class="form-group" style="margin-bottom:16px;">
                    <label style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.08em;">Password Lama</label>
                    <div style="position:relative;margin-top:6px;">
                        <input type="password" name="password_lama" id="pwLama" class="form-control"
                               placeholder="Masukkan password lama" style="padding-left:14px;padding-right:44px;">
                        <span onclick="togglePw('pwLama',this)"
                              style="position:absolute;right:14px;top:50%;transform:translateY(-50%);
                                     cursor:pointer;color:var(--gray-300);font-size:15px;">
                            <i class="fa-regular fa-eye"></i>
                        </span>
                    </div>
                    @error('password_lama')
                        <div style="font-size:12px;color:var(--danger);margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:16px;">
                    <label style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.08em;">Password Baru</label>
                    <div style="position:relative;margin-top:6px;">
                        <input type="password" name="password" id="pwBaru" class="form-control"
                               placeholder="Min. 8 karakter" style="padding-left:14px;padding-right:44px;">
                        <span onclick="togglePw('pwBaru',this)"
                              style="position:absolute;right:14px;top:50%;transform:translateY(-50%);
                                     cursor:pointer;color:var(--gray-300);font-size:15px;">
                            <i class="fa-regular fa-eye"></i>
                        </span>
                    </div>
                    <div id="strengthBar" style="height:4px;border-radius:4px;background:var(--gray-100);margin-top:8px;overflow:hidden;">
                        <div id="strengthFill" style="height:100%;width:0;border-radius:4px;transition:all .3s;"></div>
                    </div>
                    <div id="strengthText" style="font-size:11px;color:var(--gray-500);margin-top:4px;"></div>
                    @error('password')
                        <div style="font-size:12px;color:var(--danger);margin-top:4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group" style="margin-bottom:24px;">
                    <label style="font-size:11px;font-weight:700;color:var(--gray-500);text-transform:uppercase;letter-spacing:.08em;">Konfirmasi Password</label>
                    <div style="position:relative;margin-top:6px;">
                        <input type="password" name="password_confirmation" id="pwKonfirm" class="form-control"
                               placeholder="Ulangi password baru" style="padding-left:14px;padding-right:44px;">
                        <span onclick="togglePw('pwKonfirm',this)"
                              style="position:absolute;right:14px;top:50%;transform:translateY(-50%);
                                     cursor:pointer;color:var(--gray-300);font-size:15px;">
                            <i class="fa-regular fa-eye"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
                    <i class="fa-solid fa-key"></i> Perbarui Password
                </button>
            </form>
        </div>
    </div>

    {{-- ── KANAN BAWAH: Aktivitas Terbaru ── --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">
                <i class="fa-solid fa-bolt" style="color:var(--gold);margin-right:8px;"></i>
                Aktivitas Terbaru
            </div>
        </div>
        <div style="padding:8px 0;">
            @forelse($aktivitas as $item)
            <div style="display:flex;align-items:flex-start;gap:14px;padding:14px 24px;
                        border-bottom:1px solid var(--gray-100);transition:background .15s;"
                 onmouseover="this.style.background='var(--gray-50)'"
                 onmouseout="this.style.background='transparent'">

                {{-- Ikon aktivitas --}}
                <div style="width:36px;height:36px;border-radius:10px;flex-shrink:0;
                            background:{{ $item['bg'] }};
                            display:flex;align-items:center;justify-content:center;">
                    <i class="{{ $item['icon'] }}" style="color:{{ $item['color'] }};font-size:14px;"></i>
                </div>

                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:var(--navy);line-height:1.4;">
                        {{ $item['pesan'] }}
                    </div>
                    <div style="font-size:11px;color:var(--gray-500);margin-top:3px;">
                        {{ $item['waktu'] }}
                    </div>
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:40px 24px;">
                <i class="fa-solid fa-bolt"></i>
                <p>Belum ada aktivitas tercatat.</p>
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
// Toggle show/hide password
function togglePw(id, el) {
    const inp = document.getElementById(id);
    const show = inp.type === 'password';
    inp.type = show ? 'text' : 'password';
    el.innerHTML = show
        ? '<i class="fa-regular fa-eye-slash"></i>'
        : '<i class="fa-regular fa-eye"></i>';
}

// Strength meter
document.getElementById('pwBaru').addEventListener('input', function () {
    const val = this.value;
    const fill = document.getElementById('strengthFill');
    const text = document.getElementById('strengthText');
    let score = 0;
    if (val.length >= 8)            score++;
    if (/[A-Z]/.test(val))          score++;
    if (/[0-9]/.test(val))          score++;
    if (/[^A-Za-z0-9]/.test(val))  score++;

    const levels = [
        { pct:'0%',   color:'transparent', label:'' },
        { pct:'25%',  color:'#e53e3e',     label:'Lemah' },
        { pct:'50%',  color:'#f5a623',     label:'Cukup' },
        { pct:'75%',  color:'#3182ce',     label:'Kuat' },
        { pct:'100%', color:'#38a169',     label:'Sangat Kuat' },
    ];
    fill.style.width  = levels[score].pct;
    fill.style.background = levels[score].color;
    text.textContent  = val.length ? levels[score].label : '';
    text.style.color  = levels[score].color;
});
</script>
@endpush

@push('styles')
<style>
@media (max-width: 900px) {
    div[style*="grid-template-columns:1fr 1fr"] {
        display: flex !important;
        flex-direction: column !important;
    }
}
</style>
@endpush
