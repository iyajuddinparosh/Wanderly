
<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

    $email = trim($_POST['email'] ?? '');
    $otp = trim($_POST['otp'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^\d{6}$/', $otp)) {
        $message = 'Invalid email or OTP format.';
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
        } elseif (strtotime($record['expires_at']) < time()) {
            $message = 'OTP has expired. Please request a new one.';
        } elseif ((int)$record['attempts'] >= 5) {
            $message = 'Too many attempts. Please request a new OTP.';
        } else {
            $update = $pdo->prepare(
                "UPDATE password_reset_otps
                 SET attempts = attempts + 1
                 WHERE id = ?"
            );
            $update->execute([$record['id']]);

            if (password_verify($otp, $record['otp_hash'])) {
                $mark = $pdo->prepare(
                    "UPDATE password_reset_otps
                     SET used_at = NOW()
                     WHERE id = ?"
                );
                $mark->execute([$record['id']]);

                $_SESSION['reset_verified_email'] = $email;

                header('Location: reset_password.php');
                exit;
            } else {
                $message = 'Incorrect OTP.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Verify OTP - Wanderly</title>
</head>
<body>
    <h2>Verify OTP</h2>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <?php echo csrfField(); ?>

        <label>Email</label><br>
        <input
            type="email"
            name="email"
            required
            value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
        ><br><br>

        <label>6-digit OTP</label><br>
        <input
            type="text"
            name="otp"
            maxlength="6"
            pattern="[0-9]{6}"
            inputmode="numeric"
            required
        ><br><br>

        <button type="submit">Verify OTP</button>
    </form>
</body>
</html>
