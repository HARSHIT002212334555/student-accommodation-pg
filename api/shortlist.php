<?php
/**
 * AJAX Endpoint: GET /api/shortlist.php
 * Returns the logged-in student's shortlisted (interested) properties.
 */

require_once __DIR__ . '/../includes/functions.php';

$userId = current_user_id();
if ($userId === null) {
    json_response([
        'success' => true,
        'logged_in' => false,
        'properties' => [],
    ]);
}

$pdo = get_db_connection();

$stmt = $pdo->prepare("
    SELECT
        p.id,
        p.name,
        p.city,
        p.address,
        p.price,
        p.gender,
        p.rating,
        p.image,
        p.sharing_types
    FROM interested_users iu
    INNER JOIN properties p ON p.id = iu.property_id
    WHERE iu.user_id = ?
    ORDER BY iu.created_at DESC
");
$stmt->execute([$userId]);
$rows = $stmt->fetchAll();

foreach ($rows as &$row) {
    $row['id'] = (int) $row['id'];
    $row['price'] = (int) $row['price'];
    $row['rating'] = (float) $row['rating'];
    $row['is_interested'] = true;
}

json_response([
    'success' => true,
    'logged_in' => true,
    'count' => count($rows),
    'properties' => $rows,
]);
