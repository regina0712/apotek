@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1"><i class="fa-solid fa-calendar-times text-danger me-2"></i>Manajemen Kedaluwarsa Obat</h2>
        <p class="text-muted">Melacak obat yang mendekati tanggal kedaluwarsa atau yang telah kedaluwarsa, serta menghapus data obat kedaluwarsa dari sistem.</p>
    </div>
</div>

<!-- Expiry filter tabs -->
<div class="card card-custom border-0 p-4 mb-4 shadow-sm">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <!-- Tabs -->
        <div class="btn-group" role="group">
            <a href="{{ route('apoteker.kadaluarsa.index', ['filter' => 'all', 'search' => request('search')]) }}" 
               class="btn {{ $filter === 'all' ? 'btn-danger' : 'btn-outline-danger' }} fw-semibold px-4">
                Semua Peringatan (&le; 30 Hari)
            </a>
            <a href="{{ route('apoteker.kadaluarsa.index', ['filter' => 'expired', 'search' => request('search')]) }}" 
               class="btn {{ $filter === 'expired' ? 'btn-danger' : 'btn-outline-danger' }} fw-semibold px-4">
                Sudah Kedaluwarsa
            </a>
            <a href="{{ route('apoteker.kadaluarsa.index', ['filter' => 'near', 'search' => request('search')]) }}" 
               class="btn {{ $filter === 'near' ? 'btn-danger' : 'btn-outline-danger' }} fw-semibold px-4">
                Segera Kadaluwarsa (&le; 30 Hari)
            </a>
        </div>
        
        <!-- Search bar -->
        <form action="{{ route('apoteker.kadaluarsa.index') }}" method="GET" class="d-flex gap-2">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Cari nama obat..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-sm btn-danger fw-semibold">Cari</button>
        </form>
    </div>
</div>

<!-- Warning box -->
<div class="alert alert-warning border-0 shadow-sm d-flex align-items-center mb-4 p-3" role="alert" style="border-radius: 0.75rem;">
    <i class="fa-solid fa-triangle-exclamation fs-3 text-warning me-3"></i>
    <div>
        <strong>Perhatian!</strong> Sesuai regulasi apoteker, data obat yang <strong>sudah kedaluwarsa</strong> dapat dihapus secara permanen demi keamanan pasien. Obat yang segera kedaluwarsa direkomendasikan untuk segera ditarik dari etalase penjualan.
    </div>
</div>

<!-- Table results -->
<div class="card card-custom border-0 p-4 shadow-sm">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th>Kode / Nama Obat</th>
                    <th>Jenis / Satuan</th>
                    <th>Supplier</th>
                    <th>Stok Tersedia</th>
                    <th>Tanggal Kadaluarsa</th>
                    <th>Status / Sisa Hari</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($obats as $obat)
                    @php
                        $expiry = \Carbon\Carbon::parse($obat->tanggal_kadaluarsa);
                        $isExpired = $expiry->isPast();
                        $diffInDays = now()->startOfDay()->diffInDays($expiry->startOfDay(), false);
                    @endphp
                    <tr>
                        <td>
                            <span class="fw-bold text-dark">{{ $obat->KdObat }}</span>
                            <small class="text-muted d-block">{{ $obat->NmObat }}</small>
                        </td>
                        <td>
                            <span class="badge bg-secondary-subtle text-secondary">{{ $obat->Jenis }}</span>
                            <small class="text-muted d-block">{{ $obat->Satuan }}</small>
                        </td>
                        <td>
                            <small class="fw-medium">{{ $obat->supplier->NmSupler }}</small>
                        </td>
                        <td>
                            <span class="fw-bold">{{ $obat->Stok }}</span>
                        </td>
                        <td>
                            <span class="fw-semibold {{ $isExpired ? 'text-danger' : 'text-warning' }}">
                                {{ $expiry->format('d F Y') }}
                            </span>
                        </td>
                        <td>
                            @if ($isExpired)
                                <span class="badge bg-danger px-3 py-2">Kedaluwarsa ({{ abs($diffInDays) }} hari lalu)</span>
                            @else
                                <span class="badge bg-warning text-dark px-3 py-2">Kadaluwarsa dalam {{ $diffInDays }} hari</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($isExpired)
                                <form action="{{ route('apoteker.kadaluarsa.destroy', $obat->KdObat) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data obat yang sudah kadaluarsa ini? Tindakan ini permanen.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger fw-semibold d-inline-flex align-items-center gap-1">
                                        <i class="fa-regular fa-trash-can"></i> Hapus Permanen
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-outline-secondary" disabled title="Hanya obat kedaluwarsa yang dapat dihapus dari halaman ini">
                                    <i class="fa-solid fa-ban me-1"></i> Tidak Dapat Dihapus
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="fa-solid fa-circle-check text-success fs-1 mb-3"></i>
                            <p class="mb-0">Bagus! Tidak ditemukan data obat kadaluwarsa pada kategori filter ini.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $obats->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
