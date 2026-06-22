@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Dashboard Apoteker</h2>
        <p class="text-muted">Apotek Sehat - Halaman Ringkasan Data Operasional Apotek</p>
    </div>
</div>

<!-- Stats Dashboard Grid -->
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="card card-custom border-0 p-4 bg-primary text-white h-100" style="background: linear-gradient(135deg, #0d6efd, #0284c7) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 text-uppercase mb-1 fw-bold fs-8">Total Data Obat</h6>
                    <h2 class="fw-bold mb-0">{{ $totalObat }}</h2>
                </div>
                <div class="fs-1 text-white-50">
                    <i class="fa-solid fa-pills"></i>
                </div>
            </div>
            <a href="{{ route('apoteker.obat.index') }}" class="text-white mt-3 text-decoration-none fs-8 fw-medium">
                Kelola Obat <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-custom border-0 p-4 bg-success text-white h-100" style="background: linear-gradient(135deg, #198754, #10b981) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 text-uppercase mb-1 fw-bold fs-8">Transaksi Penjualan</h6>
                    <h2 class="fw-bold mb-0">{{ $totalPenjualan }}</h2>
                </div>
                <div class="fs-1 text-white-50">
                    <i class="fa-solid fa-cash-register"></i>
                </div>
            </div>
            <a href="{{ route('apoteker.penjualan.index') }}" class="text-white mt-3 text-decoration-none fs-8 fw-medium">
                Catat Transaksi <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-custom border-0 p-4 bg-danger text-white h-100" style="background: linear-gradient(135deg, #dc3545, #f43f5e) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-white-50 text-uppercase mb-1 fw-bold fs-8">Obat Kedaluwarsa</h6>
                    <h2 class="fw-bold mb-0">{{ $totalKadaluarsa }}</h2>
                </div>
                <div class="fs-1 text-white-50">
                    <i class="fa-solid fa-calendar-xmark"></i>
                </div>
            </div>
            <a href="{{ route('apoteker.kadaluarsa.index') }}" class="text-white mt-3 text-decoration-none fs-8 fw-medium">
                Cek Kadaluarsa <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card card-custom border-0 p-4 bg-warning text-dark h-100" style="background: linear-gradient(135deg, #ffc107, #f59e0b) !important;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-dark-50 text-uppercase mb-1 fw-bold fs-8">Obat Stok Menipis (&lt; 10)</h6>
                    <h2 class="fw-bold mb-0 text-dark">{{ $stokMenipis }}</h2>
                </div>
                <div class="fs-1 text-dark-50">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <a href="{{ route('apoteker.obat.index') }}?search=" class="text-dark mt-3 text-decoration-none fs-8 fw-medium">
                Cek Stok Obat <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Quick Navigation cards -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card card-custom border-0 p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-bolt text-warning me-2"></i>Aktivitas Cepat</h5>
            <p class="text-muted fs-7">Sebagai Apoteker, Anda dapat memperbarui obat, memasukkan penjualan resep/langsung, dan melacak obat kadaluarsa.</p>
            <div class="d-grid gap-2">
                <a href="{{ route('apoteker.penjualan.index') }}#tambah-penjualan" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 py-2">
                    <i class="fa-solid fa-plus-circle"></i> Input Transaksi Penjualan Baru
                </a>
                <a href="{{ route('apoteker.obat.index') }}#tambah-obat" class="btn btn-outline-dark d-flex align-items-center justify-content-center gap-2 py-2">
                    <i class="fa-solid fa-circle-plus"></i> Tambah Data Obat Baru
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card card-custom border-0 p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-chart-bar text-success me-2"></i>Tren Penjualan Terakhir</h5>
            <p class="text-muted fs-7">Performa penjualan obat dalam beberapa hari terakhir berdasarkan jumlah transaksi penjualan yang dilakukan.</p>
            
            <div class="table-responsive">
                <table class="table table-sm table-borderless mb-0">
                    <thead>
                        <tr class="border-bottom text-muted">
                            <th>Tanggal</th>
                            <th class="text-end">Jumlah Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesChart as $day)
                            <tr>
                                <td class="py-2">{{ \Carbon\Carbon::parse($day->date)->format('d F Y') }}</td>
                                <td class="text-end py-2 fw-semibold">{{ $day->count }} transaksi</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-3">Belum ada aktivitas penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
