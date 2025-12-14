<?php
session_start();
$title = 'Care Group';
include 'header.php';
include '../../connection/connection.php';
?>
<!-- Hero Section -->
<section id="hero" class="hero section dark-background">
  <div class="container-fluid p-0">
    <div class="hero-wrapper">
      <div class="hero-image">
        <img src="../assets/img/health/hospital-hero4.jpg" alt="Advanced Healthcare" class="img-fluid">
      </div>

      <div class="hero-content">
        <div class="container">
          <div class="row">
            <div class="col-lg-7 col-md-10" data-aos="fade-right" data-aos-delay="100">
              <div class="content-box">
                <span class="badge-accent" data-aos="fade-up" data-aos-delay="150">Trusted Healthcare Experts</span>
                <h1 data-aos="fade-up" data-aos-delay="200">Comprehensive Medical Care for Your Family</h1>
                <p data-aos="fade-up" data-aos-delay="250">Providing reliable healthcare services with compassion,
                  modern facilities, and expert doctors to ensure your well-being.</p>

                <div class="cta-group" data-aos="fade-up" data-aos-delay="300">
                  <a href="appointment.php" class="btn btn-primary">Book Appointment</a>
                  <a href="departments.php" class="btn btn-outline">Explore Departments</a>
                </div>

                <div class="info-badges" data-aos="fade-up" data-aos-delay="350">
                  <div class="badge-item">
                    <i class="bi bi-telephone-fill"></i>
                    <div class="badge-content">
                      <span>Contact</span>
                      <strong>+92 331 0277115</strong>
                    </div>
                  </div>
                  <div class="badge-item">
                    <i class="bi bi-clock-fill"></i>
                    <div class="badge-content">
                      <span>Working Hours</span>
                      <strong>Mon-Sat: 8AM-8PM</strong>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="features-wrapper">
            <div class="row gy-4">

              <div class="col-lg-4">
                <div class="feature-item" data-aos="fade-up" data-aos-delay="450">
                  <div class="feature-icon">
                    <i class="bi bi-heart-pulse-fill"></i>
                  </div>
                  <div class="feature-text">
                    <h3>Cardiology</h3>
                    <p>Expert care for heart health including diagnosis, treatment, and preventive cardiology services.
                    </p>
                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="feature-item" data-aos="fade-up" data-aos-delay="500">
                  <div class="feature-icon">
                    <i class="bi bi-lungs-fill"></i>
                  </div>
                  <div class="feature-text">
                    <h3>Pulmonology</h3>
                    <p>Comprehensive treatment for lung and respiratory conditions with advanced therapies.</p>
                  </div>
                </div>
              </div>

              <div class="col-lg-4">
                <div class="feature-item" data-aos="fade-up" data-aos-delay="550">
                  <div class="feature-icon">
                    <i class="bi bi-bandaid-fill"></i>
                  </div>
                  <div class="feature-text">
                    <h3>Orthopedics</h3>
                    <p>Specialized care for bones, joints, muscles, and injuries to restore mobility and strength.</p>
                  </div>
                </div>
              </div>

            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section><!-- /Hero Section -->

<!-- Home About Section -->
<section id="home-about" class="home-about section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-5 align-items-center">
      <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
        <div class="about-image">
          <img src="../assets/img/health/facilities-1.webp" alt="Modern Healthcare Facility"
            class="img-fluid rounded-3 mb-4">
          <div class="experience-badge">
            <span class="years">25+</span>
            <span class="text">Years of Excellence</span>
          </div>
        </div>
      </div>

      <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
        <div class="about-content">
          <h2>Committed to Exceptional Patient Care</h2>
          <p class="lead">At Care, we connect patients with trusted doctors and healthcare specialists through a
            seamless online
            consultation platform.</p>

          <p>Whether you need quick advice or a detailed appointment, we make quality healthcare
            accessible from the comfort of your home.
          </p>

          <div class="row g-4 mt-4">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
              <div class="feature-item">
                <div class="icon">
                  <i class="bi bi-heart-pulse"></i>
                </div>
                <h4>Patient First</h4>
                <p>Every decision we make starts with your well-being.</p>
              </div>
            </div>

            <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
              <div class="feature-item">
                <div class="icon">
                  <i class="bi bi-star"></i>
                </div>
                <h4>Medical Excellence</h4>
                <p>Expert doctors providing trusted treatment.</p>
              </div>
            </div>
          </div>

          <div class="cta-wrapper mt-4">
            <a href="about.php" class="btn btn-primary">Learn More About Us</a>
          </div>
        </div>
      </div>
    </div>

  </div>

