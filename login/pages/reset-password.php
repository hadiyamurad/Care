<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care - Reset Password</title>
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
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <!-- Reset Password Container -->
                <div class="auth-container">
                    <div class="row g-0">
                        <div class="col-lg-6 d-none d-lg-block">
                            <div class="auth-image">
                                <div class="auth-image-content">
                                    <i class="fas fa-lock"></i>
                                    <h3>Create a New Password</h3>
                                    <p>Set a new password to continue accessing your account safely.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="auth-form">
                                <h2 class="form-title">Reset Password</h2>
                                <p class="form-subtitle">Please create a new password for your account.</p>

                                <form action="reset-query.php" method="post">
                                    <input type="hidden"
                                        value="<?php echo htmlspecialchars($_GET['token'] ?? '', ENT_QUOTES); ?>"
                                        name="token">

                                    <div class="mb-3 password-input-container">
                                        <input type="password" class="form-control" name="password"
                                            placeholder="New Password" id="newPassword" required>
                                        <span class="password-toggle" id="toggleNewPassword">
                                            <i class="far fa-eye"></i>
                                        </span>
                                        <div class="password-strength" id="passwordStrength"></div>
                                    </div>

                                    <div class="mb-3 password-input-container">
                                        <input type="password" class="form-control" name="c_password"
                                            placeholder="Confirm Password" id="confirmPassword" required>
                                        <span class="password-toggle" id="toggleConfirmPassword">
                                            <i class="far fa-eye"></i>
                                        </span>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100" name="reset-btn">Reset
                                        Password</button>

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

                                    <div class="text-center mt-3">
                                        <a href="login.php" class="text-decoration-none">
                                            <i class="fas fa-arrow-left me-2"></i>Back to Login
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & jQuery JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Password visibility toggling
            $('#toggleNewPassword').click(function() {
                const passwordInput = $('#newPassword');
                const icon = $(this).find('i');
                
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
            
            $('#toggleConfirmPassword').click(function() {
                const passwordInput = $('#confirmPassword');
                const icon = $(this).find('i');
                
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    passwordInput.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        });
    </script>
</body>

</html>