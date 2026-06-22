@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2 class="fw-bold mb-1"><i class="fa-solid fa-user-doctor text-primary me-2"></i>Manajemen Akun Apoteker</h2>
        <p class="text-muted">Mendaftarkan petugas apoteker baru serta mengubah kredensial atau informasi akun apoteker lama.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Add Apoteker Form -->
    <div class="col-lg-4">
        <div class="card card-custom border-0 p-4">
            <h5 class="fw-bold mb-4 text-primary"><i class="fa-solid fa-user-plus me-2"></i>Registrasi Apoteker Baru</h5>
            <form action="{{ route('admin.apoteker.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control bg-light @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="Nama lengkap petugas">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Alamat Email</label>
                    <input type="email" name="email" id="email" class="form-control bg-light @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="email@apoteksehat.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">Password Sementara</label>
                    <input type="password" name="password" id="password" class="form-control bg-light @error('password') is-invalid @enderror" required placeholder="Minimal 6 karakter">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary fw-semibold py-2">
                        Daftarkan Apoteker
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Apoteker List -->
    <div class="col-lg-8">
        <div class="card card-custom border-0 p-4">
            <h5 class="fw-bold mb-4">Petugas Apoteker Terdaftar</h5>
            
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>ID User</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>Tanggal Terdaftar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($apotekers as $apoteker)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2">ID-{{ $apoteker->id }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ $apoteker->name }}</span>
                                </td>
                                <td>{{ $apoteker->email }}</td>
                                <td>{{ $apoteker->created_at->format('d-m-Y H:i') }}</td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary edit-btn" 
                                            data-id="{{ $apoteker->id }}"
                                            data-name="{{ $apoteker->name }}"
                                            data-email="{{ $apoteker->email }}"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editApotekerModal">
                                        <i class="fa-solid fa-pen-to-square"></i> Edit
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Belum ada petugas apoteker terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $apotekers->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- Edit Apoteker Modal -->
<div class="modal fade" id="editApotekerModal" tabindex="-1" aria-labelledby="editApotekerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0" style="border-radius: 1rem;">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold" id="editApotekerModalLabel">Edit Data Apoteker</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" id="edit_name" class="form-control bg-light" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_email" class="form-label fw-semibold">Alamat Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control bg-light" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_password" class="form-label fw-semibold">Password Baru (Opsional)</label>
                        <input type="password" name="password" id="edit_password" class="form-control bg-light" placeholder="Kosongkan jika tidak ingin diubah">
                        <small class="text-muted mt-1 d-block">Minimal 6 karakter.</small>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const editButtons = document.querySelectorAll('.edit-btn');
        const editForm = document.getElementById('editForm');
        const editName = document.getElementById('edit_name');
        const editEmail = document.getElementById('edit_email');

        editButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                const email = this.getAttribute('data-email');

                // Set Action URL
                editForm.setAttribute('action', `/admin/apoteker/${id}`);
                // Populate Inputs
                editName.value = name;
                editEmail.value = email;
            });
        });
    });
</script>
@endsection
