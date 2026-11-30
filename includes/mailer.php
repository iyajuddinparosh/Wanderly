
<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';
$envFile = __DIR__ . '/../smtp.env';

if (file_exists($envFile)) {
    $env = parse_ini_file($envFile);

    if (isset($env['RESEND_API_KEY'])) {
        $_ENV['RESEND_API_KEY'] = $env['RESEND_API_KEY'];
    }
}

function sendOTPEmail($email, $otp)
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.resend.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'resend';
        $mail->Password   = $_ENV['RESEND_API_KEY']; // Use your Resend API key here
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

<<<<<<< HEAD
		$mail->setFrom('no-reply@parosh.bro.bd', 'Wanderly');
=======
        $mail->setFrom('onboarding@resend.dev', 'Wanderly');
>>>>>>> origin/main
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
