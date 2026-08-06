@extends('layouts.app')

@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')

@section('sidebar-menu')
    <div class="menu-label">Menu Saya</div>
    <a href="{{ route('penyewa.dashboard') }}" class="menu-item">
        <i class="fa-solid fa-car"></i> Cari &amp; Sewa Mobil
    </a>
    <a href="{{ route('penyewa.booking-saya.index') }}" class="menu-item active">
        <i class="fa-solid fa-calendar-check"></i> Booking Saya
    </a>
    <a href="{{ route('penyewa.riwayat') }}" class="menu-item">
        <i class="fa-solid fa-clock-rotate-left"></i> Riwayat Sewa
    </a>
    <div class="menu-label" style="margin-top:10px;">Akun</div>
    <a href="{{ route('profil') }}" class="menu-item">
        <i class="fa-solid fa-circle-user"></i> Profil Saya
    </a>
@endsection

@push('styles')
<style>
    .booking-detail { max-width:820px; }
    .booking-detail__hero { display:flex; gap:20px; align-items:center; padding:22px; background:var(--white); border:1px solid var(--gray-100); border-radius:16px; box-shadow:0 2px 16px rgba(15,32,68,.05); }
    .booking-detail__image { width:190px; height:135px; flex-shrink:0; border-radius:12px; object-fit:cover; background:var(--gray-100); }
    .booking-detail__placeholder { display:flex; align-items:center; justify-content:center; color:var(--gray-300); font-size:42px; }
    .booking-detail__code { margin:0 0 5px; color:var(--gray-500); font-size:12px; }
    .booking-detail h2 { margin:0 0 10px; color:var(--navy); font-size:22px; }
    .booking-detail__status { display:inline-block; padding:5px 10px; border-radius:999px; color:var(--navy-light); background:rgba(26,50,96,.1); font-size:11px; font-weight:800; }
    .booking-detail__card { margin-top:18px; padding:22px; background:var(--white); border:1px solid var(--gray-100); border-radius:16px; box-shadow:0 2px 16px rgba(15,32,68,.05); }
    .booking-detail__card h3 { margin:0 0 16px; color:var(--navy); font-size:16px; }
    .booking-detail__rows { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .booking-detail__row { padding:12px; border-radius:10px; background:var(--gray-50); }
    .booking-detail__row span { display:block; margin-bottom:4px; color:var(--gray-500); font-size:11px; }
    .booking-detail__row strong { color:var(--navy); font-size:14px; }
    .booking-detail__actions { display:flex; flex-wrap:wrap; gap:10px; margin-top:20px; }
    .booking-detail__actions form { margin:0; }
    .booking-proof { color:var(--success); font-size:13px; font-weight:700; }
    @media (max-width:600px) { .booking-detail__hero { align-items:flex-start; flex-direction:column; } .booking-detail__image { width:100%; height:170px; } .booking-detail__rows { grid-template-columns:1fr; } }
</style>
@endpush

@section('content')
@if($errors->any())
    <div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i>{{ $errors->first() }}</div>
@endif
@php
    $statusLabels = [
        'pending' => 'Menunggu Konfirmasi',
        'dikonfirmasi' => 'Dikonfirmasi',
        'berlangsung' => 'Sedang Berlangsung',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];
@endphp

<div class="page-header booking-detail">
    <div>
        <div class="page-header-title">Detail Booking</div>
        <div class="page-header-sub">Informasi lengkap booking {{ $booking->kode_booking }}.</div>
    </div>
    <a href="{{ route('penyewa.booking-saya.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
</div>

<div class="booking-detail">
    <div class="booking-detail__hero">
        @if($booking->mobil?->foto)
            <img class="booking-detail__image" src="{{ asset('storage/'.$booking->mobil->foto) }}" alt="{{ $booking->mobil->nama_mobil }}">
        @else
            <div class="booking-detail__image booking-detail__placeholder"><i class="fa-solid fa-car"></i></div>
        @endif
        <div>
            <p class="booking-detail__code">Kode Booking: {{ $booking->kode_booking }}</p>
            <h2>{{ $booking->mobil?->nama_mobil ?? 'Mobil tidak tersedia' }}</h2>
            <span class="booking-detail__status">{{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}</span>
        </div>
    </div>

    <div class="booking-detail__card">
        <h3>Rincian Booking</h3>
        <div class="booking-detail__rows">
            <div class="booking-detail__row"><span>Tanggal mulai</span><strong>{{ $booking->tanggal_mulai->format('d M Y') }}</strong></div>
            <div class="booking-detail__row"><span>Tanggal selesai</span><strong>{{ $booking->tanggal_selesai->format('d M Y') }}</strong></div>
            <div class="booking-detail__row"><span>Durasi</span><strong>{{ $booking->tanggal_mulai->diffInDays($booking->tanggal_selesai) }} hari</strong></div>
            <div class="booking-detail__row"><span>Jumlah unit</span><strong>{{ $booking->jumlah_sewa }} unit</strong></div>
            <div class="booking-detail__row"><span>Total harga</span><strong>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</strong></div>
        </div>

        @if($booking->bukti_bayar)
            <p class="booking-proof" style="margin:18px 0 0;"><i class="fa-solid fa-circle-check"></i> Bukti pembayaran sudah dikirim.</p>
        @endif

        @if(in_array($booking->status, ['pending', 'dikonfirmasi']))
            <div class="booking-detail__actions">
                @if(!$booking->bukti_bayar)
                    <form action="{{ route('penyewa.booking-saya.bayar', $booking) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <label class="btn btn-primary" for="bukti_bayar"><i class="fa-solid fa-upload"></i> Pilih Bukti Bayar</label>
                        <input id="bukti_bayar" type="file" name="bukti_bayar" accept="image/jpeg,image/png,application/pdf" required style="display:none;" onchange="this.form.submit()">
                    </form>
                @endif
                <form action="{{ route('penyewa.booking-saya.batalkan', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                    @csrf
                    <button type="submit" class="btn btn-danger"><i class="fa-solid fa-xmark"></i> Batalkan Booking</button>
                </form>
            </div>
        @elseif($booking->status === 'berlangsung' && $booking->penyewaan)
            <div class="booking-detail__actions">
                <a href="{{ route('penyewa.kembali', $booking->penyewaan->id_sewa) }}" class="btn btn-primary"><i class="fa-solid fa-rotate-left"></i> Kembalikan Mobil</a>
            </div>
        @endif
    </div>
</div>
@endsection
