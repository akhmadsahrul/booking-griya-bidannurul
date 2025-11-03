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
              <img src="{{ asset('img/health/staff-8.webp') }}" alt="Healthcare Professional" class="img-fluid main-image">
              <div class="floating-card emergency-card" data-aos="fade-up" data-aos-delay="300">
                <div class="card-content">
                  <i class="bi bi-telephone-fill"></i>
                  <div class="text">
                    <span class="label">24/7 Emergency</span>
                    <span class="number">+1 (555) 911-2468</span>
                  </div>
                </div>
              </div>
              <div class="floating-card stats-card" data-aos="fade-up" data-aos-delay="400">
                <div class="stat-item">
                  <span class="number">25K+</span>
                  <span class="label">Patients Treated</span>
                </div>
                <div class="stat-item">
                  <span class="number">98%</span>
                  <span class="label">Satisfaction Rate</span>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="hero-content" data-aos="fade-left" data-aos-delay="200">
              <div class="badge-container">
                <span class="hero-badge">Trusted Healthcare Provider</span>
              </div>

              <h1 class="hero-title">Excellence in Medical Care Since 1985</h1>
              <p class="hero-description">Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a. Pellentesque in ipsum id orci porta dapibus. Vivamus magna justo, lacinia eget consectetur sed, convallis at tellus.</p>

              <div class="hero-stats">
                <div class="stat-group">
                  <div class="stat">
                    <i class="bi bi-award"></i>
                    <div class="stat-text">
                      <span class="number">35+</span>
                      <span class="label">Years Experience</span>
                    </div>
                  </div>
                  <div class="stat">
                    <i class="bi bi-people"></i>
                    <div class="stat-text">
                      <span class="number">150+</span>
                      <span class="label">Medical Specialists</span>
                    </div>
                  </div>
                  <div class="stat">
                    <i class="bi bi-geo-alt"></i>
                    <div class="stat-text">
                      <span class="number">12</span>
                      <span class="label">Clinic Locations</span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="cta-section">
                <div class="cta-buttons">
                  <a href="#" class="btn btn-primary">Schedule Consultation</a>
                  <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="btn btn-secondary glightbox">
                    <i class="bi bi-play-circle"></i>
                    Watch Our Story
                  </a>
                </div>

                <div class="quick-actions">
                  <a href="#" class="action-link">
                    <i class="bi bi-calendar-check"></i>
                    <span>Find Available Times</span>
                  </a>
                  <a href="#" class="action-link">
                    <i class="bi bi-chat-dots"></i>
                    <span>Chat with Support</span>
                  </a>
                  <a href="#" class="action-link">
                    <i class="bi bi-file-medical"></i>
                    <span>Patient Portal</span>
                  </a>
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
        <h2>Featured Services</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-heartbeat"></i>
              </div>
              <div class="service-image">
                <img src="{{ asset('img/health/cardiology-2.webp') }}" alt="Service" class="img-fluid" loading="lazy">
              </div>
              <div class="service-content">
                <h3>Cardiology Excellence</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae.</p>
                <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-brain"></i>
              </div>
              <div class="service-image">
                <img src="assets/img/health/neurology-3.webp" alt="Service" class="img-fluid" loading="lazy">
              </div>
              <div class="service-content">
                <h3>Neurology Care</h3>
                <p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi.</p>
                <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-bone"></i>
              </div>
              <div class="service-image">
                <img src="assets/img/health/orthopedics-1.webp" alt="Service" class="img-fluid" loading="lazy">
              </div>
              <div class="service-content">
                <h3>Orthopedic Surgery</h3>
                <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident.</p>
                <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-baby"></i>
              </div>
              <div class="service-image">
                <img src="assets/img/health/pediatrics-4.webp" alt="Service" class="img-fluid" loading="lazy">
              </div>
              <div class="service-content">
                <h3>Pediatric Care</h3>
                <p>Sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium.</p>
                <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-ribbon"></i>
              </div>
              <div class="service-image">
                <img src="assets/img/health/oncology-2.webp" alt="Service" class="img-fluid" loading="lazy">
              </div>
              <div class="service-content">
                <h3>Oncology Treatment</h3>
                <p>At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque corrupti quos dolores et quas molestias.</p>
                <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div><!-- End Service Card -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-flask"></i>
              </div>
              <div class="service-image">
                <img src="assets/img/health/laboratory-3.webp" alt="Service" class="img-fluid" loading="lazy">
              </div>
              <div class="service-content">
                <h3>Laboratory Services</h3>
                <p>Temporibus autem quibusdam et aut officiis debitis aut rerum necessitatibus saepe eveniet ut et voluptates repudiandae sint et molestiae non recusandae.</p>
                <a href="#" class="service-link">Learn More <i class="fas fa-arrow-right"></i></a>
              </div>
            </div>
          </div><!-- End Service Card -->

        </div>

      </div>

    </section><!-- /Featured Services Section -->

     <!-- Find A Doctor Section -->
    <section id="find-a-doctor" class="find-a-doctor section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Find A Doctor</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="specialists-showcase" data-aos="fade-up" data-aos-delay="300">
          <div class="specialist-card featured" data-aos="slide-up" data-aos-delay="100">
            <div class="card-content">
              <div class="specialist-info">
                <div class="profile-section">
                  <div class="profile-image">
                    <img src="assets/img/health/staff-1.webp" alt="Dr. Jennifer Morgan" class="img-fluid">
                    <div class="online-status active"></div>
                  </div>
                  <div class="specialist-data">
                    <h3>Dr. Jennifer Morgan</h3>
                    <p class="specialty">Senior Cardiologist</p>
                    <div class="credentials">
                      <span class="badge">MD, FACC</span>
                      <span class="experience">18 years</span>
                    </div>
                  </div>
                </div>
                <div class="rating-info">
                  <div class="stars-display">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <span class="score">4.9</span>
                  <small>(142 patients)</small>
                </div>
              </div>
              <div class="quick-actions">
                <a href="#" class="action-btn outline">Profile</a>
                <a href="#" class="action-btn primary">Consult</a>
              </div>
            </div>
          </div>

          <div class="specialist-card" data-aos="slide-up" data-aos-delay="200">
            <div class="card-content">
              <div class="specialist-info">
                <div class="profile-section">
                  <div class="profile-image">
                    <img src="assets/img/health/staff-3.webp" alt="Dr. Robert Kim" class="img-fluid">
                    <div class="online-status busy"></div>
                  </div>
                  <div class="specialist-data">
                    <h3>Dr. Robert Kim</h3>
                    <p class="specialty">Neurosurgeon</p>
                    <div class="credentials">
                      <span class="badge">MD, PhD</span>
                      <span class="experience">24 years</span>
                    </div>
                  </div>
                </div>
                <div class="rating-info">
                  <div class="stars-display">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                  </div>
                  <span class="score">4.8</span>
                  <small>(98 patients)</small>
                </div>
              </div>
              <div class="quick-actions">
                <a href="#" class="action-btn outline">Profile</a>
                <a href="#" class="action-btn primary">Schedule</a>
              </div>
            </div>
          </div>

          <div class="specialist-card" data-aos="slide-up" data-aos-delay="300">
            <div class="card-content">
              <div class="specialist-info">
                <div class="profile-section">
                  <div class="profile-image">
                    <img src="assets/img/health/staff-5.webp" alt="Dr. Sarah Thompson" class="img-fluid">
                    <div class="online-status active"></div>
                  </div>
                  <div class="specialist-data">
                    <h3>Dr. Sarah Thompson</h3>
                    <p class="specialty">Pediatric Specialist</p>
                    <div class="credentials">
                      <span class="badge">MD, FAAP</span>
                      <span class="experience">12 years</span>
                    </div>
                  </div>
                </div>
                <div class="rating-info">
                  <div class="stars-display">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <span class="score">5.0</span>
                  <small>(156 patients)</small>
                </div>
              </div>
              <div class="quick-actions">
                <a href="#" class="action-btn outline">Profile</a>
                <a href="#" class="action-btn primary">Book Now</a>
              </div>
            </div>
          </div>

          <div class="specialist-card" data-aos="slide-up" data-aos-delay="400">
            <div class="card-content">
              <div class="specialist-info">
                <div class="profile-section">
                  <div class="profile-image">
                    <img src="assets/img/health/staff-7.webp" alt="Dr. Michael Rivera" class="img-fluid">
                    <div class="online-status offline"></div>
                  </div>
                  <div class="specialist-data">
                    <h3>Dr. Michael Rivera</h3>
                    <p class="specialty">Orthopedic Surgeon</p>
                    <div class="credentials">
                      <span class="badge">MD, FAAOS</span>
                      <span class="experience">20 years</span>
                    </div>
                  </div>
                </div>
                <div class="rating-info">
                  <div class="stars-display">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-half"></i>
                  </div>
                  <span class="score">4.7</span>
                  <small>(134 patients)</small>
                </div>
              </div>
              <div class="quick-actions">
                <a href="#" class="action-btn outline">Profile</a>
                <a href="#" class="action-btn primary">Request</a>
              </div>
            </div>
          </div>

          <div class="specialist-card" data-aos="slide-up" data-aos-delay="500">
            <div class="card-content">
              <div class="specialist-info">
                <div class="profile-section">
                  <div class="profile-image">
                    <img src="assets/img/health/staff-9.webp" alt="Dr. Lisa Garcia" class="img-fluid">
                    <div class="online-status active"></div>
                  </div>
                  <div class="specialist-data">
                    <h3>Dr. Lisa Garcia</h3>
                    <p class="specialty">Dermatologist</p>
                    <div class="credentials">
                      <span class="badge">MD, FAAD</span>
                      <span class="experience">15 years</span>
                    </div>
                  </div>
                </div>
                <div class="rating-info">
                  <div class="stars-display">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star"></i>
                  </div>
                  <span class="score">4.6</span>
                  <small>(89 patients)</small>
                </div>
              </div>
              <div class="quick-actions">
                <a href="#" class="action-btn outline">Profile</a>
                <a href="#" class="action-btn primary">Consult</a>
              </div>
            </div>
          </div>

          <div class="specialist-card" data-aos="slide-up" data-aos-delay="600">
            <div class="card-content">
              <div class="specialist-info">
                <div class="profile-section">
                  <div class="profile-image">
                    <img src="assets/img/health/staff-12.webp" alt="Dr. Daniel Wong" class="img-fluid">
                    <div class="online-status active"></div>
                  </div>
                  <div class="specialist-data">
                    <h3>Dr. Daniel Wong</h3>
                    <p class="specialty">Oncology Expert</p>
                    <div class="credentials">
                      <span class="badge">MD, FASCO</span>
                      <span class="experience">21 years</span>
                    </div>
                  </div>
                </div>
                <div class="rating-info">
                  <div class="stars-display">
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                    <i class="bi bi-star-fill"></i>
                  </div>
                  <span class="score">4.9</span>
                  <small>(211 patients)</small>
                </div>
              </div>
              <div class="quick-actions">
                <a href="#" class="action-btn outline">Profile</a>
                <a href="#" class="action-btn primary">Appointment</a>
              </div>
            </div>
          </div>

        </div>

        <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="700">
          <a href="specialists.html" class="view-all-link">
            Browse Complete Directory
            <i class="bi bi-chevron-right"></i>
          </a>
        </div>

      </div>

    </section><!-- /Find A Doctor Section -->
   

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
                <h5>Need Immediate Assistance?</h5>
                <p>Our medical team is available around the clock for urgent consultations and emergency support.</p>
              </div>
            </div>
            <div class="contact-actions">
              <a href="tel:+15551234567" class="call-btn">
                <i class="fas fa-phone"></i>
                (555) 123-4567
              </a>
              <a href="contact.html" class="contact-link">Get Directions</a>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Call To Action Section -->

  </main>
@endsection
