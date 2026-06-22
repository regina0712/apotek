@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1"><i class="fa-solid fa-file-invoice-dollar text-primary me-2"></i>Laporan & Rekapitulasi</h2>
        <p class="text-muted">Analisis data transaksi penjualan obat, restock pembelian dari supplier, serta daftar pelanggan terdaftar.</p>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="card card-custom border-0 p-3 mb-4 shadow-sm">
    <ul class="nav nav-pills" id="adminReportTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') !== 'pembelian' && request('tab') !== 'pelanggan' ? 'active' : '' }} fw-semibold px-4" id="sales-tab" data-bs-toggle="tab" data-bs-target="#sales-panel" type="button" role="tab" aria-controls="sales-panel" aria-selected="true">
                <i class="fa-solid fa-chart-line me-2"></i> Laporan Penjualan Obat
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') === 'pembelian' ? 'active' : '' }} fw-semibold px-4" id="pembelian-tab" data-bs-toggle="tab" data-bs-target="#pembelian-panel" type="button" role="tab" aria-controls="pembelian-panel" aria-selected="false">
                <i class="fa-solid fa-dolly me-2"></i> Rekap Pembelian (Restock)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ request('tab') === 'pelanggan' ? 'active' : '' }} fw-semibold px-4" id="customer-tab" data-bs-toggle="tab" data-bs-target="#customer-panel" type="button" role="tab" aria-controls="customer-panel" aria-selected="false">
                <i class="fa-solid fa-users me-2"></i> Daftar Pelanggan
            </button>
        </li>
    </ul>
</div>

