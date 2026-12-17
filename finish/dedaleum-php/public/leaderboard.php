<?php
require_once '/var/www/includes/db.php';
$top = $pdo->query("SELECT g.score, g.moves, g.time_ms, p.pseudo, g.finished_at FROM games g JOIN players p ON p.id=g.player_id WHERE g.finished_at IS NOT NULL ORDER BY g.score DESC, g.time_ms ASC LIMIT 20")->fetchAll();
?><!doctype html><html lang="fr"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width, initial-scale=1"/><title>Dédaleum – Classement</title><link rel="stylesheet" href="assets/css/style.css"/></head><body>
<div class="container"><h1>🏆 Classement</h1><table class="table"><thead><tr><th>Joueur</th><th>Score</th><th>Mouvements</th><th>Temps</th><th>Date</th></tr></thead><tbody>
<?php foreach($top as $r): ?><tr><td><?= htmlspecialchars($r['pseudo']) ?></td><td><?= (int)$r['score'] ?></td><td><?= (int)$r['moves'] ?></td><td><?= number_format($r['time_ms']/1000,2) ?>s</td><td><?= htmlspecialchars($r['finished_at']) ?></td></tr><?php endforeach; ?>
</tbody></table><p><a href="/index.php">↩ Retour</a></p></div></body></html>
