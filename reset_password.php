<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';

$message = '';

if (empty($_SESSION['reset_verified_email'])) {
    header('Location: /wanderly/auth/login.php?reset=success');
    exit;
}

$email = $_SESSION['reset_verified_email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        $message = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirmPassword) {
        $message = 'Passwords do not match.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
        $stmt->execute([$passwordHash, $email]);

        // Clear reset session
        unset($_SESSION['reset_verified_email']);

        // Remove remaining OTP records for this email
        $delete = $pdo->prepare(
            "DELETE FROM password_reset_otps WHERE email = ?"
        );
        $delete->execute([$email]);

        $message = 'Password reset successful! You can now login.';

        header('Location: login.php?reset=success');
        exit;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Reset Password - Wanderly</title>
</head>

<body>

    <h2>Reset Your Password</h2>

    <?php if ($message): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">
        <?php echo csrfField(); ?>

        <label>New Password</label><br>
        <input type="password" name="password" minlength="8" required><br><br>

        <label>Confirm Password</label><br>
        <input type="password" name="confirm_password" minlength="8" required><br><br>

        <button type="submit">Reset Password</button>
    </form>

</body>

</html>