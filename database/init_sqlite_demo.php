<?php
/**
 * Local Preview Helper: Initializes database/pglife_demo.sqlite for zero-config
 * testing when a local MySQL server is not running.
 * Usage: php database/init_sqlite_demo.php
 */

$sqlitePath = __DIR__ . '/pglife_demo.sqlite';
if (file_exists($sqlitePath)) {
    unlink($sqlitePath);
}

$pdo = new PDO('sqlite:' . $sqlitePath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON;');

$pdo->exec("
CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    phone TEXT NOT NULL,
    college_name TEXT DEFAULT NULL,
    gender TEXT DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE properties (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    city TEXT NOT NULL,
    address TEXT NOT NULL,
    description TEXT NOT NULL,
    price INTEGER NOT NULL,
    gender TEXT NOT NULL,
    rating REAL NOT NULL DEFAULT 4.0,
    rating_clean REAL NOT NULL DEFAULT 4.2,
    rating_food REAL NOT NULL DEFAULT 4.0,
    rating_safety REAL NOT NULL DEFAULT 4.5,
    image TEXT NOT NULL,
    sharing_types TEXT NOT NULL DEFAULT 'Single / Twin / Triple',
    is_verified INTEGER NOT NULL DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE amenities (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL UNIQUE,
    type TEXT NOT NULL DEFAULT 'Common Area',
    icon TEXT NOT NULL DEFAULT 'bi-check-circle'
);

CREATE TABLE property_amenities (
    property_id INTEGER NOT NULL,
    amenity_id INTEGER NOT NULL,
    PRIMARY KEY (property_id, amenity_id),
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (amenity_id) REFERENCES amenities(id) ON DELETE CASCADE
);

CREATE TABLE interested_users (
    user_id INTEGER NOT NULL,
    property_id INTEGER NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, property_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

CREATE TABLE property_images (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    property_id INTEGER NOT NULL,
    image_path TEXT NOT NULL,
    caption TEXT DEFAULT NULL,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);
");

// Extract INSERT statements from database/pglife.sql and execute them in SQLite
$sqlFile = file_get_contents(__DIR__ . '/pglife.sql');
if (preg_match_all('/INSERT INTO\s+`?(\w+)`?.*?;/is', $sqlFile, $matches)) {
    foreach ($matches[0] as $insertSql) {
        $cleanSql = str_replace('`', '', $insertSql);
        $pdo->exec($cleanSql);
    }
}

echo "SQLite demo database initialized at: {$sqlitePath}\n";
