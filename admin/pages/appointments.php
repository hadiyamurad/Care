<?php 
include 'header.php'; 
include '../../connection/connection.php';
$query = "SELECT a.*, CONCAT(d.First_name, ' ', d.last_name) AS doctor_name, d.fees AS doctor_fee FROM appointments a JOIN doctors_info d ON a.doctor_id = d.id";
$result = mysqli_query($conn, $query);
?>

<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h2 class="m-0 font-weight-bold text-primary">Appointments</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Department</th>
                            <th>Fees</th>
                            <th>Date</th>
                            <th>Slot</th>
                            <th>City</th>
                            <th>Status</th>
                            <!-- <th>Edit</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['patient_name']; ?></td>
                                <td><?php echo $row['doctor_name']; ?></td>
                                <td><?php echo $row['department']; ?></td>
                                <td><?php echo $row['doctor_fee']; ?></td>
                                <td><?php echo $row['appointment_date']; ?></td>
                                <td><?php echo $row['appointment_time']; ?></td>
                                <td><?php echo $row['city']; ?></td>
                                <td><?php echo $row['status']; ?></td>
                                <!-- <td>
                                    <a href="edit-patient.php?id=<?php echo $row['id']; ?>" class="pen-doctor"><i
                                            class="fa-solid fa-pen me-2"></i></a>
                                    <a href="../queries/patient-query.php?delete_id=<?php echo $row['id']; ?>" class="delete-doctor"
                                        onclick="return confirm('Are you sure you want to delete this patient?');">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </a>
                                </td> -->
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

<?php include 'footer.php'; ?>