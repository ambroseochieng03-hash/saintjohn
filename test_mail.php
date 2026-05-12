<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Composer autoload

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'smartcampusassistants@gmail.com';
    $mail->Password = 'zzkbjxbnnnmjfdzr';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('smartcampusassistants@gmail.com', 'Smart Campus Assistant');
    $mail->addAddress('ambroseochieng03@gmail.com'); // my test email

    $mail->isHTML(true);
    $mail->Subject = 'Test Email';
    $mail->Body    = 'This is a test email from your church system!';

    $mail->send();
    echo 'Email sent successfully!';
} catch (Exception $e) {
    echo 'Email failed: ' . $mail->ErrorInfo;
}
