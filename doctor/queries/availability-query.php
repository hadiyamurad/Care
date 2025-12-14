<?php
session_start();
include '../../connection/connection.php';
$doctor_email = $_SESSION['doctor-login-email'];
$query = "SELECT * FROM `doctors_info` WHERE `email` = '$doctor_email'";
$result = mysqli_query($conn, $query); 
$row = mysqli_fetch_assoc($result);
$doctor_id = $row['id'];

date_default_timezone_set('Asia/Karachi');

if (isset($_POST['available-btn'])) {

    $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    $errors = [];

    foreach ($days as $day) {
        if (!empty($_POST['start'][$day]) && !empty($_POST['end'][$day])) {
            $start_times = $_POST['start'][$day];
            $end_times = $_POST['end'][$day];

            foreach ($start_times as $i => $start) {
                $end = $end_times[$i];

                if ($start && $end && strtotime($start) >= strtotime($end)) {
                    $errors[] = "On $day, start time must be less than end time.";
                }
            }
        }
    }

    if (!empty($errors)) {
        $_SESSION['avail-error'] = implode("<br>", $errors);
        header("Location: ../pages/availability.php");
        exit();
    }

    foreach ($days as $day) {
        $delete = "DELETE FROM doctor_availability WHERE doctor_id='$doctor_id' AND day_of_week='$day'";
        mysqli_query($conn, $delete);

        if (!empty($_POST['start'][$day]) && !empty($_POST['end'][$day])) {
            $start_times = $_POST['start'][$day];
            $end_times = $_POST['end'][$day];

            foreach ($start_times as $i => $start) {
                $end = $end_times[$i];

                if ($start && $end) {
                    $query = "INSERT INTO doctor_availability (doctor_id, day_of_week, start_time, end_time) VALUES ('$doctor_id', '$day', '$start', '$end') ON DUPLICATE KEY UPDATE start_time=VALUES(start_time), end_time=VALUES(end_time)";
                    mysqli_query($conn, $query);
                }
            }
        }
    }

    $_SESSION['avail-success'] = 'Availability added!';
    header("Location: ../pages/availability.php#availability");
    exit();
}
;

if (isset($_GET['avai_id'])) {
    $id = $_GET['avai_id'];

    $query = "DELETE FROM doctor_availability WHERE id='$id' AND doctor_id='$doctor_id'";
    mysqli_query($conn, $query);

    $_SESSION['avail-success'] = 'Availability deleted!';
    header("Location: ../pages/availability.php");
    exit();
}
;

if (isset($_POST['exception-btn'])) {
    $date = $_POST['exception_date'];
    $type = $_POST['exception_type'];
    $note = "";

    if ($type === "not_available") {
        $is_available = 0;
        $start_time = "00:00:00";
        $end_time = "00:00:00";
        $note = "Doctor not available";
    } else {
        $is_available = 1;
        $start_time = $_POST['start_time'];
        $end_time = $_POST['end_time'];
        $note = "Custom working hours";

        if ($date == date("Y-m-d")) {
            if (strtotime($start_time) <= strtotime(date("H:i"))) {
                $_SESSION['exc-doc-error'] = "Start time must be in the future for today.";
                header("Location: ../pages/exception.php");
                exit();
            }
        }

        if (strtotime($start_time) >= strtotime($end_time)) {
            $_SESSION['exc-doc-error'] = "Start time must be less than end time.";
            header("Location: ../pages/exception.php");
            exit();
        }
    }

    if ($type === "not_available") {
        $check = "SELECT * FROM doctor_exceptions 
                  WHERE doctor_id='$doctor_id' AND exception_date='$date'";
        $res = mysqli_query($conn, $check);
        if (mysqli_num_rows($res) > 0) {
            $_SESSION['exc-doc-error'] = "Cannot mark as not available. Exceptions already exist on this date.";
            header("Location: ../pages/exception.php");
            exit();
        }
    } else {
        $check = "SELECT * FROM doctor_exceptions 
                  WHERE doctor_id='$doctor_id' 
                  AND exception_date='$date' 
                  AND start_time='00:00:00' 
                  AND end_time='00:00:00'";
        $res = mysqli_query($conn, $check);
        if (mysqli_num_rows($res) > 0) {
            $_SESSION['exc-doc-error'] = "Cannot add working hours. Doctor is marked as not available for this date.";
            header("Location: ../pages/exception.php");
            exit();
        }
    }

    $query = "INSERT INTO doctor_exceptions 
                (doctor_id, exception_date, start_time, end_time, is_available, note)
              VALUES (
                '$doctor_id',
                '$date',
                '$start_time',
                '$end_time',
                '$is_available',
                '$note'
              )
              ON DUPLICATE KEY UPDATE 
                start_time=VALUES(start_time), 
                end_time=VALUES(end_time), 
                is_available=VALUES(is_available), 
                note=VALUES(note)";

    mysqli_query($conn, $query);

    $_SESSION['exc-doc-success'] = "Exception date added!";
    header("Location: ../pages/exception.php#exception");
    exit(); 
}
;

if (isset($_GET['exc_id'])) {
    $id = $_GET['exc_id'];

    $query = "DELETE FROM doctor_exceptions WHERE id='$id' AND doctor_id='$doctor_id'";
    mysqli_query($conn, $query);

    $_SESSION['exc-doc-success'] = 'Exception date deleted!';
    header("Location: ../pages/exception.php#exception");
    exit();
}
;


?>