<?php
session_start();
if(!(isset($_SESSION['user-email']))){
    header('location: ../../login/pages/login.php');
    exit();
};
$title = 'Contact Us | Care';
include 'header.php'; ?>
<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active current">Contact</li>
      </ol>
    </nav>
  </div>

  <div class="title-wrapper px-2">
    <h1>Contact</h1>
    <p>Get in touch with us for any questions, support, or feedback. Whether you need assistance, guidance, or more
      information about our services, we’re here to help you every step of the way.</p>
  </div>
</div><!-- End Page Title -->

<!-- Contact Section -->
<section id="contact" class="contact section">

  <div class="container">
    <div class="contact-wrapper">
      <div class="contact-info-panel">
        <div class="contact-info-header">
          <h3>Contact Information</h3>
          <p>Reach out via phone, email, or visit us at our office. Our team is ready to assist you with your inquiries
            and provide the support you need.</p>
        </div>

        <div class="contact-info-cards">
          <div class="info-card">
            <div class="icon-container">
              <i class="bi bi-pin-map-fill"></i>
            </div>
            <div class="card-content">
              <h4>Our Location</h4>
              <p>Aptech, Metro Stargate, Karachi.</p>
            </div>
          </div>

          <div class="info-card">
            <div class="icon-container">
              <i class="bi bi-envelope-open"></i>
            </div>
            <div class="card-content">
              <h4>Email Us</h4>
              <p>care.group321@gmail.com</p>
            </div>
          </div>

          <div class="info-card">
            <div class="icon-container">
              <i class="bi bi-telephone-fill"></i>
            </div>
            <div class="card-content">
              <h4>Call Us</h4>
              <p>+92 331 0277115</p>
            </div>
          </div>

          <div class="info-card">
            <div class="icon-container">
              <i class="bi bi-clock-history"></i>
            </div>
            <div class="card-content">
              <h4>Working Hours</h4>
              <p>Monday-Saturday: 8AM - 8PM</p>
            </div>
          </div>
        </div>

        <div class="social-links-panel">
          <h5>Follow Us</h5>
          <div class="social-icons">
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-twitter-x"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
            <a href="#"><i class="bi bi-youtube"></i></a>
          </div>
        </div>
      </div>

      <div class="contact-form-panel">
        <div class="map-container">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.3141351278073!2d67.14924997475366!3d24.88726427791183!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb339999415e0c3%3A0x36742eee0fd9c291!2sAptech%20Metro%20Star%20Gate!5e0!3m2!1sen!2s!4v1756578626831!5m2!1sen!2s"
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

        <div class="form-container">
          <h3>Send Us a Message</h3>
          <p>If you have any queries, fill out the form below and email us. We'll contact you as soon as possible.
          </p>

          <form action="../queries/contact-query.php" method="post" class="php-email-form">
            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="nameInput" name="name" placeholder="Full Name" required>
              <label for="nameInput">Full Name</label>
            </div>

            <div class="form-floating mb-3">
              <input type="email" class="form-control" id="emailInput" name="email" placeholder="Email Address"
                required>
              <label for="emailInput">Email Address</label>
            </div>

            <div class="form-floating mb-3">
              <input type="text" class="form-control" id="subjectInput" name="subject" placeholder="Subject"
                required>
              <label for="subjectInput">Subject</label>
            </div>

            <div class="form-floating mb-3">
              <textarea class="form-control" id="messageInput" name="message" rows="5" placeholder="Your Message"
                style="height: 150px" required></textarea>
              <label for="messageInput">Your Message</label>
            </div>

            <div class="my-3">
              <div class="loading">Loading</div>
              <div class="error-message"></div>
              <div class="sent-message">Your message has been sent. Thank you!</div>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn-submit">Send Email <i class="bi bi-send-fill ms-2"></i></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section><!-- /Contact Section -->

<?php include 'footer.php'; ?>