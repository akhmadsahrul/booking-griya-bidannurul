@extends('maintemp')

@section('title', 'Ubah Password')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        .auth-wrapper {
            padding-top: 120px;
            padding-bottom: 60px;
            min-height: 50vh;
            background-color: #f8f9fa;
        }
    </style>

    <div class="auth-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 col-md-8">

                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-primary text-white text-center rounded-top-4">
                            <h5 class="mb-0">
                                <i class="bi bi-shield-lock me-2"></i> Ubah Kata Sandi
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            <form action="{{ route('password.update.pasien') }}" method="POST">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Password Lama</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Password Baru</label>
                                    <input type="password" name="new_password" class="form-control" required>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                                    <input type="password" name="new_password_confirmation" class="form-control" required>
                                </div>

                                <button class="btn btn-primary w-100">
                                    Simpan Perubahan
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- ================= SWEET ALERT ================= --}}

    @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: "{{ session('success') }}",
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: "{{ session('error') }}",
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: "{{ $errors->first() }}",
            });
        </script>
    @endif

@endsection
