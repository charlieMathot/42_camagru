<?php

echo "<h1> Camagru Infrastructure is LIVE</h1>";

// Check if PHP can see the .env variables
$db_name = getenv('DB_NAME');
$db_host = getenv('DB_HOST') ?: 'db';
echo "<p>Connected to project: <strong>" . ($db_name ?: "Unknown (Check .env)") . "</strong></p>";

// Check Database Connection
try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8",
        getenv('DB_USER'),
        getenv('DB_PASSWORD')
    );
    echo "<p style='color: green;'> PHP can talk to MariaDB!</p>";
} catch (PDOException $e) {
    echo "<p style='color: red;'> Database Error: " . $e->getMessage() . "</p>";
}
