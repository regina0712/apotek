@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4"><i class="fa-solid fa-plus-circle text-success me-2"></i>Tambah Obat Baru</h2>

    <form action="{{ route('admin.obat.store') }}" method="POST">
        @csrf

        {{-- ---------- Kode & Nama ---------- --}}
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kode Obat</label>
                <input type="text" name="KdObat" class="form-control @error('KdObat') is-invalid @enderror"
                       value="{{ old('KdObat') }}" required>
                @error('KdObat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label fw-semibold">Nama Obat</label>
                <input type="text" name="NmObat" class="form-control @error('NmObat') is-invalid @enderror"
                       value="{{ old('NmObat') }}" required>
                @error('NmObat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- ---------- Harga, Stok, Supplier ---------- --}}
        <div class="row g-3 mt-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Harga Beli</label>
                <input type="number" name="HargaBeli" class="form-control @error('HargaBeli') is-invalid @enderror"
                       value="{{ old('HargaBeli') }}" required>
                @error('HargaBeli') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Harga Jual</label>
                <input type="number" name="HargaJual" class="form-control @error('HargaJual') is-invalid @enderror"
                       value="{{ old('HargaJual') }}" required>
                @error('HargaJual') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="Stok" class="form-control @error('Stok') is-invalid @enderror"
                       value="{{ old('Stok') }}" required>
                @error('Stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Supplier</label>
                <select name="KdSuplier" class="form-select @error('KdSuplier') is-invalid @enderror" required>
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->KdSuplier }}" {{ old('KdSuplier') == $supplier->KdSuplier ? 'selected' : '' }}>
                            {{ $supplier->NmSuplier }}
                        </option>
                    @endforeach
                </select>
                @error('KdSuplier') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- ---------- Deskripsi, Dosis, Efek Samping ---------- --}}
        <div class="mt-4">
            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Deskripsi Obat</label>
                <textarea name="deskripsi" rows="3"
                          class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Dosis & Aturan Pakai</label>
                <textarea name="dosis" rows="2"
                          class="form-control @error('dosis') is-invalid @enderror">{{ old('dosis') }}</textarea>
                @error('dosis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label fw-semibold">Efek Samping</label>
                <textarea name="efek_samping" rows="2"
                          class="form-control @error('efek_samping') is-invalid @enderror">{{ old('efek_samping') }}</textarea>
                @error('efek_samping') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-save me-1"></i>Simpan</button>
            <a href="{{ route('admin.obat.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
        </div>
    </form>
</div>
@endsection