</section><!-- /Home About Section -->

<!-- Featured Departments Section -->
<section id="featured-departments" class="featured-departments section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Departments</h2>
    <p>Our specialized departments bring together expert doctors, advanced technology, and compassionate care to ensure
      the best outcomes for our patients.</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="department-card">
          <div class="department-image">
            <img src="../assets/img/health/cardiology-3.webp" alt="Cardiology Department" class="img-fluid">
          </div>
          <div class="department-content">
            <div class="department-icon">
              <i class="fas fa-heartbeat"></i>
            </div>
            <h3>Cardiology</h3>
            <p>Our Cardiology department provides comprehensive care for heart diseases, from prevention to advanced
              treatments, ensuring healthier and stronger hearts.</p>
          </div>
        </div>
      </div><!-- End Department Card -->

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="department-card">
          <div class="department-image">
            <img src="../assets/img/health/neurology-2.webp" alt="Neurology Department" class="img-fluid">
          </div>
          <div class="department-content">
            <div class="department-icon">
              <i class="fas fa-brain"></i>
            </div>
            <h3>Neurology</h3>
            <p>Our Neurology experts diagnose and treat conditions like stroke, epilepsy, migraines, and
              neurodegenerative diseases with advanced therapies.</p>
          </div>
        </div>
      </div><!-- End Department Card -->

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="department-card">
          <div class="department-image">
            <img src="../assets/img/health/orthopedics-4.webp" alt="Orthopedics Department" class="img-fluid">
          </div>
          <div class="department-content">
            <div class="department-icon">
              <i class="fas fa-bone"></i>
            </div>
            <h3>Orthopedics</h3>
            <p>Our Orthopedics team specializes in treating fractures, joint replacements, sports injuries, and spine
              disorders using minimally invasive techniques.</p>
          </div>
        </div>
      </div><!-- End Department Card -->

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
        <div class="department-card">
          <div class="department-image">
            <img src="../assets/img/health/pediatrics-3.webp" alt="Pediatrics Department" class="img-fluid">
          </div>
          <div class="department-content">
            <div class="department-icon">
              <i class="fas fa-baby"></i>
            </div>
            <h3>Pediatrics</h3>
            <p>We offer specialized medical care for infants, children, and adolescents, ensuring their growth and
              development in a healthy environment.</p>
          </div>
        </div>
      </div><!-- End Department Card -->

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
        <div class="department-card">
          <div class="department-image">
            <img src="../assets/img/health/oncology-4.webp" alt="Oncology Department" class="img-fluid">
          </div>
          <div class="department-content">
            <div class="department-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3>Oncology</h3>
            <p>Comprehensive cancer diagnosis, treatment, and support with advanced therapies and compassionate care.
            </p>
          </div>
        </div>
      </div><!-- End Department Card -->

      <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
        <div class="department-card">
          <div class="department-image">
            <img src="../assets/img/health/emergency-2.webp" alt="Emergency Department" class="img-fluid">
          </div>
          <div class="department-content">
            <div class="department-icon">
              <i class="fas fa-ambulance"></i>
            </div>
            <h3>Emergency Care</h3>
            <p>Round-the-clock emergency medical services with rapid response capabilities, state-of-the-art equipment,
              and experienced emergency physicians for critical care.</p>
          </div>
        </div>
      </div><!-- End Department Card -->

      <div class="d-flex justify-content-end mt-4 w-100">
        <a href="departments.php" class="btn-learn-more">
          <span style="font-size:18px;">View all</span>
          <i class="fas fa-arrow-right" style="font-size:18px;"></i>
        </a>
      </div>

    </div>

  </div>

</section><!-- /Featured Departments Section -->

