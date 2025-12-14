<?php
include './partialsheader.php';
include '../../connection/connection.php';
?>

<div class="container-fluid">

    <div class="card mb-5">
        <div class="card-header">
            <h2 class="m-0 font-weight-bold text-primary">Add City</h2>
        </div>
        <div class="card-body">
            <form action="../queries/city-query.php" method="POST" class="mb-4">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">City Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                </div>

                <button type="submit" name="add-city" class="btn btn-primary city-add-btn">Add City</button>

                <div class='error-doc mt-4 text-danger'>
                    <?php
                    if (isset($_SESSION['city-error'])) {
                        echo $_SESSION['city-error'];
                        unset($_SESSION['city-error']);
                    }
                    ?>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>