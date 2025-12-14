<?php
include 'header.php';
include '../../connection/connection.php';
$id = $_GET['id'];

if (isset($_GET['id'])) {
    $query = "SELECT * FROM `doctors_info` WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
}
?>

<div class="container-fluid">

    <!-- Edit Doctor Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h2 class="m-0 font-weight-bold text-primary">Edit Doctor</h2>
        </div>
        <div class="card-body">
            <div class='error-doc text-danger mb-2 mt-1'>
                <?php
                if (isset($_SESSION['doctor-p-error'])) {
                    echo $_SESSION['doctor-p-error'];
                    unset($_SESSION['doctor-p-error']);
                }
                ?>
            </div>

            <form action="../queries/doctor-query.php" method="POST" enctype="multipart/form-data" class="row g-3">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <!-- First Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" value="<?php echo $row['First_name']; ?>" class="form-control"
                        required>
                </div>

                <!-- Last Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" value="<?php echo $row['last_name']; ?>" class="form-control"
                        required>
                </div>

                <!-- Department -->
                <div class="col-md-6 mb-3">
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

                <!-- Qualification -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Qualification</label>
                    <input type="text" name="qual" value="<?php echo $row['qualification']; ?>" class="form-control" required>
                </div>

                <!-- Fees -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fees</label>
                    <input type="number" name="fees" value="<?php echo $row['fees']; ?>" class="form-control" required>
                </div>

                <!-- Contact -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact</label>
                    <input type="text" name="contact" value="<?php echo $row['contact']; ?>" class="form-control"
                        required>
                </div>

                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control" required>
                </div>

                <!-- City -->
                <div class="col-md-6 mb-3">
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

                <!-- Hospital -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Hospital or Clinic Address</label>
                    <input type="text" name="hospital" value="<?php echo $row['hospital']; ?>" class="form-control"
                        required>
                </div>

                <!-- Age -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" value="<?php echo $row['age']; ?>" class="form-control" required>
                </div>

                <!-- Experience -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Experience in Years(Optional)</label>
                    <input type="number" min="1" name="years" value="<?php echo $row['experience']; ?>"
                        class="form-control">
                </div>

                <!-- Password -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="cur_password" value="" class="form-control">
                </div>

                <!-- Password -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" value="" class="form-control">
                </div>

                <!-- Confirm Password -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="c_password" value="" class="form-control">
                </div>

                <!-- Picture -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">New Profile Picture (Optional)</label>
                    <input type="file" name="pic" class="form-control">
                </div>

                <!-- Buttons -->
                <div class="col-12 text-end mt-2">
                    <button type="submit" name="update_doctor" class="btn btn-primary"
                        style="margin-right: 5px;">Update</button>
                    <a href="doctors.php" class="btn btn-secondary ms-2">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>

<?php
include 'footer.php';
?>