@extends('layouts.app')

@section('content')
<div class="row g-4">
    <!-- Pelanggan Profile Card -->
    <div class="col-lg-4">
        <div class="card card-custom border-0 p-4 mb-4">
            <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-address-card me-2"></i>Profil Pelanggan</h5>
            <div class="text-center mb-4">
                <div class="p-3 bg-light rounded-circle d-inline-block mb-3">
                    <i class="fa-solid fa-circle-user text-primary" style="font-size: 4rem;"></i>
                </div>
                <h5 class="fw-bold mb-1">{{ $pelanggan->NmPelanggan }}</h5>
                <span class="badge bg-secondary-subtle text-secondary px-3 py-2">{{ $pelanggan->KdPelanggan }}</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-sm table-borderless">
                    <tbody>
                        <tr>
                            <td class="text-muted ps-0" style="width: 100px;">Alamat</td>
                            <td class="fw-medium">: {{ $pelanggan->Alamat }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Kota</td>
                            <td class="fw-medium">: {{ $pelanggan->Kota }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">No. Telpon</td>
                            <td class="fw-medium">: {{ $pelanggan->Telpon }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Akun Email</td>
                            <td class="fw-medium" style="word-break: break-all;">: {{ auth()->user()->email }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Purchase Form -->
        <div class="card card-custom border-0 p-4">
            <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-cart-shopping me-2"></i>Beli Obat Langsung</h5>
            <form action="{{ route('pelanggan.beli') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="KdObat" class="form-label fw-medium">Pilih Obat</label>
                    <select name="KdObat" id="KdObat" class="form-select bg-light" required>
                        <option value="">-- Pilih Obat --</option>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->KdObat }}" 
                                    data-price="{{ $obat->HargaJual }}" 
                                    data-stock="{{ $obat->Stok }}" 
                                    data-unit="{{ $obat->Satuan }}"
                                    {{ request('select') === $obat->KdObat ? 'selected' : '' }}>
                                {{ $obat->NmObat }} (Rp {{ number_format($obat->HargaJual, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="Jumlah" class="form-label fw-medium">Jumlah</label>
                    <div class="input-group">
                        <input type="number" name="Jumlah" id="Jumlah" class="form-control bg-light" min="1" required placeholder="0">
                        <span class="input-group-text bg-light text-muted" id="drug-unit">-</span>
                    </div>
                    <small class="text-muted mt-1 d-block" id="stock-feedback"></small>
                </div>

                <!-- Price preview block -->
                <div class="bg-light p-3 rounded-3 mb-4 d-none" id="price-preview-block">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal:</span>
                        <span id="subtotal-val">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-2">
                        <span class="fw-bold">Total Pembayaran:</span>
                        <span class="fw-bold text-primary" id="total-val">Rp 0</span>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold py-2" style="border-radius: 0.5rem;">
                        Konfirmasi Pembelian
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Active Catalog & Purchase History -->
    <div class="col-lg-8">
        <!-- Drug Catalog for logged in customer -->
        <div class="card card-custom border-0 p-4 mb-4">
            <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-capsules me-2"></i>Katalog Obat Tersedia</h5>
            
            <form method="GET" action="{{ route('pelanggan.dashboard') }}" class="mb-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama obat..." value="{{ request('search') }}">
                    <button class="btn btn-primary px-4 fw-medium" type="submit">Cari</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Nama Obat</th>
                            <th>Jenis / Satuan</th>
                            <th>Stok</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($obats as $obat)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $obat->NmObat }}</span>
                                    <small class="text-muted d-block">{{ $obat->KdObat }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary">{{ $obat->Jenis }}</span>
                                    <small class="text-muted d-block">{{ $obat->Satuan }}</small>
                                </td>
                                <td>
                                    <span class="{{ $obat->Stok < 10 ? 'text-danger fw-bold' : '' }}">{{ $obat->Stok }}</span>
                                </td>
                                <td class="fw-semibold text-primary">Rp {{ number_format($obat->HargaJual, 0, ',', '.') }}</td>
                                <td>
                                    @if ($obat->Stok > 0)
                                        <a href="{{ route('pelanggan.dashboard') }}?select={{ $obat->KdObat }}#KdObat" class="btn btn-sm btn-primary rounded-pill px-3">
                                            Pilih
                                        </a>
                                    @else
                                        <span class="badge bg-danger">Habis</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada obat yang tersedia saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $obats->links('pagination::bootstrap-5') }}
            </div>
        </div>

        <!-- History Purchase table -->
        <div class="card card-custom border-0 p-4">
            <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-clock-rotate-left me-2"></i>Histori Pembelian Saya</h5>
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Nota / Tanggal</th>
                            <th>Nama Obat</th>
                            <th class="text-center">Jumlah</th>
                            <th>Diskon</th>
                            <th>Total Bayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($historiPenjualan as $penjualan)
                            @foreach ($penjualan->penjualanDetail as $detail)
                                <tr>
                                    <td>
                                        <span class="fw-semibold">{{ $penjualan->Nota }}</span>
                                        <small class="text-muted d-block">{{ $penjualan->TglNota->format('d-m-Y H:i') }}</small>
                                    </td>
                                    <td>
                                        @if ($detail->obat)
                                            <span class="fw-medium">{{ $detail->obat->NmObat }}</span>
                                            <small class="text-muted d-block">{{ $detail->KdObat }}</small>
                                        @else
                                            <span class="text-muted">Obat Dihapus</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $detail->Jumlah }}</td>
                                    <td>{{ $penjualan->Diskon }}%</td>
                                    <td class="fw-bold text-success">
                                        @if ($detail->obat)
                                            Rp {{ number_format(($detail->Jumlah * $detail->obat->HargaJual) * (1 - $penjualan->Diskon/100), 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada histori transaksi pembelian obat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const selectObat = document.getElementById('KdObat');
        const inputJumlah = document.getElementById('Jumlah');
        const drugUnit = document.getElementById('drug-unit');
        const stockFeedback = document.getElementById('stock-feedback');
        
        const priceBlock = document.getElementById('price-preview-block');
        const subtotalVal = document.getElementById('subtotal-val');
        const totalVal = document.getElementById('total-val');

        function updatePricing() {
            const selectedOption = selectObat.options[selectObat.selectedIndex];
            if (!selectedOption || !selectedOption.value) {
                drugUnit.textContent = '-';
                stockFeedback.textContent = '';
                priceBlock.classList.add('d-none');
                return;
            }

            const price = parseFloat(selectedOption.getAttribute('data-price'));
            const stock = parseInt(selectedOption.getAttribute('data-stock'));
            const unit = selectedOption.getAttribute('data-unit');

            drugUnit.textContent = unit;
            stockFeedback.innerHTML = `Stok tersedia: <span class="fw-bold">${stock}</span> ${unit}`;

            const qty = parseInt(inputJumlah.value) || 0;
            
            if (qty > 0) {
                const subtotal = qty * price;
                const formatted = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(subtotal);
                
                subtotalVal.textContent = formatted;
                totalVal.textContent = formatted;
                priceBlock.classList.remove('d-none');

                if (qty > stock) {
                    stockFeedback.innerHTML = `<span class="text-danger fw-bold"><i class="fa-solid fa-triangle-exclamation me-1"></i> Stok tidak mencukupi!</span> Maks: ${stock} ${unit}`;
                }
            } else {
                priceBlock.classList.add('d-none');
            }
        }

        selectObat.addEventListener('change', updatePricing);
        inputJumlah.addEventListener('input', updatePricing);

        // Run initially for request pre-fills
        updatePricing();
    });
</script>
@endsection
