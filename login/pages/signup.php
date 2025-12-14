<?php session_start();
include '../../connection/connection.php';
$query = "SELECT * FROM `cities`";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care - Healthcare Access</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="../css/register.css">
    <link rel="icon" type="image/svg+xml" href="../../Assets/logo/care-logo.svg">
</head>

<body>
    <!-- Main Content -->
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Signup Tab -->
                <div class="auth-container">
                    <div class="row g-0">
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="auth-image">
                                <div class="auth-image-content">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="100"
                                        height="100" class="mb-3">
                                        <defs>
                                            <linearGradient id="pulseGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                               <stop offset="0%" stop-color="#FFFFFF" />
                                                <stop offset="40%" stop-color="#B3E6FF" />
                                                <stop offset="100%" stop-color="#B3E6FF" />
                                            </linearGradient>
                                        </defs>
                                        <circle cx="256" cy="256" r="200" fill="none" stroke="url(#pulseGrad)"
                                            stroke-width="20" />
                                        <path d="M120 256h80l32-64 48 128 32-64h80" fill="none" stroke="url(#pulseGrad)"
                                            stroke-width="18" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <h3>Join CARE Today</h3>
                                    <p>Register today and take control of your healthcare journey.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="auth-form">
                                <h2 class="form-title">Create Your Account</h2>
                                <form action="login-signup-query.php" method="post">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <input type="text" class="form-control" placeholder="First Name"
                                                    value="<?php echo isset($_SESSION['signup_first']) ? htmlspecialchars($_SESSION['signup_first']) : ''; ?>"
                                                    name="first" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <input type="text" class="form-control" placeholder="Last Name"
                                                    value="<?php echo isset($_SESSION['signup_last']) ? htmlspecialchars($_SESSION['signup_last']) : ''; ?>"
                                                    name="last" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="number" class="form-control" placeholder="Age" name="age"
                                            value="<?php echo isset($_SESSION['signup_age']) ? htmlspecialchars($_SESSION['signup_age']) : ''; ?>"
                                            required>
                                        <div class="error ps-2" id="age-error">
                                            <?php
                                            if (isset($_SESSION['age-error'])) {
                                                echo $_SESSION['age-error'];
                                                unset($_SESSION['age-error']);
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="email" class="form-control" placeholder="Email Address"
                                            value="<?php echo isset($_SESSION['signup_email']) ? htmlspecialchars($_SESSION['signup_email']) : ''; ?>"
                                            name="email" required>
                                        <div class="error ps-2" id="email-error">
                                            <?php
                                            if (isset($_SESSION['email-error'])) {
                                                echo $_SESSION['email-error'];
                                                unset($_SESSION['email-error']);
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" placeholder="Contact Number"
                                            value="<?php echo isset($_SESSION['signup_contact']) ? htmlspecialchars($_SESSION['signup_contact']) : ''; ?>"
                                            name="contact" required>
                                        <div class="error ps-2" id="contact-error">
                                            <?php
                                            if (isset($_SESSION['contact-error'])) {
                                                echo $_SESSION['contact-error'];
                                                unset($_SESSION['contact-error']);
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <select name="city" class="form-select" required>
                                            <option value='' selected hidden>Choose a city</option>
                                            <?php
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $selected = (isset($_SESSION['signup_city']) && $_SESSION['signup_city'] === $row['city_name']) ? 'selected' : '';
                                                ?>
                                                <option value="<?php echo $row['city_name']; ?>" <?php echo $selected; ?>>
                                                    <?php echo $row['city_name']; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <input type="password" class="form-control" placeholder="Password"
                                            name="password" required>
                                        <div class="error ps-2" id="password-error">
                                            <?php
                                            if (isset($_SESSION['password-error'])) {
                                                echo $_SESSION['password-error'];
                                                unset($_SESSION['password-error']);
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <input type="password" class="form-control" placeholder="Confirm Password"
                                            name="c-password" required>
                                        <div class="error ps-2" id="confirm-error">
                                            <?php
                                            if (isset($_SESSION['confirm-error'])) {
                                                echo $_SESSION['confirm-error'];
                                                unset($_SESSION['confirm-error']);
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 account-btn"
                                        name="account-btn">Create Account</button>

                                    <div class="auth-footer">
                                        Already have an account? <a href="login.php">Login</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap & jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>

<?php

unset(
    $_SESSION['signup_first'],
    $_SESSION['signup_last'],
    $_SESSION['signup_age'],
    $_SESSION['signup_email'],
    $_SESSION['signup_contact'],
    $_SESSION['signup_city'],
    $_SESSION['age-error'],
    $_SESSION['email-error'],
    $_SESSION['contact-error'],
    $_SESSION['city-error'],
    $_SESSION['password-error'],
    $_SESSION['confirm-error']
);

?>