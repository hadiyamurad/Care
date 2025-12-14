<?php
session_start();
include '../../connection/connection.php';

if (isset($_POST['save-patient'])) {
    $id = $_POST['id'];
    $first = mysqli_real_escape_string($conn, trim($_POST['first']));
    $last = mysqli_real_escape_string($conn, trim($_POST['last']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));
    $city = mysqli_real_escape_string($conn, trim($_POST['city']));
    $age = mysqli_real_escape_string($conn, trim($_POST['age']));

    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $contactPattern = "/^(?:\+92\s?|0)?3[0-9]{2}[- ]?[0-9]{7}$/";

    $check_email = "SELECT email FROM patients_info WHERE email = '$email' AND id != '$id'
    UNION
    SELECT email FROM doctors_info WHERE email = '$email'
    UNION
    SELECT email FROM admin_info WHERE email = '$email'";
    $email_result = mysqli_query($conn, $check_email);


    if ($age <= 17) {
        $_SESSION['edit-pat-error'] = 'You must be at least 18 years old.';
        header("location: ../pages/edit-profile.php");
        exit();
    }

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['edit-pat-error'] = 'Invalid email format.';
        header("location: ../pages/edit-profile.php");
        exit();

    }

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['edit-pat-error'] = 'An account with this email already exists. Please use a different email.';
        header("location: ../pages/edit-profile.php");
        exit();
    }

    if (!preg_match($contactPattern, $contact)) {

        $_SESSION['edit-pat-error'] = 'Invalid contact number.';
        header("location: ../pages/edit-profile.php");
        exit();

    }

    $query = "UPDATE `patients_info` SET `first_name`='$first',`last_name`='$last',`age`='$age',`email`='$email',`contact`='$contact',`city`='$city' WHERE `id` = '$id'";

    if (mysqli_query($conn, $query)) {
        $_SESSION['pat-success'] = "Doctor updated successfully!";
        header("Location: ../pages/profile.php");
        exit();
    } else {
        $_SESSION['edit-pat-error'] = "Database error: " . mysqli_error($conn);
        header("location: ../pages/edit-profile.php");
        exit();
    }

}
;

if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
    $id = $_POST['id'];
    $targetDir = "../../Assets/patient-profile-pics/";

    // generate unique file name
    $fileName = time() . "_" . basename($_FILES['profile_pic']['name']);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetFile)) {
        // save filename in DB
        $query = "UPDATE patients_info SET profile_pic = '$fileName' WHERE id = '$id'";
        if (mysqli_query($conn, $query)) {
            $_SESSION['pat-success'] = "Profile picture updated successfully!";
        } else {
            $_SESSION['pic-pat-error'] = "Database error. Please try again.";
        }
    } else {
        $_SESSION['pic-pat-error'] = "Failed to upload file.";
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

    $check_query = "SELECT * FROM `patients_info` WHERE `id` = '$id'";
    $check_result = mysqli_query($conn, $check_query);
    $row = mysqli_fetch_assoc($check_result); 

    if (password_verify($pass, $row['password'])) {

        if (!preg_match($passwordPattern, $n_pass)) {

            $_SESSION['pass-pat-error'] = 'Password must be atleast 8 characters long and can include letters, numbers and special characters.';
            header("location: ../pages/profile.php#change-pass");
            exit();

        }
        ;

        if ($n_pass === $c_pass) {

            $hashedPassword = password_hash($n_pass, PASSWORD_DEFAULT);
            $query = "UPDATE patients_info SET password = '$hashedPassword' WHERE id = '$id'";
            $result = mysqli_query($conn, $query);

            if ($result) {
                $_SESSION['pat-success'] = "Password updated successfully!";
                header('location: ../pages/profile.php');
                exit();
            } else {
                $_SESSION['pass-pat-error'] = "There was an error updating the password, please try again!";
                header('location: ../pages/profile.php#change-pass');
                exit();
            }

        } else {
            $_SESSION['pass-pat-error'] = "New passwords don't match!";
            header('location: ../pages/profile.php#change-pass');
            exit();
        }
    } else {
        $_SESSION['pass-pat-error'] = "Incorrect password!";
        header('location: ../pages/profile.php#change-pass');
        exit();
    }

}
;

if(isset($_POST['logout-patient'])){
  unset($_SESSION['user-email']);
  header('location: ../pages/index.php');
  exit();
}
;

?>