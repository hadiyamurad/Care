<?php
session_start();
include '../../connection/connection.php';

if (isset($_POST['add-news-btn'])) {
    $title = $_POST['title'];
    $s_title = $_POST['s_title'];
    $date = $_POST['date'];
    $source = $_POST['source'];
    $news = $_POST['news'];
    $image = time() . "_" . basename($_FILES['image']['name']);
    $dir = '../../patient/assets/img/news/' . $image;
    $tmp_name = $_FILES['image']['tmp_name'];

    $check = "SELECT * FROM `medical_news` WHERE `title` = '$title'";
    $checkResult = mysqli_query($conn, $check);

    if (mysqli_num_rows($checkResult) > 0) {
        $_SESSION['news-error'] = 'This news is already added!';
        header('location: ../pages/add-news.php');
        exit();
    }

    $query = "INSERT INTO `medical_news`(`title`, `sub-title`, `date`, `source`, `news`, `image`) VALUES ('$title','$s_title','$date','$source','$news','$image')";
    $result = mysqli_query($conn, $query);

    if ($result) {
        move_uploaded_file($tmp_name, $dir);
        $_SESSION['news-success'] = 'News added successfully!';
        header('location: ../pages/news.php');
        exit();
    } else {
        $_SESSION['news-error'] = 'News not added. Try again!';
        header('location: ../pages/add-news.php');
        exit();
    }
}
;

if (isset($_POST['edit-news'])) {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $s_title = $_POST['s_title'];
    $date = $_POST['date'];
    $source = $_POST['source'];
    $news = $_POST['news'];
    $image = time() . "_" . basename($_FILES['image']['name']);
    $dir = '../../patient/assets/img/news/' . $image;
    $tmp_name = $_FILES['image']['tmp_name'];

    $check = "SELECT * FROM `medical_news` WHERE `title` = '$title' and id != '$id'";
    $checkResult = mysqli_query($conn, $check);

    if (mysqli_num_rows($checkResult) > 0) {
        $_SESSION['news-edit-error'] = 'That news is already added!';
        header("location: ../pages/edit-news.php?id=$id");
        exit();
    }

    $pic = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {

        if (move_uploaded_file($tmp_name, $dir)) {
            $pic = true;
        } else {
            $_SESSION['news-p-error'] = 'News picture could not be uploaded.';
            header("location: ../pages/edit-news.php?id=$id");
            exit();
        }
    }

    if ($pic) {
        $query = "UPDATE `medical_news` SET `title`='$title',`sub-title`='$s_title',`date`='$date',`source`='$source',`news`='$news',`image`='$image' WHERE `id` = '$id'";
    } else {
        $query = "UPDATE `medical_news` SET `title`='$title',`sub-title`='$s_title',`date`='$date',`source`='$source',`news`='$news' WHERE `id` = '$id'";
    }

    $result = mysqli_query($conn, $query);

    if ($result) {
        $_SESSION['news-success'] = 'News edited successfully!';
        header('location: ../pages/news.php');
        exit();
    } else {
        $_SESSION['news-edit-error'] = 'News not edited. Try again!';
        header("location: ../pages/edit-news.php?id=$id");
        exit();
    }


}
;

if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];

    $delete_query = "DELETE FROM `medical_news` WHERE id = '$delete_id'";
    $delete_result = mysqli_query($conn, $delete_query);

    if ($delete_result) {
        $_SESSION['news-success'] = "News deleted successfully!";
    } else {
        $_SESSION['news-d-error'] = "Failed to delete the city. Try again!";
    }

    header("Location: ../pages/news.php");
    exit();
}
;


?>