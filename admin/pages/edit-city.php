<?php
include 'header.php';
include '../../connection/connection.php';
$id = $_GET['id'];
$query = "SELECT * FROM `cities` where `id` = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<div class="container-fluid">

    <div class="card mb-5">
        <div class="card-header">
            <h2 class="m-0 font-weight-bold text-primary">Edit City</h2>
        </div>
        <div class="card-body">
            <form action="../queries/city-query.php" method="POST" class="mb-4">
                <div class='error-doc text-danger mb-2'>
                    <?php
                    if (isset($_SESSION['city-edit-error'])) {
                        echo $_SESSION['city-edit-error'];
                        unset($_SESSION['city-edit-error']);
                    }
                    ?>
                </div> 
                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="hidden" value="<?php echo $row['id']; ?>" name="id">
                        <label class="form-label">City Name</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $row['city_name']; ?>"
                            required>
                    </div>
                </div>

                <button type="submit" name="edit-city" class="btn btn-primary doctor-add-btn">Save Changes</button>

                <a href="cities.php" class="btn btn-secondary doctor-add-btn" style="margin-left:5px;">Cancel</a>

            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>