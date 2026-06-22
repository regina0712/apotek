@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1"><i class="fa-solid fa-cash-register text-success me-2"></i>Transaksi & Histori Penjualan</h2>
        <p class="text-muted">Pencatatan transaksi penjualan obat kepada pelanggan terdaftar dan rekapitulasi data penjualan.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Input Penjualan -->
    <div class="col-xl-4 col-lg-5">
        <div class="card card-custom border-0 p-4 shadow-sm" id="tambah-penjualan">
            <h5 class="fw-bold mb-4 text-success"><i class="fa-solid fa-cart-plus me-2"></i>Input Penjualan Baru</h5>
            
            <form action="{{ route('apoteker.penjualan.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="KdPelanggan" class="form-label fw-semibold">Pilih Pelanggan</label>
                    <select name="KdPelanggan" id="KdPelanggan" class="form-select bg-light @error('KdPelanggan') is-invalid @enderror" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($pelanggans as $pelanggan)
                            <option value="{{ $pelanggan->KdPelanggan }}" {{ old('KdPelanggan') === $pelanggan->KdPelanggan ? 'selected' : '' }}>
                                {{ $pelanggan->NmPelanggan }} ({{ $pelanggan->KdPelanggan }})
                            </option>
                        @endforeach
                    </select>
                    @error('KdPelanggan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="KdObat" class="form-label fw-semibold">Pilih Obat</label>
                    <select name="KdObat" id="KdObat" class="form-select bg-light @error('KdObat') is-invalid @enderror" required>
                        <option value="">-- Pilih Obat --</option>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->KdObat }}" 
                                    data-price="{{ $obat->HargaJual }}" 
                                    data-stock="{{ $obat->Stok }}" 
                                    data-unit="{{ $obat->Satuan }}"
                                    {{ old('KdObat') === $obat->KdObat ? 'selected' : '' }}>
                                {{ $obat->NmObat }} (Stok: {{ $obat->Stok }} - Rp {{ number_format($obat->HargaJual, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('KdObat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label for="Jumlah" class="form-label fw-semibold">Jumlah Beli</label>
                        <input type="number" name="Jumlah" id="Jumlah" class="form-control bg-light @error('Jumlah') is-invalid @enderror" value="{{ old('Jumlah') }}" required min="1">
                        @error('Jumlah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-6 mb-3">
                        <label for="Diskon" class="form-label fw-semibold">Diskon (%)</label>
                        <input type="number" name="Diskon" id="Diskon" class="form-control bg-light @error('Diskon') is-invalid @enderror" value="{{ old('Diskon', 0) }}" min="0" max="100">
                        @error('Diskon')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Live total preview -->
                <div class="bg-light p-3 rounded-3 mb-4 d-none" id="sales-preview-block">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Subtotal:</span>
                        <span id="subtotal-val">Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Potongan Diskon:</span>
                        <span id="discount-val" class="text-danger">- Rp 0</span>
                    </div>
                    <div class="d-flex justify-content-between border-top pt-2 mt-2">
                        <span class="fw-bold">Grand Total:</span>
                        <span class="fw-bold text-success" id="total-val">Rp 0</span>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success fw-semibold py-2">
                        <i class="fa-solid fa-receipt me-1"></i> Cetak Penjualan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Histori Penjualan -->
    <div class="col-xl-8 col-lg-7">
        <div class="card card-custom border-0 p-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                <h5 class="fw-bold mb-0">Histori Penjualan Obat</h5>
                <form action="{{ route('apoteker.penjualan.index') }}" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Nota / Pelanggan..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-sm btn-success">Cari</button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Nota / Waktu</th>
                            <th>Pelanggan</th>
                            <th>Obat</th>
                            <th class="text-center">Jumlah</th>
                            <th>Diskon</th>
                            <th>Total Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualans as $penjualan)
                            @foreach ($penjualan->penjualanDetail as $detail)
                                <tr>
                                    <td>
                                        <span class="fw-bold text-dark">{{ $penjualan->Nota }}</span>
                                        <small class="text-muted d-block">{{ $penjualan->TglNota->format('d-m-Y H:i') }}</small>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-secondary">{{ $penjualan->pelanggan->NmPelanggan }}</span>
                                        <small class="text-muted d-block">{{ $penjualan->KdPelanggan }}</small>
                                    </td>
                                    <td>
                                        @if ($detail->obat)
                                            <span class="fw-semibold">{{ $detail->obat->NmObat }}</span>
                                            <small class="text-muted d-block">Rp {{ number_format($detail->obat->HargaJual, 0, ',', '.') }} / {{ $detail->obat->Satuan }}</small>
                                        @else
                                            <span class="text-muted">Obat Dihapus</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $detail->Jumlah }}</td>
                                    <td>
                                        @if ($penjualan->Diskon > 0)
                                            <span class="badge bg-danger-subtle text-danger">{{ $penjualan->Diskon }}% Off</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-success">
                                        @if ($detail->obat)
                                            @php
                                                $subtotal = $detail->Jumlah * $detail->obat->HargaJual;
                                                $discountAmount = $subtotal * ($penjualan->Diskon / 100);
                                                $total = $subtotal - $discountAmount;
                                            @endphp
                                            Rp {{ number_format($total, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada transaksi penjualan obat yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $penjualans->links('pagination::bootstrap-5') }}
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
        const inputDiskon = document.getElementById('Diskon');
        
        const previewBlock = document.getElementById('sales-preview-block');
        const subtotalVal = document.getElementById('subtotal-val');
        const discountVal = document.getElementById('discount-val');
        const totalVal = document.getElementById('total-val');

        function updatePricing() {
            const selectedOption = selectObat.options[selectObat.selectedIndex];
            if (!selectedOption || !selectedOption.value) {
                previewBlock.classList.add('d-none');
                return;
            }

            const price = parseFloat(selectedOption.getAttribute('data-price'));
            const stock = parseInt(selectedOption.getAttribute('data-stock'));

            const qty = parseInt(inputJumlah.value) || 0;
            const diskonPercent = parseInt(inputDiskon.value) || 0;
            
            if (qty > 0) {
                const subtotal = qty * price;
                const discount = subtotal * (diskonPercent / 100);
                const grandTotal = subtotal - discount;

                const fmtSub = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(subtotal);
                const fmtDisc = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(discount);
                const fmtTotal = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(grandTotal);
                
                subtotalVal.textContent = fmtSub;
                discountVal.textContent = `- ${fmtDisc}`;
                totalVal.textContent = fmtTotal;
                previewBlock.classList.remove('d-none');
            } else {
                previewBlock.classList.add('d-none');
            }
        }

        selectObat.addEventListener('change', updatePricing);
        inputJumlah.addEventListener('input', updatePricing);
        inputDiskon.addEventListener('input', updatePricing);
    });
</script>
@endsection
