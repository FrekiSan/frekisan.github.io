<?php
$pdo = new PDO("mysql:host=db;dbname=keolis", "root", "root", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
