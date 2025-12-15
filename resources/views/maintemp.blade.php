<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'Bidan Nurul')</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('cssindex/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('cssindex/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('cssindex/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('cssindex/glightbox/css/glightbox.css') }}" rel="stylesheet">
    <link href="{{ asset('cssindex/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('cssindex/swiper/swiper-bundle.min.css') }}" rel="stylesheet">


    <!-- Main CSS File -->
    <link href="{{ asset('cssindex/index.css') }}" rel="stylesheet">
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="container position-relative d-flex align-items-center justify-content-between">

            <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto me-xl-0">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <!-- <img src="assets/img/logo.webp" alt=""> -->
                <h1 class="sitename">G-<span>Bidan Nurul</span></h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="{{ route('home') }}" class="{{ Request::routeIs('home') ? 'active' : '' }}">Home</a>
                    </li>
                    <li><a href="{{ route('about') }}"
                            class="{{ Request::routeIs('about') ? 'active' : '' }}">About</a></li>
                    <li><a href="{{ route('homelayanan') }}"
                            class="{{ Request::routeIs('homelayanan') ? 'active' : '' }}">Layanan</a></li>
                    <li><a href="{{ route('doctor') }}"
                            class="{{ Request::routeIs('doctor') ? 'active' : '' }}">Dokter</a></li>
                    <li><a href="{{ route('contact') }}"
                            class="{{ Request::routeIs('contact') ? 'active' : '' }}">Hubungi Kami</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>


            <style>
                .button-group {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                }

                .btn-getstarted {
                    padding: 10px 18px;
                    border-radius: 6px;
                    text-decoration: none;
                    display: inline-block;
                }
            </style>

            <div class="button-group d-flex align-items-center gap-3">

                <a class="btn-getstarted" href="{{ route('booking.index') }}">Booking</a>

                @guest
                    <a class="btn-getstarted" href="{{ route('login') }}">Masuk/Daftar</a>
                @endguest

                @auth
                    <div class="dropdown">
                        <a class="btn-getstarted dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            {{ Auth::guard('web')->user()->name ?? 'Guest' }}

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.pasien') }}">Profile</a></li>
                            <li><a class="dropdown-item" href="{{ route('riwayat.booking') }}">Riwayat Booking</a></li>
                            <li><a class="dropdown-item" href="{{ route('password.edit.pasien') }}">Setting</a></li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}">
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                @endauth

            </div>



        </div>
    </header>

    @yield('content')

    <footer id="footer" class="footer position-relative">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6 footer-about">
                    <a href="index.html" class="logo d-flex align-items-center">
                        <span class="sitename">Griya BidanNurul</span>
                    </a>
                    <div class="footer-contact pt-3">

                        <p>Griya Candi Pratama No.B1-1, Bedugbaru, Durungbedug, Kec. Candi, Kabupaten Sidoarjo, Jawa
                            Timur 61271</p>
                        <p class="mt-3"><strong>Phone:</strong> <span>087777777</span></p>
                        <p><strong>Email:</strong> <span>griyabidannurul@gmail.com</span></p>
                    </div>
                    <div class="social-links d-flex mt-4">

                        <a href=""><i class="bi bi-facebook"></i></a>
                        <a href=""><i class="bi bi-instagram"></i></a>

                    </div>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    <h4>Links</h4>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('homelayanan') }}">Layanan</a></li>
                        <li><a href="{{ route('doctor') }}">Dokter</a></li>
                        <li><a href="{{ route('contact') }}">Hubungi Kami</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    {{-- <h4>Our Services</h4>
          <ul>
            <li><a href="#">Web Design</a></li>
            <li><a href="#">Web Development</a></li>
            <li><a href="#">Product Management</a></li>
            <li><a href="#">Marketing</a></li>
            <li><a href="#">Graphic Design</a></li>
          </ul> --}}
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    {{-- <h4>Hic solutasetp</h4>
          <ul>
            <li><a href="#">Molestiae accusamus iure</a></li>
            <li><a href="#">Excepturi dignissimos</a></li>
            <li><a href="#">Suscipit distinctio</a></li>
            <li><a href="#">Dilecta</a></li>
            <li><a href="#">Sit quas consectetur</a></li>
          </ul> --}}
                </div>

                <div class="col-lg-2 col-md-3 footer-links">
                    {{-- <h4>Nobis illum</h4>
          <ul>
            <li><a href="#">Ipsam</a></li>
            <li><a href="#">Laudantium dolorum</a></li>
            <li><a href="#">Dinera</a></li>
            <li><a href="#">Trodelas</a></li>
            <li><a href="#">Flexo</a></li>
          </ul> --}}
                </div>

            </div>
        </div>



    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>



    <!-- Vendor JS Files -->
    <script src="{{ asset('cssindex/bootstrap/js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('cssindex/php-email-form/validate.js') }}"></script>
    <script src="{{ asset('cssindex/aos/aos.js') }}"></script>
    <script src="{{ asset('cssindex/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('cssindex/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('cssindex/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('cssindex/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('cssindex/swiper/swiper-bundle.min.css') }}"></script>

    <!-- Main JS File -->
    <script src="{{ asset('cssindex/js/main.js') }}"></script>

</body>

</html>
