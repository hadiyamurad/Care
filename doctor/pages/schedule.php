<?php 
include 'header.php'; 
include '../../connection/connection.php';

$email = $_SESSION['doctor-login-email'] ?? null;
if (!$email) {
    die("Doctor not logged in");
}

$query = "SELECT id FROM doctors_info WHERE email = '$email' LIMIT 1";
$result = mysqli_query($conn, $query);
$doctor = mysqli_fetch_assoc($result);

if (!$doctor) {
    die("Doctor not found in database"); 
}
$doctor_id = $doctor['id'];

$month = isset($_GET['month']) ? (int)$_GET['month'] : date('m');
$year  = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

if ($month < 1) {
    $month = 12;
    $year--;
} elseif ($month > 12) {
    $month = 1;
    $year++;
}

$firstDayOfMonth = strtotime("$year-$month-01");
$totalDays = date('t', $firstDayOfMonth);
$startDayOfWeek = date('w', $firstDayOfMonth);

$appQuery = "SELECT * FROM appointments 
             WHERE doctor_id = $doctor_id 
             AND MONTH(appointment_date) = $month 
             AND YEAR(appointment_date) = $year";
$appResult = mysqli_query($conn, $appQuery);

$appointments = [];
while($row = mysqli_fetch_assoc($appResult)) {
    $appointments[$row['appointment_date']][] = $row;
}
?> 

<!-- Schedule Page -->
<div class="page-title">
    <h2>My Schedule</h2>
    <a href="availability.php" class="btn btn-primary" style="text-decoration:none;font-size:14px;">Update Availability</a>
</div>

<div class="card">
    <div class="calendar-header">
        <a href="?month=<?php echo $month-1; ?>&year=<?php echo $year; ?>" class="btn btn-primary" style="text-decoration: none;">
            <i class="fas fa-chevron-left"></i> Previous
        </a>
        <h3><?php echo date("F Y", $firstDayOfMonth); ?></h3>
        <a href="?month=<?php echo $month+1; ?>&year=<?php echo $year; ?>" class="btn btn-primary" style="text-decoration: none;">
            Next <i class="fas fa-chevron-right"></i>
        </a>
    </div>

    <div class="calendar-grid">
        <div class="calendar-day header">Sun</div>
        <div class="calendar-day header">Mon</div>
        <div class="calendar-day header">Tue</div>
        <div class="calendar-day header">Wed</div>
        <div class="calendar-day header">Thu</div>
        <div class="calendar-day header">Fri</div>
        <div class="calendar-day header">Sat</div>

        <?php
        // Empty slots before the first day
        for ($i = 0; $i < $startDayOfWeek; $i++) {
            echo "<div class='calendar-day empty'></div>";
        }

        // Loop through each day of month
        for ($day = 1; $day <= $totalDays; $day++) {
            $date = date('Y-m-d', strtotime("$year-$month-$day"));
            echo "<div class='calendar-day'>";
            echo "<div class='day-number'>$day</div>";

            if (isset($appointments[$date])) {
                foreach ($appointments[$date] as $appt) {
                    $time = date("g:iA", strtotime($appt['appointment_time']));
                    $statusColor = ($appt['status'] == 'confirmed') ? "#4fb477" : (($appt['status'] == 'pending') ? "#f39c12" : "#aaa");
                    echo "<div class='event' style='background:#e8f5e8;border-left:4px solid $statusColor;padding:2px 4px;margin:2px 0;border-radius:4px;'>
                            Appointment: $time<br>
                            Patient: {$appt['patient_name']}
                          </div>";
                }
            }

            echo "</div>";
        }
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>
