<?php
session_start();
if(!(isset($_SESSION['user-email']))){
    header('location: ../../login/pages/login.php');
    exit();
}; 
$title = 'Appointment | Care'; 
include 'header.php';
include '../../connection/connection.php';
?>
<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active current">Appointment</li>
      </ol>
    </nav>
  </div>

  <div class="title-wrapper">
    <h1>Appointment</h1>
    <p>Schedule your medical appointment quickly and easily. Select your department, choose a doctor, and pick a date
      that suits you best.</p>

  </div>
</div><!-- End Page Title -->

<!-- Appointmnet Section -->
<section id="appointmnet" class="appointmnet section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <!-- Appointment Info -->
      <div class="col-lg-6">
        <div class="appointment-info">
          <h3>Quick &amp; Easy Online Booking</h3>
          <p class="mb-4">Book your appointment in just a few simple steps. Our healthcare professionals are ready to
            provide you with the best medical care tailored to your needs.</p>

          <div class="info-items">
            <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="200">
              <div class="icon-wrapper me-3">
                <i class="bi bi-calendar-check"></i>
              </div>
              <div>
                <h5>Flexible Scheduling</h5>
                <p class="mb-0">Choose from available time slots that fit your busy schedule</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="250">
              <div class="icon-wrapper me-3">
                <i class="bi bi-stopwatch"></i>
              </div>
              <div>
                <h5>Quick Response</h5>
                <p class="mb-0">Get confirmation within 15 minutes of submitting your request</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex align-items-center mb-3" data-aos="fade-up" data-aos-delay="300">
              <div class="icon-wrapper me-3">
                <i class="bi bi-shield-check"></i>
              </div>
              <div>
                <h5>Expert Medical Care</h5>
                <p class="mb-0">Board-certified doctors and specialists at your service</p>
              </div>
            </div><!-- End Info Item -->
          </div>

          <div class="emergency-contact mt-4" data-aos="fade-up" data-aos-delay="350">
            <div class="emergency-card p-3">
              <h6 class="mb-2"><i class="bi bi-telephone-fill me-2"></i>Emergency Hotline</h6>
              <p class="mb-0">Call <strong>1122</strong> for urgent medical assistance</p>
            </div>
          </div>

        </div>
      </div><!-- End Appointment Info -->

      <!-- Appointment Form -->
      <div class="col-lg-6" id="appointment-form">
        <div class="appointment-form-wrapper" data-aos="fade-up" data-aos-delay="200">
          <form action="../queries/appointment-query.php" method="post" class="appointment-form">
            <div class='error-doc text-danger mb-2'>
              <?php
              if (isset($_SESSION['appointment-error'])) {
                echo $_SESSION['appointment-error'];
                unset($_SESSION['appointment-error']);
              }
              ?>
            </div>
            <div class="row gy-3">

              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Your Full Name" required>
              </div>

              <div class="col-md-6">
                <input type="number" name="age" class="form-control" min="1" placeholder="Your Age" required>
              </div>

              <div class="col-md-6">
                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
              </div>

              <div class="col-md-6">
                <input type="text" name="phone" class="form-control" placeholder="Your Phone Number" required>
              </div>

              <div class="col-md-6">
                <select name="city" class="form-select city" required>
                  <option value="" selected hidden>Select city</option>
                  <?php
                  $city_query = "SELECT * FROM `cities`";
                  $city_result = mysqli_query($conn, $city_query);
                  while ($city = mysqli_fetch_assoc($city_result)) {
                    ?>
                    <option value="<?php echo $city['city_name']; ?>">
                      <?php echo $city['city_name']; ?>
                    </option>
                    <?php
                  }
                  ?>
                </select>
              </div>

              <div class="col-md-6">
                <select name="department" class="form-select department" required disabled>
                  <option value="" selected hidden>Select Department</option>
                  <option value="Cardiology">
                    Cardiology</option>
                  <option value="Nephrology">
                    Nephrology</option>
                  <option value="Dermatology">
                    Dermatology</option>
                  <option value="Oncology">
                    Oncology</option>
                  <option value="Radiology">
                    Radiology</option>
                  <option value="Neurology">
                    Neurology</option>
                  <option value="Pediatrics">
                    Pediatrics</option>
                  <option value="Orthopedics">
                    Orthopedics</option>
                  <option value="Gynecology">
                    Gynecology</option>
                  <option value="ENT">ENT (Ear, Nose
                    & Throat)</option>
                  <option value="Gastroenterology">Gastroenterology</option>
                  <option value="Pulmonology">
                    Pulmonology</option>
                  <option value="Ophthalmology">
                    Ophthalmology</option>
                  <option value="Urology">Urology
                  </option>
                  <option value="Psychiatry">
                    Psychiatry</option>
                  <option value="Endocrinology">
                    Endocrinology</option>
                  <option value="Rheumatology">
                    Rheumatology</option>
                  <option value="Dentistry">
                    Dentistry</option>
                  <option value="Physiotherapy">
                    Physiotherapy</option>
                </select>
              </div>

              <div class="col-md-6">
                <select name="doctor" class="form-select doctor" required disabled>
                  <option value="" selected hidden>Select Doctor</option>
                </select>
              </div>
 
              <div class="col-md-6"> 
                <input type="date" name="date" min="<?php echo date('Y-m-d'); ?>" class="form-control date" required
                  disabled> 
              </div>

              <div class="col-md-6">
                <select name="slot" class="form-select slot" required disabled>
                  <option value="" selected hidden>Select Time Slot</option>
                </select>
              </div>

              <div class="col-md-6">
                <input type="text" name="fees" class="form-control fees" readonly placeholder="Consultation charges"
                  style="cursor:default;">
              </div>

              <div class="col-md-12">
                <input type="text" name="address" class="form-control address" readonly
                  placeholder="Hospital or Clinic Address" style="cursor:default;">
              </div>

              <div class="col-12">
                <textarea class="form-control reason" name="reason" rows="5" disabled
                  placeholder="Please describe your symptoms or reason for visit (optional)"></textarea>
              </div>

              <div class="col-12">
                <!-- <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your appointment request has been sent successfully. We will contact you
                  shortly!</div> -->

                <button type="submit" class="btn btn-appointment w-100" name="appointment-btn">
                  <i class="bi bi-calendar-plus me-2"></i>Book Appointment
                </button>
              </div>

            </div>
          </form>
        </div>
      </div><!-- End Appointment Form -->

    </div>

    <!-- Process Steps -->
    <div class="process-steps mt-5" data-aos="fade-up" data-aos-delay="300">
      <div class="row text-center gy-4">
        <div class="col-lg-3 col-md-6">
          <div class="step-item">
            <div class="step-number">1</div>
            <div class="step-icon">
              <i class="bi bi-person-fill"></i>
            </div>
            <h5>Fill Details</h5>
            <p>Provide your personal information and select your preferred department</p>
          </div>
        </div><!-- End Step -->

        <div class="col-lg-3 col-md-6">
          <div class="step-item">
            <div class="step-number">2</div>
            <div class="step-icon">
              <i class="bi bi-calendar-event"></i>
            </div>
            <h5>Choose Date</h5>
            <p>Select your preferred date and time slot from available options</p>
          </div>
        </div><!-- End Step -->

        <div class="col-lg-3 col-md-6">
          <div class="step-item">
            <div class="step-number">3</div>
            <div class="step-icon">
              <i class="bi bi-check-circle"></i>
            </div>
            <h5>Confirmation</h5>
            <p>Receive instant confirmation and appointment details via email</p>
          </div>
        </div><!-- End Step -->

        <div class="col-lg-3 col-md-6">
          <div class="step-item">
            <div class="step-number">4</div>
            <div class="step-icon">
              <i class="bi bi-heart-pulse"></i>
            </div>
            <h5>Get Treatment</h5>
            <p>Visit the address at your scheduled time and receive quality healthcare</p>
          </div>
        </div><!-- End Step -->

      </div>
    </div><!-- End Process Steps -->

  </div>

