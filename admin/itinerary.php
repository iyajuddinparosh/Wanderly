
<?php
require_once __DIR__ . '/_guard.php';

// Delete itinerary item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_item'])) {
    requireCSRF();

    $itemId = (int)($_POST['item_id'] ?? 0);

    if ($itemId > 0) {
        $stmt = $pdo->prepare("DELETE FROM trip_itinerary WHERE id = ?");
        $stmt->execute([$itemId]);

        header("Location: itinerary.php?deleted=1");
        exit;
    }
}

// Statistics
$totalItems = (int)$pdo->query(
    "SELECT COUNT(*) FROM trip_itinerary"
)->fetchColumn();

$totalTrips = (int)$pdo->query(
    "SELECT COUNT(DISTINCT trip_id) FROM trip_itinerary"
)->fetchColumn();

// Fetch itinerary items with trip, user and destination details
$stmt = $pdo->query("
    SELECT
        i.id,
        i.trip_id,
        i.destination_id,
        i.day_number,
        i.activity,
        i.notes,
        t.title AS trip_title,
        t.user_id,
        u.name AS user_name,
        d.name AS destination_name
    FROM trip_itinerary i
    LEFT JOIN trips t ON t.id = i.trip_id
    LEFT JOIN users u ON u.id = t.user_id
    LEFT JOIN destinations d ON d.id = i.destination_id
    ORDER BY i.trip_id DESC, i.day_number ASC, i.id DESC
");

$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

admin_header('Itinerary Management');
?>

<style>
.itinerary-stats {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:16px;
    margin-bottom:22px;
}
.itinerary-stat {
    background:#172033;
    border:1px solid #29364d;
    border-radius:14px;
    padding:20px;
}
.itinerary-stat small {
    display:block;
    color:#9aa9bf;
    margin-bottom:9px;
}
.itinerary-stat strong {
    color:#fff;
    font-size:27px;
}
.itinerary-wrap {
    overflow-x:auto;
}
.itinerary-table {
    width:100%;
    min-width:850px;
    border-collapse:collapse;
}
.itinerary-table th,
.itinerary-table td {
    padding:14px 12px;
    text-align:left;
    border-bottom:1px solid #29364d;
    color:#dce5f2;
    vertical-align:top;
}
.itinerary-table th {
    color:#9aa9bf;
    font-size:12px;
    text-transform:uppercase;
}
.itinerary-day {
    display:inline-block;
    background:#263c59;
    color:#bfdbfe;
    padding:5px 10px;
    border-radius:20px;
    white-space:nowrap;
}
.itinerary-notes {
    max-width:250px;
    white-space:normal;
    overflow-wrap:anywhere;
    line-height:1.6;
}
.itinerary-delete {
    background:#7f1d1d;
    color:white;
    border:0;
    padding:8px 12px;
    border-radius:7px;
    cursor:pointer;
}
.itinerary-delete:hover {
    background:#991b1b;
}
.itinerary-empty {
    padding:35px;
    text-align:center;
    color:#9aa9bf;
}
</style>

<div class="itinerary-stats">
    <div class="itinerary-stat">
        <small>Total Activities</small>
        <strong><?= e($totalItems) ?></strong>
    </div>

    <div class="itinerary-stat">
        <small>Trips with Itinerary</small>
        <strong><?= e($totalTrips) ?></strong>
    </div>
</div>

<div class="panel">
    <h2 style="margin-top:0;">All Itinerary Activities</h2>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Itinerary item deleted successfully.</p>
    <?php endif; ?>

    <div class="itinerary-wrap">
        <table class="itinerary-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Trip</th>
                    <th>User</th>
                    <th>Day</th>
                    <th>Destination</th>
                    <th>Activity</th>
                    <th>Notes</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (!$items): ?>
                <tr>
                    <td colspan="8" class="itinerary-empty">
                        No itinerary activities found.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= (int)$item['id'] ?></td>

                        <td>
                            <?= e($item['trip_title'] ?? 'Trip not found') ?>
                        </td>

                        <td>
                            <?= e($item['user_name'] ?? 'Unknown User') ?>
                        </td>

                        <td>
                            <span class="itinerary-day">
                                Day <?= (int)$item['day_number'] ?>
                            </span>
                        </td>

                        <td>
                            <?= e($item['destination_name'] ?? 'Not specified') ?>
                        </td>

                        <td>
                            <?= e($item['activity']) ?>
                        </td>

                        <td class="itinerary-notes">
                            <?= nl2br(e($item['notes'] ?? '')) ?>
                        </td>

                        <td>
                            <form method="POST"
                                  onsubmit="return confirm('Delete this itinerary activity?');">

                                <?= csrfField() ?>

                                <input
                                    type="hidden"
                                    name="item_id"
                                    value="<?= (int)$item['id'] ?>"
                                >

                                <button
                                    type="submit"
                                    name="delete_item"
                                    class="itinerary-delete"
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
