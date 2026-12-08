@extends('layouts.admin.main')

@section('content')
<div class="page-heading">
    <div class="page-title mb-4">
        <div class="row">
            <div class="col-12 col-md-6">
                <h3>Profil & Tanda Tangan</h3>
                <p class="text-subtitle text-muted">Kelola informasi profil, tanda tangan digital, dan pengaturan keamanan Anda.</p>
            </div>
        </div>
    </div>
    
    <section class="section">
        <div class="row">
            <div class="col-md-8">
                <!-- Profile Information -->
                <div class="card mb-4">
                    <div class="card-header border-bottom">
                        <h5 class="card-title mb-0"><i class="bi bi-person-lines-fill me-2"></i> Informasi Profil</h5>
                    </div>
                    <div class="card-body mt-3">
                        <p class="text-muted">Perbarui nama dan alamat email akun Anda.</p>
                        
                        @if (session('status') === 'profile-updated')
                            <div class="alert alert-success alert-dismissible show fade">
                                Profil berhasil diperbarui.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('admin.profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2"></i> Simpan
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Digital Signature -->
                <div class="card mb-4">
                    <div class="card-header border-bottom">
                        <h5 class="card-title mb-0"><i class="bi bi-pen me-2"></i> Tanda Tangan Digital</h5>
                    </div>
                    <div class="card-body mt-3">
                        <p class="text-muted">Gambar tanda tangan Anda di bawah ini. Tanda tangan ini akan digunakan secara otomatis pada setiap dokumen yang Anda verifikasi (PDF APL-01, dll).</p>
                        
                        @if (session('success_signature'))
                            <div class="alert alert-success alert-dismissible show fade">
                                {{ session('success_signature') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @error('signature')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror

                        <label class="form-label fw-bold">Gambar Tanda Tangan:</label>
                        <div class="mb-2">
                            <canvas id="signature-pad" class="signature-pad border rounded w-100" style="height: 250px; background-color: #f9f9fa; cursor: crosshair; touch-action: none;"></canvas>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="clear-signature">
                                <i class="bi bi-eraser"></i> Hapus Coretan
                            </button>
                        </div>

                        <form action="{{ route('admin.profile.signature') }}" method="POST" id="signature-form">
                            @csrf
                            <input type="hidden" name="signature" id="signature-input" required>
                            
                            <button type="button" class="btn btn-primary" id="save-signature">
                                <i class="bi bi-box-arrow-in-down"></i> Simpan Tanda Tangan
                            </button>
                        </form>
                        
                        @if($userData && $userData->signature_path)
                            <div class="mt-4 pt-3 border-top">
                                <p class="mb-2 fw-bold">Tanda Tangan Tersimpan:</p>
                                <div class="bg-white p-2 d-inline-block rounded" style="border: 1px solid #ccc;">
                                    <img src="{{ asset('storage/' . $userData->signature_path) }}" alt="Signature" style="max-height: 100px;">
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Update Password -->
                <div class="card mb-4">
                    <div class="card-header border-bottom">
                        <h5 class="card-title mb-0"><i class="bi bi-key me-2"></i> Ubah Password</h5>
                    </div>
                    <div class="card-body mt-3">
                        <p class="text-muted">Gunakan password yang panjang dan acak agar akun Anda tetap aman.</p>
                        
                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success alert-dismissible show fade">
                                Password berhasil diperbarui.
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="current_password" class="form-label">Password Saat Ini <span class="text-danger">*</span></label>
                                <input type="password" id="current_password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" name="current_password" required>
                                @error('current_password', 'updatePassword')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                                <input type="password" id="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" name="password" required>
                                @error('password', 'updatePassword')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                                <input type="password" id="password_confirmation" class="form-control" name="password_confirmation" required>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check2"></i> Simpan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Delete Account -->
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="card-title mb-0 text-white"><i class="bi bi-exclamation-triangle me-2 text-white"></i> Hapus Akun</h5>
                    </div>
                    <div class="card-body mt-3">
                        <p class="text-muted">Setelah akun Anda dihapus, semua data akan hilang secara permanen. Pastikan Anda telah mengunduh data yang ingin disimpan.</p>
                        
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                            <i class="bi bi-trash"></i> Hapus Akun
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="{{ route('profile.destroy') }}" class="modal-content">
            @csrf
            @method('delete')
            <div class="modal-header">
                <h5 class="modal-title" id="deleteAccountModalLabel">Konfirmasi Hapus Akun</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus akun Anda? Setelah akun dihapus, semua data akan hilang secara permanen.</p>
                <div class="form-group mt-3">
                    <label for="password_delete" class="form-label">Masukkan password untuk mengonfirmasi:</label>
                    <input type="password" class="form-control @error('password', 'userDeletion') is-invalid @enderror" id="password_delete" name="password" required>
                    @error('password', 'userDeletion')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus Akun</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var canvas = document.getElementById('signature-pad');
        
        if (!canvas) return;

        // Set canvas resolution properly to prevent zoomed/misaligned pen
        var ratio =  Math.max(window.devicePixelRatio || 1, 1);
        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = 250 * ratio; // Using 250 as set in inline style
        canvas.getContext("2d").scale(ratio, ratio);

        // Initialize signature pad with parameters matching /from-app
        var signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)',
            minWidth: 1,
            maxWidth: 3,
            throttle: 16,
            minDistance: 5,
            velocityFilterWeight: 0.7
        });

        document.getElementById('clear-signature').addEventListener('click', function () {
            signaturePad.clear();
        });

        document.getElementById('save-signature').addEventListener('click', function (e) {
            if (signaturePad.isEmpty()) {
                alert("Tolong beri tanda tangan terlebih dahulu.");
            } else {
                var dataURL = signaturePad.toDataURL("image/png");
                document.getElementById('signature-input').value = dataURL;
                document.getElementById('signature-form').submit();
            }
        });

        // Re-open modal if password deletion failed
        @if($errors->userDeletion->has('password'))
            var deleteModal = new bootstrap.Modal(document.getElementById('deleteAccountModal'));
            deleteModal.show();
        @endif
    });
</script>
@endsection
