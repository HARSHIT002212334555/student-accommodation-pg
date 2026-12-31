<?php
/**
 * AJAX Endpoint: POST /api/signup.php
 * Registers a new student user and starts an authenticated session.
 */

require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed.'], 405);
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    $data = $_POST;
}

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$phone = trim($data['phone'] ?? '');
$password = (string) ($data['password'] ?? '');
$college = trim($data['college_name'] ?? '');
$gender = trim($data['gender'] ?? 'male');

if ($name === '' || strlen($name) < 2) {
    json_response(['success' => false, 'message' => 'Please enter your full name (at least 2 characters).'], 400);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['success' => false, 'message' => 'Please enter a valid email address.'], 400);
}
if (!preg_match('/^[0-9+\-\s]{10,15}$/', $phone)) {
    json_response(['success' => false, 'message' => 'Please enter a valid 10-digit phone number.'], 400);
}
if (strlen($password) < 6) {
    json_response(['success' => false, 'message' => 'Password must be at least 6 characters long.'], 400);
}
if (!in_array($gender, ['male', 'female', 'other'], true)) {
    $gender = 'other';
}

$pdo = get_db_connection();

$check = $pdo->prepare("SELECT id FROM users WHERE LOWER(email) = LOWER(?)");
$check->execute([$email]);
if ($check->fetch()) {
    json_response(['success' => false, 'message' => 'An account with this email already exists. Please login.'], 409);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("
    INSERT INTO users (name, email, password, phone, college_name, gender)
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->execute([$name, $email, $hash, $phone, $college ?: null, $gender]);

$userId = (int) $pdo->lastInsertId();
$_SESSION['user_id'] = $userId;
$_SESSION['user_name'] = $name;
$_SESSION['user_email'] = $email;

json_response([
    'success' => true,
    'message' => 'Account created! Welcome to PG Life, ' . $name . '.',
    'user' => [
        'id' => $userId,
        'name' => $name,
        'email' => $email,
    ],
], 201);
