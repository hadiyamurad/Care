<?php
session_start();
include '../../connection/connection.php';
$title = 'Common Diseases | Care';
include 'header.php'; 
$query = "SELECT * FROM `diseases`";
$result = mysqli_query($conn, $query);

?>
<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active current">Diseases</li>
      </ol>
    </nav>
  </div>

  <div class="title-wrapper px-2">
    <h1>Common Diseases</h1>
    <p>Find detailed information on common diseases, their symptoms, treatment options, and preventive measures for
      better health management.</p>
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
              <input type="text" class="form-control" id="disease-search" placeholder="Search for a disease...">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END Search Bar -->

<!-- Diseases Section -->
<section id="services" class="services section" style="padding-top: 0px;">

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="services-tabs">

      <div class="tab-content">

        <div class="tab-pane fade show active" id="services-primary" role="tabpanel">
          <div class="row g-4" id="olddata" data-aos="zoom-in" data-aos-delay="200">

            <?php

            while ($row = mysqli_fetch_assoc($result)) {
              ?>

              <div class="col-lg-6">
                <div class="service-item">
                  <div class="service-icon-wrapper">
                    <i class="bi bi-virus"></i>
                  </div>
                  <div class="service-details">
                    <h5> <?php echo $row['name']; ?> </h5> 
                    <p>
                      <?php
                      $description = $row['description'];
                      $preview_limit = 250;
                      $short_message = substr($description, 0, $preview_limit);
                      echo strlen($description) > $preview_limit ? $short_message . '...' : $short_message;
                      ?>
                    </p>
                    <a href="disease-details.php?disease-id=<?php echo $row['id']; ?>" class="service-link">
                      <span>Learn More</span>
                      <i class="fa fa-arrow-right"></i>
                    </a>
                  </div>
                </div>
              </div>

              <?php

            }

            ?>

          </div>
          <div class="row" id="searchresult" style="display: none;">

          </div>
        </div>

      </div>
    </div>

    
  </div>
  <div class="services-cta" data-aos="fade-up" data-aos-delay="400">
    <div class="row">
      <div class="col-lg-8 mx-auto text-center">
        <div class="cta-content">
          <i class="fa fa-calendar-check"></i>
          <h3>Ready to Schedule Your Appointment?</h3>
          <p>Book your consultation with our experienced doctors at a time that suits you.
            Get expert medical advice, personalized treatment plans, and timely care — all just a few clicks away.</p>
          <div class="cta-buttons">
            <a href="appointment.php" class="btn-book">Book Now</a>
            <a href="contact.php" class="btn-contact">Contact Us</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</section><!-- /Diseasee Section -->

<script>

  document.getElementById("disease-search").addEventListener("keyup", function () {
    let query = this.value.trim();

    if (query.length > 0) {
      fetch("../queries/search-query.php", { 
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "searchData=" + encodeURIComponent(query)
      })
        .then(response => response.text())
        .then(data => {
          document.getElementById("searchresult").innerHTML = data;
          document.getElementById("searchresult").style.display = "flex";
          document.getElementById("olddata").style.display = "none";
           document.querySelector('.services-cta').style.display = "none";
        });
    } else {
      document.getElementById("searchresult").style.display = "none";
      document.getElementById("olddata").style.display = "flex";
      document.querySelector('.services-cta').style.display = "flex";
    }
  });
</script>

<?php include 'footer.php'; ?>