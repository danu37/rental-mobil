@extends('layouts.app')

@section('title', 'Booking Saya')
@section('page-title', 'Booking Saya')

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
    .booking-page {
        max-width: 1000px;
    }

    .booking-filter {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        padding-bottom: 4px;
        margin-bottom: 20px;
    }

    .booking-filter a {
        flex-shrink: 0;
        padding: 8px 14px;
        border: 1px solid var(--gray-300);
        border-radius: 999px;
        color: var(--gray-700);
        background: var(--white);
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .booking-filter a.active {
        border-color: var(--navy);
        color: var(--white);
        background: var(--navy);
    }

    .booking-list {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .booking-card {
        display: flex;
        gap: 16px;
        padding: 16px;
        background: var(--white);
        border: 1px solid var(--gray-100);
        border-radius: 16px;
        box-shadow: 0 2px 16px rgba(15, 32, 68, .05);
    }

    .booking-card__thumb {
        width: 120px;
        height: 92px;
        flex-shrink: 0;
        border-radius: 12px;
        object-fit: cover;
        background: var(--gray-100);
    }

    .booking-card__placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--gray-300);
        font-size: 30px;
    }

    .booking-card__body {
        flex: 1;
        min-width: 0;
    }

    .booking-card__top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        flex-wrap: wrap;
    }

    .booking-card__code {
        margin: 0 0 3px;
        color: var(--gray-500);
        font-size: 11px;
    }

    .booking-card__name {
        margin: 0;
        color: var(--navy);
        font-size: 16px;
        font-weight: 800;
    }

    .booking-status {
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .booking-status.pending {
        color: #b7790a;
        background: rgba(245, 166, 35, .15);
    }

    .booking-status.confirmed,
    .booking-status.ongoing {
        color: var(--navy-light);
        background: rgba(26, 50, 96, .1);
    }

    .booking-status.done {
        color: var(--success);
        background: rgba(56, 161, 105, .12);
    }

    .booking-status.cancelled {
        color: var(--danger);
        background: rgba(229, 62, 62, .1);
    }

    .booking-card__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        margin: 10px 0;
        color: var(--gray-500);
        font-size: 12px;
    }

    .booking-card__meta strong {
        color: var(--navy);
    }

    .booking-card__price {
        margin: 0 0 10px;
        color: var(--gold-dark);
        font-size: 16px;
        font-weight: 800;
    }

    .booking-card__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .booking-card__actions form {
        margin: 0;
    }

    .booking-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 8px;
        border: 1px solid var(--gray-300);
        background: var(--white);
        color: var(--navy);
        font: 700 12px inherit;
        cursor: pointer;
        text-decoration: none;
    }

    .booking-btn--pay {
        border-color: var(--gold);
        background: var(--gold);
    }

    .booking-btn--cancel {
        border-color: rgba(229, 62, 62, .25);
        color: var(--danger);
    }

    .booking-empty {
        padding: 56px 24px;
        text-align: center;
        background: var(--white);
        border: 1px dashed var(--gray-300);
        border-radius: 16px;
        color: var(--gray-500);
    }

    .booking-empty i {
        margin-bottom: 12px;
        font-size: 36px;
        opacity: .45;
    }

    .booking-empty h3 {
        margin: 0 0 6px;
        color: var(--navy);
        font-size: 16px;
    }

    .booking-empty p {
        margin: 0 0 18px;
        font-size: 13px;
    }

    .booking-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 300;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(15, 32, 68, .55);
    }

    .booking-modal.open {
        display: flex;
    }

    .booking-modal__card {
        width: 100%;
        max-width: 400px;
        padding: 24px;
        border-radius: 16px;
        background: var(--white);
        box-shadow: 0 24px 64px rgba(15, 32, 68, .2);
    }

    .booking-modal__card h3 {
        margin: 0 0 5px;
        color: var(--navy);
        font-size: 17px;
    }

    .booking-modal__card p {
        margin: 0 0 16px;
        color: var(--gray-500);
        font-size: 12px;
    }

    .booking-modal__file {
        width: 100%;
        margin-bottom: 16px;
        padding: 10px;
        border: 1px dashed var(--gray-300);
        border-radius: 8px;
        font: 13px inherit;
    }

    .booking-modal__actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    @media (max-width:600px) {
        .booking-card {
            flex-direction: column;
        }

        .booking-card__thumb {
            width: 100%;
            height: 150px;
        }
    }
</style>
@endpush

@section('content')
@if($errors->any())
<div class="alert alert-danger"><i class="fa-solid fa-circle-xmark"></i>{{ $errors->first() }}</div>
@endif
@php
$statusMap = [
'pending' => ['label' => 'Menunggu Konfirmasi', 'class' => 'pending'],
'dikonfirmasi' => ['label' => 'Dikonfirmasi', 'class' => 'confirmed'],
'berlangsung' => ['label' => 'Sedang Berlangsung', 'class' => 'ongoing'],
'selesai' => ['label' => 'Selesai', 'class' => 'done'],
'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'cancelled'],
];
$activeStatus = request('status');
@endphp

