<?php
/**
 * Shared Helper Functions for PG Life Student Accommodation
 */

require_once __DIR__ . '/../config/database.php';

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] > 0;
}

function current_user_id(): ?int
{
    return is_logged_in() ? (int) $_SESSION['user_id'] : null;
}

function current_user_name(): string
{
    return $_SESSION['user_name'] ?? '';
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function format_inr(int|float $amount): string
{
    return '₹' . number_format((float) $amount);
}

function gender_label(string $gender): string
{
    return match (strtolower($gender)) {
        'male' => 'Boys PG',
        'female' => 'Girls PG',
        default => 'Co-Living (Unisex)',
    };
}

function gender_badge_class(string $gender): string
{
    return match (strtolower($gender)) {
        'male' => 'badge-boys',
        'female' => 'badge-girls',
        default => 'badge-unisex',
    };
}

/**
 * Fetch filtered property list with interested count and current user's shortlist state.
 */
function fetch_properties(PDO $pdo, array $filters = [], ?int $userId = null): array
{
    $sql = "
        SELECT
            p.id,
            p.name,
            p.city,
            p.address,
            p.description,
            p.price,
            p.gender,
            p.rating,
            p.rating_clean,
            p.rating_food,
            p.rating_safety,
            p.image,
            p.sharing_types,
            p.is_verified,
            COUNT(DISTINCT iu_all.user_id) AS interested_count
        FROM properties p
        LEFT JOIN interested_users iu_all ON iu_all.property_id = p.id
        WHERE 1 = 1
    ";

    $params = [];

    if (!empty($filters['city']) && strtolower($filters['city']) !== 'all') {
        $sql .= " AND LOWER(p.city) = LOWER(?)";
        $params[] = trim($filters['city']);
    }

    if (!empty($filters['gender']) && strtolower($filters['gender']) !== 'all') {
        $sql .= " AND LOWER(p.gender) = LOWER(?)";
        $params[] = trim($filters['gender']);
    }

    if (!empty($filters['max_price']) && is_numeric($filters['max_price'])) {
        $sql .= " AND p.price <= ?";
        $params[] = (int) $filters['max_price'];
    }

    if (!empty($filters['min_price']) && is_numeric($filters['min_price'])) {
        $sql .= " AND p.price >= ?";
        $params[] = (int) $filters['min_price'];
    }

    if (!empty($filters['q'])) {
        $term = '%' . trim($filters['q']) . '%';
        $sql .= " AND (LOWER(p.name) LIKE LOWER(?) OR LOWER(p.address) LIKE LOWER(?) OR LOWER(p.city) LIKE LOWER(?))";
        $params[] = $term;
        $params[] = $term;
        $params[] = $term;
    }

    $sql .= " GROUP BY p.id";

    $sort = $filters['sort'] ?? 'rating_desc';
    $sql .= match ($sort) {
        'price_asc' => " ORDER BY p.price ASC, p.rating DESC",
        'price_desc' => " ORDER BY p.price DESC, p.rating DESC",
        default => " ORDER BY p.rating DESC, p.price ASC",
    };

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    $interestedIds = [];
    if ($userId !== null) {
        $uStmt = $pdo->prepare("SELECT property_id FROM interested_users WHERE user_id = ?");
        $uStmt->execute([$userId]);
        $interestedIds = array_map('intval', $uStmt->fetchAll(PDO::FETCH_COLUMN));
    }

    // Fetch top amenities per property for cards
    $amStmt = $pdo->query("
        SELECT pa.property_id, a.name, a.icon
        FROM property_amenities pa
        INNER JOIN amenities a ON a.id = pa.amenity_id
        ORDER BY a.id ASC
    ");
    $amenitiesByProperty = [];
    foreach ($amStmt->fetchAll() as $am) {
        $pid = (int) $am['property_id'];
        $amenitiesByProperty[$pid][] = [
            'name' => $am['name'],
            'icon' => $am['icon'],
        ];
    }

    foreach ($rows as &$row) {
        $pid = (int) $row['id'];
        $row['id'] = $pid;
        $row['price'] = (int) $row['price'];
        $row['rating'] = (float) $row['rating'];
        $row['interested_count'] = (int) $row['interested_count'];
        $row['is_verified'] = (bool) $row['is_verified'];
        $row['is_interested'] = in_array($pid, $interestedIds, true);
        $row['amenities'] = array_slice($amenitiesByProperty[$pid] ?? [], 0, 4);
    }

    return $rows;
}

/**
 * Fetch distinct available cities from database.
 */
function fetch_cities(PDO $pdo): array
{
    $stmt = $pdo->query("SELECT DISTINCT city FROM properties ORDER BY city ASC");
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}
