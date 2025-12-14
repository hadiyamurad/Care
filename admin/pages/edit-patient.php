<?php
include './partials/.php';
include '../../connection/connection.php';
$id = $_GET['id'];

if (isset($_GET['id'])) {
    $query = "SELECT * FROM `patients_info` WHERE id = '$id'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
}

?>

<div class="container-fluid">

    <!-- Edit Patient Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h2 class="m-0 font-weight-bold text-primary">Edit Patient</h2>
        </div>
        <div class="card-body">
            <div class='error-doc text-danger mb-2 mt-1'>
                <?php
                if (isset($_SESSION['patient-error'])) {
                    echo $_SESSION['patient-error'];
                    unset($_SESSION['patient-error']);
                }
                ?> 
            </div>
            <form action="../queries/patient-query.php" method="POST" enctype="multipart/form-data" class="row g-3">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

                <div class="col-md-6 mb-3">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" value="<?php echo $row['first_name']; ?>" class="form-control"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" value="<?php echo $row['last_name']; ?>" class="form-control"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contact</label>
                    <input type="text" name="contact" value="<?php echo $row['contact']; ?>" class="form-control"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="<?php echo $row['email']; ?>" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">City</label>
                    <select name="city" class="form-control" required>
                        <?php
                        $query = "SELECT * FROM `cities`";
                        $result = mysqli_query($conn, $query);
                        while ($city = mysqli_fetch_assoc($result)) {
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

                <div class="col-md-6 mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" value="<?php echo $row['age']; ?>" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">New Profile Picture(Optional)</label>
                    <input type="file" name="pic" class="form-control">
                </div>

                
                <div class="col-12 text-end mt-2">
                    <button type="submit" name="update_patient" class="btn btn-primary" style="margin-right: 5px;">Update</button>
                    <a href="patients.php" class="btn btn-secondary ms-2">Cancel</a>
                </div>

            </form>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>