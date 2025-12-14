<?php
session_start();
if (!(isset($_SESSION['user-email']))) {
    header('location: ../../login/pages/login.php');
    exit();
}
;
$title = "My Profile | Care";
include 'header.php';
include '../../connection/connection.php';
$email = $_SESSION['user-email'];
$query = "SELECT * FROM `patients_info` WHERE `email` = '$email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$user_id = $row['id'];

?>

<!-- Page Title -->
<div class="page-title">
    <div class="breadcrumbs">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php"><i class="bi bi-house"></i> Home</a></li>
                <li class="breadcrumb-item active current">My Profile</li>
            </ol>
        </nav>
    </div>

    <div class="title-wrapper px-2">
        <h1>My Profile</h1>
        <p>Here you can view and manage your account details.</p>
    </div>
</div><!-- End Page Title -->

<!-- Profile Section -->
<section id="profile" class="profile section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 align-items-start mb-5" id="change-pass">
            <!-- Profile Info -->
            <div class="col-lg-8">
                <div class="content">
                    <h2 style="color: var(--heading-color);">Welcome, <?php echo $row['first_name']; ?>!</h2>
                    <p class="text-muted">Your personal details are shown below:</p>

                    <div class='error-doc text-success'>
                        <?php
                        if (isset($_SESSION['pat-success'])) {
                            echo $_SESSION['pat-success'];
                            unset($_SESSION['pat-success']);
                        }
                        ?>
                    </div>

                    <div class='error-doc text-danger'>
                        <?php
                        if (isset($_SESSION['pic-pat-error'])) {
                            echo $_SESSION['pic-pat-error'];
                            unset($_SESSION['pic-pat-error']);
                        }
                        ?>
                    </div>

                    <div class="profile-details mt-4 row g-3">
                        <div class="col-md-6">
                            <div class="info-card shadow-sm p-3 rounded">
                                <i class="bi bi-person text-accent"></i>
                                <span><strong>Full
                                        Name:</strong><br><?php echo $row['first_name'] . " " . $row['last_name']; ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card shadow-sm p-3 rounded">
                                <i class="bi bi-calendar text-accent"></i>
                                <span><strong>Age:</strong><br><?php echo $row['age']; ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card shadow-sm p-3 rounded">
                                <i class="bi bi-envelope text-accent"></i>
                                <span><strong>Email:</strong><br><?php echo $row['email']; ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card shadow-sm p-3 rounded">
                                <i class="bi bi-telephone text-accent"></i>
                                <span><strong>Contact:</strong><br><?php echo $row['contact']; ?></span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card shadow-sm p-3 rounded">
                                <i class="bi bi-geo-alt text-accent"></i>
                                <span><strong>City:</strong><br><?php echo $row['city']; ?></span>
                            </div>
                        </div>
                    </div>

                    <div class="cta-buttons mt-4 d-flex gap-2">
                        <a href="edit-profile.php" class="btn btn-accent btn-sm px-3">Edit Profile</a>
                        <form action="../queries/profile-query.php" method="post">
                            <button type="submit" name="logout-patient"
                                class="btn btn-outline-accent btn-sm px-3">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Column: Profile Picture + Change Password -->
            <div class="col-lg-4">
                <!-- Profile Picture -->
                <div class="image-section text-center mb-4" data-aos="fade-left" data-aos-delay="200">
                    <div class="main-image mb-3">
                        <img src="../../Assets/patient-profile-pics/<?php echo $row['profile_pic']; ?>"
                            alt="User Profile" class="img-fluid rounded-circle shadow" style="max-width: 160px;">
                    </div>
                    <form action="../queries/profile-query.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <input type="file" name="profile_pic" id="profilePicInput" style="display:none;"
                            onchange="this.form.submit()">
                        <button type="button" class="btn btn-sm btn-outline-accent shadow-sm" style="margin-top: 10px;"
                            onclick="document.getElementById('profilePicInput').click();">
                            Change Photo
                        </button>
                    </form>
                </div>

                <!-- Change Password Card -->
                <div class="card shadow-sm border-0">
                    <div class="card-header"
                        style="background-color: var(--accent-color); color: var(--contrast-color);">
                        <h5 class="m-0" style="color: var(--contrast-color);">Change Password</h5>
                    </div>
                    <div class="card-body">
                        <form action="../queries/profile-query.php" method="post">
                            <div class='error-doc text-danger mb-3'>
                                <?php
                                if (isset($_SESSION['pass-pat-error'])) {
                                    echo $_SESSION['pass-pat-error'];
                                    unset($_SESSION['pass-pat-error']);
                                }
                                ?>
                            </div>
                            <div class="mb-3">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <input type="password" name="pass" class="form-control input"
                                    placeholder="Enter current password" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" name="n_pass" class="form-control input"
                                    placeholder="Enter new password" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" name="c_pass" class="form-control input"
                                    placeholder="Confirm new password" required>
                            </div>
                            <button type="submit" name="change-password" class="btn btn-accent btn-sm w-100">Change
                                Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Appointments Section -->
        <div class="appointments-section mt-5" id="history">
            <div class="card shadow border-0">
                <div class="card-header d-flex justify-content-between align-items-center"
                    style="background-color: var(--accent-color);">
                    <h4 class="m-0" style="color: var(--contrast-color);">My Appointment History</h4>

                    <!-- Search bar -->
                    <form class="d-flex" role="search" style="max-width: 250px;">
                        <input class="form-control form-control-sm" type="text" placeholder="Search..."
                            aria-label="Search" id="history-search">
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="color: var(--heading-color);">
                                <tr>
                                    <th>Patient</th>
                                    <th>Doctor</th>
                                    <th>Department</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $user_query = "SELECT * FROM `appointments` WHERE `user_id` = '$user_id' ORDER BY `appointment_date` ASC, `appointment_time` ASC";
                                $user_result = mysqli_query($conn, $user_query);

                                if (mysqli_num_rows($user_result) > 0) {
                                    while ($row = mysqli_fetch_assoc($user_result)) {
                                        $doc_query = "SELECT * FROM `doctors_info` WHERE `id` = '" . $row['doctor_id'] . "'";
                                        $doc_result = mysqli_query($conn, $doc_query);
                                        $doc_row = mysqli_fetch_assoc($doc_result);
                                        $row['doctor_name'] = $doc_row['First_name'] . " " . $doc_row['last_name'];
                                        ?>
                                        <tr class="hist-row">
                                            <td class="searchData"><?php echo $row['patient_name']; ?></td>
                                            <td class="searchData"><?php echo $row['doctor_name']; ?></td>
                                            <td class="searchData"><?php echo $row['department']; ?></td>
                                            <td class="searchData"><?php echo $row['appointment_date']; ?></td>
                                            <td class="searchData"><?php echo $row['appointment_time']; ?></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="5">No appointment history!</td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section><!-- /Profile Section -->

<!-- Custom CSS -->
<style>
    .input:focus {
        box-shadow: none;
        border: 1px solid #037a90;
    }

    .image-section img {
        height: 100px;
        width: 100px;
    }

    .text-accent {
        color: var(--accent-color);
    }

    .info-card {
        background: var(--surface-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .info-card i {
        font-size: 1.4rem;
    }

    .btn-accent {
        background-color: var(--accent-color);
        color: var(--contrast-color);
        border: none;
        transition: 0.2s;
    }

    .btn-accent:hover {
        background-color: #037a90;
        transform: translateY(-2px);
        color: var(--contrast-color);
    }

    .btn-outline-accent {
        border: 1px solid var(--accent-color);
        color: var(--accent-color);
        transition: 0.2s;
    }

    .btn-outline-accent:hover {
        background-color: var(--accent-color);
        color: var(--contrast-color);
        transform: translateY(-2px);
    }

    #search-app {
        border: none;
    }

    #search-app:focus {
        outline: none;
        box-shadow: none;
        border: none;
    }
</style>

<script>
    document.getElementById("history-search").addEventListener("keyup", function () {
        let query = this.value.trim().toLowerCase();
        let rows = document.querySelectorAll(".hist-row"); // all rows
        let found = false;

        rows.forEach(row => {
            let cells = row.querySelectorAll(".searchData");
            let rowText = "";

            cells.forEach(cell => {
                rowText += cell.textContent.toLowerCase() + " ";
            });

            if (rowText.includes(query) || query === "") {
                row.style.display = "";
                found = true;
            } else {
                row.style.display = "none";
            }
        });

        let tbody = document.querySelector("#history tbody");
        let noDataRow = document.querySelector("#no-availability-row");

        if (!found) {
            if (!noDataRow) {
                let tr = document.createElement("tr");
                tr.id = "no-availability-row";
                tr.innerHTML = "<td colspan='5' class='text-center text-danger'>No appointment history found!</td>";
                tbody.appendChild(tr);
            }
        } else {
            if (noDataRow) noDataRow.remove();
        }
    });

</script>

<?php include 'footer.php'; ?>