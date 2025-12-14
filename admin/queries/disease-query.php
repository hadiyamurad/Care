<?php
session_start();
include '../../connection/connection.php';

if (isset($_POST['add-disease'])) {
    $name = $_POST['name']; 
    $description = $_POST['description'];
    $preventions = $_POST['preventions'];
    $symptoms = $_POST['symptoms'];
    $cure = $_POST['cure']; 
    $cause = $_POST['cause'];
    $doctor = $_POST['doctor'];

    $check = "SELECT * FROM `diseases` WHERE `name` = '$name'";
    $checkResult = mysqli_query($conn, $check);

    if(mysqli_num_rows($checkResult) > 0){
        $_SESSION['disease-error'] = 'This disease is already added!';
        header('location: ../pages/add-disease.php');
        exit();
    }

    $query = "INSERT INTO `diseases`(`name`, `description`, `symptoms`, `prevention`, `cure`,`causes`,`see_doctor`) VALUES ('$name','$description','$preventions','$symptoms','$cure','$cause','$doctor')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['disease-success'] = 'Disease added successfully!';
        header('location: ../pages/diseases.php');
        exit();
    } else {
        $_SESSION['disease-error'] = 'Disease not added. Try again!';
        header('location: ../pages/add-disease.php');
        exit();
    }
}
;

if(isset($_POST['edit-disease'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $symptoms = $_POST['symptoms'];
    $preventions = $_POST['preventions'];
    $cure = $_POST['cure'];
    $cause = $_POST['cause'];
    $doctor = $_POST['doctor'];

    $check = "SELECT * FROM `diseases` WHERE `name` = '$name' and id != '$id'";
    $checkResult = mysqli_query($conn, $check);

    if(mysqli_num_rows($checkResult) > 0){
        $_SESSION['disease-edit-error'] = 'That disease is already added!';
        header("location: ../pages/edit-disease.php?id=$id");
        exit();
    }

    $query = "UPDATE `diseases` SET `name`='$name',`description`='$description',`symptoms`='$symptoms',`prevention`='$preventions',`cure`='$cure',`causes`='$cause',`see_doctor`='$doctor' WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['disease-success'] = 'Disease edited successfully!';
        header('location: ../pages/diseases.php');
        exit();
    } else {
        $_SESSION['disease-edit-error'] = 'Disease not edited. Try again!';
        header("location: ../pages/edit-disease.php?id=$id");
        exit();
    }


};

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $delete_query = "DELETE FROM `diseases` WHERE id = '$delete_id'";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        $_SESSION['disease-success'] = "Disease deleted successfully!";
    } else {
        $_SESSION['disease-d-error'] = "Failed to delete the city. Try again!";
    }

    header("Location: ../pages/diseases.php");
    exit();
}
;


?>