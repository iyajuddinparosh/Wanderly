<<<<<<< HEAD

=======
>>>>>>> origin/main
<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

$error = '';
<<<<<<< HEAD
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($name) < 2) {
        $error = 'Name must contain at least 2 characters.';
    } elseif (strlen($name) > 100) {
        $error = 'Name cannot exceed 100 characters.';
=======

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (strlen($name) < 2) {
        $error = 'Name must contain at least 2 characters.';
>>>>>>> origin/main
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must contain at least 8 characters.';
<<<<<<< HEAD
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
=======
>>>>>>> origin/main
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
<<<<<<< HEAD
=======
            require_once __DIR__ . '/../includes/security.php';
>>>>>>> origin/main

            $_SESSION['api_token'] = createJWT(
                $_SESSION['user_id'],
                'user',
                3600
            );

            header('Location: ../index.php');
            exit;
<<<<<<< HEAD

=======
>>>>>>> origin/main
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'This email is already registered.';
            } else {
<<<<<<< HEAD
                error_log('Registration error: ' . $e->getMessage());
=======
>>>>>>> origin/main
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
<<<<<<< HEAD

=======
>>>>>>> origin/main
        <p class="eyebrow">YOUR NEXT ADVENTURE</p>
        <h1>Create an account</h1>
        <p>Save places and build journeys of your own.</p>

        <?php if ($error): ?>
<<<<<<< HEAD
            <p class="error" role="alert"><?= e($error) ?></p>
=======
            <p class="error"><?= e($error) ?></p>
>>>>>>> origin/main
        <?php endif; ?>

        <form method="POST">
            <?= csrfField() ?>
<<<<<<< HEAD

            <label>
                Full name
                <input
                    type="text"
                    name="name"
                    required
                    minlength="2"
                    maxlength="100"
                    autocomplete="name"
                    value="<?= e($name) ?>"
                >
=======
            <label>
                Full name
                <input name="name" required minlength="2"
                    autocomplete="name">
>>>>>>> origin/main
            </label>

            <label>
                Email
<<<<<<< HEAD
                <input
                    type="email"
                    name="email"
                    required
                    autocomplete="email"
                    value="<?= e($email) ?>"
                >
=======
                <input type="email" name="email" required
                    autocomplete="email">
>>>>>>> origin/main
            </label>

            <label>
                Password
<<<<<<< HEAD
                <div style="position:relative;">
                    <input
                        type="password"
                        name="password"
                        id="registerPassword"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        style="width:100%; padding-right:75px;"
                    >
                    <button
                        type="button"
                        onclick="toggleVisibility('registerPassword', this)"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); border:0; background:transparent; cursor:pointer;"
                    >Show</button>
                </div>
            </label>

            <div id="passwordStrength"
                 style="font-size:13px; margin-top:-10px; margin-bottom:15px;">
            </div>

            <label>
                Confirm Password
                <div style="position:relative;">
                    <input
                        type="password"
                        name="confirm_password"
                        id="confirmPassword"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        style="width:100%; padding-right:75px;"
                    >
                    <button
                        type="button"
                        onclick="toggleVisibility('confirmPassword', this)"
                        style="position:absolute; right:10px; top:50%; transform:translateY(-50%); border:0; background:transparent; cursor:pointer;"
                    >Show</button>
                </div>
=======
                <input type="password" name="password" required
                    minlength="8" autocomplete="new-password">
>>>>>>> origin/main
            </label>

            <button class="btn btn-dark" type="submit">
                Create account
            </button>
        </form>

        <p>
            Already a member?
<<<<<<< HEAD
            <a class="text-link" href="login.php">Log in</a>
        </p>

    </div>
</main>

<script>
function toggleVisibility(id, button) {
    const input = document.getElementById(id);

    if (input.type === 'password') {
        input.type = 'text';
        button.textContent = 'Hide';
    } else {
        input.type = 'password';
        button.textContent = 'Show';
    }
}

const password = document.getElementById('registerPassword');
const strength = document.getElementById('passwordStrength');

password.addEventListener('input', function () {
    const value = password.value;

    if (!value) {
        strength.textContent = '';
        return;
    }

    let score = 0;

    if (value.length >= 8) score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    if (score <= 2) {
        strength.textContent = 'Password strength: Weak';
    } else if (score <= 4) {
        strength.textContent = 'Password strength: Medium';
    } else {
        strength.textContent = 'Password strength: Strong';
    }
});
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
=======
            <a class="text-link" href="login.php">
                Log in
            </a>
        </p>
    </div>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
>>>>>>> origin/main
