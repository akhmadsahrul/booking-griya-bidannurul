@extends('maintemp')

@section('title', 'Lupa Password')

@section('content')
    <style>
        .otp-input {
            width: 45px;
            height: 50px;
            font-size: 20px;
            border-radius: 8px;
        }
    </style>

    <section class="py-5" style="margin-top:90px">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-7">

                    <div class="card shadow border-0 rounded-4">
                        <div class="card-header bg-primary text-white text-center">
                            <h5 class="mb-0">
                                <i class="bi bi-lock-fill me-2"></i> Lupa Password
                            </h5>
                        </div>

                        <div class="card-body p-4">

                            {{-- ALERT --}}
                            @if (session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            {{-- ================= STEP 1 : EMAIL ================= --}}
                            <div id="step-email">
                                <label class="form-label fw-semibold">Email Terdaftar</label>
                                <input type="email" class="form-control mb-3" id="email"
                                    placeholder="Masukkan email Anda">

                                <button class="btn btn-primary w-100" onclick="showOtp()">
                                    Kirim Kode Verifikasi
                                </button>
                            </div>

                            {{-- ================= STEP 2 : OTP ================= --}}
                            <div id="step-otp" class="d-none mt-4">
                                <label class="form-label fw-semibold text-center d-block">
                                    Masukkan Kode Verifikasi
                                </label>

                                <div class="d-flex justify-content-between mb-3" id="otp-box">
                                    @for ($i = 0; $i < 6; $i++)
                                        <input type="number" maxlength="1" class="form-control text-center otp-input"
                                            oninput="moveNext(this, {{ $i }})"
                                            onkeydown="moveBack(event, {{ $i }})">
                                    @endfor
                                </div>

                                <div class="text-danger text-center mb-2 d-none" id="otp-error"></div>

                                <button class="btn btn-primary w-100" onclick="verifyOtp()">
                                    Verifikasi Kode
                                </button>
                            </div>


                            {{-- ================= STEP 3 : PASSWORD ================= --}}
                            <div id="step-password" class="d-none mt-4">
                                <form action="{{ route('password.reset') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="email" id="hiddenEmail">
                                    <input type="hidden" name="otp" id="hiddenOtp">

                                    <label class="form-label fw-semibold">Password Baru</label>
                                    <input type="password" name="password" class="form-control mb-2"
                                        placeholder="Minimal 8 karakter" required>

                                    <label class="form-label fw-semibold">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-control mb-3" required>

                                    <button class="btn btn-success w-100">
                                        <i class="bi bi-check-circle me-2"></i> Simpan Password Baru
                                    </button>
                                </form>
                            </div>

                            <div class="text-center mt-4">
                                <a href="{{ route('login') }}" class="text-decoration-none">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Login
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- ================= JAVASCRIPT ================= --}}
   <meta name="csrf-token" content="{{ csrf_token() }}">


   <script>
async function showOtp() {
    const email = document.getElementById('email').value;

    if (!email) {
        alert('Email wajib diisi');
        return;
    }

    const response = await fetch("{{ route('password.send.otp') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ email })
    });

    const data = await response.json();

    if (!data.status) {
        alert(data.message);
        return;
    }

    // SIMPAN EMAIL
    document.getElementById('hiddenEmail').value = email;

    // TAMPILKAN OTP
    document.getElementById('step-email').classList.add('d-none');
    document.getElementById('step-otp').classList.remove('d-none');
}

function moveNext(el, index) {
    if (el.value.length === 1) {
        const next = document.querySelectorAll('.otp-input')[index + 1];
        if (next) next.focus();
    }
}

function moveBack(e, index) {
    if (e.key === "Backspace" && !e.target.value && index > 0) {
        document.querySelectorAll('.otp-input')[index - 1].focus();
    }
}

async function verifyOtp() {
    const email = document.getElementById('hiddenEmail').value;
    const otpInputs = document.querySelectorAll('.otp-input');
    let otp = '';

    otpInputs.forEach(input => otp += input.value);

    if (otp.length < 6) {
        showOtpError('Kode harus 6 digit.');
        return;
    }

    const response = await fetch("{{ route('password.verify.otp') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ email, otp })
    });

    const data = await response.json();

    if (!data.status) {
        showOtpError(data.message);
        return;
    }

    document.getElementById('hiddenOtp').value = otp;
    document.getElementById('step-password').classList.remove('d-none');
}

function showOtpError(msg) {
    const err = document.getElementById('otp-error');
    err.textContent = msg;
    err.classList.remove('d-none');
}
</script>




@endsection
