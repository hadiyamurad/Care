<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care - Forgot Password</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&family=Open+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../css/register.css">
    <link rel="icon" type="image/svg+xml" href="../../Assets/logo/care-logo.svg">
</head>

<body>
    <!-- Main Content -->
    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <!-- Forgot Password Container -->
                <div class="auth-container">
                    <div class="row g-0">
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="auth-image">
                                <div class="auth-image-content">
                                    <i class="fas fa-key"></i>
                                    <h3>Reset Your Password</h3>
                                    <p>Enter your email address and we'll send you email to reset your password.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="auth-form">
                                <h2 class="form-title">Forgot Password</h2>
                                <p class="text-muted mb-4">Please enter email address associated with your account.</p>
                                <form action="reset-query.php" method="post">
                                    <div class="mb-3">
                                        <input type="email" class="form-control" placeholder="Email Address"
                                            name="email" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100"
                                        name="continue-pass-btn">Continue</button>

                                    <div class="mb-3 mt-2">
                                        <div class="error ps-2">
                                            <?php if (isset($_SESSION['forgot_error'])) { ?>
                                                <?php echo $_SESSION['forgot_error'];
                                                unset($_SESSION['forgot_error']); ?>
                                            <?php }
                                            ; ?>
                                        </div>

                                        <div class="success ps-2">
                                            <?php if (isset($_SESSION['forgot_message'])) { ?>
                                                <?php echo $_SESSION['forgot_message'];
                                                unset($_SESSION['forgot_message']); ?>
                                            <?php }
                                            ; ?>
                                        </div>
                                    </div>

                                    <div class="auth-footer">
                                        Remember your password? <a href="login.php">Back to Login</a>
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