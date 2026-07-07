<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/header.php';
require_once 'includes/menu.php';

$pdo = getPDO();
$kpi_vente = $pdo->query("SELECT SUM(total_ttc) as ca FROM commandes WHERE statut = 'confirmée'")->fetch();
$kpi_clients = $pdo->query("SELECT COUNT(*) as total FROM clients")->fetch();
$top = $pdo->query("SELECT p.nom, SUM(l.quantite) as qte, SUM(l.total_ttc) as ca FROM lignes_commande l JOIN produits p ON l.produit_id = p.id GROUP BY p.id ORDER BY ca DESC LIMIT 5")->fetchAll();
?>

<div class="container">
    <div class="row g-4">
        <div class="col-md-6"><div class="card bg-primary text-white p-4 shadow"><h5>Chiffre d'Affaires</h5><h2><?= number_format($kpi_vente['ca'] ?? 0, 0, ',', ' ') ?> FCFA</h2></div></div>
        <div class="col-md-6"><div class="card bg-success text-white p-4 shadow"><h5>Total Clients</h5><h2><?= $kpi_clients['total'] ?></h2></div></div>
    </div>
    <div class="mt-5 card shadow-sm">
        <div class="card-header bg-white"><h5>Top 5 Performances</h5></div>
        <table class="table table-hover mb-0">
            <thead class="table-light"><tr><th>Produit</th><th>Qté</th><th>CA (FCFA)</th></tr></thead>
            <tbody>
                <?php foreach($top as $p): ?>
                <tr><td><?=$p['nom']?></td><td><?=$p['qte']?></td><td class="fw-bold"><?=number_format($p['ca'], 0, ',', ' ')?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
