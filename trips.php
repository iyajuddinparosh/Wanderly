```php
<?php
require 'includes/config.php';
require_login();
require_once 'includes/security.php';

$error = '';
$editTrip = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRF();

    $action = $_POST['action'] ?? 'create';
    $title = trim($_POST['title'] ?? '');
    $start = $_POST['start_date'] ?? '';
    $end = $_POST['end_date'] ?? '';
    $notes = trim($_POST['notes'] ?? '');

    try {
        if ($action === 'create') {
            if ($title === '') {
                $error = 'Trip name is required.';
            } else {
                $s = $pdo->prepare(
                    'INSERT INTO trips (user_id, title, start_date, end_date, notes)
                     VALUES (?, ?, ?, ?, ?)'
                );
                $s->execute([
                    $_SESSION['user_id'],
                    $title,
                    $start ?: null,
                    $end ?: null,
                    $notes
                ]);
                header('Location: trips.php');
                exit;
            }
        } elseif ($action === 'update') {
            $id = (int)($_POST['trip_id'] ?? 0);

            if ($title === '' || $id <= 0) {
                $error = 'Invalid trip details.';
            } else {
                $s = $pdo->prepare(
                    'UPDATE trips
                     SET title = ?, start_date = ?, end_date = ?, notes = ?
                     WHERE id = ? AND user_id = ?'
                );
                $s->execute([
                    $title,
                    $start ?: null,
                    $end ?: null,
                    $notes,
                    $id,
                    $_SESSION['user_id']
                ]);

                header('Location: trips.php');
                exit;
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['trip_id'] ?? 0);

            $s = $pdo->prepare(
                'DELETE FROM trips WHERE id = ? AND user_id = ?'
            );
            $s->execute([$id, $_SESSION['user_id']]);

            header('Location: trips.php');
            exit;
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'Something went wrong. Please try again.';
    }
}

/* Load trip for editing */
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];

    $s = $pdo->prepare(
        'SELECT * FROM trips WHERE id = ? AND user_id = ?'
    );
    $s->execute([$id, $_SESSION['user_id']]);
    $editTrip = $s->fetch();

    if (!$editTrip) {
        $error = 'Trip not found.';
    }
}

/* Fetch current user's trips */
$s = $pdo->prepare(
    'SELECT * FROM trips WHERE user_id = ? ORDER BY created_at DESC'
);
$s->execute([$_SESSION['user_id']]);
$trips = $s->fetchAll();

$page_title = 'My trips';
require 'includes/header.php';
?>

<main class="page-wrap">

    <div class="page-heading">
        <p class="eyebrow">YOUR PERSONAL JOURNEYS</p>
        <h1>My trips</h1>
        <p>Make a plan, save the details, and let the adventure unfold.</p>
    </div>

    <?php if ($error): ?>
        <p class="error-message"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="form-panel trip-form">

        <h2><?= $editTrip ? 'Edit trip' : 'Create a trip' ?></h2>

        <?= csrfField() ?>

        <input type="hidden" name="action"
            value="<?= $editTrip ? 'update' : 'create' ?>">

        <?php if ($editTrip): ?>
            <input type="hidden" name="trip_id"
                value="<?= (int)$editTrip['id'] ?>">
        <?php endif; ?>

        <label>
            Trip name
            <input name="title" required
                placeholder="e.g. Summer in Japan"
                value="<?= e($editTrip['title'] ?? '') ?>">
        </label>

        <div class="date-row">

            <label>
                Start date
                <input type="date" name="start_date"
                    value="<?= e($editTrip['start_date'] ?? '') ?>">
            </label>

            <label>
                End date
                <input type="date" name="end_date"
                    value="<?= e($editTrip['end_date'] ?? '') ?>">
            </label>

        </div>

        <label>
            Notes
            <textarea name="notes"
                placeholder="What are you dreaming about?"><?= e($editTrip['notes'] ?? '') ?></textarea>
        </label>

        <button class="btn btn-dark">
            <?= $editTrip ? 'Update trip' : 'Create trip' ?>
        </button>

        <?php if ($editTrip): ?>
            <a class="text-link" href="trips.php">Cancel edit</a>
        <?php endif; ?>

    </form>

    <div class="trip-grid">

        <?php foreach ($trips as $t): ?>

            <article class="trip-card">

                <p class="eyebrow">YOUR JOURNEY</p>

                <h3><?= e($t['title']) ?></h3>

                <p>
                    <?= e($t['start_date'] ?? 'Date not set') ?>
                    <?= $t['end_date'] ? ' — ' . e($t['end_date']) : '' ?>
                </p>

                <p><?= e($t['notes'] ?? '') ?></p>

                <a class="text-link"
                    href="trip.php?id=<?= (int)$t['id'] ?>">
                    View itinerary ↗
                </a>

                <p>
                    <a class="text-link"
                        href="trips.php?edit=<?= (int)$t['id'] ?>">
                        Edit trip
                    </a>
                </p>

                <form method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this trip?');">

                    <?= csrfField() ?>

                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="trip_id"
                        value="<?= (int)$t['id'] ?>">

                    <button type="submit" class="btn btn-dark">
                        Delete trip
                    </button>

                </form>

            </article>

        <?php endforeach; ?>

    </div>

</main>

<?php require 'includes/footer.php'; ?>
```