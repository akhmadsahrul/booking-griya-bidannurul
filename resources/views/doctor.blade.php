@extends('maintemp')
@section('title', 'Doctor')
@section('content')

    <main class="main">

        <!-- Page Title -->
        <div class="page-title">

            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="index.html">Home</a></li>
                        <li class="current">Doctors</li>
                    </ol>
                </div>
            </nav>
        </div><!-- End Page Title -->

        <!-- Doctors Section -->
        <section id="doctors" class="doctors section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <!-- Filterable Doctor Directory -->
                <div class="doctor-directory mb-5">
                    <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
                        <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="300">

                            @foreach ($bidan as $b)
                                <div class="col-lg-3 col-md-6 doctor-item isotope-item filter-dermatology">
                                    <article class="doctor-card h-100">

                                        <figure class="doctor-media">
                                            <img src="{{ asset('storage/' . $b->foto_bidan) }}" class="img-fluid"
                                                alt="{{ $b->nama_bidan }}" loading="lazy">
                                        </figure>

                                        <div class="doctor-content">
                                            <h3 class="doctor-name">{{ $b->nama_bidan }}</h3>

                                            <div class="doctor-actions">
                                                <a href="{{ route('booking.index') }}" class="btn btn-sm btn-appointment">
                                                    Booking Jadwal
                                                </a>
                                            </div>
                                        </div>

                                    </article>
                                </div>
                            @endforeach

                        </div><!-- End Directory Items Container -->
                    </div>
                </div><!-- End Filterable Doctor Directory -->

            </div>

        </section><!-- /Doctors Section -->

    </main>

@endsection
