<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/mailer.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } else {
        // Generic response to avoid revealing registered emails
        $message = 'If the email is registered, an OTP has been sent.';

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            // Generate a 6-digit OTP
            $otp = (string) random_int(100000, 999999);
            $otpHash = password_hash($otp, PASSWORD_DEFAULT);

            // Invalidate previous unused OTPs
            $delete = $pdo->prepare(
                "DELETE FROM password_reset_otps WHERE email = ?"
            );
            $delete->execute([$email]);

            // OTP expires in 10 minutes
            $insert = $pdo->prepare(
                "INSERT INTO password_reset_otps
                (email, otp_hash, expires_at, attempts)
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0)"
            );

            $insert->execute([$email, $otpHash]);

            if (!sendOTPEmail($email, $otp)) {
                error_log("OTP email sending failed.");
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Forgot Password - Wanderly</title>
</head>

<body>

    <h2>Forgot Password</h2>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <?php echo csrfField(); ?>

        <label>Email Address</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Send OTP</button>
    </form>

</body>

</html>