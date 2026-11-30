
<?php
require_once __DIR__ . '/_guard.php';

// Delete review
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_review'])) {
    requireCSRF();

    $reviewId = (int)($_POST['review_id'] ?? 0);

    if ($reviewId > 0) {
        $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
        $stmt->execute([$reviewId]);
        header("Location: reviews.php?deleted=1");
        exit;
    }
}

// Get review statistics
$totalReviews = (int)$pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();
$avgRating = $pdo->query("SELECT AVG(rating) FROM reviews")->fetchColumn();
$avgRating = $avgRating !== null ? number_format((float)$avgRating, 1) : '0.0';

// Fetch reviews with user and destination names
$stmt = $pdo->query("
    SELECT
        r.id,
        r.user_id,
        r.destination_id,
        r.rating,
        r.review_text,
        r.created_at,
        u.name AS user_name,
        d.name AS destination_name
    FROM reviews r
    LEFT JOIN users u ON u.id = r.user_id
    LEFT JOIN destinations d ON d.id = r.destination_id
    ORDER BY r.id DESC
");
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);

admin_header('Reviews Management');
?>

<style>
.review-stats {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:16px;
    margin-bottom:22px;
}
.review-stat {
    background:#172033;
    border:1px solid #29364d;
    border-radius:14px;
    padding:20px;
}
.review-stat small {
    color:#9aa9bf;
    display:block;
    margin-bottom:9px;
}
.review-stat strong {
    color:#fff;
    font-size:27px;
}
.review-table-wrap {
    overflow-x:auto;
}
.review-table {
    width:100%;
    border-collapse:collapse;
    min-width:750px;
}
.review-table th,
.review-table td {
    padding:14px 12px;
    text-align:left;
    border-bottom:1px solid #29364d;
    color:#dce5f2;
    vertical-align:top;
}
.review-table th {
    color:#9aa9bf;
    font-size:12px;
    text-transform:uppercase;
}
.review-stars {
    color:#fbbf24;
    white-space:nowrap;
}
.review-text {
    max-width:320px;
    white-space:normal;
    line-height:1.6;
}
.review-delete {
    background:#7f1d1d;
    color:white;
    border:0;
    padding:8px 12px;
    border-radius:7px;
    cursor:pointer;
}
.review-delete:hover {
    background:#991b1b;
}
.review-empty {
    padding:35px;
    text-align:center;
    color:#9aa9bf;
}
</style>

<div class="review-stats">
    <div class="review-stat">
        <small>Total Reviews</small>
        <strong><?= e($totalReviews) ?></strong>
    </div>

    <div class="review-stat">
        <small>Average Rating</small>
        <strong><?= e($avgRating) ?> / 5</strong>
    </div>
</div>

<div class="panel">
    <h2 style="margin-top:0;">All Reviews</h2>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Review deleted successfully.</p>
    <?php endif; ?>

    <div class="review-table-wrap">
        <table class="review-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Destination</th>
                    <th>Rating</th>
                    <th>Review</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            <?php if (!$reviews): ?>
                <tr>
                    <td colspan="7" class="review-empty">
                        No reviews found.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($reviews as $review): ?>
                    <tr>
                        <td><?= (int)$review['id'] ?></td>

                        <td>
                            <?= e($review['user_name'] ?? 'Unknown User') ?>
                        </td>

                        <td>
                            <?= e($review['destination_name'] ?? 'Unknown Destination') ?>
                        </td>

                        <td class="review-stars">
                            <?= str_repeat('★', max(0, min(5, (int)$review['rating']))) ?>
                            <span style="color:#9aa9bf;">
                                (<?= (int)$review['rating'] ?>/5)
                            </span>
                        </td>

                        <td class="review-text">
                            <?= nl2br(e($review['review_text'])) ?>
                        </td>

                        <td>
                            <?= e($review['created_at'] ?? '') ?>
                        </td>

                        <td>
                            <form method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this review?');">
                                <?= csrfField() ?>
                                <input type="hidden" name="review_id"
                                       value="<?= (int)$review['id'] ?>">
                                <button type="submit"
                                        name="delete_review"
                                        class="review-delete">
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
