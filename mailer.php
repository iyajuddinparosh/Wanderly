<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

function sendOTPEmail($email, $otp)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.resend.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'resend';
        $mail->Password   = 're_VMFf3Zyv_FrhSbbi6DoBnkJBTRAwzYBuo';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('onboarding@resend.dev', 'Wanderly');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Wanderly Password Reset OTP';

        $mail->Body = "
            <h2>Wanderly Password Reset</h2>
            <p>Your OTP code is:</p>
            <h1>$otp</h1>
            <p>This code expires in 10 minutes.</p>
        ";

        $mail->AltBody = "Your Wanderly password reset OTP is: $otp";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Mailer error: ' . $mail->ErrorInfo);
        return false;
    }
}
