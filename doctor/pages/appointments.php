<?php
include 'header.php';
include '../../connection/connection.php';

$email = $_SESSION['doctor-login-email'];
$doc_query = "SELECT * FROM `doctors_info` WHERE `email` = '$email'";
$doc_result = mysqli_query($conn, $doc_query);
$row = mysqli_fetch_assoc($doc_result);
$doctor_id = $row['id'];
 
$app_query = "UPDATE `appointments` SET `is_read`= 1 WHERE `doctor_id` = '$doctor_id'";
mysqli_query($conn, $app_query);

$query = "SELECT * FROM `appointments` WHERE `doctor_id` = '$doctor_id' ORDER BY `appointment_date` ASC, `appointment_time` ASC";
$result = mysqli_query($conn, $query);
?>

<div class="page-title">
    <h2>Appointment Management</h2>
</div>

<div class="tabs">
    <div class="tab active" onclick="switchTab(this, 'all-appointments')">All Appointments</div>
    <div class="tab" onclick="switchTab(this, 'pending')">Pending</div>
    <div class="tab" onclick="switchTab(this, 'confirmed')">Confirmed</div>
    <div class="tab" onclick="switchTab(this, 'cancelled')">Cancelled</div>
</div>

<div class='error-doc text-danger' style="margin-bottom:10px;">
    <?php
    if (isset($_SESSION['appointment-docdash-error'])) {
        echo $_SESSION['appointment-docdash-error'];
        unset($_SESSION['appointment-docdash-error']);
    }
    ?>
</div>
<div class='error-doc text-success' style="margin-bottom:10px;">
    <?php
    if (isset($_SESSION['appointment-docdash-success'])) {
        echo $_SESSION['appointment-docdash-success'];
        unset($_SESSION['appointment-docdash-success']);
    }
    ?>
</div>

<div id="all-appointments" class="tab-content active">
    <div class="card">
        <div class="card-header">
            <h3>All Appointments</h3>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search appointments..." id="appointment-search">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {

                                ?>
                                <tr class="app-row" id="appointment-<?php echo $row['id']; ?>">
                                    <td class="searchData"><?php echo $row['patient_name']; ?></td>
                                    <td class="searchData"><?php echo date("M d, Y", strtotime($row['appointment_date'])); ?>
                                    </td>
                                    <td class="searchData"><?php echo date("h:i A", strtotime($row['appointment_time'])); ?>
                                    </td>
                                    <td class="searchData">
                                        <?php echo !empty($row['reason']) ? $row['reason'] : "Not specified"; ?></td>
                                    <td class="searchData"><span
                                            class="status status-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span>
                                    </td>
                                    <td>
                                        <button class="btn btn-primary btn-sm"
                                            onclick="viewAppointment(<?php echo $row['id']; ?>, '<?php echo $row['status']; ?>')">View</button>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="6">No appointments!</td>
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

<!-- pending -->
<div id="pending" class="tab-content">
    <div class="card">
        <div class="card-header">
            <h3>Pending Appointments</h3>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search pending appointments..." id="pending-appointment-search">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM `appointments` WHERE `doctor_id` = '$doctor_id' AND `status` = 'pending' ORDER BY `appointment_date` ASC, `appointment_time` ASC";
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {

                                ?>
                                <tr id="appointment-<?php echo $row['id']; ?>" class="pend-row">
                                    <td class="searchData"><?php echo $row['patient_name']; ?></td>
                                    <td class="searchData"><?php echo date("M d, Y", strtotime($row['appointment_date'])); ?>
                                    </td>
                                    <td class="searchData"><?php echo date("h:i A", strtotime($row['appointment_time'])); ?>
                                    </td>
                                    <td class="searchData">
                                        <?php echo !empty($row['reason']) ? $row['reason'] : "Not specified"; ?></td>
                                    <td>
                                        <a href="../queries/appointment-query.php?accept=<?php echo $row['id']; ?>"
                                            class="btn btn-success btn-sm" style="text-decoration:none;">Accept</a>
                                        <a href="../queries/appointment-query.php?decline=<?php echo $row['id']; ?>"
                                            onclick="return confirm('Are you sure you want to decline this appointment?');"
                                            class="btn btn-danger btn-sm" style="text-decoration:none;">Decline</a>
                                    </td>
                                </tr>
                                <?php
                            }
                        } else {
                            ?>
                            <tr>
                                <td colspan="5">No pending appointments!</td>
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

<!-- Confirmed -->
<div id="confirmed" class="tab-content">
    <div class="card">
        <div class="card-header">
            <h3>Confirmed Appointments</h3>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search confirmed appointments..." id="confirmed-appointment-search">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                            <th>Reschedule</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM `appointments` WHERE `doctor_id` = '$doctor_id' AND (`status` = 'confirmed' OR `status` = 'rescheduled') ORDER BY `appointment_date` ASC, `appointment_time` ASC";
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr id="appointment-<?php echo $row['id']; ?>" class="con-row">
                                    <td class="searchData"><?php echo $row['patient_name']; ?></td>
                                    <td class="searchData"><?php echo date("M d, Y", strtotime($row['appointment_date'])); ?>
                                    </td>
                                    <td class="searchData"><?php echo date("h:i A", strtotime($row['appointment_time'])); ?>
                                    </td>
                                    <td class="searchData">
                                        <?php echo !empty($row['reason']) ? $row['reason'] : "Not specified"; ?></td>
                                    <td class="searchData">
                                        <?php echo ($row['status'] === 'rescheduled') ? 'Yes' : 'No'; ?> <!-- ✅ Yes/No -->
                                    </td>
                                    <td>
                                        <a href="reschedule.php?app-id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm"
                                            style="text-decoration: none;">Reschedule</a>
                                    </td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="6">No confirmed appointments!</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Cancelled -->
<div id="cancelled" class="tab-content">
    <div class="card">
        <div class="card-header">
            <h3>Cancelled Appointments</h3>
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search cancelled appointments..." id="cancelled-appointment-search">
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM `appointments` WHERE `doctor_id` = '$doctor_id' AND `status` = 'cancelled'  ORDER BY `appointment_date` ASC, `appointment_time` ASC";
                        $result = mysqli_query($conn, $query);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr id="appointment-<?php echo $row['id']; ?>" class="can-row">
                                    <td class="searchData"><?php echo $row['patient_name']; ?></td>
                                    <td class="searchData"><?php echo date("M d, Y", strtotime($row['appointment_date'])); ?>
                                    </td>
                                    <td class="searchData"><?php echo date("h:i A", strtotime($row['appointment_time'])); ?>
                                    </td>
                                    <td class="searchData">
                                        <?php echo !empty($row['reason']) ? $row['reason'] : "Not specified"; ?></td>
                                </tr>
                            <?php }
                        } else { ?>
                            <tr>
                                <td colspan="4">No cancelled appointments!</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function viewAppointment(id, status) {
        // map statuses to tab ids
        let tabMap = {
            "pending": "pending",
            "confirmed": "confirmed",
            "cancelled": "cancelled"
        };

        if (tabMap[status]) {
            // deactivate all tabs and contents
            document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
            document.querySelectorAll(".tab-content").forEach(tc => tc.classList.remove("active"));

            // activate target tab
            document.querySelector(`.tab[onclick*='${tabMap[status]}']`).classList.add("active");
            document.getElementById(tabMap[status]).classList.add("active");

            // scroll to row
            let targetRow = document.getElementById("appointment-" + id);
            if (targetRow) {
                targetRow.scrollIntoView({ behavior: "smooth", block: "center" });
                targetRow.classList.add("highlight-row");

                // remove highlight after 2s
                setTimeout(() => {
                    targetRow.classList.remove("highlight-row");
                }, 2000);
            }
        }
    }


    document.getElementById("appointment-search").addEventListener("keyup", function () {
        let query = this.value.trim().toLowerCase();
        let rows = document.querySelectorAll(".app-row"); // all rows
        let found = false;

        rows.forEach(row => {
            let cells = row.querySelectorAll(".searchData");
            let rowText = "";

            cells.forEach(cell => {
                rowText += cell.textContent.toLowerCase() + " ";
            });

            if (rowText.includes(query) || query === "") {
                row.style.display = "";
                found = true;
            } else {
                row.style.display = "none";
            }
        });

        let tbody = document.querySelector("#all-appointments tbody");
        let noDataRow = document.querySelector("#no-availability-row");

        if (!found) {
            if (!noDataRow) {
                let tr = document.createElement("tr");
                tr.id = "no-availability-row";
                tr.innerHTML = "<td colspan='6' class='text-center text-danger'>No matching appointments found!</td>";
                tbody.appendChild(tr);
            }
        } else {
            if (noDataRow) noDataRow.remove();
        }
    });

    document.getElementById("pending-appointment-search").addEventListener("keyup", function () {
        let query = this.value.trim().toLowerCase();
        let rows = document.querySelectorAll(".pend-row"); // all rows
        let found = false;

        rows.forEach(row => {
            let cells = row.querySelectorAll(".searchData");
            let rowText = "";

            cells.forEach(cell => {
                rowText += cell.textContent.toLowerCase() + " ";
            });

            if (rowText.includes(query) || query === "") {
                row.style.display = "";
                found = true;
            } else {
                row.style.display = "none";
            }
        });

        let tbody = document.querySelector("#pending tbody");
        let noDataRow = document.querySelector("#no-availability-row");

        if (!found) {
            if (!noDataRow) {
                let tr = document.createElement("tr");
                tr.id = "no-availability-row";
                tr.innerHTML = "<td colspan='5' class='text-center text-danger'>No matching appointments found!</td>";
                tbody.appendChild(tr);
            }
        } else {
            if (noDataRow) noDataRow.remove();
        }
    });

    document.getElementById("confirmed-appointment-search").addEventListener("keyup", function () {
        let query = this.value.trim().toLowerCase();
        let rows = document.querySelectorAll(".con-row"); // all rows
        let found = false;

        rows.forEach(row => {
            let cells = row.querySelectorAll(".searchData");
            let rowText = "";

            cells.forEach(cell => {
                rowText += cell.textContent.toLowerCase() + " ";
            });

            if (rowText.includes(query) || query === "") {
                row.style.display = "";
                found = true;
            } else {
                row.style.display = "none";
            }
        });

        let tbody = document.querySelector("#confirmed tbody");
        let noDataRow = document.querySelector("#no-availability-row");

        if (!found) {
            if (!noDataRow) {
                let tr = document.createElement("tr");
                tr.id = "no-availability-row";
                tr.innerHTML = "<td colspan='6' class='text-center text-danger'>No matching appointments found!</td>";
                tbody.appendChild(tr);
            }
        } else {
            if (noDataRow) noDataRow.remove();
        }
    });

    document.getElementById("cancelled-appointment-search").addEventListener("keyup", function () {
        let query = this.value.trim().toLowerCase();
        let rows = document.querySelectorAll(".can-row"); // all rows
        let found = false;

        rows.forEach(row => {
            let cells = row.querySelectorAll(".searchData");
            let rowText = "";

            cells.forEach(cell => {
                rowText += cell.textContent.toLowerCase() + " ";
            });

            if (rowText.includes(query) || query === "") {
                row.style.display = "";
                found = true;
            } else {
                row.style.display = "none";
            }
        });

        let tbody = document.querySelector("#cancelled tbody");
        let noDataRow = document.querySelector("#no-availability-row");

        if (!found) {
            if (!noDataRow) {
                let tr = document.createElement("tr");
                tr.id = "no-availability-row";
                tr.innerHTML = "<td colspan='4' class='text-center text-danger'>No matching appointments found!</td>";
                tbody.appendChild(tr);
            }
        } else {
            if (noDataRow) noDataRow.remove();
        }
    });

</script>




<?php include 'footer.php'; ?>