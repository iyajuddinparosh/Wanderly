```php
<?php
require 'includes/config.php';
require_login();
require_once 'includes/security.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_story') {
    requireCSRF();

    $storyId = (int)($_POST['story_id'] ?? 0);

    // Verify ownership and get image path
    $s = $pdo->prepare(
        'SELECT id, image_path FROM stories WHERE id = ? AND user_id = ?'
    );
    $s->execute([$storyId, $_SESSION['user_id']]);
    $story = $s->fetch();

    if ($story) {
        // Delete story from database
        $d = $pdo->prepare(
            'DELETE FROM stories WHERE id = ? AND user_id = ?'
        );
        $d->execute([$storyId, $_SESSION['user_id']]);

        // Delete uploaded image if it belongs to story uploads
        if (
            !empty($story['image_path']) &&
            strpos($story['image_path'], 'uploads/stories/') === 0
        ) {

            $file = __DIR__ . '/' . $story['image_path'];

            if (is_file($file)) {
                unlink($file);
            }
        }
    }

    header('Location: stories.php');
    exit;
}


$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

    $t = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $destination = trim($_POST['destination'] ?? '');
    $imagePath = null;

    if ($t === '' || $body === '') {
        $error = 'Title and story are required.';
    } else {

        /* Validate optional image */
        if (
            isset($_FILES['story_image']) &&
            $_FILES['story_image']['error'] !== UPLOAD_ERR_NO_FILE
        ) {

            $file = $_FILES['story_image'];

            if ($file['error'] !== UPLOAD_ERR_OK) {
                $error = 'Image upload failed.';
            } elseif ($file['size'] > 2 * 1024 * 1024) {
                $error = 'Image must be 2MB or smaller.';
            } else {

                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $mime = $finfo->file($file['tmp_name']);

                $allowed = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp'
                ];

                if (!isset($allowed[$mime])) {
                    $error = 'Only JPG, PNG and WEBP images are allowed.';
                } else {

                    $uploadDir = __DIR__ . '/uploads/stories/';

                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }

                    $filename = bin2hex(random_bytes(16))
                        . '.' . $allowed[$mime];

                    $target = $uploadDir . $filename;

                    if (move_uploaded_file($file['tmp_name'], $target)) {
                        $imagePath = 'uploads/stories/' . $filename;
                    } else {
                        $error = 'Could not save uploaded image.';
                    }
                }
            }
        }

        if ($error === '') {
            try {
                $s = $pdo->prepare(
                    'INSERT INTO stories
                    (user_id, title, destination, body, image_path)
                    VALUES (?, ?, ?, ?, ?)'
                );

                $s->execute([
                    $_SESSION['user_id'],
                    $t,
                    $destination,
                    $body,
                    $imagePath
                ]);

                header('Location: stories.php');
                exit;
            } catch (PDOException $e) {
                if ($imagePath && file_exists(__DIR__ . '/' . $imagePath)) {
                    unlink(__DIR__ . '/' . $imagePath);
                }

                error_log($e->getMessage());
                $error = 'Could not publish story.';
            }
        }
    }
}

/* Fetch stories */
$s = $pdo->query(
    'SELECT stories.*, users.name
     FROM stories
     JOIN users ON users.id = stories.user_id
     ORDER BY stories.created_at DESC'
);

$stories = $s->fetchAll();

$page_title = 'Travel stories';
require 'includes/header.php';
?>

<main class="page-wrap">

    <div class="page-heading">
        <p class="eyebrow">STORIES FROM THE ROAD</p>
        <h1>Travel stories</h1>
        <p>Share a moment, a place, or a memory.</p>
    </div>

    <?php if ($error): ?>
        <p class="error-message"><?= e($error) ?></p>
    <?php endif; ?>

    <form class="form-panel" method="POST"
        enctype="multipart/form-data">

        <h2>Share your story</h2>

        <?= csrfField() ?>

        <label>
            Title
            <input name="title" required>
        </label>

        <label>
            Destination
            <input name="destination">
        </label>

        <label>
            Your story
            <textarea name="body" required rows="5"></textarea>
        </label>

        <label>
            Story image (optional)
            <input type="file"
                name="story_image"
                accept="image/jpeg,image/png,image/webp">
        </label>

        <p>Maximum image size: 2MB. JPG, PNG or WEBP.</p>

        <button class="btn btn-dark">Publish story</button>

    </form>

    <div class="story-grid">

        <?php foreach ($stories as $st): ?>

            <article class="story-card">

                <p class="eyebrow">
                    <?= e($st['destination'] ?? '') ?>
                </p>

                <h3><?= e($st['title']) ?></h3>

                <?php if (!empty($st['image_path'])): ?>
                    <img
                        src="<?= e($st['image_path']) ?>"
                        alt="<?= e($st['title']) ?>"
                        style="width:100%;height:auto;border-radius:12px;">
                <?php endif; ?>

                <p class="story-by">
                    By <?= e($st['name']) ?>
                </p>

                <p>
                    <?= e(mb_substr($st['body'], 0, 260)) ?>
                    <?= mb_strlen($st['body']) > 260 ? '…' : '' ?>
                </p>
                <form method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this story?');">

                    <?= csrfField() ?>

                    <input type="hidden" name="action" value="delete_story">
                    <input type="hidden" name="story_id" value="<?= (int)$st['id'] ?>">

                    <button type="submit" class="btn btn-dark">
                        Delete story
                    </button>

                </form>


            </article>

        <?php endforeach; ?>

    </div>

</main>

<?php require 'includes/footer.php'; ?>
```