<?php
session_start();
require_once '/var/www/includes/db.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['pseudo'])) {
  $pseudo = trim($_POST['pseudo']);
  if ($pseudo!=='') {
    $stmt = $pdo->prepare("INSERT INTO players (pseudo) VALUES (?) ON DUPLICATE KEY UPDATE pseudo=VALUES(pseudo)");
    $stmt->execute([$pseudo]);
    $player_id = $pdo->lastInsertId();
    if (!$player_id) { $stmt=$pdo->prepare("SELECT id FROM players WHERE pseudo=?"); $stmt->execute([$pseudo]); $player_id = $stmt->fetchColumn(); }
    $_SESSION['player_id']=(int)$player_id; $_SESSION['pseudo']=$pseudo;
    header('Location: /game.php'); exit;
  }
}
?><!doctype html><html lang="fr"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width, initial-scale=1"/><title>Dédaleum – Start</title><link rel="stylesheet" href="assets/css/style.css"/></head><body>
<div class="container"><h1>Dédaleum</h1>
<form method="post" class="card"><label>Pseudo</label><input type="text" name="pseudo" placeholder="Votre pseudo" required/><button type="submit">Jouer</button></form>
<p><a href="/leaderboard.php">Voir le classement</a></p></div></body></html>
