<?php
require_once 'includes/db.php';
$pdo = getPDO();
$new_hash = password_hash('admin123', PASSWORD_BCRYPT);

// Mettre à jour le client
$stmt = $pdo->prepare("UPDATE clients SET mot_de_passe = ? WHERE email = ?");
$stmt->execute([$new_hash, 'mamadou.diop@email.sn']);

// Mettre à jour le fournisseur
$stmt = $pdo->prepare("UPDATE fournisseurs SET mot_de_passe = ? WHERE email = ?");
$stmt->execute([$new_hash, 'contact@sunutech.sn']);

echo "Mise à jour réussie ! Le mot de passe de 'mamadou.diop@email.sn' et 'contact@sunutech.sn' est maintenant 'admin123'.";
echo "<br><a href='login.php'>Retour à la connexion</a>";
?>
