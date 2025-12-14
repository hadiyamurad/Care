<?php
session_start();
include '../../connection/connection.php';
$title = 'Doctors | Care';
include 'header.php';


if (!(isset($_SESSION['user-email']))) {
  $query = "SELECT * FROM `doctors_info` ORDER BY First_name, last_name";

} else {
  
  $user_email = $_SESSION['user-email'];
  
  $user_query = "SELECT * FROM `patients_info` WHERE email = '$user_email'";
  $user_result = mysqli_query($conn, $user_query);
  $user_row = mysqli_fetch_assoc($user_result);
  $user_city = $user_row['city'];
  
  $query = "SELECT * FROM `doctors_info` WHERE city = '$user_city' ORDER BY First_name, last_name";
}

$result = mysqli_query($conn, $query);
?>
<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active current">Doctors</li>
      </ol>
    </nav>
  </div>

  <div class="title-wrapper px-2">
    <h1>Doctors</h1>
    <p>Our team of highly qualified doctors is dedicated to delivering trusted medical care, combining expertise with
      compassion to ensure the best outcomes for every patient.</p>
  </div>
</div><!-- End Page Title -->

<!-- Search Bar -->
<section class="search-for section mb-4" style="padding: 0px;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12">
        <div class="search-container text-center">
          <div class="row g-3">
            <div class="col-md-6 mx-auto">
              <input type="text" class="form-control" id="doctor-search" placeholder="Search for a doctor...">
            </div>
            <div class="col-md-3 mx-auto">
              <select name="department" class="form-select department" required>
                <option value="" selected hidden>-- Search by department --</option>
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
            <div class="col-md-3 mx-auto">
              <select name="city" class="form-select city" required>
                <option value="" selected hidden>-- Search by city --</option>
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
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END Search Bar -->

<!-- Doctors Section -->
<section id="doctors" class="doctors section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4" data-aos="fade-up" data-aos-delay="100">
      <?php
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          ?>

          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="doctor-card">
              <div class="doctor-image">
                <img src="../../Assets/doctor-profile-pics/<?php echo $row['profile_pic']; ?>"
                  alt="Dr. <?php echo $row['First_name'] . ' ' . $row['last_name']; ?>" class="img-fluid"
                  style="max-height: 200px; object-fit: cover;">
              </div>
              <div class="doctor-content">
                <h4 class="doctor-name">Dr. <?php echo $row['First_name'] . ' ' . $row['last_name']; ?></h4>

                <span class="doctor-specialty"><?php echo $row['department']; ?> <span class="doctor-qualification">
                    - <?php echo !empty($row['qualification']) ? $row['qualification'] : 'Qualification not specified'; ?>
                  </span></span>

                <p class="doctor-bio">
                  <?php
                  if (!empty($row['bio'])) {
                    echo strlen($row['bio']) > 100
                      ? substr($row['bio'], 0, 100) . '...'
                      : $row['bio'];
                  } else {
                    echo 'Bio not provided.';
                  }
                  ?>
                </p>

                <div class="doctor-experience">
                  <span class="experience-badge">
                    <?php
                    echo !empty($row['experience'])
                      ? 'Experience in Years: ' . $row['experience']
                      : 'Experience not specified';
                    ?>
                  </span>
                  <span class="fees-badge" style="color:gray;font-size:12px;">
                    <?php
                    echo !empty($row['fees'])
                      ? 'Consultation Charges: Rs. ' . $row['fees']
                      : 'Charges not specified';
                    ?>
                  </span>

                </div>

                <a href="appointment.php?doctor-id=<?php echo $row['id']; ?>" class="btn-appointment">Book Appointment</a>
              </div>
            </div>
          </div>



          <?php
        }
      } else {
        echo "<p class='text-center'>No doctors found in your city.</p>";
      }

      ?>

    </div>

  </div>

</section>
<script>
  function fetchDoctors() {
    let query = document.getElementById("doctor-search").value.trim();
    let department = document.querySelector(".department").value;
    let city = document.querySelector(".city").value;

    if (query === "" && department === "" && city === "") {
      fetch("../queries/search-query.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "reset=1"
      })
        .then(response => response.text())
        .then(data => {
          document.querySelector("#doctors .row.gy-4").innerHTML = data;
        });
      return;
    }

    fetch("../queries/search-query.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: "doctorsData=" + encodeURIComponent(query) +
        "&department=" + encodeURIComponent(department) +
        "&city=" + encodeURIComponent(city)
    })
      .then(response => response.text())
      .then(data => {
        document.querySelector("#doctors .row.gy-4").innerHTML = data;
      });
  }

  // Keyup search
  document.getElementById("doctor-search").addEventListener("keyup", fetchDoctors);

  // Department filter
  document.querySelector(".department").addEventListener("change", fetchDoctors);

  // City filter
  document.querySelector(".city").addEventListener("change", fetchDoctors);
</script>

<?php include 'footer.php'; ?>