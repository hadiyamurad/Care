<?php
session_start();
if (!(isset($_SESSION['doctor-login-email']))) {
    header('location: ../../login/pages/login.php');
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
include '../../connection/connection.php';

$email = $_SESSION['doctor-login-email'];
$query = "SELECT * FROM `doctors_info` WHERE `email` = '$email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$doctor_id = $row['id'];

$app_query = "SELECT COUNT('id') AS unread_count FROM `appointments` WHERE `doctor_id` = '$doctor_id' AND `is_read` = 0";
$app_result = mysqli_query($conn, $app_query);
$app_row = mysqli_fetch_assoc($app_result);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care - Doctor Dashboard</title>
    <link rel="icon" type="image/svg+xml" href="../../Assets/logo/care-logo.svg">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .sidebar-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 10px;
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
            letter-spacing: 1px;
        }

        .logo-svg {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="sidebar">
            <div class="sidebar-header">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="40" height="40">
                    <defs>
                        <linearGradient id="pulseGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#FFFFFF" />
                            <stop offset="40%" stop-color="#B3E6FF" />
                            <stop offset="100%" stop-color="#0072FF" />
                        </linearGradient>
                    </defs>
                    <circle cx="256" cy="256" r="200" fill="none" stroke="url(#pulseGrad)" stroke-width="20" />
                    <path d="M120 256h80l32-64 48 128 32-64h80" fill="none" stroke="url(#pulseGrad)" stroke-width="18"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <h3>Care Group</h3>
            </div>
            <div class="sidebar-menu">
                <ul>
                    <li><a href="dashboard.php"
                            class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>"><i
                                class="fas fa-home"></i> <span class="menu-text">Dashboard</span></a></li>
                    <li><a href="appointments.php"
                            class="<?php echo $current_page == 'appointments.php' ? 'active' : ''; ?>"><i
                                class="fas fa-calendar-check"></i> <span class="menu-text">Appointments</span>
                            <span class="badge"><?php echo $app_row['unread_count']; ?></span>
                        </a></li>
                    <li><a href="schedule.php" class="<?php echo $current_page == 'schedule.php' ? 'active' : ''; ?>"><i
                                class="fas fa-clock"></i> <span class="menu-text">Schedule</span></a></li>
                    <li><a href="profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>"><i
                                class="fas fa-user-md"></i> <span class="menu-text">Profile</span></a></li>
                    <li><a href="../queries/profile-query.php?logout"><i class="fas fa-sign-out-alt"></i> <span
                                class="menu-text">Logout</span></a></li>
                </ul>
            </div>
        </div>
        <div class="main-content">
            <div class="header">
                <!-- Toggle Button -->
                <button class="toggle-btn" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="user-profile">
                    <img src="../../Assets/doctor-profile-pics/<?php echo $row['profile_pic']; ?>" alt="Doctor">
                    <div>
                        <h4>Dr. <?php echo $row['First_name']; ?> <?php echo $row['last_name']; ?></h4>
                        <p><?php echo $row['department']; ?></p>
                    </div>
                </div>
            </div>
            <div class="content">