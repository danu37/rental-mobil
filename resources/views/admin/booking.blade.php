@extends('layouts.app')

@section('title', 'Data Booking')
@section('page-title', 'Data Booking')

@section('sidebar-menu')
    <div class="menu-label">Menu Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="menu-item"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
    <a href="{{ route('admin.mobil') }}" class="menu-item"><i class="fa-solid fa-car"></i> Kelola Mobil</a>
    <a href="{{ route('admin.booking') }}" class="menu-item active"><i class="fa-solid fa-calendar-check"></i> Data Booking</a>
    <a href="{{ route('admin.penyewaan') }}" class="menu-item"><i class="fa-solid fa-clipboard-list"></i> Data Penyewaan</a>
    <div class="menu-label" style="margin-top:10px;">Akun</div>
    <a href="{{ route('profil') }}" class="menu-item"><i class="fa-solid fa-circle-user"></i> Profil Saya</a>
@endsection

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Data Booking</div>
        <div class="page-header-sub">Verifikasi pembayaran dan kelola status booking penyewa.</div>
    </div>
</div>

<div class="card">
    <div class="card-body" style="overflow-x:auto;">
        @if($bookings->isEmpty())
            <div class="empty-state"><i class="fa-solid fa-calendar-xmark"></i><p>Belum ada booking masuk.</p></div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Penyewa</th>
                        <th>Mobil</th>
                        <th>Periode</th>
                        <th>Unit</th>
                        <th>Total</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $booking)
                        <tr>
                            <td>{{ $booking->kode_booking }}</td>
                            <td>{{ $booking->user?->nama ?? $booking->user?->username ?? '-' }}</td>
                            <td>{{ $booking->mobil?->nama_mobil ?? '-' }}</td>
                            <td>
                                {{ $booking->tanggal_mulai->format('d M Y') }}<br>
                                <small>s/d {{ $booking->tanggal_selesai->format('d M Y') }}</small>
                            </td>
                            <td>{{ $booking->jumlah_sewa }}</td>
                            <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if($booking->bukti_bayar)
                                    <a href="{{ route('admin.booking.bukti', $booking) }}" class="btn btn-outline btn-sm">Unduh</a>
                                @else
                                    <span style="color:var(--gray-500);">Belum ada</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusLabels = [
                                        'pending' => 'Pending',
                                        'dikonfirmasi' => 'Dikonfirmasi',
                                        'berlangsung' => 'Berlangsung',
                                        'selesai' => 'Selesai',
                                        'dibatalkan' => 'Dibatalkan',
                                    ];
                                @endphp
                                <span class="badge {{ in_array($booking->status, ['selesai'], true) ? 'badge-success' : (in_array($booking->status, ['dibatalkan'], true) ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $statusLabels[$booking->status] ?? ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td style="white-space:nowrap;">
                                @if($booking->status === 'pending' && $booking->bukti_bayar)
                                    <form action="{{ route('admin.booking.konfirmasi', $booking) }}" method="POST" style="display:inline;">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-primary btn-sm" type="submit">Konfirmasi</button>
                                    </form>
                                @elseif($booking->status === 'dikonfirmasi')
                                    <form action="{{ route('admin.booking.mulai', $booking) }}" method="POST" style="display:inline;">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-primary btn-sm" type="submit">Mulai</button>
                                    </form>
                                @elseif($booking->status === 'berlangsung')
                                    <span style="color:var(--gray-500);">Menunggu pengembalian</span>
                                @endif
                                @if(in_array($booking->status, ['pending', 'dikonfirmasi'], true))
                                    <form action="{{ route('admin.booking.batalkan', $booking) }}" method="POST" style="display:inline;" onsubmit="return confirm('Batalkan booking ini?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-danger btn-sm" type="submit">Batalkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection
