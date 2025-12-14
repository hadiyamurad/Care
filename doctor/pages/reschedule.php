<?php
include 'header.php';
include '../../connection/connection.php';

$app_id = $_GET['app-id'];
$query = "SELECT * FROM `appointments` WHERE `id` = '$app_id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

?>

<div class="page-title">
    <h2>Reschedule Appointment</h2>
</div>

<div class="main-panel">
    <div class="content-wrapper">
        <div class="row">

            <!-- Reschedule Appointment Card -->
            <div class="col-md-12 mb-4">
                <div class="card card-rounded">
                    <div class="card-body">

                        <form action="../queries/reschedule-query.php" method="POST">

                        <input type="text" name="app_id" value="<?php echo $app_id; ?>" hidden>

                            <!-- Patient Name -->
                            <div class="form-group">
                                <label for="patient_name">Patient Name</label>
                                <input type="text" class="form-control" id="patient_name" name="patient_name"
                                    placeholder="Enter patient name" value="<?php echo $row['patient_name']; ?>"
                                    readonly>
                            </div>

                            <!-- Patient Email -->
                            <div class="form-group">
                                <label for="patient_email">Patient Email</label>
                                <input type="email" class="form-control" id="patient_email" name="patient_email"
                                    placeholder="Enter patient email" value="<?php echo $row['patient_email']; ?>"
                                    readonly>
                            </div>

                            <!-- New Appointment Date -->
                            <div class="form-group">
                                <label for="appointment_date">New Appointment Date</label>
                                <input type="date" class="form-control date" id="appointment_date"
                                    value="<?php echo $row['appointment_date']; ?>" name="date" min="<?php echo date('Y-m-d'); ?>"
                                    onchange="loadSlots()" required>
                            </div>

                            <!-- New Appointment Time -->
                            <div class="form-group">
                                <label for="appointment_date">New Appointment Time</label>
                                <select name="slot" class="form-control slot" required>
                                    <option value="" selected hidden>Select Time Slot</option>
                                </select>
                            </div>

                            <!-- Reason (Optional) -->
                            <div class="form-group">
                                <label for="reason">Reason (Optional)</label>
                                <textarea class="form-control" id="reason" name="reason" rows="3"
                                    placeholder="Reason for rescheduling (optional)"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="btn btn-primary" name="reschedule-btn">Reschedule</button>
                            <a href="appointments.php" class="btn btn-cancel">Cancel</a>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    let date = document.querySelector('.date');
    let slot = document.querySelector('.slot');

    function loadSlots() {
        if (date.value !== "") {
            fetch("../queries/reschedule-query.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "getSlots=1&date=" + encodeURIComponent(date.value) + "&appointment_id=" + encodeURIComponent(<?php echo $app_id; ?>)
            })
                .then(res => res.text())
                .then(slots => {
                    slot.innerHTML = slots;
                    slot.disabled = false;
                });
        } else {
            slot.disabled = true;
        }
    }

    window.onload = function () {
        if (date.value !== "") {
            loadSlots();
        }
    };
</script>

<?php include 'footer.php'; ?>