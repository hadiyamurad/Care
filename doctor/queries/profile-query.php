<?php
session_start();
include '../../connection/connection.php';

if (isset($_POST['save-doctor'])) {
    $id = $_POST['id'];
    $first = mysqli_real_escape_string($conn, trim($_POST['first']));
    $last = mysqli_real_escape_string($conn, trim($_POST['last']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));
    $department = mysqli_real_escape_string($conn, trim($_POST['department']));
    $qual = mysqli_real_escape_string($conn, trim($_POST['qual']));
    $fees = mysqli_real_escape_string($conn, trim($_POST['fees']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $hospital = mysqli_real_escape_string($conn, trim($_POST['hospital']));
    $age = mysqli_real_escape_string($conn, trim($_POST['age']));

    if (empty($_POST['years'])) {
        $years = "NULL";
    } else {
        $years = "'".mysqli_real_escape_string($conn, trim($_POST['years']))."'";

    }

    if (empty($_POST['bio'])) {
        $bio = "NULL";
    } else {
        $bio = "'".mysqli_real_escape_string($conn, trim($_POST['bio']))."'";
    }

    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $contactPattern = "/^(?:\+92\s?|0)?3[0-9]{2}[- ]?[0-9]{7}$/";

    $check_email = "SELECT email FROM patients_info WHERE email = '$email'
    UNION
    SELECT email FROM doctors_info WHERE email = '$email' AND id != '$id'
    UNION
    SELECT email FROM admin_info WHERE email = '$email'";
    $email_result = mysqli_query($conn, $check_email);

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['save-doc-error'] = 'Invalid email format.';
        header("location: ../pages/edit-profile.php");
        exit();

    }

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['save-doc-error'] = 'An account with this email already exists. Please use a different email.';
        header("location: ../pages/edit-profile.php");
        exit();
    }

    if (!preg_match($contactPattern, $contact)) {

        $_SESSION['save-doc-error'] = 'Invalid contact number.';
        header("location: ../pages/edit-profile.php");
        exit();

    }

    if ($age <= 19) {
        $_SESSION['save-doc-error'] = 'Doctor must be at least 20 years old.';
        header("location: ../pages/edit-profile.php");
        exit();
    }

    $query = "UPDATE doctors_info SET 
                    First_name='$first',
                    last_name='$last',
                    department='$department',
                    qualification= '$qual',
                    fees='$fees',
                    contact='$contact',
                    email='$email',
                    city='$city',
                    hospital='$hospital',
                    age='$age',
                    experience=$years,
                    bio=$bio
                  WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['save-doc-success'] = "Doctor updated successfully!";
        header("Location: ../pages/profile.php");
        exit();
    } else {
        $_SESSION['save-doc-error'] = "Database error: " . mysqli_error($conn);
        header("location: ../pages/edit-profile.php");
        exit();
    }

} 
;

if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
    $id = $_POST['id'];
    $targetDir = "../../Assets/doctor-profile-pics/";

    // generate unique file name
    $fileName = time() . "_" . basename($_FILES['profile_pic']['name']);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetFile)) {
        // save filename in DB
        $query = "UPDATE doctors_info SET profile_pic = '$fileName' WHERE id = '$id'";
        if (mysqli_query($conn, $query)) {
            $_SESSION['save-doc-success'] = "Profile picture updated successfully!";
        } else {
            $_SESSION['save-doc-error'] = "Database error. Please try again.";
        }
    } else {
        $_SESSION['save-doc-error'] = "Failed to upload file.";
    }

    header("Location: ../pages/profile.php");
    exit;
}
;

if (isset($_POST['change-password'])) {
    $id = $_POST['id']; 
    $pass = $_POST['pass'];
    $n_pass = $_POST['n_pass'];
    $c_pass = $_POST['c_pass'];

    $passwordPattern = "/^[A-Za-z0-9!@#$%^&*_-]{8,}$/";

    $check_query = "SELECT * FROM `doctors_info` WHERE `id` = '$id'";
    $check_result = mysqli_query($conn, $check_query);
    $row = mysqli_fetch_assoc($check_result);

    if ($pass === $row['password']) {

        if (!preg_match($passwordPattern, $n_pass)) {

            $_SESSION['pass-doc-error'] = 'Password must be atleast 8 characters long and can include letters, numbers and special characters.';
            header("location: ../pages/profile.php#change-password");
            exit();

        }
        ;

        if ($n_pass === $c_pass) {
            $query = "UPDATE doctors_info SET password = '$n_pass' WHERE id = '$id'";
            $result = mysqli_query($conn, $query);

            if ($result) {
                $_SESSION['pass-doc-success'] = "Password updated successfully!";
                header('location: ../pages/profile.php#change-password');
                exit();
            } else {
                $_SESSION['pass-doc-error'] = "There was an error updating the password, please try again!";
                header('location: ../pages/profile.php#change-password');
                exit();
            }

        } else {
            $_SESSION['pass-doc-error'] = "New passwords don't match!";
            header('location: ../pages/profile.php#change-password');
            exit();
        }
    } else {
        $_SESSION['pass-doc-error'] = "Incorrect password!";
        header('location: ../pages/profile.php#change-password');
        exit();
    }

}
;

if(isset($_GET['logout'])){
   unset($_SESSION['doctor-login-email']);
   header('location: ../pages/dashboard.php');
   exit();
};


?>