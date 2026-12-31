<?php
/**
 * AJAX Endpoint: POST /api/toggle_interest.php
 * Marks or unmarks a property as "Interested" (shortlist) for the logged-in user.
 */

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$userId = current_user_id();
if ($userId === null) {
    json_response([
        'success' => false,
        'requires_auth' => true,
        'message' => 'Please login to shortlist properties.',
    ], 401);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$propertyId = isset($data['property_id']) ? (int) $data['property_id'] : 0;
if ($propertyId <= 0) {
    json_response(['success' => false, 'message' => 'Invalid property ID.'], 400);
}

$pdo = get_db_connection();

// Verify property exists
$propCheck = $pdo->prepare("SELECT id, name FROM properties WHERE id = ?");
$propCheck->execute([$propertyId]);
$property = $propCheck->fetch();

if (!$property) {
    json_response(['success' => false, 'message' => 'Property not found.'], 404);
}

// Check current interest status
$checkStmt = $pdo->prepare("SELECT 1 FROM interested_users WHERE user_id = ? AND property_id = ?");
$checkStmt->execute([$userId, $propertyId]);
$exists = (bool) $checkStmt->fetchColumn();

if ($exists) {
    $delStmt = $pdo->prepare("DELETE FROM interested_users WHERE user_id = ? AND property_id = ?");
    $delStmt->execute([$userId, $propertyId]);
    $isInterested = false;
    $message = 'Removed "' . $property['name'] . '" from your shortlist.';
} else {
    $insStmt = $pdo->prepare("INSERT INTO interested_users (user_id, property_id) VALUES (?, ?)");
    $insStmt->execute([$userId, $propertyId]);
    $isInterested = true;
    $message = 'Added "' . $property['name'] . '" to your shortlist!';
}

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM interested_users WHERE property_id = ?");
$countStmt->execute([$propertyId]);
$interestedCount = (int) $countStmt->fetchColumn();

$userCountStmt = $pdo->prepare("SELECT COUNT(*) FROM interested_users WHERE user_id = ?");
$userCountStmt->execute([$userId]);
$userShortlistCount = (int) $userCountStmt->fetchColumn();

json_response([
    'success' => true,
    'property_id' => $propertyId,
    'is_interested' => $isInterested,
    'interested_count' => $interestedCount,
    'user_shortlist_count' => $userShortlistCount,
    'message' => $message,
]);
