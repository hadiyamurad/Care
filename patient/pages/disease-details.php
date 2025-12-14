<?php
session_start();
if (!(isset($_SESSION['user-email']))) {
  header('location: ../../login/pages/login.php');
  exit();
}
;
include '../../connection/connection.php';

if(isset($_GET['disease-id']) && !empty($_GET['disease-id'])){
  $id = $_GET['disease-id'];
}else{
  header("Location: diseases.php");
  exit();
}

$query = "SELECT * FROM `diseases` WHERE `id` = '$id'";
$result = mysqli_query($conn, $query);
if (mysqli_num_rows($result) === 1) {
  $row = mysqli_fetch_assoc($result);
}
$title = $row['name'] . ' | Care';
include 'header.php';


?>
<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item"><a href="diseases.php"> Diseases</a></li>
        <li class="breadcrumb-item active current"><?php echo $row['name']; ?></li>
      </ol>
    </nav>
  </div>

  <div class="title-wrapper px-2">
    <h1><?php echo $row['name']; ?></h1>
    <p><?php echo $row['description']; ?></p>
  </div>
</div><!-- End Page Title -->

<!-- Service Details 2 Section -->
<section id="service-details-2" class="service-details-2 section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-5">
    </div>

    <div class="row">

      <div class="col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="100">
        <div class="service-card">
          <div class="card-icon">
            <i class="bi bi-heart-pulse"></i>
          </div>
          <h4>Symptoms</h4>
          <ul class="text-start pt-4 disease-list" style="list-style-type: circle;">
            <?php
            $symptoms = explode("|", $row['symptoms']);
            foreach ($symptoms as $symptom) {
              echo "<li>" . trim($symptom) . "</li>";
            }

            ?>
          </ul>
        </div>
      </div>

      <div class="col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="200">
        <div class="service-card">
          <div class="card-icon">
            <i class="bi bi-hospital"></i>
          </div>
          <h4>Prevention</h4>
          <ul class="text-start pt-4 disease-list" style="list-style-type: circle;">
            <?php
            $preventions = explode("|", $row['prevention']);
            foreach ($preventions as $prevention) {
              echo "<li>" . trim($prevention) . "</li>";
            }

            ?>
          </ul>
        </div>
      </div>

      <div class="col-lg-4 mb-5" data-aos="fade-up" data-aos-delay="300">
        <div class="service-card">
          <div class="card-icon">
            <i class="bi bi-capsule"></i>
          </div>
          <h4>Cure</h4>
          <ul class="text-start pt-4 disease-list" style="list-style-type: circle;">
            <?php
            $cure = explode("|", $row['cure']);
            foreach ($cure as $c) {
              echo "<li>" . trim($c) . "</li>";
            }

            ?>
          </ul>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-6 mb-5" data-aos="fade-up" data-aos-delay="300">
        <div class="service-card">
          <div class="card-icon">
            <i class="bi bi-capsule"></i>
          </div>
          <h4>Causes & Risk Factors</h4>
          <ul class="text-start pt-4 disease-list" style="list-style-type: circle;">
            <?php
            $cause = explode("|", $row['causes']);
            foreach ($cause as $c) {
              echo "<li>" . trim($c) . "</li>";
            }

            ?>
          </ul>
        </div>
      </div>

      <div class="col-lg-6 mb-5" data-aos="fade-up" data-aos-delay="300">
        <div class="service-card">
          <div class="card-icon">
            <i class="bi bi-capsule"></i>
          </div>
          <h4>When to see a doctor?</h4>
          <ul class="text-start pt-4 disease-list" style="list-style-type: circle;">
            <?php
            $doctor = explode("|", $row['see_doctor']);
            foreach ($doctor as $d) {
              echo "<li>" . trim($d) . "</li>";
            }

            ?>
          </ul>
        </div>
      </div>
    </div>

    <div class="row mt-5">

      <div class="col-lg-8 mb-5" data-aos="fade-right" data-aos-delay="100">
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

      <div class="col-lg-4 mb-5" data-aos="fade-left" data-aos-delay="200">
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

</section><!-- /Service Details 2 Section -->
<?php include 'footer.php'; ?>