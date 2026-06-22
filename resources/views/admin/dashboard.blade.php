@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
        <p class="text-muted">Apotek Sehat - Panel Utama Manajemen Sistem dan Integrasi Data</p>
    </div>
</div>

<!-- Admin Stats Row -->
<div class="row g-4 mb-5">
    <div class="col-lg-3 col-sm-6">
        <div class="card card-custom border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted text-uppercase fw-semibold fs-8">Apoteker</span>
                    <h2 class="fw-bold mb-0 mt-1">{{ $totalApoteker }}</h2>
                </div>
                <div class="p-3 bg-primary-subtle text-primary rounded-3">
                    <i class="fa-solid fa-user-doctor fs-3"></i>
                </div>
            </div>
            <a href="{{ route('admin.apoteker.index') }}" class="text-primary mt-3 text-decoration-none fs-8 fw-semibold">
                Kelola Apoteker <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-sm-6">
        <div class="card card-custom border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted text-uppercase fw-semibold fs-8">Supplier</span>
                    <h2 class="fw-bold mb-0 mt-1">{{ $totalSupplier }}</h2>
                </div>
                <div class="p-3 bg-info-subtle text-info rounded-3">
                    <i class="fa-solid fa-truck-field fs-3"></i>
                </div>
            </div>
            <a href="{{ route('admin.obat_supplier.index') }}#tambah-supplier" class="text-info mt-3 text-decoration-none fs-8 fw-semibold">
                Kelola Supplier <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-sm-6">
        <div class="card card-custom border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted text-uppercase fw-semibold fs-8">Total Obat</span>
                    <h2 class="fw-bold mb-0 mt-1">{{ $totalObat }}</h2>
                </div>
                <div class="p-3 bg-success-subtle text-success rounded-3">
                    <i class="fa-solid fa-pills fs-3"></i>
                </div>
            </div>
            <a href="{{ route('admin.obat_supplier.index') }}#daftar-obat" class="text-success mt-3 text-decoration-none fs-8 fw-semibold">
                Cek Stok Obat <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-sm-6">
        <div class="card card-custom border-0 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted text-uppercase fw-semibold fs-8">Pelanggan Terdaftar</span>
                    <h2 class="fw-bold mb-0 mt-1">{{ $totalPelanggan }}</h2>
                </div>
                <div class="p-3 bg-warning-subtle text-warning rounded-3">
                    <i class="fa-solid fa-users fs-3"></i>
                </div>
            </div>
            <a href="{{ route('admin.laporan') }}?tab=pelanggan" class="text-warning mt-3 text-decoration-none fs-8 fw-semibold">
                Lihat Pelanggan <i class="fa-solid fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>

<!-- Financial Summary Row -->
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="card card-custom border-0 p-4" style="background: linear-gradient(135deg, #e0f2fe, #bae6fd);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-sky-800 text-uppercase fw-bold fs-8 mb-1">Total Pendapatan Penjualan</h6>
                    <h2 class="fw-bold text-sky-950 mb-0">Rp {{ number_format($totalSalesRevenue, 0, ',', '.') }}</h2>
                    <small class="text-sky-700">Akumulasi seluruh transaksi pembelian oleh pelanggan</small>
                </div>
                <div class="p-3 bg-white rounded-3 text-primary shadow-sm">
                    <i class="fa-solid fa-wallet fs-2"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card card-custom border-0 p-4" style="background: linear-gradient(135deg, #fee2e2, #fecaca);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-red-800 text-uppercase fw-bold fs-8 mb-1">Total Pengeluaran Pembelian (Restock)</h6>
                    <h2 class="fw-bold text-red-950 mb-0">Rp {{ number_format($totalRestockCost, 0, ',', '.') }}</h2>
                    <small class="text-red-700">Akumulasi pengeluaran belanja obat dari supplier</small>
                </div>
                <div class="p-3 bg-white rounded-3 text-danger shadow-sm">
                    <i class="fa-solid fa-circle-arrow-down fs-2"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Performance & Quick Actions -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card card-custom border-0 p-4 h-100">
            <h5 class="fw-bold mb-4"><i class="fa-solid fa-chart-line text-primary me-2"></i>Rekapitulasi Volume Penjualan Bulanan</h5>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr class="text-muted border-bottom">
                            <th>Bulan</th>
                            <th class="text-end">Jumlah Obat Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salesPerMonth as $data)
                            <tr>
                                <td class="py-2 fw-medium">{{ \Carbon\Carbon::parse($data->month . '-01')->format('F Y') }}</td>
                                <td class="text-end py-2 fw-bold text-primary">{{ $data->total_qty }} unit</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted py-4">Belum ada volume penjualan yang terekam.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card card-custom border-0 p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="fa-solid fa-circle-info text-info me-2"></i>Informasi Sistem & Akses</h5>
            <p class="text-muted fs-7">Sebagai Admin, Anda memegang hak akses tertinggi dalam mengelola database supplier, memvalidasi data obat, serta mendaftarkan kredensial apoteker baru.</p>
            <hr>
            <div class="row g-2">
                <div class="col-6">
                    <a href="{{ route('admin.apoteker.index') }}" class="btn btn-outline-primary d-block py-3 text-center fw-semibold rounded-3">
                        <i class="fa-solid fa-user-doctor d-block fs-3 mb-2"></i> Daftar Apoteker
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.obat_supplier.index') }}" class="btn btn-outline-info d-block py-3 text-center fw-semibold rounded-3">
                        <i class="fa-solid fa-truck-field d-block fs-3 mb-2"></i> Obat & Supplier
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.laporan') }}?tab=pembelian" class="btn btn-outline-success d-block py-3 text-center fw-semibold rounded-3">
                        <i class="fa-solid fa-dolly d-block fs-3 mb-2"></i> Restock Obat
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.laporan') }}" class="btn btn-outline-warning d-block py-3 text-center fw-semibold rounded-3">
                        <i class="fa-solid fa-file-invoice-dollar d-block fs-3 mb-2"></i> Laporan Keuangan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
