@extends('maintemp')
@section('title', 'Home|Griya Bidan Nurul')
@section('content')
    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="hero-image" data-aos="fade-right" data-aos-delay="100">
                            <img src="{{ asset('img/health/staff-8.webp') }}" alt="Healthcare Professional"
                                class="img-fluid main-image">
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="hero-content" data-aos="fade-left" data-aos-delay="200">
                            <h1 class="hero-title">Selamat Datang di Griya Bidan Nurul</h1>
                            <p class="hero-description">
                                Layanan pemeriksaan kesehatan ibu dan anak, konsultasi kehamilan, serta pelayanan bidan
                                lainnya kini dapat Anda booking secara online dengan mudah dan cepat.
                            </p>

                            <div class="cta-section">
                                <div class="cta-buttons">
                                    <a href="{{ route('booking.index') }}" class="btn btn-primary">Booking Sekarang</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="background-elements">
                <div class="bg-shape shape-1"></div>
                <div class="bg-shape shape-2"></div>
                <div class="bg-pattern"></div>
            </div>
        </section><!-- /Hero Section -->


        <!-- Featured Services Section -->
        <section id="featured-services" class="featured-services section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Layanan</h2>
                <p>Kami memiliki berbagai layanan untuk Anda</p>
            </div>
            <!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-4">

                    @foreach ($layanan as $key => $item)
                        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 200 + $key * 100 }}">
                            <div class="service-card">

                                <!-- ICON -->
                                <div class="service-icon">
                                    <i class="fas fa-heartbeat"></i>
                                </div>

                                <!-- GAMBAR DEFAULT (jika tidak punya kolom gambar) -->
                                <div class="service-image">
                                    <div class="service-image">
                                        <img src="{{ $item->foto_layanan ? asset('storage/' . $item->foto_layanan) : asset('img/health/default-service.webp') }}"
                                            alt="{{ $item->nama_layanan }}" class="img-fluid" loading="lazy">
                                    </div>
                                </div>

                                <!-- KONTEN LAYANAN -->
                                <div class="service-content">
                                    <h3>{{ $item->nama_layanan }}</h3>
                                    <p>{{ Str::limit($item->deskripsi, 150) }}</p>

                                    <a href="/booking?layanan={{ $item->id_layanan }}" class="service-link">
                                        Booking Sekarang
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
        ><!-- /Featured Services Section -->

        <!-- Find A Doctor Section -->
        <section id="find-a-doctor" class="find-a-doctor section">

            <div class="container section-title" data-aos="fade-up">
                <h2>Dokter Kita</h2>
                <p>Dokter & Bidan profesional yang siap melayani Anda</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="specialists-showcase">

                    @foreach ($bidan as $d)
                        <div class="specialist-card" data-aos="slide-up" data-aos-delay="200">
                            <div class="card-content">
                                <div class="specialist-info">
                                    <div class="profile-section">
                                        <div class="profile-image">
                                            <img src="{{ asset('storage/' . $d->foto_bidan) }}" alt="{{ $d->nama_bidan }}"
                                                class="img-fluid">
                                            {{-- <h5>{{ $d->nama_bidan }}</h5> --}}


                                        </div>
                                        <div class="specialist-data">
                                            <h3>{{ $d->nama_bidan }}</h3>
                                            <p class="specialty">{{ $d->spesialis }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="quick-actions">
                                    {{-- <a href="" class="action-btn outline">Profile</a> --}}
                                    {{-- <a href="#" class="action-btn primary">Booking </a> --}}
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

            </div>

        </section>
        <!-- /Find A Doctor Section -->


        <!-- Call To Action Section -->
        <section id="call-to-action" class="call-to-action section light-background">

            <div class="container" data-aos="fade-up" data-aos-delay="100">





                <div class="contact-banner" data-aos="zoom-in" data-aos-delay="600">
                    <div class="banner-content">
                        <div class="contact-info">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-text">
                                <h5>Butuh Bantuan? Hubungi Kami</h5>
                            </div>
                        </div>
                        <div class="contact-actions">
                            <a href="https://wa.me/+6285889019230?text=Halo%20Bidan%20Nurul,%20saya%20ingin%20melakukan%20pemesanan%20jadwal."
                                class="call-btn" target="_blank">
                                <i class="fab fa-whatsapp"></i>
                                Chat via WhatsApp
                            </a>

                        </div>
                    </div>
                </div>

            </div>

        </section><!-- /Call To Action Section -->

    </main>
@endsection
