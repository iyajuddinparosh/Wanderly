<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';

header('Content-Type: application/json; charset=utf-8');

function respond($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data);
    exit;
}

try {
    if (!logged_in()) {
        respond(['error' => 'Login required'], 401);
    }

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        respond(['error' => 'POST required'], 405);
    }

    requireCSRF();

    $id = (int)($_POST['destination_id'] ?? 0);

    if ($id <= 0) {
        respond(['error' => 'Invalid destination ID'], 400);
    }

    $checkDest = $pdo->prepare("SELECT id FROM destinations WHERE id = ?");
    $checkDest->execute([$id]);

    if (!$checkDest->fetch()) {
        respond(['error' => 'Destination not found'], 404);
    }

    $check = $pdo->prepare(
        "SELECT id FROM favorites WHERE user_id = ? AND destination_id = ?"
    );
    $check->execute([$_SESSION['user_id'], $id]);

    if ($check->fetch()) {
        $delete = $pdo->prepare(
            "DELETE FROM favorites WHERE user_id = ? AND destination_id = ?"
        );
        $delete->execute([$_SESSION['user_id'], $id]);

        respond(['saved' => false]);
    }

    $insert = $pdo->prepare(
        "INSERT INTO favorites (user_id, destination_id) VALUES (?, ?)"
    );
    $insert->execute([$_SESSION['user_id'], $id]);

    respond(['saved' => true]);
} catch (Throwable $e) {
    error_log('Favorite API error: ' . $e->getMessage());
    respond(['error' => 'Server error'], 500);
}
