<?php
include 'header.php';
include '../../connection/connection.php';
$id = $_GET['id'];
$query = "SELECT * FROM `diseases` where `id` = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<div class="container-fluid">
<div class="card mb-5">
    <div class="card-header">
        <h2 class="m-0 font-weight-bold text-primary">Edit Diseases</h2>
    </div>
    <div class="card-body">
        <form action="../queries/disease-query.php" method="POST" class="mb-4">
            <div class='error-doc text-danger mb-2'>
                <?php
                if (isset($_SESSION['disease-edit-error'])) {
                    echo $_SESSION['disease-edit-error'];
                    unset($_SESSION['disease-edit-error']);
                }
                ?>
            </div>
            <div class="row mb-3">
                <div class="col-md-12 mb-3">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <label class="form-label">Disease Name</label>
                    <input type="text" name="name" value="<?php echo $row['name']; ?>" class="form-control" required />
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required><?php echo $row['description']; ?></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Symptoms</label>
                    <textarea name="symptoms" class="form-control" rows="4" required><?php echo $row['symptoms']; ?></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Preventions</label>
                    <textarea name="preventions" class="form-control" rows="4" required><?php echo $row['prevention']; ?></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Cure</label>
                    <textarea name="cure" class="form-control" rows="4" required><?php echo $row['cure']; ?></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Causes & Risk Factors</label>
                    <textarea name="cause" class="form-control" rows="4" required><?php echo $row['causes']; ?></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">When to see a doctor?</label>
                    <textarea name="doctor" class="form-control" rows="4" required><?php echo $row['see_doctor']; ?></textarea>
                </div>
            </div>

            <button type="submit" name="edit-disease" class="btn btn-primary doctor-add-btn">Save Changes</button>

            <a href="diseases.php" class="btn btn-secondary doctor-add-btn" style="margin-left:5px;">Cancel</a>

        </form>
    </div>
</div>
</div>

<?php

include 'footer.php';

?>