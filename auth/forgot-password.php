
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/mailer.php';

$message = '';
$step = 'email';
$email = '';
$verified = false;

// STEP 1: SEND OTP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

    $action = $_POST['action'] ?? '';
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    }

    // Send OTP
    elseif ($action === 'send_otp') {
        $message = 'If the email is registered, an OTP has been sent.';

        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $otp = (string) random_int(100000, 999999);
            $otpHash = password_hash($otp, PASSWORD_DEFAULT);

            $delete = $pdo->prepare(
                "DELETE FROM password_reset_otps WHERE email = ?"
            );
            $delete->execute([$email]);

            $insert = $pdo->prepare(
                "INSERT INTO password_reset_otps
                (email, otp_hash, expires_at, attempts, used_at)
                VALUES (?, ?, DATE_ADD(NOW(), INTERVAL 10 MINUTE), 0, NULL)"
            );
            $insert->execute([$email, $otpHash]);

            if (sendOTPEmail($email, $otp)) {
                $message = 'OTP sent successfully. Please check your email.';
                $step = 'otp';
            } else {
                $message = 'Could not send OTP. Please try again.';
                error_log('OTP email sending failed.');
            }
        } else {
            $step = 'email';
        }
    }

    // STEP 2: VERIFY OTP
    elseif ($action === 'verify_otp') {
        $otp = trim($_POST['otp'] ?? '');

        if (!preg_match('/^\d{6}$/', $otp)) {
            $message = 'Please enter a valid 6-digit OTP.';
            $step = 'otp';
        } else {
            $stmt = $pdo->prepare(
                "SELECT * FROM password_reset_otps
                 WHERE email = ? AND used_at IS NULL
                 ORDER BY id DESC LIMIT 1"
            );
            $stmt->execute([$email]);
            $record = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$record) {
                $message = 'Invalid or expired OTP.';
                $step = 'otp';
            } elseif (strtotime($record['expires_at']) < time()) {
                $message = 'OTP has expired. Please request a new one.';
                $step = 'otp';
            } elseif ((int)$record['attempts'] >= 5) {
                $message = 'Too many attempts. Please request a new OTP.';
                $step = 'otp';
            } else {
                $update = $pdo->prepare(
                    "UPDATE password_reset_otps
                     SET attempts = attempts + 1 WHERE id = ?"
                );
                $update->execute([$record['id']]);

                if (password_verify($otp, $record['otp_hash'])) {
                    $_SESSION['reset_verified_email'] = $email;
                    $_SESSION['reset_otp_id'] = (int)$record['id'];

                    $step = 'password';
                    $message = 'OTP verified successfully. Set your new password.';
                } else {
                    $message = 'Incorrect OTP.';
                    $step = 'otp';
                }
            }
        }
    }

    // STEP 3: UPDATE PASSWORD
    elseif ($action === 'reset_password') {
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $verifiedEmail = $_SESSION['reset_verified_email'] ?? '';
        $otpId = (int)($_SESSION['reset_otp_id'] ?? 0);

        if (!$verifiedEmail || !$otpId || $verifiedEmail !== $email) {
            $message = 'Please verify your OTP first.';
            $step = 'email';
        } elseif (strlen($newPassword) < 8) {
            $message = 'Password must be at least 8 characters.';
            $step = 'password';
        } elseif ($newPassword !== $confirmPassword) {
            $message = 'Passwords do not match.';
            $step = 'password';
        } else {
            $check = $pdo->prepare(
                "SELECT id FROM password_reset_otps
                 WHERE id = ? AND email = ? AND used_at IS NULL
                 AND expires_at > NOW()"
            );
            $check->execute([$otpId, $verifiedEmail]);

            if (!$check->fetch()) {
                $message = 'OTP session expired. Please request a new OTP.';
                unset($_SESSION['reset_verified_email'], $_SESSION['reset_otp_id']);
                $step = 'email';
            } else {
                $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

                $updateUser = $pdo->prepare(
                    "UPDATE users SET password_hash = ? WHERE email = ?"
                );
                $updateUser->execute([$passwordHash, $verifiedEmail]);

                $mark = $pdo->prepare(
                    "UPDATE password_reset_otps
                     SET used_at = NOW() WHERE id = ?"
                );
                $mark->execute([$otpId]);

                unset($_SESSION['reset_verified_email'], $_SESSION['reset_otp_id']);

                header('Location: login.php?password_reset=success');
                exit;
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

<?php if ($step === 'email'): ?>

    <form method="POST">
        <?php echo csrfField(); ?>
        <input type="hidden" name="action" value="send_otp">

        <label>Email Address</label><br>
        <input type="email" name="email" required
            value="<?php echo htmlspecialchars($email); ?>"><br><br>

        <button type="submit">Send OTP</button>
    </form>

<?php elseif ($step === 'otp'): ?>

    <form method="POST">
        <?php echo csrfField(); ?>
        <input type="hidden" name="action" value="verify_otp">

        <input type="hidden" name="email"
            value="<?php echo htmlspecialchars($email); ?>">

        <label>Enter 6-digit OTP</label><br>
        <input type="text" name="otp" maxlength="6"
            pattern="[0-9]{6}" inputmode="numeric" required><br><br>

        <button type="submit">Verify OTP</button>
    </form>

<?php elseif ($step === 'password'): ?>

    <form method="POST">
        <?php echo csrfField(); ?>
        <input type="hidden" name="action" value="reset_password">

        <input type="hidden" name="email"
            value="<?php echo htmlspecialchars($_SESSION['reset_verified_email'] ?? ''); ?>">

        <label>New Password</label><br>
        <input type="password" name="new_password"
            minlength="8" required><br><br>

        <label>Confirm New Password</label><br>
        <input type="password" name="confirm_password"
            minlength="8" required><br><br>

        <button type="submit">Update Password</button>
    </form>

<?php endif; ?>

</body>
</html>
