<?php
include 'header.php';
include '../../connection/connection.php';

$email = $_SESSION['doctor-login-email'];
$query = "SELECT * FROM `doctors_info` WHERE `email` = '$email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<!-- Profile Page -->
<div class="page-title">
    <h2>Edit Profile</h2>
</div>

<div class="card">
    <div class="card-header">
        <h3>Personal Information</h3>
    </div>
    <div class="card-body">

        <form action="../queries/profile-query.php" method="post">
            <div class='error-doc text-danger' style="margin-bottom:10px;">
                <?php
                if (isset($_SESSION['save-doc-error'])) {
                    echo $_SESSION['save-doc-error'];
                    unset($_SESSION['save-doc-error']);
                }
                ?>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                    <label>First Name</label>
                    <input type="text" class="form-control" name="first" value="<?php echo $row['First_name']; ?>"
                        required>
                </div>
                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" class="form-control" name="last" value="<?php echo $row['last_name']; ?>"
                        required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" class="form-control" name="contact" value="<?php echo $row['contact']; ?>"
                        required>
                </div>
                <div class="form-group">
                    <label class="form-label">Department</label>
                    <select name="department" class="form-control" required>
                        <option value="Cardiology" <?php echo ($row['department'] == 'Cardiology') ? 'selected' : ''; ?>>
                            Cardiology</option>
                        <option value="Nephrology" <?php echo ($row['department'] == 'Nephrology') ? 'selected' : ''; ?>>
                            Nephrology</option>
                        <option value="Dermatology" <?php echo ($row['department'] == 'Dermatology') ? 'selected' : ''; ?>>Dermatology</option>
                        <option value="Oncology" <?php echo ($row['department'] == 'Oncology') ? 'selected' : ''; ?>>
                            Oncology</option>
                        <option value="Radiology" <?php echo ($row['department'] == 'Radiology') ? 'selected' : ''; ?>>
                            Radiology</option>
                        <option value="Neurology" <?php echo ($row['department'] == 'Neurology') ? 'selected' : ''; ?>>
                            Neurology</option>
                        <option value="Pediatrics" <?php echo ($row['department'] == 'Pediatrics') ? 'selected' : ''; ?>>
                            Pediatrics</option>
                        <option value="Orthopedics" <?php echo ($row['department'] == 'Orthopedics') ? 'selected' : ''; ?>>Orthopedics</option>
                        <option value="Gynecology" <?php echo ($row['department'] == 'Gynecology') ? 'selected' : ''; ?>>
                            Gynecology</option>
                        <option value="ENT" <?php echo ($row['department'] == 'ENT') ? 'selected' : ''; ?>>ENT (Ear, Nose
                            & Throat)</option>
                        <option value="Gastroenterology" <?php echo ($row['department'] == 'Gastroenterology') ? 'selected' : ''; ?>>Gastroenterology</option>
                        <option value="Pulmonology" <?php echo ($row['department'] == 'Pulmonology') ? 'selected' : ''; ?>>Pulmonology</option>
                        <option value="Ophthalmology" <?php echo ($row['department'] == 'Ophthalmology') ? 'selected' : ''; ?>>Ophthalmology</option>
                        <option value="Urology" <?php echo ($row['department'] == 'Urology') ? 'selected' : ''; ?>>Urology
                        </option>
                        <option value="Psychiatry" <?php echo ($row['department'] == 'Psychiatry') ? 'selected' : ''; ?>>
                            Psychiatry</option>
                        <option value="Endocrinology" <?php echo ($row['department'] == 'Endocrinology') ? 'selected' : ''; ?>>Endocrinology</option>
                        <option value="Rheumatology" <?php echo ($row['department'] == 'Rheumatology') ? 'selected' : ''; ?>>Rheumatology</option>
                        <option value="Dentistry" <?php echo ($row['department'] == 'Dentistry') ? 'selected' : ''; ?>>
                            Dentistry</option>
                        <option value="Physiotherapy" <?php echo ($row['department'] == 'Physiotherapy') ? 'selected' : ''; ?>>Physiotherapy</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Qualification</label>
                    <input type="text" class="form-control" name="qual" value="<?php echo $row['qualification']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Consultation Fees</label>
                    <input type="text" class="form-control" name="fees" value="<?php echo $row['fees']; ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">City</label>
                    <select name="city" class="form-control" required>
                        <?php
                        $city_query = "SELECT * FROM `cities`";
                        $city_result = mysqli_query($conn, $city_query);
                        while ($city = mysqli_fetch_assoc($city_result)) {
                            $selected = ($city['city_name'] == $row['city']) ? "selected" : "";
                            ?>
                            <option value="<?php echo $city['city_name']; ?>" <?php echo $selected; ?>>
                                <?php echo $city['city_name']; ?>
                            </option>
                            <?php
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Hospital or Clinic Address</label>
                    <input type="text" class="form-control" name="hospital" value="<?php echo $row['hospital']; ?>"
                        required>
                </div>
                <div class="form-group">
                    <label>Age</label>
                    <input type="number" class="form-control" name="age" value="<?php echo $row['age']; ?>" required>
                </div>
                <div class="form-group">
                    <label>Years of Experience</label>
                    <input type="number" min="1" class="form-control" name="years" value="<?php echo $row['experience']; ?>">
                </div>
            </div>

            <div class="form-group">
                <label>Bio</label>
                <textarea class="form-control" name="bio" rows="4"><?php echo $row['bio']; ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary" name="save-doctor">Save Changes</button>
            <a href="profile.php" class="btn btn-cancel">Cancel</a>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>