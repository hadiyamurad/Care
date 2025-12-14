<?php
session_start();
include '../../connection/connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require '../../phpmailer/Exception.php';
require '../../phpmailer/PHPMailer.php';
require '../../phpmailer/SMTP.php';

function sendAppointmentMail($to, $patientName, $status, $doctorName, $date = null, $time = null)
{
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'care.group321@gmail.com';
        $mail->Password = 'jiqk xqaf ewar hiwf';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom('care.group321@gmail.com', 'Care');
        $mail->addAddress($to, $patientName);

        $mail->isHTML(true);
        $mail->Subject = "Appointment " . ucfirst($status);
        if ($status === 'confirmed') {
            $mail->Body = "Dear <b>$patientName</b>,<br><br>
                           Your appointment with <b>Dr. $doctorName</b> has been <b>confirmed</b>.<br>
                           <b>Date:</b> " . date("M d, Y", strtotime($date)) . "<br>
                           <b>Time:</b> " . date("h:i A", strtotime($time)) . "<br><br>
                           Please be on time.<br><br>
                           Regards,<br>Care";
        } elseif ($status === 'cancelled') {
            $mail->Body = "Dear <b>$patientName</b>,<br><br>
                           Unfortunately, your appointment with <b>Dr. $doctorName</b> on <b>" . date("M d, Y", strtotime($date)) . "</b> at <b>" . date("h:i A", strtotime($time)) . "</b> has been <b>cancelled</b>.<br><br>
                           We kindly request you to <b>reschedule</b> at your earliest convenience.<br><br>
                           Regards,<br>Care";
        }

        $mail->send();
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
    }
}

if (isset($_GET['accept'])) {
    $appointment_id = $_GET['accept'];

    $query = "UPDATE appointments SET status = 'confirmed' WHERE id = '$appointment_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $patientQuery = "SELECT a.patient_name, a.patient_email, a.appointment_date, a.appointment_time,CONCAT(d.First_name, ' ', d.last_name) AS doctor_name FROM appointments a JOIN doctors_info d ON a.doctor_id = d.id WHERE a.id = '$appointment_id'";
        $patientRes = mysqli_query($conn, $patientQuery);
        if ($patientRow = mysqli_fetch_assoc($patientRes)) {
            sendAppointmentMail(
                $patientRow['patient_email'],
                $patientRow['patient_name'],
                'confirmed',
                $patientRow['doctor_name'],
                $patientRow['appointment_date'],
                $patientRow['appointment_time']
            );
        }

        $_SESSION['appointment-docdash-success'] = "Appointment accepted successfully.";
        header("Location: ../pages/appointments.php");
        exit();
    } else {
        $_SESSION['appointment-docdash-error'] = "Appointment not accepted! Please try again.";
        header("Location: ../pages/appointments.php");
        exit();
    }

}

if (isset($_GET['decline'])) {
    $appointment_id = $_GET['decline'];

    $query = "UPDATE appointments SET status = 'cancelled' WHERE id = '$appointment_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        $patientQuery = "SELECT a.patient_name, a.patient_email, a.appointment_date, a.appointment_time,
                                CONCAT(d.First_name, ' ', d.last_name) AS doctor_name
                         FROM appointments a
                         JOIN doctors_info d ON a.doctor_id = d.id
                         WHERE a.id = '$appointment_id'";
        $patientRes = mysqli_query($conn, $patientQuery);
        if ($patientRow = mysqli_fetch_assoc($patientRes)) {
            sendAppointmentMail(
                $patientRow['patient_email'],
                $patientRow['patient_name'],
                'cancelled',
                $patientRow['doctor_name'],
                $patientRow['appointment_date'],
                $patientRow['appointment_time']
            );
        }

        $_SESSION['appointment-docdash-success'] = "Appointment cancelled successfully.";
        header("Location: ../pages/appointments.php");
        exit();
    } else {
        $_SESSION['appointment-docdash-error'] = "Appointment not cancelled! Please try again.";
        header("Location: ../pages/appointments.php");
        exit();
    }

}


?>