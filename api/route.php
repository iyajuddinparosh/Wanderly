<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/crud.php';

header('Content-Type: application/json; charset=utf-8');

function apiResponse($status, $data)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function apiRequireUser()
{
    $user = tokenUser();

    if (!$user) {
        apiResponse(401, ['error' => 'Invalid or missing token']);
    }

    return $user;
}

$method = $_SERVER['REQUEST_METHOD'];
$resource = $_GET['resource'] ?? '';

try {

    // PUBLIC: Destinations
    if ($resource === 'destinations') {
        if ($method !== 'GET') {
            apiResponse(405, ['error' => 'Method not allowed']);
        }

        apiResponse(200, getDestinations($_GET));
    }

    // PROTECTED: Trips
    if ($resource === 'trips') {

        if ($method === 'GET') {
            $user = apiRequireUser();

            apiResponse(200, getUserTrips((int)$user['sub']));
        }

        if ($method === 'POST') {
            $user = apiRequireUser();

            $raw = file_get_contents('php://input');
            $data = json_decode($raw, true);

            if (!is_array($data)) {
                apiResponse(400, ['error' => 'Invalid JSON']);
            }

            $title = trim($data['title'] ?? '');

            if ($title === '') {
                apiResponse(400, ['error' => 'Title is required']);
            }

            $data['title'] = $title;

            $tripId = createTripPlan((int)$user['sub'], $data);

            apiResponse(201, [
                'success' => true,
                'id' => $tripId
            ]);
        }

        apiResponse(405, ['error' => 'Method not allowed']);
    }

    apiResponse(404, ['error' => 'Resource not found']);
} catch (Throwable $e) {

    error_log('Wanderly API error: ' . $e->getMessage());

    apiResponse(500, ['error' => 'Internal server error']);
}
