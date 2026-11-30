<<<<<<< HEAD
<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= isset($page_title) ? e($page_title) . ' · Wanderly' : 'Wanderly · Find your next escape' ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header class="nav">
        <a class="brand" href="index.php">
            <span class="brand-mark">✦</span> wanderly
        </a>

        <nav>
            <a href="explore.php">Explore</a>
            <a href="trips.php">My trips</a>
            <a href="stories.php">Stories</a>
        </nav>

        <div class="nav-actions">
            <?php if (logged_in()): ?>
                <a class="nav-user" href="profile.php">Hi, <?= e($_SESSION['user_name']) ?></a>

                <?php if (($_SESSION['role'] ?? 'user') === 'admin'): ?>
                    <a href="admin/index.php">Admin</a>
                <?php endif; ?>

                <a class="btn btn-outline" href="auth/logout.php">Log out</a>
            <?php else: ?>
                <a href="auth/login.php">Log in</a>
                <a class="btn btn-dark" href="auth/register.php">Join free</a>
            <?php endif; ?>
        </div>

        <button class="menu-btn" id="menuBtn" aria-label="Toggle menu">☰</button>
    </header>
=======
<?php require_once __DIR__.'/config.php'; ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= isset($page_title)?e($page_title).' · Wanderly':'Wanderly · Find your next escape' ?></title><link rel="stylesheet" href="/wanderly/assets/css/style.css"></head><body>
<header class="nav"><a class="brand" href="/wanderly/index.php"><span class="brand-mark">✦</span> wanderly</a><nav><a href="/wanderly/explore.php">Explore</a><a href="/wanderly/trips.php">My trips</a><a href="/wanderly/stories.php">Stories</a></nav><div class="nav-actions"><?php if(logged_in()): ?><a class="nav-user" href="/wanderly/profile.php">Hi, <?=e($_SESSION['user_name'])?></a><?php if(($_SESSION['role']??'user')==='admin'): ?><a href="/wanderly/admin/index.php">Admin</a><?php endif; ?><a class="btn btn-outline" href="/wanderly/auth/logout.php">Log out</a><?php else: ?><a href="/wanderly/auth/login.php">Log in</a><a class="btn btn-dark" href="/wanderly/auth/register.php">Join free</a><?php endif; ?></div><button class="menu-btn" id="menuBtn" aria-label="Toggle menu">☰</button></header>
>>>>>>> origin/main
