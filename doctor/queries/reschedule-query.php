<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../../phpmailer/Exception.php';
require '../../phpmailer/PHPMailer.php';
require '../../phpmailer/SMTP.php';

include '../../connection/connection.php';
$doctor_email = $_SESSION['doctor-login-email'];
$query = "SELECT * FROM `doctors_info` WHERE `email` = '$doctor_email'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
$doctor_id = $row['id'];
$doctor_name = $row['First_name'] . ' ' . $row['last_name'];

$appointment_id = isset($_POST['appointment_id']) ? $_POST['appointment_id'] : 0;

date_default_timezone_set('Asia/Karachi');

if (isset($_POST['getSlots'])) {
    $date = $_POST['date'];
    $dayOfWeek = date('l', strtotime($date));
    $slots = [];
    $options = "<option value='' selected hidden>Select Time Slot</option>";

    $exception_sql = "SELECT * FROM doctor_exceptions WHERE doctor_id='$doctor_id' AND exception_date='$date'";
    $exception_res = mysqli_query($conn, $exception_sql);

    if (mysqli_num_rows($exception_res) > 0) {
        $row = mysqli_fetch_assoc($exception_res);
        $start = strtotime($row['start_time']); 
        $end = strtotime($row['end_time']);
    } else {
        $avail_sql = "SELECT * FROM doctor_availability WHERE doctor_id='$doctor_id' AND day_of_week='$dayOfWeek'";
        $avail_res = mysqli_query($conn, $avail_sql);
        if (mysqli_num_rows($avail_res) > 0) {
            $row = mysqli_fetch_assoc($avail_res);
            $start = strtotime($row['start_time']);
            $end = strtotime($row['end_time']);
        } else {
            $options .= '<option value="" disabled>No slots available</option>';
            echo $options;
            exit();
        }
    }

    $interval = 30 * 60; // 30 minutes
    for ($time = $start; $time + $interval <= $end; $time += $interval) {
        $slots[] = date('H:i:s', $time);
    }

    $booked_sql = "SELECT appointment_time FROM appointments WHERE doctor_id='$doctor_id' AND appointment_date='$date' AND id != '$appointment_id'";
    $booked_res = mysqli_query($conn, $booked_sql);
    $booked = [];
    while ($b = mysqli_fetch_assoc($booked_res)) {
        $booked[] = $b['appointment_time'];
    }

    $current_slot = "";
    if ($appointment_id > 0) {
        $current_app_sql = "SELECT appointment_time FROM appointments WHERE id='$appointment_id'";
        $current_app_res = mysqli_query($conn, $current_app_sql);
        if ($current_app_res && mysqli_num_rows($current_app_res) > 0) {
            $current_app = mysqli_fetch_assoc($current_app_res);
            $current_slot = $current_app['appointment_time'];
        }
    }

    $available_slots = array_diff($slots, $booked);

    if (empty($available_slots)) {
        $options .= '<option value="" disabled>No slots available</option>';
    } else {
        foreach ($available_slots as $slot) {
            $selected = ($slot == $current_slot) ? "selected" : "";
            $options .= "<option value='$slot' $selected>$slot</option>";
        }
    }

    echo $options;
    exit();
}

//     $date = $_POST['date'];
//     $dayOfWeek = date('l', strtotime($date));
//     $slots = [];
//     $options = "<option value='' selected hidden>Select Time Slot</option>";


//     $exception_sql = "SELECT * FROM doctor_exceptions WHERE doctor_id='$doctor_id' AND exception_date='$date'";
//     $exception_res = mysqli_query($conn, $exception_sql);

//     if (mysqli_num_rows($exception_res) > 0) {
//         $row = mysqli_fetch_assoc($exception_res);
//         $start = strtotime($row['start_time']);
//         $end = strtotime($row['end_time']);
//     } else {
     
//         $avail_sql = "SELECT * FROM doctor_availability WHERE doctor_id='$doctor_id' AND day_of_week='$dayOfWeek'";
//         $avail_res = mysqli_query($conn, $avail_sql);
//         if (mysqli_num_rows($avail_res) > 0) {
//             $row = mysqli_fetch_assoc($avail_res);
//             $start = strtotime($row['start_time']);
//             $end = strtotime($row['end_time']);
//         } else {
           
//             $options .= '<option value="" disabled>No slots available</option>';
//             echo $options;
//             exit();
//         }
//     }

//     $interval = 30 * 60; // 30 minutes in seconds
//     for ($time = $start; $time + $interval <= $end; $time += $interval) {
//         $slots[] = date('H:i:s', $time);
//     }

//     $booked_sql = "SELECT appointment_time FROM appointments WHERE doctor_id='$doctor_id' AND appointment_date='$date' AND id != '$appointment_id'";
//     $booked_res = mysqli_query($conn, $booked_sql);
//     $booked = [];
//     while ($b = mysqli_fetch_assoc($booked_res)) {
//         $booked[] = $b['appointment_time'];
//     }

//     $available_slots = array_diff($slots, $booked);

//     if (empty($available_slots)) {
//         $options .= '<option value="" disabled>No slots available</option>';
//     } else {
//         $current_app_sql = "SELECT appointment_time FROM appointments WHERE id='$appointment_id'";
//         $current_app_res = mysqli_query($conn, $current_app_sql);
//         $current_app = mysqli_fetch_assoc($current_app_res);
//         $current_slot = $current_app['appointment_time'];

//         foreach ($available_slots as $slot) {
//             $selected = ($slot == $current_slot) ? "selected" : "";
//             $options .= "<option value='$slot' $selected>$slot</option>";
//         }
//     }

//     echo $options;
//     exit();
// }
// ;

if (isset($_POST['reschedule-btn'])) {
    $name = $_POST['patient_name'];
    $email = $_POST['patient_email'];
    $date = $_POST['date'];
    $slot = $_POST['slot'];
    $app_id = $_POST['app_id'];
    if (empty($_POST['reason'])) {
        $reason = "No reason provided";
    } else {
        $reason = $_POST['reason'];
    }

    $update_sql = "UPDATE appointments 
                   SET appointment_date = '$date',
                       appointment_time = '$slot',
                       status = 'rescheduled'
                   WHERE id = '$app_id'";

    if (mysqli_query($conn, $update_sql)) {
        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'care.group321@gmail.com'; 
            $mail->Password = 'jiqk xqaf ewar hiwf';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            // Recipients
            $mail->setFrom('care.group321@gmail.com', 'Care');
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = "Appointment Rescheduled";
            $mail->Body = "
                <p>Dear $name,</p>
                <p>Your appointment with <b>Dr.$doctor_name</b> has been <b>rescheduled</b>.</p>
                <p><b>Date:</b> " . date("M d, Y", strtotime($date)) . "<br>
                   <b>Time:</b> " . date("h:i A", strtotime($slot)) . "</p>
                <p><b>Reason:</b> $reason</p>
                <p>Thank you,<br>Care</p>
            ";

            $mail->send();
        } catch (Exception $e) {
    
            error_log("Mailer Error: {$mail->ErrorInfo}");
        }

        $_SESSION['appointment-docdash-success'] = "Appointment has been rescheduled successfully!";
        header("Location: ../pages/appointments.php");
        exit();
    } else {
        $_SESSION['appointment-docdash-error'] = "Error rescheduling appointment: " . mysqli_error($conn);
        header("Location: ../pages/appointments.php");
        exit();
    }
}
;


?>