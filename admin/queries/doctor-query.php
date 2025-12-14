<?php
session_start();
include '../../connection/connection.php';

if (isset($_POST['add_doctor'])) {
    $first = $_POST['first_name']; 
    $last = $_POST['last_name'];
    $department = $_POST['department'];
    $fees = $_POST['fees']; 
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $hospital = $_POST['hospital'];
    $age = $_POST['age'];
    $qual = $_POST['qual'];
    $password = $_POST['password'];
    $c_password = $_POST['c_password'];
    $image = time() . "_" . basename($_FILES['profile']['name']);
    $tmp_name = $_FILES['profile']['tmp_name'];

    if (empty($_POST['years'])) {
        $years = "NULL";
    } else {
        $years = "'".$_POST['years']."'";
    }

    $_SESSION['doctor-first'] = $first;
    $_SESSION['doctor-last'] = $last;
    $_SESSION['doctor-department'] = $department;
    $_SESSION['doctor-fees'] = $fees;
    $_SESSION['doctor-contact'] = $contact;
    $_SESSION['add-doctor-email'] = $email;
    $_SESSION['doctor-city'] = $city;
    $_SESSION['doctor-hospital'] = $hospital;
    $_SESSION['doctor-age'] = $age;
    $_SESSION['doctor-year'] = $years;
    $_SESSION['doctor-qual'] = $qual;


    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $passwordPattern = "/^[A-Za-z0-9!@#$%^&*_-]{8,}$/";
    $contactPattern = "/^(?:\+92\s?|0)?3[0-9]{2}[- ]?[0-9]{7}$/";

    $check_email = "SELECT email FROM patients_info WHERE email = '$email'
    UNION
    SELECT email FROM doctors_info WHERE email = '$email'
    UNION
    SELECT email FROM admin_info WHERE email = '$email'";
    $email_result = mysqli_query($conn, $check_email);

    if (!preg_match($contactPattern, $contact)) {

        $_SESSION['doctor-error'] = 'Invalid contact number.';
        header("location: ../pages/add-doctor.php");
        exit();

    }
    ;

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['doctor-error'] = 'Invalid email format.';
        header("location: ../pages/add-doctor.php");
        exit();

    }
    ;

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['doctor-error'] = 'An account with this email already exists. Please use a different email.';
        header("Location: ../pages/add-doctor.php");
        exit();
    }

    if ($age <= 19) {
        $_SESSION['doctor-error'] = 'You must be at least 20 years old.';
        header("location: ../pages/add-doctor.php");
        exit();
    }
    ;

    if (!preg_match($passwordPattern, $password)) {

        $_SESSION['doctor-error'] = 'Password must be atleast 8 characters long and can include letters, numbers and special characters.';
        header("location: ../pages/add-doctor.php");
        exit();

    }
    ;

    if ($password !== $c_password) {
        $_SESSION['doctor-error'] = "Passwords don't match!";
        header("location: ../pages/add-doctor.php");
        exit();
    }

    $query = "INSERT INTO `doctors_info`(`First_name`, `last_name`, `department`,`qualification`, `fees`, `contact`, `email`, `city`, `hospital`, `age`, `experience`, `password`, `profile_pic`) VALUES ('$first','$last','$department','$qual','$fees','$contact','$email','$city','$hospital','$age',$years,'$password','$image')";
    $result = mysqli_query($conn, $query);

    $directory = '../../Assets/doctor-profile-pics/' . basename($image);

    if ($result) {
        move_uploaded_file($tmp_name, $directory);
        $_SESSION['doctor-success'] = 'Doctor added successfully!';
        header('location: ../pages/doctors.php');
        exit();
    }

}
;

