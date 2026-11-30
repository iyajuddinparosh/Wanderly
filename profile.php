<<<<<<< HEAD
<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/security.php';

if (!logged_in()) {
    header('Location: auth/login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$success = '';
$error = '';

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || $email === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            // Check duplicate email
            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = ? AND id != ?"
            );
            $check->execute([$email, $userId]);

            if ($check->fetch()) {
                $error = 'This email is already being used.';
            } else {
                $update = $pdo->prepare(
                    "UPDATE users SET name = ?, email = ? WHERE id = ?"
                );
                $update->execute([$name, $email, $userId]);

                $_SESSION['user_name'] = $name;

                $success = 'Your profile has been updated!';
            }
        } catch (PDOException $e) {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

// Get user information
$stmt = $pdo->prepare(
    "SELECT id, name, email, role FROM users WHERE id = ?"
);
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header('Location: auth/login.php');
    exit;
}

$page_title = 'My Profile';
require __DIR__ . '/includes/header.php';

$initial = strtoupper(substr($user['name'], 0, 1));
?>

<style>
    .profile-page {
        max-width: 1050px;
        margin: 55px auto;
        padding: 0 22px 60px;
    }

    .profile-heading {
        margin-bottom: 30px;
    }

    .profile-heading .eyebrow {
        color: #b18a48;
        font-size: 11px;
        letter-spacing: 3px;
        font-weight: 700;
    }

    .profile-heading h1 {
        font-size: clamp(30px, 5vw, 43px);
        margin: 12px 0;
        color: #17233b;
    }

    .profile-heading p {
        color: #77808e;
        font-size: 14px;
    }

    .profile-layout {
        display: grid;
        grid-template-columns: 310px 1fr;
        gap: 25px;
    }

    .profile-card,
    .profile-form-card {
        background: #fff;
        border: 1px solid #eceef1;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 8px 30px rgba(20, 30, 50, .04);
    }

    .profile-card {
        text-align: center;
        height: fit-content;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        margin: 0 auto 18px;
        border-radius: 50%;
        display: grid;
        place-items: center;
        background: #172943;
        color: #e8bd72;
        font-size: 40px;
        font-weight: 700;
    }

    .profile-card h2 {
        font-size: 21px;
        color: #17233b;
        margin-bottom: 7px;
        overflow-wrap: anywhere;
    }

    .profile-card p {
        color: #87909e;
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .profile-role {
        display: inline-block;
        margin-top: 17px;
        padding: 7px 16px;
        border-radius: 30px;
        background: #f8f0df;
        color: #98702f;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
    }

    .profile-divider {
        height: 1px;
        background: #edf0f3;
        margin: 25px 0;
    }

    .profile-id {
        color: #8b95a4;
        font-size: 12px;
    }

    .profile-form-card h2 {
        font-size: 21px;
        margin-bottom: 8px;
        color: #17233b;
    }

    .profile-form-card .form-description {
        color: #89919d;
        font-size: 13px;
        margin-bottom: 28px;
    }

    .profile-field {
        margin-bottom: 20px;
    }

    .profile-field label {
        display: block;
        margin-bottom: 9px;
        font-size: 13px;
        font-weight: 600;
        color: #344158;
    }

    .profile-field input {
        width: 100%;
        padding: 14px 15px;
        border: 1px solid #e2e6ec;
        border-radius: 9px;
        outline: none;
        background: #fafbfc;
        color: #26344b;
        font-size: 14px;
        transition: .2s;
    }

    .profile-field input:focus {
        border-color: #bd9656;
        background: white;
        box-shadow: 0 0 0 3px rgba(189, 150, 86, .1);
    }

    .profile-save {
        padding: 14px 24px;
        border: none;
        border-radius: 9px;
        background: #172943;
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: .2s;
    }

    .profile-save:hover {
        background: #bd9656;
        color: #172943;
    }

    .profile-message {
        padding: 13px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 13px;
    }

    .profile-success {
        background: #e8f7ed;
        color: #267442;
    }

    .profile-error {
        background: #fff0ef;
        color: #b33d35;
    }

    @media(max-width: 750px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }

        .profile-page {
            margin-top: 30px;
        }
    }
</style>

<main class="profile-page">

    <div class="profile-heading">
        <p class="eyebrow">YOUR WANDERLY ACCOUNT</p>
        <h1>My Profile</h1>
        <p>Manage your personal information and account details.</p>
    </div>

    <div class="profile-layout">

        <section class="profile-card">

            <div class="profile-avatar">
                <?= e($initial) ?>
            </div>

            <h2><?= e($user['name']) ?></h2>
            <p><?= e($user['email']) ?></p>

            <span class="profile-role">
                <?= e($user['role']) ?>
            </span>

            <div class="profile-divider"></div>

            <div class="profile-id">
                Account ID: #<?= (int)$user['id'] ?>
            </div>

        </section>

        <section class="profile-form-card">

            <h2>Personal Information</h2>
            <p class="form-description">
                Update your account information below.
            </p>

            <?php if ($success): ?>
                <div class="profile-message profile-success">
                    <?= e($success) ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="profile-message profile-error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <?= csrfField() ?>

                <div class="profile-field">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= e($user['name']) ?>"
                        maxlength="150"
                        required>
                </div>

                <div class="profile-field">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($user['email']) ?>"
                        required>
                </div>

                <button type="submit" class="profile-save">
                    Save Changes →
                </button>

            </form>

        </section>

    </div>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
=======
<?php require 'includes/config.php';require_login();$page_title='Profile';$s=$pdo->prepare('SELECT name,email,bio,created_at FROM users WHERE id=?');$s->execute([$_SESSION['user_id']]);$u=$s->fetch();if($_SERVER['REQUEST_METHOD']==='POST'){$bio=trim($_POST['bio']??'');$pdo->prepare('UPDATE users SET bio=? WHERE id=?')->execute([$bio,$_SESSION['user_id']]);header('Location: profile.php');exit;}require 'includes/header.php';?><main class="page-wrap"><div class="page-heading"><p class="eyebrow">YOUR WANDERLY PROFILE</p><h1><?=e($u['name'])?></h1><p><?=e($u['email'])?></p></div><form class="form-panel" method="POST"><label>About you<textarea name="bio"><?=e($u['bio'])?></textarea></label><button class="btn btn-dark">Save profile</button></form><div class="profile-links"><a class="btn btn-outline" href="trips.php">My trips</a><a class="btn btn-outline" href="favorites.php">My wishlist</a></div></main><?php require 'includes/footer.php';?>
>>>>>>> origin/main
