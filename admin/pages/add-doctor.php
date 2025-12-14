<?php
include 'header.php';
include '../../connection/connection.php';
$query = "SELECT * FROM `cities`";
$result = mysqli_query($conn, $query);
?>

<div class="container-fluid">
    <div class="card mb-5">
        <div class="card-header">
            <h2 class="m-0 font-weight-bold text-primary">Add Doctor</h2>
        </div>
        <div class="card-body">
            <div class='error-doc mb-2 text-danger'>
                <?php
                if (isset($_SESSION['doctor-error'])) {
                    echo $_SESSION['doctor-error'];
                }
                ?>
            </div>
            <!-- Doctor Form -->
            <form action="../queries/doctor-query.php" method="POST" class="mb-4" enctype="multipart/form-data">
                <div class="row mb-3">
                    <div class="col-md-2">
                        <label class="form-label">First Name</label>
                        <input type="text" name="first_name"
                            value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['doctor-first']) : ''; ?>"
                            class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">last Name</label>
                        <input type="text" name="last_name"
                            value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['doctor-last']) : ''; ?>"
                            class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Department</label>
                        <select name="department" class="form-control" required>
                            <option value="" hidden>-- Select Department --</option>
                            <?php
                            $departments = [
                                "Cardiology",
                                "Nephrology",
                                "Dermatology",
                                "Oncology",
                                "Radiology",
                                "Neurology",
                                "Pediatrics",
                                "Orthopedics",
                                "Gynecology",
                                "ENT",
                                "Gastroenterology",
                                "Pulmonology",
                                "Ophthalmology",
                                "Urology",
                                "Psychiatry",
                                "Endocrinology",
                                "Rheumatology",
                                "Dentistry",
                                "Physiotherapy"
                            ];

                            foreach ($departments as $dept) {
                                $selected = '';
                                if (isset($_SESSION['doctor-error']) && $_SESSION['doctor-department'] === $dept) {
                                    $selected = 'selected';
                                }
                                echo "<option value=\"$dept\" $selected>$dept</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Consultation Fees</label>
                        <input type="text" name="fees"
                            value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['doctor-fees']) : ''; ?>"
                            class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Contact No</label>
                        <input type="text" name="contact"
                            value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['doctor-contact']) : ''; ?>"
                            class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email"
                            value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['add-doctor-email']) : ''; ?>"
                            class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">City</label>
                        <select name="city" class="form-control" required>
                            <option value="" hidden>-- Select City --</option>
                            <?php
                            while ($row = mysqli_fetch_assoc($result)) {
                                $selected = (isset($_SESSION['doctor-error']) && $_SESSION['doctor-city'] === $row['city_name']) ? 'selected' : '';
                                ?>
                                <option value="<?php echo $row['city_name']; ?>" <?php echo $selected; ?>>
                                    <?php echo $row['city_name']; ?>
                                </option>
                                <?php
                            }
                            ?>

                        </select>
                    </div>

                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Hospital or Clinic Address</label>
                        <input type="text" name="hospital"
                            value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['doctor-hospital']) : ''; ?>"
                            class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Age</label>
                        <input type="number" name="age"
                            value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['doctor-age']) : ''; ?>"
                            class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Experience In Years (Optional)</label>
                        <input type="number" name="years" min="1"
                            value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['doctor-year']) : ''; ?>"
                            class="form-control">
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Qualification</label>
                        <input type="text" name="qual" value="<?php echo isset($_SESSION['doctor-error']) ? htmlspecialchars($_SESSION['doctor-qual']) : ''; ?>" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Login Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="c_password" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Profile Pic</label>
                        <input type="file" name="profile" class="form-control" required>
                    </div>
                </div>

                <button type="submit" name="add_doctor" class="btn btn-primary doctor-add-btn">Add Doctor</button>
            </form>
        </div>
    </div>
</div>

<?php

include 'footer.php';

unset(
    $_SESSION['doctor-first'],
    $_SESSION['doctor-last'],
    $_SESSION['doctor-department'],
    $_SESSION['doctor-contact'],
    $_SESSION['doctor-email'],
    $_SESSION['doctor-fees'],
    $_SESSION['doctor-city'],
    $_SESSION['doctor-hospital'],
    $_SESSION['doctor-age'],
    $_SESSION['doctor-year'],
    $_SESSION['doctor-error']
)

    ?>