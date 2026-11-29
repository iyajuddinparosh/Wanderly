```php
<?php
require 'includes/config.php';
require_once 'includes/security.php';

$id = (int)($_GET['id'] ?? 0);

$s = $pdo->prepare(
    'SELECT d.*, c.name category
     FROM destinations d
     LEFT JOIN categories c ON c.id = d.category_id
     WHERE d.id = ?'
);
$s->execute([$id]);
$d = $s->fetch();

if (!$d) {
    http_response_code(404);
    exit('Destination not found');
}

$page_title = $d['name'];
require 'includes/header.php';

$rv = $pdo->prepare(
    'SELECT r.*, u.name
     FROM reviews r
     JOIN users u ON u.id = r.user_id
     WHERE destination_id = ?
     ORDER BY r.created_at DESC'
);
$rv->execute([$id]);
$reviews = $rv->fetchAll();
?>

<main class="page-wrap">

    <div class="detail-hero"
        style="background-image:linear-gradient(0deg,#0008,transparent),url('<?= e($d['image_url']) ?>')">

        <div>
            <p class="eyebrow">
                DESTINATION · <?= e($d['category'] ?? 'Explore') ?>
            </p>

            <h1><?= e($d['name']) ?></h1>
            <p><?= e($d['country']) ?></p>
        </div>

    </div>

    <div class="detail-layout">

        <section>

            <h2>About this place</h2>

            <p><?= e($d['description']) ?></p>

            <p>
                <strong>Best time to visit:</strong>
                <?= e($d['best_time'] ?? 'Check seasonal conditions') ?>
            </p>

            <h2>Traveler reviews</h2>

            <?php if (count($reviews) > 0): ?>

                <?php foreach ($reviews as $r): ?>

                    <article class="review">

                        <strong>
                            <?= e($r['name']) ?>
                            ·
                            <?= str_repeat('★', (int)$r['rating']) ?>
                            <?= str_repeat('☆', 5 - (int)$r['rating']) ?>
                        </strong>

                        <p><?= e($r['review_text']) ?></p>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No reviews yet. Be the first to review this destination!</p>

            <?php endif; ?>

            <?php if (logged_in()): ?>

                <form class="form-panel"
                    method="POST"
                    action="api/review.php">

                    <?= csrfField() ?>

                    <input type="hidden"
                        name="destination_id"
                        value="<?= (int)$id ?>">

                    <label>
                        Rating

                        <select name="rating" required>
                            <option value="5">5 - Excellent</option>
                            <option value="4">4 - Very good</option>
                            <option value="3">3 - Good</option>
                            <option value="2">2 - Fair</option>
                            <option value="1">1 - Poor</option>
                        </select>
                    </label>

                    <label>
                        Your review

                        <textarea name="review_text"
                            required
                            maxlength="5000"></textarea>
                    </label>

                    <button class="btn btn-dark">
                        Submit review
                    </button>

                </form>

            <?php else: ?>

                <p>
                    <a class="text-link" href="auth/login.php">
                        Log in
                    </a>
                    to leave a review.
                </p>

            <?php endif; ?>

        </section>

        <aside class="side-panel">

            <h3>Plan a visit</h3>

            <p>Save this destination and add it to your trip.</p>

            <button class="btn btn-dark heart-detail"
                data-id="<?= (int)$id ?>">
                ♡ Save to wishlist
            </button>

            <a class="btn btn-outline" href="trips.php">
                Plan a trip
            </a>

        </aside>

    </div>

</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).on('click', '.heart-detail', function() {
        const b = $(this);

        $.post('/wanderly/api/favorite.php', {
                destination_id: b.data('id'),
                csrf_token: $('input[name="csrf_token"]').first().val()
            })
            .done(function(r) {
                b.text(r.saved ? '♥ Saved' : '♡ Save to wishlist');
            })
            .fail(function(xhr) {
                if (xhr.status === 401) {
                    location.href = '/wanderly/auth/login.php';
                } else if (xhr.status === 403) {
                    alert('Security token invalid. Refresh the page and retry.');
                } else {
                    alert('Could not update wishlist.');
                }
            });
    });
</script>

<?php require 'includes/footer.php'; ?>
```