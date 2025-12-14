<?php
include '../../connection/connection.php';

if (isset($_POST['searchData'])) {
    $s = $_POST['searchData'];
    $query = "SELECT * FROM `diseases` WHERE `name` like '%$s%'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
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
    } else {
        echo "<div class=\"search-message text-center\">
                        Disease not found!
                    </div>";
    }
}
;

if (isset($_POST['newsData'])) {
    $s = $_POST['newsData'];
    $query = "SELECT * FROM `medical_news` WHERE `title` like '%$s%' OR `sub-title` like '%$s%'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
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
                    <a href="news-details.php?id=<?php echo $row['id']; ?>" class="service-link mb-2 ms-3" style="font-size:13px;">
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
    } else {
        echo "<div class=\"search-message text-center\">
                        News not found!
                    </div>";
    }
}
;

if (isset($_POST['doctorsData'])) {
    $search = isset($_POST['doctorsData']) ? trim($_POST['doctorsData']) : '';
    $department = isset($_POST['department']) ? trim($_POST['department']) : '';
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';

    $query = "SELECT * FROM doctors_info WHERE 1=1";

    if ($search !== '') {
        $s = mysqli_real_escape_string($conn, $search);
        $query .= " AND (
        First_name   LIKE '%$s%' OR
        last_name    LIKE '%$s%' OR
        qualification LIKE '%$s%' OR
        department   LIKE '%$s%' OR
        city         LIKE '%$s%' OR
        hospital     LIKE '%$s%'
    )";
    }

    if ($department !== '') {
        $d = mysqli_real_escape_string($conn, $department);
        $query .= " AND department = '$d'";
    }

    if ($city !== '') {
        $c = mysqli_real_escape_string($conn, $city);
        $query .= " AND city = '$c'";
    }

    $query .= " ORDER BY First_name, last_name";

    $result = mysqli_query($conn, $query);

    if (!$result) {
        http_response_code(500);
        echo "<p class='text-center text-danger'>Something went wrong while searching.</p>";
        exit;
    }

    if (mysqli_num_rows($result) === 0) {
        echo "<p class='text-center'>No doctors found matching your search.</p>";
        exit;
    }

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
}
;

if (isset($_POST['reset'])) {
    $query = "SELECT * FROM doctors_info ORDER BY First_name, last_name";
    $result = mysqli_query($conn, $query);

    if (!$result || mysqli_num_rows($result) === 0) {
        echo "<p class='text-center'>No doctors available.</p>";
        exit;
    }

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
    exit;
};

?>