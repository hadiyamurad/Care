<?php
session_start();
include '../../connection/connection.php';

if (isset($_POST['add-city'])) {
    $name = $_POST['name'];

    $check = "SELECT * FROM `cities` WHERE `city_name` = '$name'";
    $checkResult = mysqli_query($conn, $check);

    if (mysqli_num_rows($checkResult) > 0) {
        $_SESSION['city-error'] = 'That city is already added!';
        header('location: ../pages/add-city.php');
        exit();
    }

    $query = "INSERT INTO `cities`(`city_name`) VALUES ('$name')";
    $result = mysqli_query($conn, $query);


    if ($result) {
        $_SESSION['city-success'] = 'City added successfully!';
        header('location: ../pages/cities.php');
        exit();
    } else {
        $_SESSION['city-error'] = 'City not added. Try again!';
        header('location: ../pages/add-city.php');
        exit();
    }
}
;

if (isset($_POST['edit-city'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];

    $check = "SELECT * FROM `cities` WHERE `city_name` = '$name' AND `id` != '$id'";
    $checkResult = mysqli_query($conn, $check);

    if (mysqli_num_rows($checkResult) > 0) {
        $_SESSION['city-edit-error'] = 'That city is already added!';
        header("location: ../pages/edit-city.php?id=$id");
        exit();
    }

    $query = "UPDATE `cities` SET `city_name`= '$name' WHERE `id` = '$id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['city-success'] = 'City edited successfully!';
        header('location: ../pages/cities.php');
        exit();
    } else {
        $_SESSION['city-edit-error'] = 'City not added. Try again!';
        header("location: ../pages/edit-city.php?id=$id");
        exit();
    }
}
;

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $delete_query = "DELETE FROM `cities` WHERE id = '$delete_id'";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        $_SESSION['city-success'] = "City deleted successfully!";
    } else {
        $_SESSION['city-error'] = "Failed to delete the city. Try again!";
    }

    header("Location: ../pages/cities.php");
    exit();
}
;

?>