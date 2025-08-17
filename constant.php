<?php
// File: constant.php
define('HOST_NAME', '127.0.0.1');
define('DATABASE_NAME', 'role_based_db');
define('DATABASE_USER', 'root');
define('DATABASE_PASS', 'Car3ana!');

$mysqli = new mysqli(HOST_NAME, DATABASE_USER, DATABASE_PASS, DATABASE_NAME);

if ($mysqli->connect_error) {
    die("DB Connection failed: " . $mysqli->connect_error);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>