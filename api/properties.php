<?php
/**
 * AJAX Endpoint: GET /api/properties.php
 * Returns filtered PG properties as JSON without page reload.
 */

require_once __DIR__ . '/../includes/functions.php';

$pdo = get_db_connection();
$userId = current_user_id();

$filters = [
    'city' => $_GET['city'] ?? '',
    'gender' => $_GET['gender'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'min_price' => $_GET['min_price'] ?? '',
    'q' => $_GET['q'] ?? '',
    'sort' => $_GET['sort'] ?? 'rating_desc',
];

$properties = fetch_properties($pdo, $filters, $userId);

json_response([
    'success' => true,
    'count' => count($properties),
    'logged_in' => $userId !== null,
    'properties' => $properties,
]);
