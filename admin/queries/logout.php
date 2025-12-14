<?php
 
session_start();

if (isset($_GET['logout'])) {
    unset($_SESSION['admin-email']);
    header('location: ../pages/index.php');
    exit();
}
;

?>