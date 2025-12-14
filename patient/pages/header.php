<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title><?php echo $title ?></title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link rel="icon" type="image/svg+xml" href="../../Assets/logo/care-logo.svg">

    <!-- font awesome cdn -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">


    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="../assets/css/main.css" rel="stylesheet">

    <style>
        .search-for input,
        .search-for select {
            transition: all ease 0.3;
            padding: 10px 20px;
        }

        .search-for input:focus,
        .search-for select:focus {
            box-shadow: none;
            outline: none;
            border: 1px solid #29ACC5;
        }

        .logo-svg {
            height: 80px;
            width: auto;
            margin-right: 10px;
            display: inline-block;
        }
    </style>
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div
            class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

            <a href="index.php" class="logo d-flex align-items-center me-auto me-xl-0">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="40" height="40">
                    <defs>
                        <linearGradient id="pulseGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#29ACC5" />
                            <stop offset="100%" stop-color="#0072FF" />
                        </linearGradient>
                    </defs>
                    <circle cx="256" cy="256" r="200" fill="none" stroke="url(#pulseGrad)" stroke-width="20" />
                    <path d="M120 256h80l32-64 48 128 32-64h80" fill="none" stroke="url(#pulseGrad)" stroke-width="18"
                        stroke-linecap="round" stroke-linejoin="round" />
                </svg>

                <h1 class="sitename">Care Group</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">Home</a>
                    </li>
                    <li><a href="../ai/chatbot.php"
                            class="<?php echo $current_page == '../ai/chatbot.php.php' ? 'active' : ''; ?>">AI</a>
                    </li>
                    <li><a href="about.php"
                            class="<?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a></li>
                    <li><a href="departments.php"
                            class="<?php echo $current_page == 'departments.php' ? 'active' : ''; ?>">Departments</a>
                    </li>
                    <li><a href="diseases.php"
                            class="<?php echo $current_page == 'diseases.php' ? 'active' : ''; ?>">Diseases</a></li>
                    <li><a href="doctors.php"
                            class="<?php echo $current_page == 'doctors.php' ? 'active' : ''; ?>">Doctors</a></li>
                    <li><a href="news.php" class="<?php echo $current_page == 'news.php' ? 'active' : ''; ?>">News</a>
                    </li>
                    <?php if (isset($_SESSION['user-email'])) { ?>
                        <li><a href="contact.php"
                                class="<?php echo $current_page == 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                    <?php } else { ?>
                        <li><a href="../../login/pages/login.php"
                                class="<?php echo $current_page == '../../login/pages/login.php' ? 'active' : ''; ?>">Login</a></li>
                    <?php } ?>
                    <li class="dropdown"><a href="#"><span>More Pages</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="profile.php">My Profile</a></li>
                            <li><a href="testimonials.php">Testimonials</a></li>
                            <li><a href="faq.php">Frequently Asked Questions</a></li>
                            <li><a href="terms.php">Terms & Conditions</a></li>
                            <li><a href="privacy.php">Privacy Policy</a></li>
                        </ul>
                    </li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <a class="btn-getstarted" href="appointment.php">Appointment</a>

        </div>
    </header>

    <main class="main">