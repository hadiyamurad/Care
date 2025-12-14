<?php 
include 'header.php';
include '../../connection/connection.php';
$query = "SELECT * FROM `patients_info`";
$result = mysqli_query($conn, $query);
?>

<div class="container-fluid"> 

    <!-- DataTales Example -->
    <div class='success text-success mb-2'>
        <?php
        if (isset($_SESSION['patient-success'])) {
            echo $_SESSION['patient-success'];
            unset($_SESSION['patient-success']);
        }
        ?>
    </div>
    <div class='error-doc text-danger text-success mb-2'>
        <?php
        if (isset($_SESSION['patient-error'])) {
            echo $_SESSION['patient-error'];
            unset($_SESSION['patient-error']);
        }
        ?>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h2 class="m-0 font-weight-bold text-primary">Patients Info</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>City</th>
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
                                <td><?php echo $row['first_name']; ?></td>
                                <td><?php echo $row['last_name']; ?></td>
                                <td><?php echo $row['contact']; ?></td>
                                <td><?php echo $row['email']; ?></td>
                                <td><?php echo $row['city']; ?></td>
                                <td><?php echo $row['age']; ?></td>
                                <td>
                                    <a href="edit-patient.php?id=<?php echo $row['id']; ?>" class="pen-doctor"><i
                                            class="fa-solid fa-pen me-2"></i></a>
                                    <a href="../queries/patient-query.php?delete_id=<?php echo $row['id']; ?>" class="delete-doctor"
                                        onclick="return confirm('Are you sure you want to delete this patient?');">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<?php 
include 'footer.php'; 
?>