if (isset($_POST['update_doctor'])) {
    $id = $_POST['id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $department = $_POST['department'];
    $fees = $_POST['fees'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $city = $_POST['city'];
    $hospital = $_POST['hospital'];
    $age = $_POST['age'];
    $qual = $_POST['qual'];

    if (empty($_POST['years'])) {
        $years = "NULL";
    } else {
        $years = $_POST['years']; 
    }

    $cur_password = $_POST['cur_password'];
    $new_password = $_POST['password'];
    $confirm_password = $_POST['c_password'];

    $emailPattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/i";
    $contactPattern = "/^(?:\+92\s?|0)?3[0-9]{2}[- ]?[0-9]{7}$/";
    $passwordPattern = "/^[A-Za-z0-9!@#$%^&*_-]{8,}$/";

    $check_email = "SELECT email FROM patients_info WHERE email = '$email'
    UNION
    SELECT email FROM doctors_info WHERE email = '$email' AND id != '$id'
    UNION
    SELECT email FROM admin_info WHERE email = '$email'";
    $email_result = mysqli_query($conn, $check_email);

    $check_pass = "SELECT * FROM `doctors_info` WHERE `id` = '$id'";
    $pass_result = mysqli_query($conn, $check_pass);
    $row_pass = mysqli_fetch_assoc($pass_result);

    if ($age <= 19) {
        $_SESSION['doctor-p-error'] = 'Doctor must be at least 20 years old.';
        header("location: ../pages/edit-doctor.php?id=$id");
        exit();
    }

    if (!preg_match($emailPattern, $email)) {

        $_SESSION['doctor-p-error'] = 'Invalid email format.';
        header("location: ../pages/edit-doctor.php?id=$id");
        exit();

    }

    if (mysqli_num_rows($email_result) > 0) {
        $_SESSION['doctor-p-error'] = 'An account with this email already exists. Please use a different email.';
        header("location: ../pages/edit-doctor.php?id=$id");
        exit();
    }

    if (!preg_match($contactPattern, $contact)) {

        $_SESSION['doctor-p-error'] = 'Invalid contact number.';
        header("location: ../pages/edit-doctor.php?id=$id");
        exit();

    }

    if (!empty($cur_password) || !empty($new_password) || !empty($confirm_password)) {
        if($cur_password != $row_pass['password']){
            $_SESSION['doctor-p-error'] = 'Incorrect password!';
            header("location: ../pages/edit-doctor.php?id=$id");
            exit();
        }

        if (!preg_match($passwordPattern, $new_password)) {
            $_SESSION['doctor-p-error'] = 'Password must be at least 8 characters long and can include letters, numbers and special characters.';
            header("location: ../pages/edit-doctor.php?id=$id");
            exit();
        }
        if ($new_password !== $confirm_password) {
            $_SESSION['doctor-p-error'] = 'New passwords do not match!';
            header("location: ../pages/edit-doctor.php?id=$id");
            exit();
        }
        $final_password = $new_password; 
    } else {
        $query_pass = "SELECT password FROM doctors_info WHERE id='$id'";
        $result_pass = mysqli_query($conn, $query_pass);
        $row_pass = mysqli_fetch_assoc($result_pass);
        $final_password = $row_pass['password']; 
    }

    $pic = null;
    if (isset($_FILES['pic']) && $_FILES['pic']['error'] === UPLOAD_ERR_OK) {

        $pic_tmp = $_FILES['pic']['tmp_name'];
        $pic_name = time() . "_" . basename($_FILES['pic']['name']); 
        $upload_dir = "../../Assets/doctor-profile-pics/" . $pic_name;

        if (move_uploaded_file($pic_tmp, $upload_dir)) {
            $pic = true;
        } else {
            $_SESSION['doctor-p-error'] = 'Profile picture could not be uploaded.';
            header("location: ../pages/edit-doctor.php?id=$id");
            exit();
        }
    }

   
    if ($pic) {
        $query = "UPDATE doctors_info SET 
                    First_name='$first_name',
                    last_name='$last_name',
                    department='$department',
                    qualification='$qual',
                    fees='$fees',
                    contact='$contact',
                    email='$email',
                    city='$city',
                    hospital='$hospital', 
                    age='$age',
                    experience='$years',
                    password='$final_password',
                    profile_pic='$pic_name'
                  WHERE id='$id'";
    } else {
        $query = "UPDATE doctors_info SET 
                    First_name='$first_name',
                    last_name='$last_name',
                    department='$department',
                    qualification='$qual',
                    fees='$fees',
                    contact='$contact',
                    email='$email',
                    city='$city',
                    hospital='$hospital',
                    age='$age',
                    experience='$years',
                    password='$final_password'
                  WHERE id='$id'";
    }

    if (mysqli_query($conn, $query)) {
        $_SESSION['doctor-success'] = "Doctor updated successfully!";
        header("Location: ../pages/doctors.php");
        exit();
    } else {
        $_SESSION['doctor-p-error'] = "Database error: " . mysqli_error($conn);
        header("Location: ../pages/edit-doctor.php?id=$id");
        exit();
    }
}
;

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $delete_query = "DELETE FROM `doctors_info` WHERE id = '$delete_id'";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        $_SESSION['doctor-success'] = "Doctor deleted successfully!";
    } else {
        $_SESSION['doctor-error'] = "Failed to delete doctor. Try again!";
    }

    header("Location: ../pages/doctors.php");
    exit();
}
;

?>