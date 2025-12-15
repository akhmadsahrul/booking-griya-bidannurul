@extends('maintemp')
@section('title', 'Daftar')


@section('content')
    <section class="vh-100 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 col-lg-5 mb-4 text-center">
                    <img src="{{ asset('img/login.svg') }}" class="img-fluid w-75" alt="Register Illustration">
                </div>


                <div class="col-md-6 col-lg-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <h3 class="mb-4 text-center fw-bold">Register</h3>

                        {{-- Error Alert --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="form-control form-control-lg" required>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="form-control form-control-lg" required>
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" required>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-lg"
                                required>
                        </div>

                        <!-- Role (hidden: default pasien) -->
                        <input type="hidden" name="role" value="pasien">

                        <button type="submit" class="btn btn-success w-100 btn-lg">Daftar</button>

                        <p class="text-center mt-3">Sudah punya akun?
                            <a href="{{ route('login') }}">Masuk</a>
                        </p>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection
