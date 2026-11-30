<<<<<<< HEAD

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

=======
<?php
>>>>>>> origin/main
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

$error = '';
<<<<<<< HEAD
$success = '';
$email = '';

if (isset($_GET['password_reset']) && $_GET['password_reset'] === 'success') {
    $success = 'Your password has been updated successfully. Please log in.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

=======

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
>>>>>>> origin/main
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, name, email, password_hash, role
<<<<<<< HEAD
             FROM users WHERE email = ? LIMIT 1"
=======
     FROM users WHERE email = ? LIMIT 1"
>>>>>>> origin/main
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'] ?? 'user';

<<<<<<< HEAD
=======
            require_once __DIR__ . '/../includes/security.php';

>>>>>>> origin/main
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
<<<<<<< HEAD

=======
>>>>>>> origin/main
        <p class="eyebrow">WELCOME BACK</p>
        <h1>Log in</h1>
        <p>Pick up where your journey left off.</p>

<<<<<<< HEAD
        <?php if ($success): ?>
            <p class="success" role="status">
                <?= e($success) ?>
            </p>
        <?php endif; ?>

        <?php if ($error): ?>
            <p class="error" role="alert">
                <?= e($error) ?>
            </p>
=======
        <?php if ($error): ?>
            <p class="error"><?= e($error) ?></p>
>>>>>>> origin/main
        <?php endif; ?>

        <form method="POST">
            <?= csrfField() ?>
<<<<<<< HEAD

            <label>
                Email
                <input
                    type="email"
                    name="email"
                    required
                    autocomplete="email"
                    value="<?= e($email) ?>"
                >
=======
            <label>
                Email
                <input type="email" name="email" required
                    autocomplete="email">
>>>>>>> origin/main
            </label>

            <label>
                Password
<<<<<<< HEAD
                <div style="position: relative;">
                    <input
                        type="password"
                        name="password"
                        id="loginPassword"
                        required
                        autocomplete="current-password"
                        style="width: 100%; padding-right: 75px;"
                    >

                    <button
                        type="button"
                        id="togglePassword"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); border:0; background:transparent; cursor:pointer;"
                    >
                        Show
                    </button>
                </div>
            </label>

            <div style="text-align: right; margin: 5px 0 18px;">
                <a
                    href="forgot-password.php"
                    class="text-link"
                    style="font-size: 14px;"
                >
                    Forgot Password?
                </a>
            </div>

=======
                <input type="password" name="password" required
                    autocomplete="current-password">
            </label>

>>>>>>> origin/main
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
<<<<<<< HEAD

    </div>
</main>

<script>
const passwordInput = document.getElementById('loginPassword');
const toggleButton = document.getElementById('togglePassword');

toggleButton.addEventListener('click', function () {
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleButton.textContent = 'Hide';
    } else {
        passwordInput.type = 'password';
        toggleButton.textContent = 'Show';
    }
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
=======
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
>>>>>>> origin/main
