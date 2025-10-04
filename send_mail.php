<?php
// Basic mail handler (works if mail() is enabled on your server)
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name'] ?? '');
  $phone = trim($_POST['phone'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $subject = trim($_POST['subject'] ?? 'Website Enquiry');
  $message = trim($_POST['message'] ?? '');

  $to = 'sales@fireshield.example'; // update to your email
  $headers = "From: noreply@yourdomain.com\r\nReply-To: ".$email."\r\nContent-Type: text/plain; charset=UTF-8";
  $body = "Name: $name\nPhone: $phone\nEmail: $email\nSubject: $subject\n\nMessage:\n$message";

  $ok = @mail($to, "[Website] $subject", $body, $headers);
  header("Location: /contact.php?sent=" . ($ok ? '1' : '0'));
  exit;
}
header("Location: /contact.php");
exit;
