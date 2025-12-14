<?php
include './partialsheader.php';
include '../../connection/connection.php';
?>

<div class="container-fluid">
<div class="card mb-5">
    <div class="card-header">
        <h2 class="m-0 font-weight-bold text-primary">Add Diseases</h2>
    </div>
    <div class="card-body">
        <form action="../queries/disease-query.php" method="POST" class="mb-4">
            <div class='error-doc text-danger mb-2'>
                <?php
                if (isset($_SESSION['disease-error'])) {
                    echo $_SESSION['disease-error'];
                    unset($_SESSION['disease-error']);
                }
                ?>
            </div>
            <div class="row mb-3">
                <div class="col-md-12 mb-3">
                    <label class="form-label">Disease Name</label>
                    <input type="text" name="name" class="form-control" required />
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Symptoms</label>
                    <textarea name="symptoms" class="form-control" rows="4" required></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Preventions</label>
                    <textarea name="preventions" class="form-control" rows="4" required></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Cure</label>
                    <textarea name="cure" class="form-control" rows="4" required></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Causes & Risk Factors</label>
                    <textarea name="cause" class="form-control" rows="4" required></textarea>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">When to see a doctor?</label>
                    <textarea name="doctor" class="form-control" rows="4" required></textarea>
                </div>
            </div>

            <button type="submit" name="add-disease" class="btn btn-primary doctor-add-btn">Add Disease</button>

        </form>
    </div>
</div>
</div>

<?php

include 'footer.php';

?>