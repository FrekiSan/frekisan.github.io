<?php
session_start();
require_once '/var/www/includes/db.php';
if (!isset($_SESSION['player_id'])) { header('Location: /index.php'); exit; }
$player_id = (int)$_SESSION['player_id'];
$stmt = $pdo->prepare("INSERT INTO games (player_id) VALUES (?)"); $stmt->execute([$player_id]); $game_id=(int)$pdo->lastInsertId();
?><!doctype html><html lang="fr"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width, initial-scale=1"/><title>Dédaleum – Partie</title><link rel="stylesheet" href="assets/css/style.css"/></head><body>
<div class="container"><div class="header"><h1>Dédaleum</h1><div>Joueur: <strong><?php echo htmlspecialchars($_SESSION['pseudo']); ?></strong></div></div>
<div class="hud"><div>⏱️ Temps: <span id="time">0.0s</span></div><div>🧭 Mouvements: <span id="moves">0</span></div></div>
<canvas id="maze" width="640" height="640"></canvas>
<div class="actions"><button id="reset">Recommencer</button><a class="btn" href="/leaderboard.php">Classement</a><a class="btn" href="/index.php">Quitter</a></div></div>
<script>const GAME_ID = <?php echo $game_id; ?>;</script><script src="assets/js/game.js"></script></body></html>
