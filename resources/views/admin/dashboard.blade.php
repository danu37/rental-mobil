@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('sidebar-menu')
    <div class="menu-label">Menu Utama</div>
    <a href="{{ route('admin.dashboard') }}" class="menu-item active">
        <i class="fa-solid fa-gauge-high"></i> Dashboard
    </a>
    <a href="{{ route('admin.mobil') }}" class="menu-item">
        <i class="fa-solid fa-car"></i> Kelola Mobil
    </a>
    <a href="{{ route('admin.penyewaan') }}" class="menu-item">
        <i class="fa-solid fa-clipboard-list"></i> Data Penyewaan
    </a>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fa-solid fa-car"></i></div>
        <div>
            <div class="stat-label">Total Unit Mobil</div>
            <div class="stat-value">{{ $totalMobil }}</div>
            <div class="stat-sub">unit tersedia di armada</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fa-solid fa-key"></i></div>
        <div>
            <div class="stat-label">Sedang Disewa</div>
            <div class="stat-value">{{ $totalDisewa }}</div>
            <div class="stat-sub">transaksi aktif</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
        <div>
            <div class="stat-label">Selesai Bulan Ini</div>
            <div class="stat-value">{{ $totalSelesai }}</div>
            <div class="stat-sub">transaksi selesai</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <div>
            <div class="stat-label">Ada Denda</div>
            <div class="stat-value">{{ $totalDenda }}</div>
            <div class="stat-sub">transaksi perlu tindak lanjut</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Penyewaan Terbaru</div>
        <a href="{{ route('admin.penyewaan') }}" class="btn btn-outline btn-sm">
            Lihat Semua <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
    <div class="card-body">
        @if($penyewaan->isEmpty())
            <div class="empty-state">
                <i class="fa-solid fa-inbox"></i>
                <p>Belum ada data penyewaan.</p>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Penyewa</th>
                        <th>Mobil</th>
                        <th>Tanggal Sewa</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penyewaan as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $p->user->username ?? '-' }}</td>
                        <td>{{ $p->mobil->nama_mobil ?? '-' }}</td>
                        <td>{{ optional($p->tanggal_sewa)->format('d M Y') }}</td>
                        <td>{{ optional($p->tanggal_kembali_rencana)->format('d M Y') }}</td>
                        <td>
                            @if($p->status === 'aktif')
                                <span class="badge badge-info">Aktif</span>
                            @elseif($p->status === 'selesai')
                                <span class="badge badge-success">Selesai</span>
                            @elseif($p->status === 'terlambat')
                                <span class="badge badge-danger">Terlambat</span>
                            @else
                                <span class="badge badge-warning">{{ ucfirst($p->status) }}</span>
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
