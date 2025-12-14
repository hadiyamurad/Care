<?php
include 'header.php';
include '../../connection/connection.php';

$doctors_query = "SELECT COUNT(*) as total_doctors FROM doctors_info";
$doctors_result = mysqli_query($conn, $doctors_query);
$doctors_data = mysqli_fetch_assoc($doctors_result);
$total_doctors = $doctors_data['total_doctors'];

$patients_query = "SELECT COUNT(*) as total_patients FROM patients_info";
$patients_result = mysqli_query($conn, $patients_query);
$patients_data = mysqli_fetch_assoc($patients_result);
$total_patients = $patients_data['total_patients'];

$today = date('Y-m-d');
$bookings_query = "SELECT COUNT(*) as today_bookings FROM appointments WHERE appointment_date = '$today'";
$bookings_result = mysqli_query($conn, $bookings_query);
$bookings_data = mysqli_fetch_assoc($bookings_result);
$today_bookings = $bookings_data['today_bookings'];

// Departments List
$departments = [
    "Cardiology",
    "Nephrology",
    "Dermatology",
    "Oncology",
    "Radiology",
    "Neurology",
    "Pediatrics",
    "Orthopedics",
    "Gynecology",
    "ENT",
    "Gastroenterology",
    "Pulmonology",
    "Ophthalmology",
    "Urology",
    "Psychiatry",
    "Endocrinology",
    "Rheumatology",
    "Dentistry",
    "Physiotherapy"
];

$department_counts = [];
foreach ($departments as $dept) {
    $dept_query = "SELECT COUNT(*) as patient_count 
                  FROM appointments 
                  WHERE department = '$dept' 
                  AND status = 'confirmed'";

    $dept_result = mysqli_query($conn, $dept_query);
    if ($dept_result && mysqli_num_rows($dept_result) > 0) {
        $dept_row = mysqli_fetch_assoc($dept_result);
        $department_counts[] = $dept_row['patient_count'];
    } else {
        $department_counts[] = 0;
    }
}

// Recent Activities - unified query
$activity_query = "
    SELECT 'New Appointment' AS activity, created_at 
    FROM appointments
    UNION ALL
    SELECT 'New Doctor Registered', created_at 
    FROM doctors_info
    UNION ALL
    SELECT 'New Patient Registered', created_at 
    FROM patients_info
    UNION ALL
    SELECT 'Admin Registered', created_at 
    FROM admin_info
    UNION ALL
    SELECT 'New City Added', created_at 
    FROM cities
    UNION ALL
    SELECT 'Doctor Availability Updated', created_at 
    FROM doctor_availability
    UNION ALL
    SELECT 'Doctor Exception Added', created_at 
    FROM doctor_exceptions
    UNION ALL
    SELECT 'New Medical News Published', created_at 
    FROM medical_news
    UNION ALL
    SELECT 'New Disease Added', created_at 
    FROM diseases
    ORDER BY created_at DESC
    LIMIT 10
";
$activity_result = mysqli_query($conn, $activity_query);
?>

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Admin Dashboard</h1>
    </div>

    <!-- Stats Row -->
    <div class="row">
        <!-- Doctors -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Doctors</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_doctors; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-stethoscope fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Patients -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Patients</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_patients; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-hospital-user fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings -->
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Bookings Today</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $today_bookings; ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fa-solid fa-book-medical fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Departments Bar Chart (Full Row) -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Patients by Department</h6>
                </div>
                <div class="card-body">
                    <div class="chart-bar pt-4 pb-2">
                        <canvas id="departmentsBarChart" style="height:400px;"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Table (Full Row) -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Activity</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Activity</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($activity_result && mysqli_num_rows($activity_result) > 0) {
                                    while ($row = mysqli_fetch_assoc($activity_result)) { ?>
                                        <tr>
                                            <td><?php echo date("Y-m-d H:i:s", strtotime($row['created_at'])); ?></td>
                                            <td><?php echo $row['activity']; ?></td>
                                        </tr>
                                    <?php }
                                } else { ?>
                                    <tr>
                                        <td colspan="2">No recent activity found</td>
                                    </tr>
                                <?php }
                                ; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById("departmentsBarChart"), {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($departments); ?>,
            datasets: [{
                label: "Patients",
                data: <?php echo json_encode($department_counts); ?>,
                backgroundColor: [
                    "#a8dadc", "#f8c291", "#ffb6b9", "#cdb4db", "#b5ead7", "#ffdac1",
                    "#9ad0ec", "#ffd6a5", "#caffbf", "#fdffb6", "#bdb2ff", "#ffc6ff",
                    "#e0aaff", "#ffadad", "#a0c4ff", "#d0f4de", "#fcd5ce", "#caffbf", "#ffb5a7"
                ],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true },
                x: {
                    grid: { display: false },
                    ticks: { autoSkip: false, maxRotation: 60, minRotation: 45 }
                }
            }
        }
    });
</script>

<?php include 'footer.php'; ?>