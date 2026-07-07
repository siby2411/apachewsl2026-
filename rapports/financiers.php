<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/header.php';
require_once '../includes/menu.php'; // Menu financier
$pdo = getPDO();

$type = $_GET['type'] ?? 'journalier';
if($type == 'mensuel') {
    $sql = "SELECT DATE_FORMAT(date_commande, '%m-%Y') as label, SUM(total_ttc) as ca FROM commandes WHERE statut = 'confirmée' GROUP BY label ORDER BY label DESC";
} elseif($type == 'produit') {
    $sql = "SELECT p.nom as label, SUM(l.total_ttc) as ca FROM lignes_commande l JOIN produits p ON l.produit_id = p.id GROUP BY p.id ORDER BY ca DESC";
} else {
    $sql = "SELECT DATE(date_commande) as label, SUM(total_ttc) as ca FROM commandes WHERE statut = 'confirmée' GROUP BY label ORDER BY label DESC";
}

$data = $pdo->query($sql)->fetchAll();
?>
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white p-3 text-center"><h5>Rapport : <?= ucfirst($type) ?></h5></div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead class="table-primary"><tr><th>Libellé</th><th>Chiffre d'Affaires (FCFA)</th></tr></thead>
                <tbody>
                    <?php foreach($data as $r): ?>
                    <tr><td><?= $r['label'] ?></td><td class="text-primary fw-bold"><?= number_format($r['ca'], 0, ',', ' ') ?></td></tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
