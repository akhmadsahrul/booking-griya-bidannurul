@extends('maintemp')
@section('title', 'Masuk')


@section('content')
    <style>
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            color: #6c757d;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #dee2e6;
        }

        .divider::before {
            margin-right: .75em;
        }

        .divider::after {
            margin-left: .75em;
        }
    </style>


    <section class="vh-100 d-flex align-items-center">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-6 col-lg-5 mb-4 mb-md-0 text-center">
                    <img src="{{ asset('img/login.svg') }}" class="img-fluid w-75" alt="Illustration">
                </div>


                <div class="col-md-6 col-lg-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <h3 class="mb-4 text-center fw-bold">Login</h3>

                        {{-- Error Alert --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                {{ $errors->first() }}
                            </div>
                        @endif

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

                        <div class="d-flex justify-content-between mb-3">
                            <a href="{{ route('password.request') }}" class="text-decoration-none">Lupa password?</a>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-lg">Sign In</button>

                        <p class="text-center mt-3">Belum punya akun?
                            <a href="{{ route('register') }}">Daftar</a>
                        </p>
                    </form>

                </div>
            </div>
        </div>
    </section>
@endsection
