<<<<<<< HEAD

<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

// Check admin login
if (empty($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Get current admin
$stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$currentAdmin = $stmt->fetch(PDO::FETCH_ASSOC);

// Check admin role
if (!$currentAdmin || $currentAdmin['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Admin header
function admin_header($title = 'Dashboard') {
    global $currentAdmin;

    $page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> | Wanderly Admin</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #1e293b;
        }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: #101c35;
            color: #fff;
            padding: 25px 16px;
            overflow-y: auto;
            z-index: 1000;
        }

        .admin-logo {
            font-size: 25px;
            font-weight: bold;
            color: #f0b84b;
            padding: 0 12px 28px;
        }

        .admin-logo small {
            display: block;
            font-size: 11px;
            color: #aab5ca;
            margin-top: 5px;
            letter-spacing: 2px;
        }

        .nav-heading {
            color: #8794ad;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.5px;
            padding: 18px 12px 10px;
        }

        .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .admin-nav a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px;
            border-radius: 9px;
            font-size: 14px;
            transition: 0.2s;
        }

        .admin-nav a:hover,
        .admin-nav a.active {
            background: #263653;
            color: #f0b84b;
        }

        .admin-main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .admin-topbar {
            background: #fff;
            padding: 18px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .admin-topbar h1 {
            font-size: 21px;
        }

        .admin-user {
            font-size: 13px;
            color: #64748b;
        }

        .admin-content {
            padding: 30px;
        }

        .panel {
            background: #fff;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
            overflow-x: auto;
        }

        .panel h2 {
            font-size: 18px;
            margin-bottom: 18px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 13px 12px;
            border-bottom: 1px solid #e8edf4;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #f8fafc;
            color: #64748b;
        }

        .btn {
            display: inline-block;
            border: 0;
            border-radius: 7px;
            padding: 9px 14px;
            background: #172746;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-gold {
            background: #e6a936;
            color: #172033;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dce2ea;
            border-radius: 8px;
            margin: 7px 0 15px;
            font: inherit;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        label {
            font-size: 13px;
            font-weight: 600;
        }

        .admin-footer {
            padding: 20px 30px;
            color: #94a3b8;
            font-size: 12px;
        }

        @media (max-width: 800px) {
            .admin-sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 15px;
            }

            .admin-logo {
                padding-bottom: 12px;
            }

            .admin-nav {
                flex-direction: row;
                flex-wrap: wrap;
            }

            .admin-nav a {
                padding: 9px 11px;
                font-size: 12px;
            }

            .admin-main {
                margin-left: 0;
            }

            .admin-topbar {
                padding: 15px;
            }

            .admin-content {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<aside class="admin-sidebar">

    <div class="admin-logo">
        WANDERLY
        <small>ADMIN PANEL</small>
    </div>

    <div class="nav-heading">MAIN MENU</div>

    <nav class="admin-nav">
        <a href="index.php" class="<?= $page === 'index.php' ? 'active' : '' ?>">▦ Dashboard</a>
        <a href="users.php" class="<?= $page === 'users.php' ? 'active' : '' ?>">♙ Users</a>
        <a href="destinations.php" class="<?= $page === 'destinations.php' ? 'active' : '' ?>">⌖ Destinations</a>
        <a href="reviews.php" class="<?= $page === 'reviews.php' ? 'active' : '' ?>">☆ Reviews</a>
        <a href="stories.php" class="<?= $page === 'stories.php' ? 'active' : '' ?>">▤ Stories</a>
        <a href="trips.php" class="<?= $page === 'trips.php' ? 'active' : '' ?>">✈ Trips</a>
        <a href="itinerary.php" class="<?= $page === 'itinerary.php' ? 'active' : '' ?>">☷ Itinerary</a>
        <a href="favorites.php" class="<?= $page === 'favorites.php' ? 'active' : '' ?>">♥ Favorites</a>
    </nav>

    <div class="nav-heading">WEBSITE</div>

    <nav class="admin-nav">
        <a href="../index.php" target="_blank">↗ Visit Website</a>
        <a href="../auth/logout.php">⇥ Logout</a>
    </nav>

</aside>

<main class="admin-main">

    <header class="admin-topbar">
        <h1><?= e($title) ?></h1>

        <div class="admin-user">
            Admin: <strong><?= e($currentAdmin['name']) ?></strong>
        </div>
    </header>

    <div class="admin-content">
<?php
}

// Admin footer
function admin_footer() {
?>
    </div>

    <footer class="admin-footer">
        © <?= date('Y') ?> Wanderly Admin Panel. All rights reserved.
    </footer>

</main>
</body>
</html>
<?php
}
=======
<?php
require_once __DIR__.'/../includes/config.php';
if(!logged_in()){header('Location: ../auth/login.php');exit;}
if(($_SESSION['role']??'user')!=='admin'){http_response_code(403);exit('403 Forbidden — administrator access required.');}
function admin_header($title){?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> · Wanderly Admin</title><link rel="stylesheet" href="/wanderly/assets/css/admin.css"></head><body><aside class="sidebar"><a class="brand" href="/wanderly/index.php">✦ wanderly</a><small>ADMIN CONSOLE</small><nav><a href="index.php">Overview</a><a href="destinations.php">Destinations</a><a href="users.php">Users</a><a href="content.php">Stories & reviews</a><a href="../index.php">View site</a><a href="../auth/logout.php">Log out</a></nav></aside><main class="main"><header class="top"><span><?=e($title)?></span><span>Admin · <?=e($_SESSION['user_name']??'')?></span></header><?php }
function admin_footer(){?></main></body></html><?php }
>>>>>>> origin/main
