<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, name, email, password_hash, role
     FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'] ?? 'user';

            require_once __DIR__ . '/../includes/security.php';

            $_SESSION['api_token'] = createJWT(
                $user['id'],
                $_SESSION['role'],
                3600
            );

            header('Location: ../index.php');
            exit;
        }

        $error = 'Email or password is incorrect.';
    }
}

$page_title = 'Log in';
require __DIR__ . '/../includes/header.php';
?>

<main class="page-wrap auth-wrap">
    <div class="auth-card">
        <p class="eyebrow">WELCOME BACK</p>
        <h1>Log in</h1>
        <p>Pick up where your journey left off.</p>

        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <?= csrfField() ?>
            <label>
                Email
                <input type="email" name="email" required
                    autocomplete="email">
            </label>

            <label>
                Password
                <input type="password" name="password" required
                    autocomplete="current-password">
            </label>

            <button class="btn btn-dark" type="submit">
                Log in
            </button>
        </form>

        <p>
            New to Wanderly?
            <a class="text-link" href="register.php">
                Create account
            </a>
        </p>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>