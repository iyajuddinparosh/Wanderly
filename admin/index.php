<<<<<<< HEAD

<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

// Check login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

// Verify admin role from database
$stmt = $pdo->prepare("SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1");
$stmt->execute([$_SESSION['user_id']]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin || $admin['role'] !== 'admin') {
    http_response_code(403);
    exit('Access Denied! Admin access only.');
}

// Dashboard statistics
$totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

$page_title = 'Admin Dashboard';
require __DIR__ . '/../includes/header.php';
?>

<main class="page-wrap" style="padding-top:40px;padding-bottom:60px;">

    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;">
        <div>
            <p class="eyebrow">WANDERLY ADMINISTRATION</p>
            <h1>Admin Dashboard</h1>
            <p>Welcome back, <?= e($admin['name']) ?>!</p>
        </div>

        <a href="../index.php" class="btn btn-dark">Visit Website</a>
    </div>

    <section style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px;margin-top:35px;">

        <div class="auth-card">
            <p class="eyebrow">TOTAL USERS</p>
            <h2 style="font-size:36px;"><?= $totalUsers ?></h2>
            <p>Registered accounts</p>
        </div>

        <div class="auth-card">
            <p class="eyebrow">ADMIN ACCOUNT</p>
            <h2 style="font-size:22px;">Active</h2>
            <p><?= e($admin['email']) ?></p>
        </div>

    </section>

    <section style="margin-top:40px;">
        <h2>Management</h2>

        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;margin-top:20px;">

            <a href="users.php" class="auth-card text-link">
                <h3>User Management</h3>
                <p>View and manage users</p>
            </a>

            <a href="destinations.php" class="auth-card text-link">
                <h3>Destinations</h3>
                <p>Manage travel destinations</p>
            </a>

            <a href="reviews.php" class="auth-card text-link">
                <h3>Reviews</h3>
                <p>Manage user reviews</p>
            </a>

            <a href="messages.php" class="auth-card text-link">
                <h3>Messages</h3>
                <p>View contact messages</p>
            </a>

        </div>
    </section>

</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
=======
<?php require '_guard.php';$counts=[];foreach(['users','destinations','trips','stories','reviews'] as $t){$counts[$t]=$pdo->query('SELECT COUNT(*) FROM `'.$t.'`')->fetchColumn();}$recent=$pdo->query('SELECT name,email,created_at FROM users ORDER BY id DESC LIMIT 6')->fetchAll();admin_header('Overview');?><section class="welcome"><h1>Welcome back.</h1><p>Here's what's happening across Wanderly.</p></section><div class="stats"><?php foreach($counts as $label=>$value):?><article><small><?=e(ucfirst($label))?></small><strong><?=e($value)?></strong></article><?php endforeach;?></div><section class="panel"><h2>Recent users</h2><table><thead><tr><th>Name</th><th>Email</th><th>Joined</th></tr></thead><tbody><?php foreach($recent as $u):?><tr><td><?=e($u['name'])?></td><td><?=e($u['email'])?></td><td><?=e($u['created_at'])?></td></tr><?php endforeach;?></tbody></table></section><?php admin_footer();?>
>>>>>>> origin/main
