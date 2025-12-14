<?php
session_start();
include '../../connection/connection.php';

if (isset($_POST['update_patient'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $contact = $_POST['contact']; 
    $email = $_POST['email'];
    $city = $_POST['city'];
    $age = $_POST['age'];
    $id = $_POST['id'];

    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $contactPattern = "/^(?:\+92\s?|0)?3[0-9]{2}[- ]?[0-9]{7}$/";

    $check_email = "SELECT email FROM patients_info WHERE email = '$email' AND id != '$id'
    UNION
    SELECT email FROM doctors_info WHERE email = '$email'
    UNION
    SELECT email FROM admin_info WHERE email = '$email'";
    $email_result = mysqli_query($conn, $check_email);

    if ($age <= 17) {
        $_SESSION['patient-error'] = 'Patient must be at least 18 years old.';
        header("location: ../pages/edit-patient.php?id=$id");
        exit();
    }

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['patient-error'] = 'Invalid email format.';
        header("location: ../pages/edit-patient.php?id=$id");
        exit();

    }

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['patient-error'] = 'An account with this email already exists. Please use a different email.';
        header("location: ../pages/edit-patient.php?id=$id");
        exit();
    }

    if (!preg_match($contactPattern, $contact)) {

        $_SESSION['patient-error'] = 'Invalid contact number.';
        header("location: ../pages/edit-patient.php?id=$id");
        exit();

    }

    $pic_name = null;
    if (isset($_FILES['pic']) && $_FILES['pic']['error'] === UPLOAD_ERR_OK) {
        $pic_tmp = $_FILES['pic']['tmp_name'];
        $pic_name = time() . "_" . basename($_FILES['pic']['name']); // unique filename
        $upload_dir = "../../Assets/patient-profile-pics/" . $pic_name; 

        if (move_uploaded_file($pic_tmp, $upload_dir)) {
            // file moved successfully
        } else {
            $_SESSION['patient-error'] = 'Profile picture could not be uploaded.';
            header("location: ../pages/edit-patient.php?id=$id");
            exit();
        }
    }

    if ($pic_name) {
        $query = "UPDATE `patients_info` 
                    SET first_name='$first_name', last_name='$last_name', 
                        contact='$contact', email='$email', 
                        city='$city', age='$age', profile_pic='$pic_name'
                  WHERE id='$id'";
    } else {
        $query = "UPDATE `patients_info` 
                    SET first_name='$first_name', last_name='$last_name', 
                        contact='$contact', email='$email', 
                        city='$city', age='$age'
                  WHERE id='$id'";
    }

    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['patient-success'] = 'Patient info edited successfully!';
        header('location: ../pages/patients.php');
        exit();
    } else {
        $_SESSION['patient-error'] = 'Patient info is not edited. Try again!';
        header("location: ../pages/edit-patient.php?id=$id");
        exit();
    }
};

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $delete_query = "DELETE FROM `patients_info` WHERE id = '$delete_id'";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        $_SESSION['patient-success'] = "Patient deleted successfully!";
    } else {
        $_SESSION['patient-error'] = "Failed to delete the patient. Try again!";
    }

    header("Location: ../pages/patients.php");
    exit();
}
;

?>