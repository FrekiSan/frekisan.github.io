<?php
header('Content-Type: application/json');
session_start();
if ($_SERVER['REQUEST_METHOD']!=='POST'){ http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
require_once '/var/www/includes/db.php';
$input = json_decode(file_get_contents('php://input'), true);
$game_id = (int)($input['game_id'] ?? 0);
$moves = (int)($input['moves'] ?? 0);
$time_ms = (int)($input['time_ms'] ?? 0);
$score = (int)($input['score'] ?? 0);
if(!$game_id){ http_response_code(400); echo json_encode(['error'=>'game_id required']); exit; }
$stmt = $pdo->prepare("UPDATE games SET moves=?, time_ms=?, score=?, finished_at=NOW() WHERE id=?");
$stmt->execute([$moves,$time_ms,$score,$game_id]);
echo json_encode(['ok'=>true]);