<!-- Diseases Section -->
<section id="featured-services" class="featured-services section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Common Diseases</h2>
    <p>Find detailed information on common diseases for better health management.</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <?php
      $query = "SELECT * FROM `diseases`";
      $result = mysqli_query($conn, $query);
      $count = 0;
      while ($row = mysqli_fetch_assoc($result)) {
        if ($count >= 4) {
          break;
        }
        ?>

        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
          <div class="service-card">
            <div class="service-icon">
              <i class="bi bi-virus"></i>
            </div>
            <div class="service-content">
              <h3> <?php echo $row['name']; ?> </h3>
              <p>
                <?php
                $description = $row['description'];
                $preview_limit = 250;
                $short_message = substr($description, 0, $preview_limit);
                echo strlen($description) > $preview_limit ? $short_message . '...' : $short_message;
                ?>
              </p>
              <a href="disease-details.php?disease-id=<?php echo $row['id']; ?>" class="service-btn">
                Learn More
                <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>

        <?php
        $count++;
      }

      ?>

      <div class="d-flex justify-content-center mt-4 w-100">
        <a href="diseases.php" class="service-btn" style="font-size:18px;">
          View all
        </a>
      </div>
    </div>

  </div>

</section><!-- /Diseases Section -->

<!-- Call To Action Section -->
<section id="call-to-action" class="call-to-action section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row justify-content-center">
      <div class="col-lg-8 text-center">
        <h2 data-aos="fade-up" data-aos-delay="200">Your Health is Our Priority</h2>
        <p data-aos="fade-up" data-aos-delay="250">We provide compassionate, high-quality healthcare with advanced
          technology and a dedicated team of professionals focused on your well-being.</p>

        <div class="cta-buttons" data-aos="fade-up" data-aos-delay="300">
          <a href="appointment.php" class="btn-primary">Book Appointment</a>
          <a href="doctors.php" class="btn-secondary">Find a Doctor</a>
        </div>
      </div>
    </div>

    <div class="row features-row" data-aos="fade-up" data-aos-delay="400">

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="feature-card">
          <div class="icon-wrapper">
            <i class="bi bi-shield-check"></i>
          </div>
          <h5>Secure & Reliable</h5>
          <p>Your health information and bookings are always protected with encrypted security.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="feature-card">
          <div class="icon-wrapper">
            <i class="bi bi-calendar-check"></i>
          </div>
          <h5>Easy Online Booking</h5>
          <p>Book your doctor’s appointment instantly through our simple and user-friendly online scheduling system.</p>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 mb-4">
        <div class="feature-card">
          <div class="icon-wrapper">
            <i class="bi bi-people"></i>
          </div>
          <h5>Expert Medical Team</h5>
          <p>Consult with highly qualified doctors and specialists who provide personalized care for every patient.</p>
        </div>
      </div>

    </div>

  </div>

</section><!-- /Call To Action Section -->

