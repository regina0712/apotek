@extends('layouts.app')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-7">
        <div class="card card-custom border-0 shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="fa-solid fa-user-plus text-primary fs-1 mb-2"></i>
                    <h2 class="fw-bold">Daftar Akun Baru</h2>
                    <p class="text-muted">Buat akun untuk mulai membeli obat secara online</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                            <input id="name" type="text" class="form-control bg-light @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Masukkan nama lengkap">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email</label>
                            <input id="email" type="email" class="form-control bg-light @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="name@example.com">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input id="password" type="password" class="form-control bg-light @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 6 karakter">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password-confirm" class="form-label fw-semibold">Konfirmasi Password</label>
                            <input id="password-confirm" type="password" class="form-control bg-light" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                        <input id="alamat" type="text" class="form-control bg-light @error('alamat') is-invalid @enderror" name="alamat" value="{{ old('alamat') }}" required placeholder="Jalan, RT/RW, Dusun, Desa">
                        @error('alamat')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kota" class="form-label fw-semibold">Kota</label>
                            <input id="kota" type="text" class="form-control bg-light @error('kota') is-invalid @enderror" name="kota" value="{{ old('kota') }}" required placeholder="Contoh: Bandung">
                            @error('kota')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="telpon" class="form-label fw-semibold">No. Telepon / HP</label>
                            <input id="telpon" type="text" class="form-control bg-light @error('telpon') is-invalid @enderror" name="telpon" value="{{ old('telpon') }}" required placeholder="Contoh: 08123456789">
                            @error('telpon')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-lg fw-semibold" style="border-radius: 0.75rem;">
                            Daftar Sekarang
                        </button>
                    </div>

                    <div class="text-center mt-4">
                        <span class="text-muted">Sudah memiliki akun?</span>
                        <a href="{{ route('login') }}" class="fw-semibold text-primary ms-1">Login di sini</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