<div class="tab-content" id="adminReportTabsContent">
    
    <!-- PANEL LAPORAN PENJUALAN -->
    <div class="tab-pane fade {{ request('tab') !== 'pembelian' && request('tab') !== 'pelanggan' ? 'show active' : '' }}" id="sales-panel" role="tabpanel" aria-labelledby="sales-tab">
        <div class="card card-custom border-0 p-4 mb-4 shadow-sm">
            <h5 class="fw-bold mb-4">Filter Periode Laporan</h5>
            <form method="GET" action="{{ route('admin.laporan') }}" class="row g-3">
                <input type="hidden" name="tab" value="sales">
                <div class="col-md-4">
                    <label for="start_date" class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date" class="form-control bg-light" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="end_date" id="end_date" class="form-control bg-light" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary fw-semibold w-100 py-2">
                        <i class="fa-solid fa-filter me-1"></i> Terapkan Filter
                    </button>
                </div>
            </form>
        </div>

        <div class="card card-custom border-0 p-4 shadow-sm">
            <h5 class="fw-bold mb-4">Data Penjualan Obat</h5>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Nota / Tgl</th>
                            <th>Nama Pelanggan</th>
                            <th>Nama Obat</th>
                            <th>Harga Satuan</th>
                            <th class="text-center">Jumlah</th>
                            <th>Diskon</th>
                            <th>Total Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($salesReport as $sale)
                            <tr>
                                <td>
                                    <span class="fw-bold">{{ $sale->Nota }}</span>
                                    <small class="text-muted d-block">{{ \Carbon\Carbon::parse($sale->TglNota)->format('d-m-Y H:i') }}</small>
                                </td>
                                <td>{{ $sale->NmPelanggan }}</td>
                                <td>{{ $sale->NmObat }}</td>
                                <td>Rp {{ number_format($sale->HargaJual, 0, ',', '.') }}</td>
                                <td>{{ $sale->Jumlah }}</td>
                                <td>
                                    @if ($sale->Diskon > 0)
                                        <span class="badge bg-danger-subtle text-danger">{{ $sale->Diskon }}%</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="fw-bold text-success">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Tidak ada data penjualan dalam periode ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $salesReport->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    <!-- PANEL REKAP PEMBELIAN (RESTOCK) -->
    <div class="tab-pane fade {{ request('tab') === 'pembelian' ? 'show active' : '' }}" id="pembelian-panel" role="tabpanel" aria-labelledby="pembelian-tab">
        <div class="row g-4">
            <!-- Add Restock Form -->
            <div class="col-xl-4 col-lg-5">
                <div class="card card-custom border-0 p-4 shadow-sm">
                    <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-truck-moving me-2"></i>Restock Obat (Pembelian)</h5>
                    <form action="{{ route('admin.pembelian.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="KdSuplier" class="form-label fw-semibold">Pilih Supplier</label>
                            <select name="KdSuplier" id="KdSuplier" class="form-select bg-light" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->KdSuplier }}">{{ $supplier->NmSupler }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="KdObat" class="form-label fw-semibold">Pilih Obat</label>
                            <select name="KdObat" id="KdObat" class="form-select bg-light" required>
                                <option value="">-- Pilih Obat --</option>
                                @foreach($obats as $obat)
                                    <option value="{{ $obat->KdObat }}">{{ $obat->NmObat }} (Stok: {{ $obat->Stok }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="Jumlah" class="form-label fw-semibold">Jumlah Restock</label>
                                <input type="number" name="Jumlah" id="Jumlah" class="form-control bg-light" required min="1">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="Diskon" class="form-label fw-semibold">Diskon Supplier (%)</label>
                                <input type="number" name="Diskon" id="Diskon" class="form-control bg-light" min="0" max="100" value="0">
                            </div>
                        </div>

                        <div class="d-grid mt-2">
                            <button type="submit" class="btn btn-primary fw-semibold py-2">Proses Restock</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Restock List Table -->
            <div class="col-xl-8 col-lg-7">
                <div class="card card-custom border-0 p-4 shadow-sm">
                    <h5 class="fw-bold mb-4">Histori Pembelian / Restock Obat</h5>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Nota / Waktu</th>
                                    <th>Supplier</th>
                                    <th>Nama Obat</th>
                                    <th>Harga Beli</th>
                                    <th class="text-center">Jumlah</th>
                                    <th>Diskon</th>
                                    <th>Total Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pembelianReport as $pembelian)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ $pembelian->Nota }}</span>
                                            <small class="text-muted d-block">{{ \Carbon\Carbon::parse($pembelian->TglNota)->format('d-m-Y H:i') }}</small>
                                        </td>
                                        <td>{{ $pembelian->NmSupler }}</td>
                                        <td>{{ $pembelian->NmObat }}</td>
                                        <td>Rp {{ number_format($pembelian->HargaBeli, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $pembelian->Jumlah }}</td>
                                        <td>
                                            @if ($pembelian->Diskon > 0)
                                                <span class="badge bg-danger-subtle text-danger">{{ $pembelian->Diskon }}%</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="fw-bold text-danger">Rp {{ number_format($pembelian->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada data restock / pembelian terdaftar.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $pembelianReport->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PANEL DAFTAR PELANGGAN -->
    <div class="tab-pane fade {{ request('tab') === 'pelanggan' ? 'show active' : '' }}" id="customer-panel" role="tabpanel" aria-labelledby="customer-tab">
        <div class="card card-custom border-0 p-4 shadow-sm">
            <h5 class="fw-bold mb-4">Daftar Pelanggan Terdaftar</h5>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Kode Pelanggan</th>
                            <th>Nama Lengkap</th>
                            <th>Alamat Lengkap</th>
                            <th>Kota</th>
                            <th>Nomor HP / Telepon</th>
                            <th>Email Login</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $cust)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2">{{ $cust->KdPelanggan }}</span>
                                </td>
                                <td class="fw-bold text-dark">{{ $cust->NmPelanggan }}</td>
                                <td>{{ $cust->Alamat }}</td>
                                <td>{{ $cust->Kota }}</td>
                                <td class="fw-medium text-secondary">{{ $cust->Telpon }}</td>
                                <td>{{ $cust->user->email ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada pelanggan terdaftar dalam sistem.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $customers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Tab state preservation via URL Parameter
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        
        if (activeTab) {
            const tabEl = document.querySelector('#adminReportTabs button[data-bs-target="#' + activeTab + '-panel"]');
            if (tabEl) {
                const tab = new bootstrap.Tab(tabEl);
                tab.show();
            }
        }

        // Keep active tab state on tab change
        const tabTriggerList = document.querySelectorAll('#adminReportTabs button');
        tabTriggerList.forEach(tabTriggerEl => {
            tabTriggerEl.addEventListener('shown.bs.tab', function (event) {
                const targetId = event.target.getAttribute('data-bs-target').substring(1).replace('-panel', '');
                
                // Update URL parameter dynamically without reload
                const newUrl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?tab=' + targetId;
                window.history.pushState({path: newUrl}, '', newUrl);
            });
        });
    });
</script>
@endsection
