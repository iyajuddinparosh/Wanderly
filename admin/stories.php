
<?php
require_once __DIR__ . '/_guard.php';

// Delete story
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_story'])) {
    requireCSRF();

    $storyId = (int)($_POST['story_id'] ?? 0);

    if ($storyId > 0) {
        $stmt = $pdo->prepare("DELETE FROM stories WHERE id = ?");
        $stmt->execute([$storyId]);

        header("Location: stories.php?deleted=1");
        exit;
    }
}

// Story statistics
$totalStories = (int)$pdo->query("SELECT COUNT(*) FROM stories")->fetchColumn();

// Fetch stories
$stmt = $pdo->query("
    SELECT
        s.id,
        s.user_id,
        s.title,
        s.destination,
        s.body,
        s.created_at,
        s.image_path,
        u.name AS user_name
    FROM stories s
    LEFT JOIN users u ON u.id = s.user_id
    ORDER BY s.id DESC
");

$stories = $stmt->fetchAll(PDO::FETCH_ASSOC);

admin_header('Stories Management');
?>

<style>
.story-stats {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:16px;
    margin-bottom:22px;
}
.story-stat {
    background:#172033;
    border:1px solid #29364d;
    border-radius:14px;
    padding:20px;
}
.story-stat small {
    display:block;
    color:#9aa9bf;
    margin-bottom:9px;
}
.story-stat strong {
    color:#fff;
    font-size:27px;
}
.story-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(280px,1fr));
    gap:18px;
}
.story-card {
    background:#172033;
    border:1px solid #29364d;
    border-radius:14px;
    overflow:hidden;
}
.story-image {
    width:100%;
    height:180px;
    object-fit:cover;
    display:block;
    background:#0f172a;
}
.story-content {
    padding:18px;
}
.story-content h3 {
    color:#fff;
    margin:0 0 10px;
}
.story-meta {
    color:#9aa9bf;
    font-size:13px;
    margin-bottom:12px;
    line-height:1.7;
}
.story-body {
    color:#cbd5e1;
    line-height:1.6;
    white-space:normal;
    overflow-wrap:anywhere;
    margin-bottom:16px;
}
.story-delete {
    background:#7f1d1d;
    color:#fff;
    border:0;
    padding:9px 14px;
    border-radius:7px;
    cursor:pointer;
}
.story-delete:hover {
    background:#991b1b;
}
.story-empty {
    padding:35px;
    text-align:center;
    color:#9aa9bf;
}
</style>

<div class="story-stats">
    <div class="story-stat">
        <small>Total Stories</small>
        <strong><?= e($totalStories) ?></strong>
    </div>
</div>

<div class="panel">
    <h2 style="margin-top:0;">All User Stories</h2>

    <?php if (isset($_GET['deleted'])): ?>
        <p class="success">Story deleted successfully.</p>
    <?php endif; ?>

    <?php if (!$stories): ?>
        <div class="story-empty">No stories found.</div>
    <?php else: ?>

        <div class="story-grid">

            <?php foreach ($stories as $story): ?>
                <div class="story-card">

                    <?php if (!empty($story['image_path'])): ?>
                        <img
                            class="story-image"
                            src="<?= e('../' . ltrim($story['image_path'], '/')) ?>"
                            alt="<?= e($story['title']) ?>"
                            loading="lazy"
                        >
                    <?php endif; ?>

                    <div class="story-content">

                        <h3><?= e($story['title']) ?></h3>

                        <div class="story-meta">
                            <strong>Author:</strong>
                            <?= e($story['user_name'] ?? 'Unknown User') ?>
                            <br>

                            <strong>Destination:</strong>
                            <?= e($story['destination'] ?? 'Not specified') ?>
                            <br>

                            <strong>Date:</strong>
                            <?= e($story['created_at'] ?? '') ?>
                        </div>

                        <div class="story-body">
                            <?= nl2br(e($story['body'])) ?>
                        </div>

                        <form method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this story?');">

                            <?= csrfField() ?>

                            <input
                                type="hidden"
                                name="story_id"
                                value="<?= (int)$story['id'] ?>"
                            >

                            <button
                                type="submit"
                                name="delete_story"
                                class="story-delete"
                            >
                                Delete Story
                            </button>

                        </form>

                    </div>
                </div>
            <?php endforeach; ?>

        </div>

    <?php endif; ?>
</div>

<?php admin_footer(); ?>
