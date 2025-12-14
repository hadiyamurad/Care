<?php
include 'header.php';
include '../../connection/connection.php';
$query = "SELECT * FROM `diseases`";
$result = mysqli_query($conn, $query);
?>

<div class="container-fluid">
    <a href="add-disease.php" class="btn btn-primary mb-3"><i class="fa-solid fa-plus"></i> Add new disease</a>

    <div class='success text-success mb-3'>
        <?php
        if (isset($_SESSION['disease-success'])) {
            echo $_SESSION['disease-success'];
            unset($_SESSION['disease-success']);
        }
        ?>
    </div>
    <div class='success text-danger mb-3'>
        <?php
        if (isset($_SESSION['disease-d-error'])) {
            echo $_SESSION['disease-d-error'];
            unset($_SESSION['disease-d-error']);
        }
        ?>
    </div>

    <div class="row">
        <!-- Card 1 -->
        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card shadow-lg border-0 rounded-3 h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold text-primary"><?php echo $row['name']; ?></h5>
                        <div class="mt-3">
                            <a href="edit-disease.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning"
                                style="margin-right:5px;">
                                <i class="fa-solid fa-pen"></i> Edit
                            </a>
                            <a href="../queries/disease-query.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Are you sure you want to delete \'<?php echo $row['name']; ?>\' disease?');">
                                <i class="fa-solid fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>

    </div>

    <?php

    include 'footer.php';

    ?>