<?php
include 'header.php';
include '../../connection/connection.php';

$email = $_SESSION['doctor-login-email'];
$query = "SELECT * FROM `doctors_info` WHERE `email` = '$email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<div class="page-title">
    <h2>My Profile</h2>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3>Personal Information</h3>
        <a href="edit-profile.php" class="btn btn-primary" style="text-decoration:none;">Edit</a>
    </div>
    <div class="card-body">
        <div style="display: flex; align-items: center; margin-bottom: 30px;">
            <img src="../../Assets/doctor-profile-pics/<?php echo $row['profile_pic']; ?>" alt="Doctor"
                style="width: 100px; height: 100px; border-radius: 50%; object-fit: cover; margin-right: 20px;">
            <div>
                <h3>Dr. <?php echo $row['First_name']; ?> <?php echo $row['last_name']; ?></h3>
                <p><?php echo $row['department']; ?></p>
                <!-- File Upload Form -->
                <form action="../queries/profile-query.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <input type="file" name="profile_pic" id="profilePicInput" style="display:none;"
                        onchange="this.form.submit()">
                    <button type="button" class="btn btn-primary" style="margin-top: 10px;"
                        onclick="document.getElementById('profilePicInput').click();">
                        Change Photo
                    </button>
                </form>
            </div>
        </div>

        <div class='error-doc text-success'>
            <?php
            if (isset($_SESSION['save-doc-success'])) {
                echo $_SESSION['save-doc-success'];
                unset($_SESSION['save-doc-success']);
            }
            ?>
        </div>
        <div class="docedit-readonly-form">
            <div class="docedit-grid">
                <div class="docedit-form-group">
                    <label>First Name</label>
                    <input type="text" value="<?php echo $row['First_name']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Last Name</label>
                    <input type="text" value="<?php echo $row['last_name']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Email Address</label>
                    <input type="email" value="<?php echo $row['email']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Phone Number</label>
                    <input type="tel" value="<?php echo $row['contact']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Department</label>
                    <input type="text" value="<?php echo $row['department']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Qualification</label>
                    <input type="text" value="<?php echo $row['qualification']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Consultation Fees</label>
                    <input type="text" value="<?php echo $row['fees']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>City</label>
                    <input type="text" value="<?php echo $row['city']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Hospital or Clinic Address</label>
                    <input type="text" value="<?php echo $row['hospital']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Age</label>
                    <input type="number" value="<?php echo $row['age']; ?>" readonly>
                </div>
                <div class="docedit-form-group">
                    <label>Years of Experience</label>
                    <input type="text" value="<?php echo $row['experience'] !== null ? $row['experience'] : ''; ?>" readonly>
                </div>
                <div class="docedit-form-group docedit-bio">
                    <label>Bio</label>
                    <textarea rows="4" readonly><?php echo $row['bio'] !== null ? $row['bio'] : ''; ?></textarea>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="card" id="change-password">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3>Change password</h3>
    </div>
    <div class="card-body">
        <div class='error-doc text-success'>
            <?php
            if (isset($_SESSION['pass-doc-success'])) {
                echo $_SESSION['pass-doc-success'];
                unset($_SESSION['pass-doc-success']);
            }
            ?>
        </div>
        <div class='error-doc text-danger'>
            <?php
            if (isset($_SESSION['pass-doc-error'])) {
                echo $_SESSION['pass-doc-error'];
                unset($_SESSION['pass-doc-error']);
            }
            ?>
        </div>
        <div class="docedit-readonly-form" style="margin-top: 0px;">
            <form action="../queries/profile-query.php" method="post">
                <div class="docedit-grid">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <div class="docedit-form-group">
                        <label>Current Password</label>
                        <input type="password" name="pass" required>
                    </div>
                    <div class="docedit-form-group">
                        <label>New Password</label>
                        <input type="password" name="n_pass" required>
                    </div>
                    <div class="docedit-form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="c_pass" required>
                    </div>
                </div>
                <button type="submit" name="change-password" class="btn btn-primary" style="margin-top:20px;">Save
                    Password</button>
            </form>
        </div>

    </div>
</div>

<?php
include 'footer.php';
?>