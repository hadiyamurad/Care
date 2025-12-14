<?php
session_start();
if (!isset($_SESSION['appointment-success'])) {
    header("Location: appointment.php");
    exit();
}
$title = 'Appointment Confirmation | Care';

include 'header.php';
include '../../connection/connection.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../phpmailer/Exception.php';
require '../../phpmailer/PHPMailer.php';
require '../../phpmailer/SMTP.php';

if (!isset($_SESSION['appointment-success'])) {
    header("location: appointment.php");
    exit();
}

$name = $_SESSION['app-name'];
$age = $_SESSION['app-age'];
$email = $_SESSION['app-email'];
$contact = $_SESSION['app-contact'];
$city = $_SESSION['app-city'];
$department = $_SESSION['app-department'];
$doctor = $_SESSION['app-doctor'];
$date = $_SESSION['app-date'];
$slot = $_SESSION['app-slot'];
$address = $_SESSION['app-address'];
$fees = $_SESSION['app-fees'];
$reason = $_SESSION['app-reason'];

if (empty($reason) || $reason == 'null') {
    $reason = "Not defined";
}

$doc_query = "SELECT email, CONCAT(First_name, ' ', last_name) AS doctor_name 
              FROM doctors_info WHERE id='$doctor' LIMIT 1";
$doc_res = mysqli_query($conn, $doc_query);
$doc_row = mysqli_fetch_assoc($doc_res);

$doctor_email = $doc_row['email'];
$doctor_name = $doc_row['doctor_name'];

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
    $mail->addAddress($email, $name);
    $mail->isHTML(true);
    $mail->Subject = "Appointment Request Confirmation";
    $mail->Body = "
        <p>Dear <strong>$name</strong>,</p>
        <p>Your appointment request with <strong>Dr. $doctor_name</strong> has been received.</p>
        <p><strong>Date:</strong> $date<br>
           <strong>Time:</strong> $slot<br>
           <strong>Department:</strong> $department<br>
           <strong>Address:</strong> $address<br>
           <strong>Fees:</strong> $fees</p>
        <p>Please arrive on time.</p>
        <br>
        <p>Thank you,<br>Care</p>
    ";
    $mail->send();

    $mail->clearAddresses();
    $mail->addAddress($doctor_email, "Dr. $doctor_name");
    $mail->Subject = "New Appointment Request";
    $mail->Body = "
        <p>Dr. <strong>$doctor_name</strong>,</p>
        <p>You have received a new appointment request:</p>
        <p>
           <strong>Patient:</strong> $name<br>
           <strong>Age:</strong> $age<br>
           <strong>Email:</strong> $email<br>
           <strong>Contact:</strong> $contact<br>
           <strong>City:</strong> $city<br>
           <strong>Date:</strong> $date<br>
           <strong>Time:</strong> $slot<br>
           <strong>Reason:</strong> $reason
        </p>
        <p>Please log in to your dashboard to confirm.</p>
        <br>
        <p>Care</p>
    ";
    $mail->send();

    unset($_SESSION['appointment-success']);
    unset($_SESSION['app-name']);
    unset($_SESSION['app-age']);
    unset($_SESSION['app-email']);
    unset($_SESSION['app-contact']);
    unset($_SESSION['app-city']);
    unset($_SESSION['app-department']);
    unset($_SESSION['app-doctor']);
    unset($_SESSION['app-date']);
    unset($_SESSION['app-slot']);
    unset($_SESSION['app-address']);
    unset($_SESSION['app-fees']);
    unset($_SESSION['app-reason']);


} catch (Exception $e) {
    error_log("Mailer Error: {$mail->ErrorInfo}");
}
?>

<!-- Success Page -->
<div class="success-page d-flex align-items-center justify-content-center mt-5" style="min-height:70vh;">
    <div class="text-center">
        <div class="mb-4">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
        </div>
        <h2>Your Appointment Request Has Been Sent!</h2>
        <p class="mt-3">Thank you for booking with us. Please check your email for detailed information.</p>

        <a href="index.php" class="btn success-btn mt-4">
            <i class="bi bi-house-door"></i> Back to Home
        </a>
    </div>
</div>

<style>
    .success-btn {
        background-color: var(--accent-color);
        color: var(--contrast-color);
        border: none;
        transition: 0.3s ease;
    }

    .success-btn:hover {
        color: var(--contrast-color);
        background: color-mix(in srgb, var(--accent-color), transparent 15%);
    }
</style>

<?php include 'footer.php'; ?>