<div class="page-header booking-page">
    <div>
        <div class="page-header-title">Booking Saya</div>
        <div class="page-header-sub">Pantau status booking dan kirim bukti pembayaran.</div>
    </div>
    <a href="{{ route('penyewa.dashboard') }}" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Booking Baru</a>
</div>

<div class="booking-filter">
    <a href="{{ route('penyewa.booking-saya.index') }}" class="{{ !$activeStatus ? 'active' : '' }}">Semua</a>
    @foreach ($statusMap as $key => $item)
    <a href="{{ route('penyewa.booking-saya.index', ['status' => $key]) }}" class="{{ $activeStatus === $key ? 'active' : '' }}">{{ $item['label'] }}</a>
    @endforeach
</div>

<div class="booking-list">
    @forelse ($bookings as $booking)
    @php $status = $statusMap[$booking->status] ?? ['label' => ucfirst($booking->status), 'class' => 'pending']; @endphp
    <article class="booking-card">
        @if($booking->mobil?->foto)
        <img class="booking-card__thumb" src="{{ asset('storage/'.$booking->mobil->foto) }}" alt="{{ $booking->mobil->nama_mobil }}">
        @else
        <div class="booking-card__thumb booking-card__placeholder"><i class="fa-solid fa-car"></i></div>
        @endif
        <div class="booking-card__body">
            <div class="booking-card__top">
                <div>
                    <p class="booking-card__code">Kode: {{ $booking->kode_booking }}</p>
                    <h3 class="booking-card__name">{{ $booking->mobil?->nama_mobil ?? 'Mobil tidak tersedia' }}</h3>
                </div>
                <span class="booking-status {{ $status['class'] }}">{{ $status['label'] }}</span>
            </div>
            <div class="booking-card__meta">
                <span>Mulai: <strong>{{ $booking->tanggal_mulai->format('d M Y') }}</strong></span>
                <span>Selesai: <strong>{{ $booking->tanggal_selesai->format('d M Y') }}</strong></span>
                <span>Durasi: <strong>{{ $booking->tanggal_mulai->diffInDays($booking->tanggal_selesai) }} hari</strong></span>
                <span>Unit: <strong>{{ $booking->jumlah_sewa }}</strong></span>
            </div>
            <p class="booking-card__price">Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
            <div class="booking-card__actions">
                <a href="{{ route('penyewa.booking-saya.show', $booking) }}" class="booking-btn"><i class="fa-solid fa-eye"></i> Detail</a>
                @if(in_array($booking->status, ['pending', 'dikonfirmasi']) && !$booking->bukti_bayar)
                <button type="button" class="booking-btn booking-btn--pay" onclick="document.getElementById('modal-bayar-{{ $booking->id }}').classList.add('open')"><i class="fa-solid fa-upload"></i> Bayar</button>
                @endif
                @if(in_array($booking->status, ['pending', 'dikonfirmasi']))
                <form action="{{ route('penyewa.booking-saya.batalkan', $booking) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                    @csrf
                    <button type="submit" class="booking-btn booking-btn--cancel"><i class="fa-solid fa-xmark"></i> Batalkan</button>
                </form>
                @endif
            </div>
        </div>
    </article>

    @if(in_array($booking->status, ['pending', 'dikonfirmasi']) && !$booking->bukti_bayar)
    <div class="booking-modal" id="modal-bayar-{{ $booking->id }}" role="dialog" aria-modal="true">
        <div class="booking-modal__card">
            <h3>Upload Bukti Pembayaran</h3>
            <p>{{ $booking->mobil?->nama_mobil ?? 'Booking' }} · Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</p>
            <form action="{{ route('penyewa.booking-saya.bayar', $booking) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="bukti_bayar" accept="image/jpeg,image/png,application/pdf" class="booking-modal__file" required>
                <div class="booking-modal__actions">
                    <button type="button" class="booking-btn" onclick="document.getElementById('modal-bayar-{{ $booking->id }}').classList.remove('open')">Batal</button>
                    <button type="submit" class="booking-btn booking-btn--pay">Kirim Bukti</button>
                </div>
            </form>
        </div>
    </div>
    @endif
    @empty
    <div class="booking-empty">
        <i class="fa-solid fa-calendar-xmark"></i>
        <h3>Belum ada booking</h3>
        <p>Mulai booking mobil untuk melihat statusnya di halaman ini.</p>
        <a href="{{ route('penyewa.dashboard') }}" class="btn btn-primary btn-xs">
            <i class="fa-solid fa-car"></i> Cari Mobil
        </a>
    </div>
    @endforelse
</div>

@if($bookings->hasPages())
<div style="margin-top:24px;">{{ $bookings->links() }}</div>
@endif
@endsection
