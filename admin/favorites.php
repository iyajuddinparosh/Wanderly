
<?php
require_once __DIR__ . '/_guard.php';

// Delete favorite
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_favorite'])) {
    requireCSRF();

    $favoriteId = (int)($_POST['favorite_id'] ?? 0);

    if ($favoriteId > 0) {
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE id = ?");
        $stmt->execute([$favoriteId]);

        header("Location: favorites.php?deleted=1");
        exit;
    }
}

// Statistics
$totalFavorites = (int)$pdo->query(
    "SELECT COUNT(*) FROM favorites"
)->fetchColumn();

$totalFavoriteUsers = (int)$pdo->query(
    "SELECT COUNT(DISTINCT user_id) FROM favorites"
)->fetchColumn();

// Fetch favorites
$stmt = $pdo->query("
    SELECT
        f.id,
        f.user_id,
        f.destination_id,
        f.created_at,
        u.name AS user_name,
        u.email AS user_email,
        d.name AS destination_name,
        d.country AS destination_country,
        d.image_url AS destination_image
    FROM favorites f
    LEFT JOIN users u ON u.id = f.user_id
    LEFT JOIN destinations d ON d.id = f.destination_id
    ORDER BY f.id DESC
");

$favorites = $stmt->fetchAll(PDO::FETCH_ASSOC);

admin_header('Favorites Management');
?>

<style>
.favorite-stats {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:16px;
    margin-bottom:22px;
}
.favorite-stat {
    background:#172033;
    border:1px solid #29364d;
    border-radius:14px;
    padding:20px;
}
.favorite-stat small {
    display:block;
    color:#9aa9bf;
    margin-bottom:9px;
}
.favorite-stat strong {
    color:#fff;
    font-size:27px;
}
.favorite-wrap {
    overflow-x:auto;
}
.favorite-table {
    width:100%;
    min-width:800px;
    border-collapse:collapse;
}
.favorite-table th,
.favorite-table td {
    padding:14px 12px;
    text-align:left;
    border-bottom:1px solid #29364d;
    color:#dce5f2;
    vertical-align:middle;
}
.favorite-table th {
    color:#9aa9bf;
    font-size:12px;
    text-transform:uppercase;
}
.favorite-destination {
    display:flex;
    align-items:center;
    gap:12px;
}
.favorite-image {
    width:55px;
    height:45px;
    object-fit:cover;
    border-radius:7px;
    background:#0f172a;
}
.favorite-heart {
    color:#fb7185;
    font-size:18px;
}
.favorite-delete {
    background:#7f1d1d;
    color:#fff;
    border:0;
    padding:8px 12px;
    border-radius:7px;
    cursor:pointer;
}
.favorite-delete:hover {
    background:#991b1b;
}
.favorite-empty {
    padding:35px;
    text-align:center;
    color:#9aa9bf;
}
</style>

<div class="favorite-stats">
    <div class="favorite-stat">
        <small>Total Favorites</small>
        <strong><?= e($totalFavorites) ?></strong>
    </div>

    <div class="favorite-stat">
        <small>Users with Favorites</small>
        <strong><?= e($totalFavoriteUsers) ?></strong>
    </div>
</div>

<div class="panel">
    <h2 style="margin-top:0;">All User Favorites</h2>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Favorite removed successfully.</p>
    <?php endif; ?>

    <div class="favorite-wrap">
        <table class="favorite-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Email</th>
                    <th>Destination</th>
                    <th>Country</th>
                    <th>Added Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (!$favorites): ?>
                <tr>
                    <td colspan="7" class="favorite-empty">
                        No favorites found.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($favorites as $favorite): ?>
                    <tr>
                        <td><?= (int)$favorite['id'] ?></td>

                        <td>
                            <?= e($favorite['user_name'] ?? 'Unknown User') ?>
                        </td>

                        <td>
                            <?= e($favorite['user_email'] ?? 'N/A') ?>
                        </td>

                        <td>
                            <div class="favorite-destination">
                                <?php if (!empty($favorite['destination_image'])): ?>
                                    <img
                                        class="favorite-image"
                                        src="<?= e('../' . ltrim($favorite['destination_image'], '/')) ?>"
                                        alt=""
                                        loading="lazy"
                                    >
                                <?php endif; ?>

                                <span>
                                    <?= e($favorite['destination_name'] ?? 'Unknown Destination') ?>
                                </span>
                                <span class="favorite-heart">♥</span>
                            </div>
                        </td>

                        <td>
                            <?= e($favorite['destination_country'] ?? 'N/A') ?>
                        </td>

                        <td>
                            <?= e($favorite['created_at'] ?? '') ?>
                        </td>

                        <td>
                            <form method="POST"
                                  onsubmit="return confirm('Are you sure you want to remove this favorite?');">

                                <?= csrfField() ?>

                                <input
                                    type="hidden"
                                    name="favorite_id"
                                    value="<?= (int)$favorite['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    name="delete_favorite"
                                    class="favorite-delete"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer(); ?>
