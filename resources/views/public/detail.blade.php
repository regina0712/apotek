@extends('layouts.app')

@section('content')
<div class="mb-4">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda
    </a>
</div>

<div class="card card-custom border-0 p-5 shadow-sm">
    <div class="row g-4">
        <div class="col-md-5 text-center d-flex align-items-center justify-content-center bg-light rounded-4 p-5">
            <i class="fa-solid fa-file-prescription text-primary-subtle" style="font-size: 10rem;"></i>
        </div>
        <div class="col-md-7">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-primary text-uppercase">{{ $obat->Jenis }}</span>
                @if ($obat->tanggal_kadaluarsa < now()->toDateString())
                    <span class="badge bg-danger">Expired</span>
                @endif
            </div>
            
            <h1 class="fw-bold mb-3">{{ $obat->NmObat }}</h1>
            <h4 class="text-primary fw-bold mb-4">Rp {{ number_format($obat->HargaJual, 0, ',', '.') }}</h4>

            <div class="table-responsive mb-4">
                <table class="table table-borderless">
                    <tbody>
                        <tr>
                            <td class="text-muted ps-0 py-2" style="width: 150px;">Kode Obat</td>
                            <td class="fw-semibold py-2">: {{ $obat->KdObat }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0 py-2">Satuan</td>
                            <td class="fw-semibold py-2">: {{ $obat->Satuan }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0 py-2">Stok Tersedia</td>
                            <td class="fw-semibold py-2">: 
                                <span class="{{ $obat->Stok < 10 ? 'text-danger' : '' }}">{{ $obat->Stok }} {{ $obat->Satuan }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0 py-2">Tgl. Kadaluarsa</td>
                            <td class="fw-semibold py-2">: {{ \Carbon\Carbon::parse($obat->tanggal_kadaluarsa)->format('d F Y') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Supplier Box -->
            <div class="bg-light p-4 rounded-3 mb-4 border border-light-subtle">
                <h6 class="fw-bold mb-2 text-secondary"><i class="fa-solid fa-truck-field me-2"></i>Informasi Supplier</h6>
                <div class="row">
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Nama Supplier</small>
                        <span class="fw-medium">{{ $obat->supplier->NmSupler }}</span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block">Kontak / Telepon</small>
                        <span class="fw-medium">{{ $obat->supplier->Telpon ?? '-' }}</span>
                    </div>
                    <div class="col-12 mt-2">
                        <small class="text-muted d-block">Alamat</small>
                        <span class="fw-medium">{{ $obat->supplier->Alamat }}, {{ $obat->supplier->Kota }}</span>
                    </div>
                </div>
            </div>

            <div>
                @auth
                    @if (auth()->user()->role === 'pelanggan')
                        <a href="{{ route('pelanggan.dashboard') }}?select={{ $obat->KdObat }}" class="btn btn-primary btn-lg px-5 fw-semibold" style="border-radius: 0.75rem;">
                            Beli Obat Ini
                        </a>
                    @else
                        <button class="btn btn-primary btn-lg px-5 fw-semibold" style="border-radius: 0.75rem;" disabled>
                            Hanya untuk Akun Pelanggan
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 fw-semibold" style="border-radius: 0.75rem;">
                        Login untuk Membeli
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
