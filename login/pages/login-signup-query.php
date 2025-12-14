<?php
session_start();
include '../../connection/connection.php';
 
if (isset($_POST['account-btn'])) {
    $first = mysqli_real_escape_string($conn, trim($_POST['first']));
    $last = mysqli_real_escape_string($conn, trim($_POST['last']));
    $age = mysqli_real_escape_string($conn, trim($_POST['age']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    $c_password = mysqli_real_escape_string($conn, trim($_POST['c-password']));

    $_SESSION['signup_first'] = $first;
    $_SESSION['signup_last'] = $last;
    $_SESSION['signup_age'] = $age; 
    $_SESSION['signup_email'] = $email;
    $_SESSION['signup_contact'] = $contact;
    $_SESSION['signup_city'] = $city;
 
    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $passwordPattern = "/^[A-Za-z0-9!@#$%^&*_-]{8,}$/";
    $contactPattern = "/^(?:\+92\s?|0)?3[0-9]{2}[- ]?[0-9]{7}$/";

    $check_email = "SELECT email FROM patients_info WHERE email = '$email'
    UNION
    SELECT email FROM doctors_info WHERE email = '$email'
    UNION
    SELECT email FROM admin_info WHERE email = '$email'";
    $email_result = mysqli_query($conn, $check_email);

    if ($age <= 17) {
        $_SESSION['age-error'] = 'You must be at least 18 years old.';
        header("location: signup.php");
        exit();
    }

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['email-error'] = 'Invalid email format.';
        header("location: signup.php");
        exit();

    }

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['email-error'] = 'An account with this email already exists. Please use a different email.';
        header("Location: signup.php"); 
        exit();
    }

    if (!preg_match($contactPattern, $contact)) {

        $_SESSION['contact-error'] = 'Invalid contact number.';
        header("location: signup.php");
        exit();

    }

    if (!preg_match($passwordPattern, $password)) {

        $_SESSION['password-error'] = 'Password must be atleast 8 characters long and can include letters, numbers and special characters.';
        header("location: signup.php");
        exit();

    }

    if ($password !== $c_password) {

        $_SESSION['confirm-error'] = 'Passwords do not match.';
        header("location: signup.php");
        exit();

    }

    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $query = "INSERT INTO `patients_info`(`first_name`, `last_name`, `age`, `email`, `contact`, `city`, `password`) VALUES ('$first','$last','$age','$email','$contact','$city','$password_hash')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['Signup'] = 'Account created succesfully!';
        header("location: login.php");
        exit;
    }


}
;
 
if (isset($_POST['login-btn'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = $_POST['password'];

    $_SESSION['log-email'] = $email;

    $query = "SELECT * FROM `admin_info` WHERE `email` = '$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password']) || $password === $row['password']) {

            $_SESSION['admin-email'] = $row['email'];
            header("Location: ../../admin/pages/index.php");
            exit();


        } else {
            $_SESSION['login-error-c'] = 'Invalid credentials! Please try again.';
            header("Location: login.php");
            exit();
        }
    }
    ;

    $query = "SELECT * FROM `patients_info` WHERE `email` = '$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password']) || $password === $row['password']) {

            $_SESSION['user-email'] = $row['email'];
            header("Location: ../../patient/pages/index.php");
            exit();


        } else {
            $_SESSION['login-error-c'] = 'Invalid credentials! Please try again.';
            header("Location: login.php");
            exit();
        }
    }
    ; 

    $query = "SELECT * FROM `doctors_info` WHERE `email` = '$email'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password']) || $password === $row['password']) {

            $_SESSION['doctor-login-email'] = $row['email'];
            header("Location: ../../doctor/pages/dashboard.php");
            exit();


        } else {
            $_SESSION['login-error-c'] = 'Invalid credentials! Please try again.';
            header("Location: login.php");
            exit();
        }
    }
    ;

    $_SESSION['login-error-c'] = 'Account not found!';
    header("Location: login.php");
    exit();

}
;

?>