<?php
require_once 'includes/db.php';
$pdo = getPDO();
$hash = password_hash('admin123', PASSWORD_BCRYPT);

$pdo->exec("UPDATE clients SET mot_de_passe = '$hash'");
$pdo->exec("UPDATE fournisseurs SET mot_de_passe = '$hash'");

echo "Tous les comptes ont été mis à jour avec le mot de passe : admin123";
?>
