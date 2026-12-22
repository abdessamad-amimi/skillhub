<?php

$host = "localhost";
$db_name = "skillhub_db";
$user = "root";
$password = "abde";

$dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";

$pdo = new PDO($dsn, $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ
]);

?>