@extends('maintemp')
@section('title', 'contact')
@section('content')

    <style>
        .map-fullscreen {
            width: 100%;
            height: 90vh;
            /* Tinggi = 1 layar penuh */
            overflow: hidden;
        }

        .map-fullscreen iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }
    </style>
    <main class="main">

        <!-- Page Title -->
        <div class="page-title">
            <nav class="breadcrumbs">
                <div class="container">
                    <ol>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li class="current">Contact</li>
                    </ol>
                </div>
            </nav>
        </div><!-- End Page Title -->

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">
                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="info-box">
                            <i class="bi bi-geo-alt"></i>
                            <h3>Alamat</h3>
                            <p>Griya Candi Pratama No.B1-1, Bedugbaru, Durungbedug, Kec. Candi, Kabupaten Sidoarjo, Jawa Timur 61271</p>
                        </div>
                    </div>

                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                        <div class="info-box">
                            <i class="bi bi-telephone"></i>
                            <h3>Hubungi kami</h3>
                            <p>+62 85103354847</p>
                        </div>
                    </div>

                    <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
                        <div class="info-box">
                            <i class="bi bi-envelope"></i>
                            <h3>Email</h3>
                            <p>griyabidannurul@gmail.com</p>
                        </div>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-12">
                        <div class="map-fullscreen">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d255.96624413569558!2d112.66623976422548!3d-7.460770980402798!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7e1d0c5ae0c93%3A0xb138cfe308acb5f1!2sGriya%20Bidan%20Nurul!5e0!3m2!1sid!2sid!4v1765376915143!5m2!1sid!2sid"
                                width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </div>


                <div class="social-links text-center mt-5" data-aos="zoom-in" data-aos-delay="700">
                    <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
                </div>

            </div>

        </section><!-- /Contact Section -->

    </main>

@endsection
