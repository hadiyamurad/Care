<?php 
session_start();
$title = 'FAQs | Care';
include 'header.php'; 
?>
    <!-- Page Title -->
    <div class="page-title position-relative">
      <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
            <li class="breadcrumb-item active current">Frequently Asked Questions</li>
          </ol>
        </nav>
      </div>

      <div class="title-wrapper px-2">
        <h1>Frequently Asked Questions</h1>
        <p>Find answers to the most common questions about our services, appointments, and policies.</p>
      </div>
    </div><!-- End Page Title -->

    <!-- Faq Section -->
    <section id="faq" class="faq section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">
          <!-- Contact Card -->
          <div class="col-lg-6" data-aos="zoom-out" data-aos-delay="200">
            <div class="faq-contact-card">
              <div class="card-icon">
                <i class="bi bi-question-circle"></i>
              </div>
              <div class="card-content">
                <h3>Still Have Questions?</h3>
                <p>If you didn’t find the answer you’re looking for, feel free to reach out to us through any of the following options:</p>
                <div class="contact-options">
                  <a href="contact.php" class="contact-option">
                    <i class="bi bi-envelope"></i>
                    <span>Email Support</span>
                  </a>
                  <a href="contact.php" class="contact-option">
                    <i class="bi bi-geo-alt"></i>
                    <span>Visit our office</span>
                  </a>
                  <a href="tel:+923310277115" class="contact-option">
                    <i class="bi bi-telephone"></i>
                    <span>Call Us</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          <!-- FAQ Accordion -->
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
            <div class="faq-accordion">

              <div class="faq-item faq-active">
                <div class="faq-header">
                  <h3>How do I book an appointment with a doctor?</h3>
                  <i class="bi bi-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-content">
                  <p>
                    You can book an appointment by signing in to your account, selecting your preferred doctor, choosing an available time slot, and confirming your booking.
                  </p>
                </div>
              </div><!-- End FAQ Item-->

              <div class="faq-item">
                <div class="faq-header">
                  <h3>Can I cancel or reschedule my appointment?</h3>
                  <i class="bi bi-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-content">
                  <p>
                    Yes, you can cancel or reschedule your appointment at least 24 hours before the scheduled time. Cancellations made late may be subject to charges.
                  </p>
                </div>
              </div><!-- End FAQ Item-->

              <div class="faq-item">
                <div class="faq-header">
                  <h3>Is my personal and medical information secure?</h3>
                  <i class="bi bi-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-content">
                  <p>
                    Absolutely. We use encryption and strict data protection measures to keep your personal and medical information safe. For more details, please read our <a href="privacy.php">Privacy Policy</a>.
                  </p>
                </div>
              </div><!-- End FAQ Item-->

              <div class="faq-item">
                <div class="faq-header">
                  <h3>What payment methods do you accept?</h3>
                  <i class="bi bi-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-content">
                  <p>
                    We accept various payment methods, including credit/debit cards, online banking, and digital wallets. Some doctors may also accept payments in cash at the clinic.
                  </p>
                </div>
              </div><!-- End FAQ Item-->

              <div class="faq-item">
                <div class="faq-header">
                  <h3>Do I need an account to use your services?</h3>
                  <i class="bi bi-chevron-down faq-toggle"></i>
                </div>
                <div class="faq-content">
                  <p>
                    Yes, creating an account allows us to provide you with a personalized experience, manage your appointments, and ensure your medical records are kept safe and accessible only to you.
                  </p>
                </div>
              </div><!-- End FAQ Item-->

            </div>
          </div>
        </div>

      </div>

    </section><!-- /Faq Section -->
<?php include 'footer.php'; ?>
