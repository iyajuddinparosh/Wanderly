<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($name) < 2) {
        $error = 'Name must contain at least 2 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (name, email, password_hash)
                 VALUES (?, ?, ?)"
            );

            $stmt->execute([
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT)
            ]);

            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = 'user';
            require_once __DIR__ . '/../includes/security.php';

            $_SESSION['api_token'] = createJWT(
                $_SESSION['user_id'],
                'user',
                3600
            );

            header('Location: ../index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'This email is already registered.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

$page_title = 'Create account';
require __DIR__ . '/../includes/header.php';
?>

<main class="page-wrap auth-wrap">
    <div class="auth-card">
        <p class="eyebrow">YOUR NEXT ADVENTURE</p>
        <h1>Create an account</h1>
        <p>Save places and build journeys of your own.</p>

        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <?= csrfField() ?>
            <label>
                Full name
                <input name="name" required minlength="2"
                    autocomplete="name">
            </label>

            <label>
                Email
                <input type="email" name="email" required
                    autocomplete="email">
            </label>

            <label>
                Password
                <input type="password" name="password" required
                    minlength="8" autocomplete="new-password">
            </label>

            <button class="btn btn-dark" type="submit">
                Create account
            </button>
        </form>

        <p>
            Already a member?
            <a class="text-link" href="login.php">
                Log in
            </a>
        </p>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>