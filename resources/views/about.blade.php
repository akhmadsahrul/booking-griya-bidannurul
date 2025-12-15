@extends('maintemp')
@section('title', 'About')
@section('content')


    <main class="main">

        <!-- Page Title -->
        <div class="page-title">
                      <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">About</li>
                    </ol>
                </div>
            </nav>
        </div><!-- End Page Title -->

        <!-- About Section -->
        <section id="about" class="about section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="intro-section">
                    <div class="row justify-content-center">
                        <div class="col-lg-8 text-center" data-aos="fade-up" data-aos-delay="100">
                            <h2>Pelayanan Kesehatan Berkualitas untuk Keluarga Anda</h2>

                        </div>
                    </div>
                </div>

                <div class="image-stats-section">
                    <div class="row align-items-center">
                        <div class="col-lg-7" data-aos="fade-right" data-aos-delay="200">
                            <div class="image-gallery">
                                <div class="main-image-container">
                                    <img src="{{ asset('img/health/facilities-3.webp') }}" class="img-fluid main-image"
                                        alt="Medical facility">
                                </div>
                                <div class="secondary-images">
                                    <img src="{{ asset('img/health/staff-12.webp') }}" class="img-fluid secondary-image"
                                        alt="Medical team" data-aos="zoom-in" data-aos-delay="400">
                                    <img src="{{ asset('img/health/consultation-4.webp') }}"
                                        class="img-fluid secondary-image" alt="Patient consultation" data-aos="zoom-in"
                                        data-aos-delay="500">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5" data-aos="fade-left" data-aos-delay="300">
                            <div class="stats-content">
                                <h3>Penyedia Layanan Kesehatan yang Terpercaya</h3>
                                <p>Selama bertahun-tahun, kami terus berkomitmen menghadirkan layanan kesehatan yang aman,
                                    cepat, dan bermutu. Dengan staf medis berpengalaman serta pendekatan pelayanan yang
                                    berfokus pada pasien, kami berusaha memastikan setiap orang mendapatkan perawatan yang
                                    tepat sesuai kebutuhan.
                                </p>

                                <div class="stats-list">
                                    <div class="stat-row">
                                        <div class="stat-number">
                                            <span data-purecounter-start="0" data-purecounter-end="22000"
                                                data-purecounter-duration="0" class="purecounter">22000</span>
                                        </div>
                                        <div class="stat-info">
                                            <h5>Pasien Terlayani</h5>
                                            <p>Pelayanan medis dengan hasil optimal</p>
                                        </div>
                                    </div>

                                    <div class="stat-row">
                                        <div class="stat-number">
                                            <span data-purecounter-start="0" data-purecounter-end="95"
                                                data-purecounter-duration="0" class="purecounter">95</span><span>%</span>
                                        </div>
                                        <div class="stat-info">
                                            <h5>Tingkat Kepuasan Pasien</h5>
                                            <p>Berdasarkan evaluasi dan feedback</p>
                                        </div>
                                    </div>

                                    <div class="stat-row">
                                        <div class="stat-number">
                                            <span data-purecounter-start="0" data-purecounter-end="85"
                                                data-purecounter-duration="0" class="purecounter">85</span>
                                        </div>
                                        <div class="stat-info">
                                            <h5>Tenaga Medis Profesional</h5>
                                            <p>Dokter, bidan, perawat, dan tenaga kesehatan handal</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            </div>

        </section><!-- /About Section -->

    </main>

@endsection
