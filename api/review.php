```php
<?php
require '../includes/config.php';
require_login();
require_once '../includes/security.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../explore.php');
    exit;
}

requireCSRF();

$id = (int)($_POST['destination_id'] ?? 0);
$ratingInput = $_POST['rating'] ?? '';
$text = trim($_POST['review_text'] ?? '');

/* Validate destination */
if ($id <= 0) {
    http_response_code(400);
    exit('Invalid destination.');
}

$check = $pdo->prepare('SELECT id FROM destinations WHERE id = ?');
$check->execute([$id]);

if (!$check->fetch()) {
    http_response_code(404);
    exit('Destination not found.');
}

/* Validate rating */
if (
    !is_numeric($ratingInput) ||
    (int)$ratingInput < 1 ||
    (int)$ratingInput > 5 ||
    (string)(int)$ratingInput !== (string)$ratingInput
) {

    http_response_code(400);
    exit('Rating must be between 1 and 5.');
}

$rating = (int)$ratingInput;

/* Validate review */
if ($text === '' || mb_strlen($text) > 5000) {
    http_response_code(400);
    exit('Review must be between 1 and 5000 characters.');
}

/* Insert review */
$s = $pdo->prepare(
    'INSERT INTO reviews (user_id, destination_id, rating, review_text)
     VALUES (?, ?, ?, ?)'
);

$s->execute([
    $_SESSION['user_id'],
    $id,
    $rating,
    $text
]);

header('Location: ../destination.php?id=' . $id);
exit;
?>
```