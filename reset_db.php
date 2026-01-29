<?php
/**
 * Database Reset Script
 * Run this once to:
 * 1. Drop the old hawkaero database
 * 2. Create a fresh hawkaero database
 * 3. Create the contact_messages table
 * 
 * DELETE THIS FILE after running!
 */

require_once __DIR__ . '/../db_config.php';

// This will use the fallback MySQL connection from db_config.php
// which should have direct host credentials

$reset_host = '127.0.0.1';
$reset_user = 'root';
$reset_pass = '';
$reset_db = 'hawkaero';

// Connect without selecting a database first
$mysqli = new mysqli($reset_host, $reset_user, $reset_pass);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "<h2>Database Reset</h2>";

// Drop old database
$sql = "DROP DATABASE IF EXISTS $reset_db";
if ($mysqli->query($sql)) {
    echo "✓ Old database dropped<br>";
} else {
    echo "✗ Error dropping database: " . $mysqli->error . "<br>";
}

// Create new database
$sql = "CREATE DATABASE $reset_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($mysqli->query($sql)) {
    echo "✓ New database created<br>";
} else {
    echo "✗ Error creating database: " . $mysqli->error . "<br>";
}

// Select the new database
$mysqli->select_db($reset_db);

// Create contact_messages table
$sql = "CREATE TABLE contact_messages (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(100),
    country_code VARCHAR(10),
    company VARCHAR(255),
    country VARCHAR(255),
    drone VARCHAR(50),
    message TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    INDEX idx_email (email),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if ($mysqli->query($sql)) {
    echo "✓ contact_messages table created<br><br>";
    echo "<p style='color: green; font-weight: bold;'>Database reset complete! You can now use the contact form.</p>";
} else {
    echo "✗ Error creating table: " . $mysqli->error . "<br>";
}

// Close connection
$mysqli->close();
?>
