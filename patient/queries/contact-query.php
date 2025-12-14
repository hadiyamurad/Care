<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../../phpmailer/PHPMailer.php';
require '../../phpmailer/SMTP.php';
require '../../phpmailer/Exception.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo 'Method Not Allowed';
  exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || $email === '' || $subject === '' || $message === '') {
  http_response_code(422);
  echo 'Please fill in all fields.';
  exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  http_response_code(422);
  echo 'Invalid email address.';
  exit;
}

$smtpHost   = 'smtp.gmail.com';
$smtpPort   = 587;
$smtpUser   = 'care.group321@gmail.com';  
$smtpPass   = 'jiqk xqaf ewar hiwf';       
$smtpSecure = 'tls';

$siteEmail  = 'care.group321@gmail.com';   
$siteName   = 'Care';                    


$adminSubject = "Contact Form: {$subject}";
$adminHtml = "
<h2>New Contact Form Submission</h2>
<p><strong>Name:</strong> {$name}</p>
<p><strong>Email:</strong> {$email}</p>
<p><strong>Subject:</strong> {$subject}</p>
<p><strong>Message:</strong><br>" . nl2br(htmlspecialchars($message)) . "</p>
<hr>
<p style='font-size:12px;color:#666'>Sent from {$siteName} contact form</p>
";
$adminText = "New Contact Form Submission\n\n"
  . "Name: {$name}\n"
  . "Email: {$email}\n"
  . "Subject: {$subject}\n\n"
  . "Message:\n{$message}\n";

$userSubject = "We received your message — {$siteName}";
$userHtml = "
<p>Hi {$name},</p>
<p>Thanks for contacting us! We’ve received your message and our team will get back to you as soon as possible.</p>
<p><strong>Your message:</strong></p>
<blockquote style='border-left:4px solid #ccc;padding-left:10px'>
  <p><em>{$subject}</em></p>
  <p>" . nl2br(htmlspecialchars($message)) . "</p>
</blockquote>
<p>— {$siteName} Team</p>
";
$userText = "Hi {$name},\n\n"
  . "Thanks for contacting us! We’ve received your message and will reply as soon as possible.\n\n"
  . "Your subject: {$subject}\n"
  . "Your message:\n{$message}\n\n"
  . "— {$siteName} Team";


function sendMail(
  $smtpHost, $smtpPort, $smtpUser, $smtpPass, $smtpSecure,
  $fromEmail, $fromName,
  $toEmail, $toName,
  $subject, $htmlBody, $textBody,
  $replyToEmail = null, $replyToName = null
) {
  $mail = new PHPMailer(true);
  try {
    // SMTP
    $mail->isSMTP();
    $mail->Host       = $smtpHost;
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->Port       = $smtpPort;
    $mail->SMTPSecure = ($smtpSecure === 'ssl')
      ? PHPMailer::ENCRYPTION_SMTPS
      : PHPMailer::ENCRYPTION_STARTTLS;

    // From / To
    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($toEmail, $toName ?: $toEmail);

    if ($replyToEmail) {
      $mail->addReplyTo($replyToEmail, $replyToName ?: $replyToEmail);
    }

    // Content
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body    = $htmlBody;
    $mail->AltBody = $textBody;

    return $mail->send();
  } catch (Exception $e) {
    return false;
  }
}

$adminSent = sendMail(
  $smtpHost, $smtpPort, $smtpUser, $smtpPass, $smtpSecure,
  $siteEmail, $siteName,
  'care.group321@gmail.com', $siteName,
  $adminSubject, $adminHtml, $adminText,
  $email, $name 
);

$userSent = false;
if ($adminSent) {
  $userSent = sendMail(
    $smtpHost, $smtpPort, $smtpUser, $smtpPass, $smtpSecure,
    $siteEmail, $siteName,
    $email, $name,
    $userSubject, $userHtml, $userText,
    $siteEmail, $siteName
  );
}

if ($adminSent && $userSent) {
  echo 'OK'; 
} elseif ($adminSent && !$userSent) {
  echo 'OK (but auto-reply failed)';
} else {
  http_response_code(500);
  echo 'Failed to send email. Please try again later.';
}
?>