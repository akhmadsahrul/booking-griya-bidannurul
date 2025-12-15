@extends('maintemp')
@section('title', 'Layanan')
@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title">

            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Layanan</li>
                    </ol>
                </div>
            </nav>
        </div><!-- End Page Title -->

        <!-- Services Section -->
        <section id="services" class="services section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="services-grid">
                    <div class="row g-4">

                        @foreach ($layanan as $item)
                            <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                                <div class="service-card primary-care">

                                    <div class="service-header">
                                        <div class="service-icon">
                                            <i class="{{ $item->icon ?? 'fas fa-heartbeat' }}"></i>
                                        </div>
                                    </div>

                                    <div class="service-body">
                                        <h4>{{ $item->nama_layanan }}</h4>
                                        <p>{{ $item->deskripsi }}</p>
                                    </div>

                                    <div class="service-footer">
                                        <a href="{{ route('booking.index', $item->id) }}" class="service-btn">
                                            Booking Sekarang
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>

                                </div>
                            </div>
                        @endforeach



                    </div>
                </div>



                <div class="appointment-banner" data-aos="fade-up" data-aos-delay="900">
                    <div class="banner-content">
                        <div class="banner-text">
                            <h4 class="text-white">Butuh Bantuan?Hubungi Kami</h4>
                        </div>
                        <div class="banner-actions">
                            <a href="{{ route('booking.index') }}" class="btn-primary">Booking Sekarang</a>
                            <a href="https://wa.me/+6285889019230?text=Halo%20Bidan%20Nurul,%20saya%20ingin%20melakukan%20pemesanan%20jadwal."
                                class="btn-secondary">
                                <i class="fas fa-phone"></i>
                                Hubungi Sekarang
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Services Section -->

    </main>
@endsection
