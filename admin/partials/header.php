<?php
session_start();
if (!(isset($_SESSION['admin-email']))) {
    header('location: ../../login/pages/login.php');
    exit();
}
include '../../connection/connection.php';
$current_page = basename($_SERVER['PHP_SELF']);

$email = $_SESSION['admin-email'];
$query = "SELECT * FROM `admin_info` WHERE `email` = '$email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Care | Admin Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

    <style>
        .pen-doctor:hover {
            color: green;
        }

        .delete-doctor:hover {
            color: red;
        }
      .custom-logo {
  font-size: 55px;
  background: linear-gradient(135deg, #ffffff 15%, #00C6FF 50%, #0072FF 90%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}



    </style>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon ">
                    <!-- <i class="fas fa-laugh-wink"></i> -->
                     <!-- <img src="../../Assets/logo/logos.png"
                                            alt="logo"> -->
                <!-- <i class="fa-regular fa-house-chimney-medical custom-logo"></i> -->
                
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="40" height="40">
  <defs>
    <linearGradient id="pulseGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <!-- Added white at the start, then light-blue, then blue -->
      <stop offset="0%" stop-color="#FFFFFF"/>
      <stop offset="40%" stop-color="#B3E6FF"/>
      <stop offset="100%" stop-color="#0072FF"/>
    </linearGradient>
  </defs>
  <circle cx="256" cy="256" r="200" fill="none" stroke="url(#pulseGrad)" stroke-width="20"/>
  <path d="M120 256h80l32-64 48 128 32-64h80" 
        fill="none" stroke="url(#pulseGrad)" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/>
</svg>


                

                </div>
                <div class="sidebar-brand-text mx-3">Care Group</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item <?php echo $current_page == 'doctors.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="doctors.php">
                    <i class="fa-solid fa-stethoscope"></i>
                    <span>Doctors</span></a>
            </li>
            <li class="nav-item <?php echo $current_page == 'patients.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="patients.php">
                    <i class="fa-solid fa-hospital-user"></i>
                    <span>Patients</span></a>
            </li>
            <li class="nav-item <?php echo $current_page == 'cities.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="cities.php">
                    <i class="fa-solid fa-tree-city"></i>
                    <span>Cities</span></a>
            </li>
            <li class="nav-item <?php echo $current_page == 'appointments.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="appointments.php">
                    <i class="fa-solid fa-book-medical"></i>
                    <span>Appointments</span></a>
            </li>
            <li class="nav-item <?php echo $current_page == 'diseases.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="diseases.php">
                    <i class="fa-solid fa-virus"></i>
                    <span>Diseases</span></a>
            </li>
            <li class="nav-item <?php echo $current_page == 'news.php' ? 'active' : ''; ?>">
                <a class="nav-link" href="news.php">
                    <i class="fa-solid fa-newspaper"></i>
                    <span>News and Inventions</span></a>
            </li>

            <hr class="sidebar-divider">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <!-- <form
                        class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form> -->

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>

                            <!-- delete -->
                            <!-- Dropdown - Messages -->
                            
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span
                                    class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $row['name']; ?></span>
                                <img class="img-profile rounded-circle"
                                    src="../../Assets/admin-profile-pic/<?php echo $row['profile_pic']; ?>">
                            </a> 
                          
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Profile
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Settings
                                </a>
                                <a class="dropdown-item" href="#">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Activity Log
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="../queries/logout.php?logout">
                                    <!-- data-toggle="modal" data-target="#logoutModal" -->

                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->