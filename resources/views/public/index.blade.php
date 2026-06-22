@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="row align-items-center mb-5 bg-primary text-white p-5 rounded-4 shadow-sm" style="background: linear-gradient(135deg, #0d6efd, #0284c7);">
    <div class="col-lg-7">
        <h1 class="display-4 fw-bold mb-3">Temukan Obat yang Anda Butuhkan</h1>
        <p class="lead mb-4">Apotek Sehat melayani kebutuhan farmasi Anda dengan cepat, aman, dan terpercaya. Daftar sekarang untuk melakukan transaksi pembelian secara langsung.</p>
        @guest
            <a href="{{ route('register') }}" class="btn btn-light btn-lg text-primary fw-semibold px-4 me-2">Buat Akun</a>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">Masuk</a>
        @endguest
    </div>
    <div class="col-lg-5 text-center d-none d-lg-block">
        <i class="fa-solid fa-pills" style="font-size: 10rem; opacity: 0.15;"></i>
    </div>
</div>

<!-- Stats Row -->
<div class="row mb-5">
    <div class="col-md-4 mb-3">
        <div class="card card-custom border-0 bg-white p-4 h-100">
            <div class="d-flex align-items-center">
                <div class="p-3 rounded-3 bg-primary-subtle text-primary me-4">
                    <i class="fa-solid fa-prescription-bottle-medical fs-2"></i>
                </div>
                <div>
                    <h5 class="text-muted mb-1">Total Jenis Obat Aktif</h5>
                    <h2 class="fw-bold mb-0">{{ $totalObat }}</h2>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8 mb-3">
        <div class="card card-custom border-0 bg-white p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-fire text-danger me-2"></i>Obat Paling Populer / Laris</h5>
            <div class="row">
                @forelse ($obatPalingLaku as $populer)
                    <div class="col-6 col-sm-3 text-center mb-2">
                        <span class="d-block badge bg-light text-dark text-truncate mb-1 py-2 px-3">{{ $populer->NmObat }}</span>
                        <small class="text-muted">
                            @if (isset($populer->total_terjual))
                                Terjual: {{ $populer->total_terjual }}
                            @else
                                Stok: {{ $populer->Stok }}
                            @endif
                        </small>
                    </div>
                @empty
                    <p class="text-muted mb-0 ps-3">Belum ada transaksi terekam.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Search & Filter Area -->
<div class="card card-custom border-0 p-4 mb-4">
    <form method="GET" action="{{ route('home') }}" class="row g-3">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama obat..." value="{{ request('search') }}">
            </div>
        </div>
        <div class="col-md-4">
            <select name="jenis" class="form-select bg-light">
                <option value="">-- Semua Jenis --</option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis }}" {{ request('jenis') == $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button type="submit" class="btn btn-primary fw-semibold">Filter</button>
        </div>
    </form>
</div>

<!-- Drug Catalog -->
<h3 class="fw-bold mb-4">Katalog Obat</h3>
<div class="row">
    @forelse ($obats as $obat)
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card card-custom border-0 h-100">
                <div class="card-body d-flex flex-column">
                    <span class="badge bg-secondary-subtle text-secondary align-self-start mb-2 text-uppercase fs-7">{{ $obat->Jenis }}</span>
                    <h5 class="card-title fw-bold">
                        <a href="{{ route('obat.detail', $obat->KdObat) }}" class="text-decoration-none text-dark hover-primary">{{ $obat->NmObat }}</a>
                    </h5>
                    <p class="text-muted fs-7 mb-3"><i class="fa-solid fa-box me-1"></i> Stok: <span class="fw-semibold">{{ $obat->Stok }} {{ $obat->Satuan }}</span></p>
                    
                    <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted d-block fs-8">Harga Jual</span>
                            <span class="fw-bold text-primary fs-5">Rp {{ number_format($obat->HargaJual, 0, ',', '.') }}</span>
                        </div>
                        @auth
                            @if (auth()->user()->role === 'pelanggan')
                                <a href="{{ route('pelanggan.dashboard') }}?select={{ $obat->KdObat }}" class="btn btn-sm btn-primary rounded-pill px-3">Beli</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Beli</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <i class="fa-solid fa-prescription-bottle fs-1 text-muted mb-3"></i>
            <p class="text-muted mb-0">Obat yang dicari tidak ditemukan.</p>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $obats->links('pagination::bootstrap-5') }}
</div>
@endsection
