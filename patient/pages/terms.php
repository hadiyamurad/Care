<?php 
session_start();
if(!(isset($_SESSION['user-email']))){
    header('location: ../../login/pages/login.php');
    exit();
};
$title = 'Terms & Conditions | Care';
include 'header.php'; 
?>
<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active current">Terms & Conditions</li>
      </ol>
    </nav>
  </div> 

  <div class="title-wrapper px-2">
    <h1>Terms & Conditions</h1>
    <p>These Terms & Conditions explain how our doctor appointment booking platform operates and the responsibilities of
      both patients and doctors when using our services.</p>
  </div>
</div><!-- End Page Title -->

<!-- Terms Of Service Section -->
<section id="terms-of-service" class="terms-of-service section">

  <div class="container" data-aos="fade-up">
    <!-- Page Header -->
    <div class="tos-header text-center" data-aos="fade-up">
      <span class="last-updated">Last Updated: September 17, 2025</span>
      <h2>Terms & Conditions</h2>
      <p>Please read these terms carefully before using our appointment booking services.</p>
    </div>

    <!-- Content -->
    <div class="tos-content" data-aos="fade-up" data-aos-delay="200">

      <!-- Agreement Section -->
      <div id="agreement" class="content-section">
        <h3>1. Agreement to Terms</h3>
        <p>By creating an account and booking appointments through our platform, you agree to abide by these Terms &
          Conditions. If you do not agree, please do not use our services.</p>
        <div class="info-box">
          <i class="bi bi-info-circle"></i>
          <p>These terms apply to patients, doctors, and anyone using our appointment booking services.</p>
        </div>
      </div>

      <!-- Intellectual Property -->
      <div id="intellectual-property" class="content-section">
        <h3>2. Intellectual Property Rights</h3>
        <p>All content on this website, including design, logos, and software, is owned by us and protected under
          copyright and intellectual property laws.</p>
        <ul class="list-items">
          <li>You may not copy, distribute, or resell any part of our platform</li>
          <li>Our branding and trademarks cannot be used without permission</li>
          <li>Website content is for informational and booking purposes only</li>
        </ul>
      </div>

      <!-- User Accounts -->
      <div id="user-accounts" class="content-section">
        <h3>3. User Accounts</h3>
        <p>To book appointments, patients and doctors must register with accurate information. Providing false details
          may lead to account suspension.</p>
        <div class="alert-box">
          <i class="bi bi-exclamation-triangle"></i>
          <div class="alert-content">
            <h5>Important Notice</h5>
            <p>You are responsible for keeping your login details secure. Any activity under your account will be
              considered your responsibility.</p>
          </div>
        </div>
      </div>

      <!-- Appointments & Cancellations -->
      <div id="appointments" class="content-section">
        <h3>4. Appointments & Cancellations</h3>
        <p>Appointments are scheduled between patients and doctors using our platform.</p>
        <ul class="list-items">
          <li>Patients must arrive on time for appointments.</li>
          <li>Doctors must honor their listed availability.</li>
          <li>Cancellations should be made at least 24 hours in advance.</li>
          <li>Repeated last-minute cancellations may result in account restrictions.</li>
        </ul>
      </div>

      <!-- Payments & Refunds -->
      <div id="payments" class="content-section">
        <h3>5. Payments & Refunds</h3>
        <p>If payments are processed through our platform, the following terms apply:</p>
        <ul class="list-items">
          <li>Patients must ensure timely payment for appointments to confirm their booking.</li>
          <li>Doctors will receive payments through the platform after successful consultations.</li>
          <li>Refunds will only be issued if an appointment is canceled by the doctor or due to technical issues.</li>
          <li>No refunds will be provided for missed or late appointments by patients.</li>
        </ul>
        <div class="notice-box">
          <i class="bi bi-cash-coin"></i>
          <p>Payment terms may vary depending on the doctor and services provided. Please review carefully before
            booking.</p>
        </div>
      </div>

      <!-- Prohibited Activities -->
      <div id="prohibited" class="content-section">
        <h3>6. Prohibited Activities</h3>
        <p>You agree not to misuse our platform. The following activities are not allowed:</p>
        <div class="prohibited-list">
          <div class="prohibited-item">
            <i class="bi bi-x-circle"></i>
            <span>Using fake accounts or impersonating others</span>
          </div>
          <div class="prohibited-item">
            <i class="bi bi-x-circle"></i>
            <span>Booking appointments without intent to attend</span>
          </div>
          <div class="prohibited-item">
            <i class="bi bi-x-circle"></i>
            <span>Sharing misleading medical information</span>
          </div>
          <div class="prohibited-item">
            <i class="bi bi-x-circle"></i>
            <span>Attempting to hack, disrupt, or misuse the platform</span>
          </div>
        </div>
      </div>

      <!-- Disclaimers -->
      <div id="disclaimer" class="content-section">
        <h3>7. Disclaimers</h3>
        <p>We are a booking platform, not a healthcare provider. We do not provide medical advice or guarantee the
          quality of medical services.</p>
        <div class="disclaimer-box">
          <p>We do not guarantee that:</p>
          <ul>
            <li>Doctors’ availability will always be accurate</li>
            <li>Appointments will never be canceled or rescheduled</li>
            <li>The service will be uninterrupted or error-free</li>
          </ul>
        </div>
      </div>

      <!-- Limitation of Liability -->
      <div id="limitation" class="content-section">
        <h3>8. Limitation of Liability</h3>
        <p>We are not liable for any medical advice, diagnosis, treatment, or consequences arising from consultations
          between patients and doctors. All medical responsibilities remain between the doctor and patient.</p>
      </div>

      <!-- Indemnification -->
      <div id="indemnification" class="content-section">
        <h3>9. Indemnification</h3>
        <p>You agree to indemnify and hold us harmless from any claims or damages arising from your use of the platform
          or interactions with doctors/patients.</p>
      </div>

      <!-- Termination -->
      <div id="termination" class="content-section">
        <h3>10. Termination</h3>
        <p>We reserve the right to suspend or terminate accounts that violate these Terms & Conditions without prior
          notice.</p>
      </div>

      <!-- Governing Law -->
      <div id="governing-law" class="content-section">
        <h3>11. Governing Law</h3>
        <p>These Terms are governed by the laws of Pakistan. Any disputes will be resolved under applicable legal
          jurisdictions.</p>
      </div>

      <!-- Changes -->
      <div id="changes" class="content-section">
        <h3>12. Changes to Terms</h3>
        <p>We may update these Terms at any time. Continued use of the platform after updates means you agree to the
          revised Terms.</p>
        <div class="notice-box">
          <i class="bi bi-bell"></i>
          <p>Please check this page regularly for updates.</p>
        </div>
      </div>
    </div>

    <!-- Contact Section -->
    <div class="tos-contact" data-aos="fade-up" data-aos-delay="300">
      <div class="contact-box">
        <div class="contact-icon">
          <i class="bi bi-envelope"></i>
        </div>
        <div class="contact-content">
          <h4>Questions About These Terms?</h4>
          <p>If you have any questions, please contact our support team.</p>
          <a href="contact.php" class="contact-link">Contact Support</a>
        </div>
      </div>
    </div>
  </div>

</section><!-- /Terms Of Service Section -->
<?php include 'footer.php'; ?>