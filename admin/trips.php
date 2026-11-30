
<?php
require_once __DIR__ . '/_guard.php';

// Delete trip
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_trip'])) {
    requireCSRF();

    $tripId = (int)($_POST['trip_id'] ?? 0);

    if ($tripId > 0) {
        $stmt = $pdo->prepare("DELETE FROM trips WHERE id = ?");
        $stmt->execute([$tripId]);

        header("Location: trips.php?deleted=1");
        exit;
    }
}

// Statistics
$totalTrips = (int)$pdo->query("SELECT COUNT(*) FROM trips")->fetchColumn();
$totalTripUsers = (int)$pdo->query("SELECT COUNT(DISTINCT user_id) FROM trips")->fetchColumn();

// Fetch trips
$stmt = $pdo->query("
    SELECT
        t.id,
        t.user_id,
        t.title,
        t.start_date,
        t.end_date,
        t.notes,
        t.created_at,
        u.name AS user_name,
        u.email AS user_email
    FROM trips t
    LEFT JOIN users u ON u.id = t.user_id
    ORDER BY t.id DESC
");

$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

admin_header('Trip Management');
?>

<style>
.trip-stats {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:16px;
    margin-bottom:22px;
}
.trip-stat {
    background:#172033;
    border:1px solid #29364d;
    border-radius:14px;
    padding:20px;
}
.trip-stat small {
    display:block;
    color:#9aa9bf;
    margin-bottom:9px;
}
.trip-stat strong {
    color:#fff;
    font-size:27px;
}
.trip-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:18px;
}
.trip-card {
    background:#172033;
    border:1px solid #29364d;
    border-radius:14px;
    padding:20px;
}
.trip-card h3 {
    color:#fff;
    margin:0 0 14px;
}
.trip-meta {
    color:#9aa9bf;
    font-size:13px;
    line-height:1.8;
    margin-bottom:14px;
    overflow-wrap:anywhere;
}
.trip-notes {
    color:#cbd5e1;
    line-height:1.6;
    white-space:normal;
    overflow-wrap:anywhere;
    margin-bottom:17px;
}
.trip-delete {
    background:#7f1d1d;
    color:#fff;
    border:0;
    padding:9px 14px;
    border-radius:7px;
    cursor:pointer;
}
.trip-delete:hover {
    background:#991b1b;
}
.trip-empty {
    padding:35px;
    text-align:center;
    color:#9aa9bf;
}
</style>

<div class="trip-stats">
    <div class="trip-stat">
        <small>Total Trips</small>
        <strong><?= e($totalTrips) ?></strong>
    </div>

    <div class="trip-stat">
        <small>Users with Trips</small>
        <strong><?= e($totalTripUsers) ?></strong>
    </div>
</div>

<div class="panel">
    <h2 style="margin-top:0;">All User Trips</h2>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Trip deleted successfully.</p>
    <?php endif; ?>

    <?php if (!$trips): ?>
        <div class="trip-empty">No trips found.</div>
    <?php else: ?>

        <div class="trip-grid">
            <?php foreach ($trips as $trip): ?>
                <div class="trip-card">

                    <h3><?= e($trip['title']) ?></h3>

                    <div class="trip-meta">
                        <strong>User:</strong>
                        <?= e($trip['user_name'] ?? 'Unknown User') ?>
                        <br>

                        <strong>Email:</strong>
                        <?= e($trip['user_email'] ?? 'N/A') ?>
                        <br>

                        <strong>Start:</strong>
                        <?= e($trip['start_date'] ?? 'Not set') ?>
                        <br>

                        <strong>End:</strong>
                        <?= e($trip['end_date'] ?? 'Not set') ?>
                        <br>

                        <strong>Created:</strong>
                        <?= e($trip['created_at'] ?? '') ?>
                    </div>

                    <?php if (!empty($trip['notes'])): ?>
                        <div class="trip-notes">
                            <strong>Notes:</strong><br>
                            <?= nl2br(e($trip['notes'])) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this trip?');">

                        <?= csrfField() ?>

                        <input
                            type="hidden"
                            name="trip_id"
                            value="<?= (int)$trip['id'] ?>"
                        >

                        <button
                            type="submit"
                            name="delete_trip"
                            class="trip-delete"
                        >
                            Delete Trip
                        </button>
                    </form>

                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>
</div>

<?php admin_footer(); ?>
