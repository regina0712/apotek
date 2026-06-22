@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1"><i class="fa-solid fa-pills text-primary me-2"></i>Manajemen Obat & Supplier</h2>
        <p class="text-muted">Kelola data master supplier obat serta katalog obat dengan pengaturan status aktif / nonaktif.</p>
    </div>
</div>

<!-- Tabs Navigation -->
<div class="card card-custom border-0 p-3 mb-4 shadow-sm">
    <ul class="nav nav-pills" id="adminMasterTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold px-4" id="supplier-tab" data-bs-toggle="tab" data-bs-target="#supplier-panel" type="button" role="tab" aria-controls="supplier-panel" aria-selected="true">
                <i class="fa-solid fa-truck-field me-2"></i> Manajemen Supplier
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold px-4" id="obat-tab" data-bs-toggle="tab" data-bs-target="#obat-panel" type="button" role="tab" aria-controls="obat-panel" aria-selected="false">
                <i class="fa-solid fa-capsules me-2"></i> Manajemen Obat
            </button>
        </li>
    </ul>
</div>

<div class="tab-content" id="adminMasterTabsContent">
    
    <!-- PANEL SUPPLIER -->
    <div class="tab-pane fade show active" id="supplier-panel" role="tabpanel" aria-labelledby="supplier-tab">
        <div class="row g-4">
            <!-- Add Supplier Form -->
            <div class="col-lg-4" id="tambah-supplier">
                <div class="card card-custom border-0 p-4 shadow-sm">
                    <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-truck-ramp-box me-2"></i>Daftarkan Supplier Baru</h5>
                    <form action="{{ route('admin.supplier.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="KdSuplier" class="form-label fw-semibold">Kode Supplier</label>
                            <input type="text" name="KdSuplier" id="KdSuplier" class="form-control bg-light" required placeholder="Contoh: SPL-01">
                        </div>
                        <div class="mb-3">
                            <label for="NmSupler" class="form-label fw-semibold">Nama Supplier</label>
                            <input type="text" name="NmSupler" id="NmSupler" class="form-control bg-light" required placeholder="Nama PT / Distributor">
                        </div>
                        <div class="mb-3">
                            <label for="Alamat" class="form-label fw-semibold">Alamat Kantor</label>
                            <input type="text" name="Alamat" id="Alamat" class="form-control bg-light" required placeholder="Jalan, No. Bangunan">
                        </div>
                        <div class="mb-3">
                            <label for="Kota" class="form-label fw-semibold">Kota</label>
                            <input type="text" name="Kota" id="Kota" class="form-control bg-light" required placeholder="Contoh: Jakarta">
                        </div>
                        <div class="mb-4">
                            <label for="Telpon" class="form-label fw-semibold">Nomor Telepon</label>
                            <input type="text" name="Telpon" id="Telpon" class="form-control bg-light" required placeholder="Contoh: 021-123456">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary fw-semibold">Daftarkan Supplier</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Supplier List Table -->
            <div class="col-lg-8">
                <div class="card card-custom border-0 p-4 shadow-sm">
                    <h5 class="fw-bold mb-4">Daftar Partner Supplier</h5>
                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Supplier</th>
                                    <th>Alamat</th>
                                    <th>Kota</th>
                                    <th>Telepon</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($suppliers as $supplier)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary px-3 py-2">{{ $supplier->KdSuplier }}</span>
                                        </td>
                                        <td class="fw-bold text-dark">{{ $supplier->NmSupler }}</td>
                                        <td>{{ $supplier->Alamat }}</td>
                                        <td>{{ $supplier->Kota }}</td>
                                        <td class="fw-medium text-secondary">{{ $supplier->Telpon }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada supplier yang didaftarkan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PANEL OBAT -->
    <div class="tab-pane fade" id="obat-panel" role="tabpanel" aria-labelledby="obat-tab">
        <div class="row g-4">
            <!-- Add/Edit Drug Form -->
            <div class="col-xl-4 col-lg-5">
                <div class="card card-custom border-0 p-4 shadow-sm" id="form-obat-container">
                    <h5 class="fw-bold mb-4 text-primary" id="form-title"><i class="fa-solid fa-square-plus me-2"></i>Daftarkan Obat Baru</h5>
                    <form id="obatForm" action="{{ route('admin.obat.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div id="method-container"></div>
                        
                        <div class="mb-3">
                            <label for="KdObat" class="form-label fw-semibold">Kode Obat</label>
                            <input type="text" name="KdObat" id="KdObat" class="form-control bg-light" required placeholder="Contoh: OBT-001">
                        </div>

                        <div class="mb-3">
                            <label for="NmObat" class="form-label fw-semibold">Nama Obat</label>
                            <input type="text" name="NmObat" id="NmObat" class="form-control bg-light" required placeholder="Nama obat">
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="Jenis" class="form-label fw-semibold">Jenis</label>
                                <input type="text" name="Jenis" id="Jenis" class="form-control bg-light" required placeholder="Contoh: Kapsul">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="Satuan" class="form-label fw-semibold">Satuan</label>
                                <input type="text" name="Satuan" id="Satuan" class="form-control bg-light" required placeholder="Contoh: Box">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="HargaBeli" class="form-label fw-semibold">Harga Beli (Rp)</label>
                                <input type="number" name="HargaBeli" id="HargaBeli" class="form-control bg-light" required min="0">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="HargaJual" class="form-label fw-semibold">Harga Jual (Rp)</label>
                                <input type="number" name="HargaJual" id="HargaJual" class="form-control bg-light" required min="0">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="Stok" class="form-label fw-semibold">Stok</label>
                                <input type="number" name="Stok" id="Stok" class="form-control bg-light" required min="0">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select name="status" id="status" class="form-select bg-light" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="KdSuplier" class="form-label fw-semibold">Supplier</label>
                            <select name="KdSuplier" id="KdSuplier" class="form-select bg-light" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach ($suppliers as $supplier)
                                    <option value="{{ $supplier->KdSuplier }}">{{ $supplier->NmSupler }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="tanggal_kadaluarsa" class="form-label fw-semibold">Tanggal Kadaluarsa</label>
                            <input type="date" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" class="form-control bg-light" required>
                        </div>
                        <div class="mb-4">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi Obat</label>
                            <textarea class="form-control" name="deskripsi" id="deskripsi" rows="3">{{ old('deskripsi') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label for="dosis" class="form-label fw-semibold">Dosis & Aturan Pakai</label>
                            <textarea class="form-control" name="dosis" id="dosis" rows="2">{{ old('dosis') }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label for="gambar" class="form-label fw-semibold">Gambar Obat</label>
                            <input type="file" name="gambar" id="gambar" class="form-control bg-light">
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary fw-semibold flex-grow-1" id="submit-btn">Simpan Obat</button>
                            <button type="button" class="btn btn-outline-secondary d-none" id="cancel-edit-btn">Batal</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Drug List Table -->
            <div class="col-xl-8 col-lg-7" id="daftar-obat">
                <div class="card card-custom border-0 p-4 shadow-sm">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                        <h5 class="fw-bold mb-0">Daftar Obat & Status Keaktifan</h5>
                        <form action="{{ route('admin.obat_supplier.index') }}#daftar-obat" method="GET" class="d-flex gap-2 align-items-center">
                            <input type="text" name="search_obat" class="form-control form-control-sm bg-light" placeholder="Cari nama obat..." value="{{ request('search_obat') }}">
                            <input type="date" name="expiring_before" class="form-control form-control-sm bg-light" value="{{ request('expiring_before') }}">
                            <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-custom mb-0">
                            <thead>
                                <tr>
                                    <th>Kode / Nama</th>
                                    <th>Stok / Satuan</th>
                                    <th>Harga (Beli / Jual)</th>
                                    <th>Status</th>
                                    <th>Detail / Informasi</th>
                                    <th>Gambar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($obats as $obat)
                                    <tr>
                                        <td>
                                            <span class="fw-bold text-dark">{{ $obat->KdObat }}</span>
                                            <small class="text-muted d-block">{{ $obat->NmObat }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ $obat->Stok }}</span>
                                            <small class="text-muted d-block">{{ $obat->Satuan }}</small>
                                        </td>
                                        <td>
                                            <small class="text-muted d-block">Beli: Rp {{ number_format($obat->HargaBeli, 0, ',', '.') }}</small>
                                            <span class="fw-semibold text-primary">Jual: Rp {{ number_format($obat->HargaJual, 0, ',', '.') }}</span>
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.obat.toggle', $obat->KdObat) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm {{ $obat->status === 'aktif' ? 'btn-success' : 'btn-outline-secondary' }} px-3 rounded-pill text-capitalize shadow-sm">
                                                    {{ $obat->status }}
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailObatModal" data-nama="{{ $obat->NmObat }}" data-deskripsi="{{ $obat->deskripsi ?? '' }}" data-dosis="{{ $obat->dosis ?? '' }}" data-efek="{{ $obat->efek_samping ?? '' }}">
                                                <i class="fa-solid fa-eye"></i> Detail
                                            </button>
                                        </td>
                                        <td class="text-center">
                                            {!! $obat->gambar ? '<img src="' . asset('storage/' . $obat->gambar) . '" class="img-thumbnail" style="max-width:80px;" />' : '<img src="' . asset('images/placeholder.png') . '" class="img-thumbnail" style="max-width:80px;" />' !!}
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <button class="btn btn-sm btn-outline-primary edit-obat-btn" 
                                                        data-kdobat="{{ $obat->KdObat }}"
                                                        data-nmobat="{{ $obat->NmObat }}"
                                                        data-jenis="{{ $obat->Jenis }}"
                                                        data-satuan="{{ $obat->Satuan }}"
                                                        data-hargabeli="{{ $obat->HargaBeli }}"
                                                        data-hargajual="{{ $obat->HargaJual }}"
                                                        data-stok="{{ $obat->Stok }}"
                                                        data-status="{{ $obat->status }}"
                                                        data-kdsuplier="{{ $obat->KdSuplier }}"
                                                        data-kadaluarsa="{{ $obat->tanggal_kadaluarsa }}"
                                                        data-deskripsi="{{ $obat->deskripsi }}"
                                                        data-dosis="{{ $obat->dosis }}"
                                                        data-efek="{{ $obat->efek_samping }}"
                                                        data-gambar="{{ $obat->gambar }}">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <form action="{{ route('admin.obat.destroy', $obat->KdObat) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus obat ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fa-regular fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Data obat tidak ditemukan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $obats->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailObatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalObatTitle">Detail Informasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h6 class="fw-bold">Deskripsi:</h6>
                <p id="modalDeskripsi"></p>
                <h6 class="fw-bold">Dosis:</h6>
                <p id="modalDosis"></p>
                <h6 class="fw-bold">Efek Samping:</h6>
                <p id="modalEfek"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Tab preservation logic using URL Hash
        const url = document.location.toString();
        if (url.match('#')) {
            const tabEl = document.querySelector('#adminMasterTabs button[data-bs-target="#' + url.split('#')[1] + '"]');
            if (tabEl) {
                const tab = new bootstrap.Tab(tabEl);
                tab.show();
            }
        }

        const tabTriggerList = document.querySelectorAll('#adminMasterTabs button');
        tabTriggerList.forEach(tabTriggerEl => {
            tabTriggerEl.addEventListener('shown.bs.tab', function (event) {
                window.location.hash = event.target.getAttribute('data-bs-target').substring(1);
            });
        });

        // Detail Modal Logic
        const detailModal = document.getElementById('detailObatModal');
        detailModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('modalObatTitle').textContent = button.getAttribute('data-nama');
            document.getElementById('modalDeskripsi').textContent = button.getAttribute('data-deskripsi') || '-';
            document.getElementById('modalDosis').textContent = button.getAttribute('data-dosis') || '-';
            document.getElementById('modalEfek').textContent = button.getAttribute('data-efek') || '-';
        });

        // Edit Drug Setup
        const editButtons = document.querySelectorAll('.edit-obat-btn');
        const obatForm = document.getElementById('obatForm');
        const formTitle = document.getElementById('form-title');
        const submitBtn = document.getElementById('submit-btn');
        const cancelBtn = document.getElementById('cancel-edit-btn');
        const methodContainer = document.getElementById('method-container');

        const fKdobat = document.getElementById('KdObat');
        const fNmobat = document.getElementById('NmObat');
        const fJenis = document.getElementById('Jenis');
        const fSatuan = document.getElementById('Satuan');
        const fHargaBeli = document.getElementById('HargaBeli');
        const fHargaJual = document.getElementById('HargaJual');
        const fStok = document.getElementById('Stok');
        const fStatus = document.getElementById('status');
        const fSupplier = document.getElementById('KdSuplier');
        const fKadaluarsa = document.getElementById('tanggal_kadaluarsa');
        const fDeskripsi = document.getElementById('deskripsi');
        const fDosis = document.getElementById('dosis');
        const fEfek = document.getElementById('efek_samping');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                fKdobat.value = this.getAttribute('data-kdobat');
                fKdobat.setAttribute('readonly', 'true');
                fNmobat.value = this.getAttribute('data-nmobat');
                fJenis.value = this.getAttribute('data-jenis');
                fSatuan.value = this.getAttribute('data-satuan');
                fHargaBeli.value = this.getAttribute('data-hargabeli');
                fHargaJual.value = this.getAttribute('data-hargajual');
                fStok.value = this.getAttribute('data-stok');
                fStatus.value = this.getAttribute('data-status');
                fSupplier.value = this.getAttribute('data-kdsuplier');
                fKadaluarsa.value = this.getAttribute('data-kadaluarsa');
                fDeskripsi.value = this.getAttribute('data-deskripsi');
                fDosis.value = this.getAttribute('data-dosis');
                fEfek.value = this.getAttribute('data-efek');

                obatForm.setAttribute('action', `/admin/obat/${fKdobat.value}`);
                methodContainer.innerHTML = '<input type="hidden" name="_method" value="PUT">';
                formTitle.innerHTML = '<i class="fa-solid fa-pen-to-square me-2"></i>Edit Data Obat';
                submitBtn.textContent = 'Update Data';
                cancelBtn.classList.remove('d-none');
                document.getElementById('form-obat-container').scrollIntoView({ behavior: 'smooth' });
            });
        });

        cancelBtn.addEventListener('click', function () {
            fKdobat.value = '';
            fKdobat.removeAttribute('readonly');
            obatForm.reset();
            fDeskripsi.value = '';
            fDosis.value = '';
            fEfek.value = '';

            obatForm.setAttribute('action', '/admin/obat');
            methodContainer.innerHTML = '';
            formTitle.innerHTML = '<i class="fa-solid fa-square-plus me-2"></i>Daftarkan Obat Baru';
            submitBtn.textContent = 'Simpan Obat';
            cancelBtn.classList.add('d-none');
        });
    });
</script>
@endsection
