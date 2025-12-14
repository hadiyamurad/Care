<?php
include 'header.php';
include '../../connection/connection.php';
?>

<div class="container-fluid">
    <a href="add-city.php" class="btn btn-primary mb-2"><i class="fa-solid fa-plus"></i> Add new city</a>
    <div class='success mb-2 text-success'>
        <?php
        if (isset($_SESSION['city-success'])) {
            echo $_SESSION['city-success'];
            unset($_SESSION['city-success']);
        }
        ?>
    </div>
    <div class='error-doc text-danger mb-2'>
        <?php
        if (isset($_SESSION['city-error'])) {
            echo $_SESSION['city-error'];
            unset($_SESSION['city-error']);
        }
        ?>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h2 class="m-0 font-weight-bold text-primary">Cities</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>City Name</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php

                        $query2 = "SELECT * FROM `cities`";
                        $result2 = mysqli_query($conn, $query2);
                        while ($row = mysqli_fetch_assoc($result2)) {
                            ?>

                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['city_name']; ?></td>
                                <td>
                                    <a href="edit-city.php?id=<?php echo $row['id']; ?>" class="pen-doctor"><i
                                            class="fa-solid fa-pen me-2"></i></a>
                                    <a href="../queries/city-query.php?delete_id=<?php echo $row['id']; ?>"
                                        class="delete-doctor"
                                        onclick="return confirm('Are you sure you want to delete this city?');">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>

                            <?php
                        }
                        ?>
                </table>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>