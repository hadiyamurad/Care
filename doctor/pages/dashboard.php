<?php
include 'header.php';
include '../../connection/connection.php';

$email = $_SESSION['doctor-login-email'];
$query = "SELECT * FROM `doctors_info` WHERE `email` = '$email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$doctor_id = $row['id'];
?>

<!-- Dashboard Page -->
<div id="dashboard" class="page-content active">
    <div class="page-title">
        <h2>Dashboard</h2>
        <p>Welcome back, Dr. <?php echo $row['First_name']; ?> <?php echo $row['last_name']; ?></p>
    </div>

    <!-- Stat Cards -->
    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon bg-primary">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-info">
                <?php
                $today = date("Y-m-d");
                $countQuery = "SELECT COUNT(*) AS todays_appointments FROM appointments WHERE doctor_id = '$doctor_id' AND appointment_date = '$today'
";
                $countResult = mysqli_query($conn, $countQuery);
                $countRow = mysqli_fetch_assoc($countResult);

                $todaysAppointments = $countRow['todays_appointments'];
                ?>
                <h4><?php echo $countRow['todays_appointments']; ?></h4>
                <p>Today's Appointments</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-secondary">
                <i class="fas fa-user-injured"></i>
            </div>
            <div class="stat-info">
                <?php
                $rescheduledQuery = "SELECT COUNT(*) AS rescheduled_appointments FROM appointments WHERE doctor_id = '$doctor_id' AND status = 'rescheduled'
";
                $rescheduledResult = mysqli_query($conn, $rescheduledQuery);
                $rescheduledRow = mysqli_fetch_assoc($rescheduledResult);

                $rescheduledAppointments = $rescheduledRow['rescheduled_appointments'];
                ?>
                <h4><?php echo $rescheduledRow['rescheduled_appointments']; ?></h4>
                <p>Rescheduled Appointments</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-warning">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <?php
                $pendingQuery = "SELECT COUNT(*) AS pending_appointments FROM appointments WHERE doctor_id = '$doctor_id' AND status = 'pending'
";
                $pendingResult = mysqli_query($conn, $pendingQuery);
                $pendingRow = mysqli_fetch_assoc($pendingResult);

                $pendingAppointments = $pendingRow['pending_appointments'];
                ?>
                <h4><?php echo $pendingRow['pending_appointments']; ?></h4>
                <p>Pending Requests</p>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="dashboard-charts">
        <!-- Bar Chart -->
        <div class="card">
            <div class="card-header">
                <h3>Appointments by Day</h3>
            </div>
            <div class="card-body">
                <canvas id="appointmentsBarChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart -->
        <div class="card">
            <div class="card-header">
                <h3>Status Breakdown</h3>
            </div>
            <div class="card-body">
                <canvas id="appointmentsStatusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Appointments (Full Width) -->
    <div class="card" style="margin-top: 20px;">
        <div class="card-header">
            <h3>Recent Appointments</h3>
            <a href="appointments.php" class="btn btn-primary" style="text-decoration: none;">View All</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date & Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT * FROM appointments WHERE doctor_id = '$doctor_id' ORDER BY appointment_date DESC, appointment_time DESC LIMIT 5";
                        $result = mysqli_query($conn, $query);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $dateTime = date("M d, Y", strtotime($row['appointment_date'])) .
                                    " at " . date("h:i A", strtotime($row['appointment_time']));
                                ?>
                                <tr>
                                    <td><?php echo $row['patient_name']; ?></td>
                                    <td><?php echo $dateTime; ?></td>
                                    <td><span class="status status-<?php echo strtolower($row['status']); ?>">
                                            <?php echo $row['status']; ?>
                                        </span></td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo '<tr><td colspan="3">No recent appointments</td></tr>';
                        }
                        ?>
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>

<?php

$weekDataQuery = "SELECT DAYNAME(appointment_date) AS day, COUNT(*) AS total FROM appointments WHERE doctor_id = '$doctor_id' AND YEARWEEK(appointment_date, 1) = YEARWEEK(CURDATE(), 1) GROUP BY DAYNAME(appointment_date)";
$weekResult = mysqli_query($conn, $weekDataQuery);

$weekLabels = [];
$weekCounts = [];
while ($r = mysqli_fetch_assoc($weekResult)) {
    $weekLabels[] = $r['day'];
    $weekCounts[] = $r['total'];
}


$statusQuery = "SELECT status, COUNT(*) AS total FROM appointments WHERE doctor_id = '$doctor_id' GROUP BY status
";
$statusResult = mysqli_query($conn, $statusQuery);

$statusLabels = [];
$statusCounts = [];
while ($r = mysqli_fetch_assoc($statusResult)) {
    $statusLabels[] = ucfirst($r['status']);
    $statusCounts[] = $r['total'];
}
?>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // PHP -> JS conversion
    const weekLabels = <?php echo json_encode($weekLabels); ?>;
    const weekCounts = <?php echo json_encode($weekCounts); ?>;

    const statusLabels = <?php echo json_encode($statusLabels); ?>;
    const statusCounts = <?php echo json_encode($statusCounts); ?>;

    // Bar Chart: Appointments by Day
    new Chart(document.getElementById('appointmentsBarChart'), {
        type: 'bar',
        data: {
            labels: weekLabels,
            datasets: [{
                label: 'Appointments',
                data: weekCounts,
                backgroundColor: [
                    'rgba(255, 159, 243, 0.6)',
                    'rgba(129, 236, 236, 0.6)',
                    'rgba(250, 177, 160, 0.6)',
                    'rgba(255, 234, 167, 0.6)',
                    'rgba(200, 214, 229, 0.6)',
                    'rgba(178, 190, 195, 0.6)',
                    'rgba(116, 185, 255, 0.6)'
                ],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // Doughnut Chart: Status Breakdown
    new Chart(document.getElementById('appointmentsStatusChart'), {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusCounts,
                backgroundColor: [
                    'rgba(129, 236, 236, 0.7)',
                    'rgba(255, 234, 167, 0.7)',
                    'rgba(250, 177, 160, 0.7)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>

<style>
    /* Charts grid */
    .dashboard-charts {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-top: 25px;
    }

    #appointmentsBarChart,
    #appointmentsStatusChart {
        width: 100% !important;
        height: 300px !important;
    }
</style>

<?php include 'footer.php'; ?>