<!-- Emergency Info Section -->
<section id="emergency-info" class="emergency-info section">
  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Emergency Info</h2>
    <p>Quick access to trusted emergency contacts in Pakistan</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row">
      <div class="col-lg-8 col-md-10 mx-auto">

        <!-- Emergency Alert Banner -->
        <div class="emergency-alert" data-aos="zoom-in" data-aos-delay="100">
          <div class="alert-icon">
            <i class="bi bi-exclamation-triangle-fill"></i>
          </div>
          <div class="alert-content">
            <h3>Medical Emergency?</h3>
            <p>If you are experiencing a life-threatening emergency, call <strong>1122</strong> immediately or go to
              your nearest hospital.</p>
          </div>
          <div class="alert-action">
            <a href="tel:1122" class="btn btn-emergency">
              <i class="bi bi-telephone-fill"></i>
              Call 1122
            </a>
          </div>
        </div><!-- End Emergency Alert -->


        <!-- Emergency Contact Grid -->
        <div class="row emergency-contacts" data-aos="fade-up" data-aos-delay="200">

          <div class="col-md-6 mb-4">
            <div class="contact-card urgent">
              <div class="card-icon">
                <i class="bi bi-hospital"></i>
              </div>
              <div class="card-content">
                <h4>Rescue 1122</h4>
                <p class="contact-info">
                  <i class="bi bi-telephone"></i>
                  <span>1122</span>
                </p>
                <p class="description">Ambulance, Fire & Rescue Service</p>
                <p class="hours">Available 24/7</p>
              </div>
              <div class="card-action">
                <a href="tel:1122" class="btn btn-contact">Call Now</a>
              </div>
            </div>
          </div><!-- End Rescue 1122 Card -->

          <div class="col-md-6 mb-4">
            <div class="contact-card">
              <div class="card-icon">
                <i class="bi bi-heart-pulse"></i>
              </div>
              <div class="card-content">
                <h4>Edhi Ambulance</h4>
                <p class="contact-info">
                  <i class="bi bi-telephone"></i>
                  <span>115</span>
                </p>
                <p class="description">Nationwide ambulance service</p>
                <p class="hours">Available 24/7</p>
              </div>
              <div class="card-action">
                <a href="tel:115" class="btn btn-contact">Call Now</a>
              </div>
            </div>
          </div><!-- End Edhi Card -->

          <div class="col-md-6 mb-4">
            <div class="contact-card">
              <div class="card-icon">
                <i class="bi bi-headset"></i>
              </div>
              <div class="card-content">
                <h4>Sehat Tahafuz Helpline</h4>
                <p class="contact-info">
                  <i class="bi bi-telephone"></i>
                  <span>1166</span>
                </p>
                <p class="description">Health guidance & medical advice</p>
                <p class="hours">Available 24/7</p>
              </div>
              <div class="card-action">
                <a href="tel:1166" class="btn btn-contact">Call Now</a>
              </div>
            </div>
          </div><!-- End Sehat Tahafuz Card -->

          <div class="col-md-6 mb-4">
            <div class="contact-card">
              <div class="card-icon">
                <i class="bi bi-shield-lock"></i>
              </div>
              <div class="card-content">
                <h4>Police Helpline</h4>
                <p class="contact-info">
                  <i class="bi bi-telephone"></i>
                  <span>15</span>
                </p>
                <p class="description">Police emergency assistance</p>
                <p class="hours">Available 24/7</p>
              </div>
              <div class="card-action">
                <a href="tel:15" class="btn btn-contact">Call Now</a>
              </div>
            </div>
          </div><!-- End Police Card -->

        </div><!-- End Emergency Contacts -->

        <!-- Quick Actions -->
        <div class="quick-actions" data-aos="fade-up" data-aos-delay="300">
          <h4>Quick Actions</h4>
          <div class="row">
            <div class="col-sm-6 col-lg-4">
              <a href="contact.php" class="action-link">
                <i class="bi bi-geo-alt-fill"></i>
                <span>Any Query?</span>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="appointment.php" class="action-link">
                <i class="bi bi-calendar-check"></i>
                <span>Book Appointment</span>
              </a>
            </div>
            <div class="col-sm-6 col-lg-4">
              <a href="doctors.php" class="action-link">
                <i class="bi bi-person-badge"></i>
                <span>Find a Doctor</span>
              </a>
            </div>
          </div>
        </div><!-- End Quick Actions -->

        <!-- Emergency Preparation Tips -->
        <div class="emergency-tips" data-aos="fade-up" data-aos-delay="400">
          <h4>When to Seek Emergency Care</h4>
          <div class="row">
            <div class="col-md-6">
              <ul class="emergency-list">
                <li><i class="bi bi-check-circle"></i> Chest pain or difficulty breathing</li>
                <li><i class="bi bi-check-circle"></i> Severe allergic reactions</li>
                <li><i class="bi bi-check-circle"></i> Major trauma or injuries</li>
                <li><i class="bi bi-check-circle"></i> Signs of stroke or heart attack</li>
              </ul>
            </div>
            <div class="col-md-6">
              <ul class="emergency-list">
                <li><i class="bi bi-check-circle"></i> Severe burns or bleeding</li>
                <li><i class="bi bi-check-circle"></i> Loss of consciousness</li>
                <li><i class="bi bi-check-circle"></i> Severe abdominal pain</li>
                <li><i class="bi bi-check-circle"></i> High fever with confusion</li>
              </ul>
            </div>
          </div>
        </div><!-- End Emergency Tips -->

      </div>
    </div>

  </div>

</section><!-- /Emergency Info Section -->

<?php include 'footer.php'; ?>