<?php
require_once __DIR__ . '/env.php';

$dbHost = env_value('DB_HOST', 'localhost');
$dbUser = env_value('DB_USER', 'root');
$dbPass = env_value('DB_PASS');
$dbName = env_value('DB_NAME', 'gifty');
$dbPort = (int) env_value('DB_PORT', '3306');

$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
if (!$conn) {
    die('Database Not Connected' . mysqli_connect_error());
}
