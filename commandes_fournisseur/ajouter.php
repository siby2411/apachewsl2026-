<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();
$pdo = getPDO();

$produits = $pdo->query("SELECT id, code, nom, prix_achat FROM produits")->fetchAll();
$fournisseurs = $pdo->query("SELECT id, nom FROM fournisseurs")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $num = 'ACH-' . date('Ymd-His');
        $stmt = $pdo->prepare("INSERT INTO commandes_fournisseur (numero_commande, fournisseur_id, total_ttc) VALUES (?, ?, ?)");
        $stmt->execute([$num, $_POST['fournisseur_id'], $_POST['total_general']]);
        $cmd_id = $pdo->lastInsertId();

        $stmtLigne = $pdo->prepare("INSERT INTO lignes_commande_fournisseur (commande_id, produit_id, quantite, prix_achat) VALUES (?, ?, ?, ?)");
        $stmtStock = $pdo->prepare("UPDATE produits SET quantite_stock = quantite_stock + ? WHERE id = ?");

        foreach ($_POST['produits'] as $i => $p_id) {
            if ($p_id) {
                $stmtLigne->execute([$cmd_id, $p_id, $_POST['quantites'][$i], $_POST['prix'][$i]]);
                $stmtStock->execute([$_POST['quantites'][$i], $p_id]); // Mise à jour automatique du stock
            }
        }
        $pdo->commit();
        $success = "Achat enregistré et stock mis à jour.";
    } catch (Exception $e) { $pdo->rollBack(); $error = $e->getMessage(); }
}
?>
