<?php
session_start();
$title = "About us | Care";
include 'header.php'; ?>
<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active current">About</li>
      </ol>
    </nav>
  </div>

  <div class="title-wrapper px-2">
    <h1>About</h1>
    <p>At Care, we connect patients with trusted doctors and healthcare specialists through a seamless online
      consultation platform. Whether you need quick advice or a detailed appointment, we make quality healthcare
      accessible from the comfort of your home.</p>
  </div>
</div><!-- End Page Title -->

<!-- About Section -->
<section id="about" class="about section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">
      <div class="col-lg-6">
        <div class="content">
          <h2>Connecting You to Expert Doctors Anytime</h2>
          <p>
            Care is a modern health consultation platform designed to make medical support simple and accessible.
            With just a few clicks, you can book appointments with experienced doctors across various specialties —
            anytime, anywhere.
          </p>
          <p>
            Our mission is to bring healthcare closer to you by combining expert medical advice with the
            convenience of digital access. From general check-ups to specialized consultations,
            we ensure every patient receives the right guidance and treatment without long waiting times.
          </p>

          <div class="stats-container" data-aos="fade-up" data-aos-delay="200">
            <div class="row gy-4">
              <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="stat-item">
                  <div class="stat-number">
                    <span data-purecounter-start="0" data-purecounter-end="25" data-purecounter-duration="1"
                      class="purecounter"></span>+
                  </div>
                  <div class="stat-label">Years of Experience</div>
                </div>
              </div>
              <div class="col-sm-6 col-lg-12 col-xl-6">
                <div class="stat-item">
                  <div class="stat-number">
                    <span data-purecounter-start="0" data-purecounter-end="50000" data-purecounter-duration="2"
                      class="purecounter"></span>+
                  </div>
                  <div class="stat-label">Patients Treated</div>
                </div>
              </div>
            </div>
          </div>

          <div class="cta-buttons" data-aos="fade-up" data-aos-delay="300">
            <a href="doctors.php" class="btn-primary">Meet Our Doctors</a>
            <a href="contact.php" class="btn-secondary">Contact us</a>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="image-section" data-aos="fade-left" data-aos-delay="200">
          <div class="main-image">
            <img src="../assets/img/health/consultation-3.webp" alt="Healthcare consultation" class="img-fluid">
          </div>
          <div class="image-grid">
            <div class="grid-item">
              <img src="../assets/img/health/facilities-2.webp" alt="Medical facility" class="img-fluid">
            </div>
            <div class="grid-item">
              <img src="../assets/img/health/staff-5.webp" alt="Medical staff" class="img-fluid">
            </div>
          </div>
        </div> 
      </div>
    </div>

    <section id="service-details-2" class="service-details-2 section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
      <div class="row mt-5">

        <div class="col-lg-8" data-aos="fade-right" data-aos-delay="100">
          <div class="booking-section">
            <h3>Ready to Schedule Your Appointment?</h3>
            <p>Our cardiology specialists are available for consultations Monday through Friday. Same-day appointments
              available for urgent cases.</p>

            <div class="availability-info">
              <div class="info-item">
                <i class="bi bi-clock"></i>
                <div>
                  <strong>Working Hours</strong>
                  <span>Mon-Sat: 8:00 AM - 8:00 PM</span>
                </div>
              </div>
              <div class="info-item">
                <i class="bi bi-telephone"></i>
                <div>
                  <strong>Emergency Line</strong>
                  <span>1122</span>
                </div>
              </div>
              <div class="info-item">
                <i class="bi bi-geo-alt"></i> 
                <div>
                  <strong>Location</strong>
                  <span>Aptech Metro Stargate, Karachi.</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4" data-aos="fade-left" data-aos-delay="200">
          <div class="appointment-card">
            <h4>Book Your Visit</h4>
            <p>Quick and easy online scheduling</p>
            <a href="appointment.php" class="btn-appointment">Book Appointment</a>
            <div class="contact-alternative">
              <span>Or call us at</span>
              <a href="tel:+923310277115">+92 331 0277115</a>
            </div>
          </div>
        </div>

      </div>
    </div>
    </section>

  </div>

</section><!-- /About Section -->

<?php include 'footer.php'; ?>