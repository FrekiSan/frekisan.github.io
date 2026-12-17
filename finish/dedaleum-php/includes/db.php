<?php
$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'dedaleum';
$user = getenv('DB_USER') ?: 'dedale';
$pass = getenv('DB_PASS') ?: 'dedale';
$dsn = "mysql:host={$host};dbname={$db};charset=utf8mb4";
$options = [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC];
try { $pdo = new PDO($dsn, $user, $pass, $options); } catch (Exception $e) { http_response_code(500); echo "DB error"; exit; }
?>
