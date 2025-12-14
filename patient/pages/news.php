<?php
session_start();
$title = 'Medical News & Inventions | Care';
include 'header.php';
include '../../connection/connection.php';
$query = "SELECT * FROM `medical_news`";
$result = mysqli_query($conn, $query);
?>

<!-- Page Title -->
<div class="page-title">
  <div class="breadcrumbs">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
        <li class="breadcrumb-item active current">Medical News & Inventions</li>
      </ol>
    </nav>
  </div>

  <div class="title-wrapper px-2">
    <h1>Medical News & Inventions</h1>
    <p>Stay updated with the latest breakthroughs in healthcare, innovative medical devices, and inspiring research
      shaping the future of medicine.</p>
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
              <input type="text" class="form-control" id="news-search" placeholder="Search for medical news and inventions...">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- END Search Bar -->

<!-- News & Inventions Section -->
<section id="news" class="news section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4" id="olddata">

      <!-- Card 1 -->
      <?php
      while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-lg-4 col-md-6">
          <div class="card h-100 news-card">
            <img src="../assets/img/news/<?php echo $row['image']; ?>" class="card-img-top"
              alt="<?php echo $row['title']; ?>" style="height: 100%; width: 100%; object-fit: cover;">
            <div class="card-body">
              <h5 class="card-title"><?php echo $row['title']; ?></h5>
              <p class="card-text" style="font-size:15px;"><?php echo $row['sub-title']; ?>...</p>
            </div>
            <a href="news-details.php?id=<?php echo $row['id']; ?>" class="service-link mb-2 ms-3"
              style="font-size:13px;">
              <span>Read More</span>
              <i class="fa fa-arrow-right"></i>
            </a>
            <div class="card-footer">
              <small class="text-muted"><i class="bi bi-calendar"></i>&nbsp;<?php echo $row['date']; ?></small>
            </div>
          </div>
        </div>
        <?php
      }
      ?>

    </div><!-- row -->
    <div class="row" id="searchresult" style="display: none;">

    </div>

  </div>
</section><!-- /News & Inventions Section -->

<script>

  document.getElementById("news-search").addEventListener("keyup", function () {
    let query = this.value.trim();

    if (query.length > 0) {
      fetch("../queries/search-query.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "newsData=" + encodeURIComponent(query)
      })
        .then(response => response.text())
        .then(data => {
          document.getElementById("searchresult").innerHTML = data;
          document.getElementById("searchresult").style.display = "flex";
          document.getElementById("olddata").style.display = "none";
        });
    } else {
      document.getElementById("searchresult").style.display = "none";
      document.getElementById("olddata").style.display = "flex";
    }
  });
</script>

<?php include 'footer.php'; ?>