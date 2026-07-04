<?php
$count_ch = $pdo->query("SELECT COUNT(*) FROM chambres")->fetchColumn();
$count_cl = $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn();
?>
<div class="form-grid">
    <div class="card"><h3>🏨 <?= $count_ch ?></h3><p>Chambres Total</p></div>
    <div class="card"><h3>👥 <?= $count_cl ?></h3><p>Clients Enregistrés</p></div>
</div>
