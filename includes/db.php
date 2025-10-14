<?php
// Database Connection Configuration
$db_url = getenv('DATABASE_URL');

if ($db_url) {
    // Parse DATABASE_URL
    $db_parts = parse_url($db_url);
    $db_host = $db_parts['host'];
    $db_port = $db_parts['port'] ?? 5432;
    $db_name = ltrim($db_parts['path'], '/');
    $db_user = $db_parts['user'];
    $db_pass = $db_parts['pass'];
} else {
    die("Database configuration not found!");
}

try {
    $dsn = "pgsql:host=$db_host;port=$db_port;dbname=$db_name";
    $conn = new PDO($dsn, $db_user, $db_pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