</section><!-- /Appointmnet Section -->


<style>
  .form-control {
    color: gray !important;
  }

  .form-control::placeholder {
    color: gray !important;
  }
</style>

<script>
  let city = document.querySelector('.city');
  let department = document.querySelector('.department');
  let doctor = document.querySelector('.doctor');
  let date = document.querySelector('.date');
  let slot = document.querySelector('.slot');
  let reason = document.querySelector('.reason');

  function loadSlots() {
    if (doctor.value !== "" && date.value !== "") {
      fetch("../queries/appointment-query.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "getSlots=1&doctor_id=" + encodeURIComponent(doctor.value) + "&date=" + encodeURIComponent(date.value)
      })
        .then(res => res.text())
        .then(slots => {
          slot.innerHTML = slots;  
          slot.disabled = false;  
        });
    } else {
      slot.disabled = true;
    }
  }

  function loadDoctors() {
    if (department.value !== "" && city.value !== "") {
      fetch("../queries/appointment-query.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "FilterCity=" + encodeURIComponent(city.value) + "&FilterDepartment=" + encodeURIComponent(department.value)
      })
        .then(response => response.text())
        .then(data => {
          doctor.innerHTML = data;
          doctor.disabled = false;
          date.disabled = true;
          slot.disabled = true;
          reason.disabled = true;
        });
    } else {
      doctor.disabled = true;
      date.disabled = true;
      slot.disabled = true;
      reason.disabled = true;
    }
  }


  city.addEventListener("change", function () {
    if (city.value !== "") {
      department.disabled = false;
      if (department.value !== "") {
        loadDoctors();
      }
    } else {
      department.disabled = true;
      doctor.disabled = true;
      date.disabled = true;
      slot.disabled = true;
      reason.disabled = true;
    }
  });

  // date.addEventListener("change", function () {
  //   if (date.value !== "") {
  //     slot.disabled = false;
  //   } else {
  //     slot.disabled = true;
  //     reason.disabled = true;
  //   }
  // });

  slot.addEventListener("change", function () {
    if (slot.value !== "") {
      reason.disabled = false;
    } else {
      reason.disabled = true;
    }
  });

  department.addEventListener("change", loadDoctors);

  doctor.addEventListener("change", function () {
    if (doctor.value !== "") {
      fetch("../queries/appointment-query.php", {
        method: 'POST',
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "DoctorSearch=" + encodeURIComponent(doctor.value)
      })
        .then(response => response.text())
        .then(data => {
          let [hospital, fees] = data.split("||");
          document.querySelector('.address').value = hospital;
          document.querySelector('.fees').value = fees;
          date.disabled = false;
          if (date.value !== "") {
            loadSlots();
          }
        })
    } else {
      date.disabled = true;
      slot.disabled = true;
      reason.disabled = true;
    }
  });

  date.addEventListener("change", loadSlots);

</script>

<?php include 'footer.php'; ?>