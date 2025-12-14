<?php
include 'header.php';
include '../../connection/connection.php';
$query = "SELECT * FROM `cities`";
$result = mysqli_query($conn, $query);
?>

<div class="container-fluid">
    <a href="add-doctor.php" class="btn btn-primary mb-2"><i class="fa-solid fa-plus"></i> Add new doctor</a>
    <div class='success my-4 text-success'>
        <?php
        if (isset($_SESSION['doctor-success'])) {
            echo $_SESSION['doctor-success'];
            unset($_SESSION['doctor-success']);
        }
        ?>
    </div>
    <div class='error-doc text-danger mb-2'>
        <?php
        if (isset($_SESSION['doctor-error'])) {
            echo $_SESSION['doctor-error'];
            unset($_SESSION['doctor-error']);
        }
        ?>
    </div>
    <?php
    $query = "SELECT * FROM `doctors_info`";
    $result = mysqli_query($conn, $query);
    ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h2 class="m-0 font-weight-bold text-primary">Doctors Info</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Department</th>
                            <th>Qualification</th>
                            <th>Fees</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>City</th>
                            <th>Address</th>
                            <th>Age</th>
                            <th>Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['First_name']; ?></td>
                                <td><?php echo $row['last_name']; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <td><?php echo $row['qualification']; ?></td>
                                <td><?php echo $row['fees']; ?></td>
                                <td><?php echo $row['contact']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['city']; ?></td>
                                <td><?php echo $row['hospital']; ?></td>
                                <td><?php echo $row['age']; ?></td>
                                <td>
                                    <a href="edit-doctor.php?id=<?php echo $row['id']; ?>" class="pen-doctor"><i
                                            class="fa-solid fa-pen me-2"></i></a>
                                    <a href="../queries/doctor-query.php?delete_id=<?php echo $row['id']; ?>" class="delete-doctor"
                                        onclick="return confirm('Are you sure you want to delete this doctor?');">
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

<?php

include 'footer.php';

?>