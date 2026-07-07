<?php
session_start();
require_once 'includes/db.php';
if (isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$error = ''; 
$type = $_GET['type'] ?? 'client';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $type = $_POST['type'] ?? 'client';
    $pdo = getPDO();
    
    $stmt = $pdo->prepare($type === 'client' 
        ? "SELECT id, nom, prenom, email, mot_de_passe FROM clients WHERE email = ? AND actif = 1" 
        : "SELECT id, nom, email, mot_de_passe FROM fournisseurs WHERE email = ? AND actif = 1");
    
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['mot_de_passe'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $type;
        $_SESSION['user_name'] = $type === 'client' ? ($user['prenom'] . ' ' . $user['nom']) : $user['nom'];
        
        $pdo->prepare($type === 'client' ? "UPDATE clients SET derniere_connexion = NOW() WHERE id = ?" : "UPDATE fournisseurs SET derniere_connexion = NOW() WHERE id = ?")
            ->execute([$user['id']]);
            
        header('Location: index.php'); exit;
    } else {
        $error = "Email ou mot de passe incorrect.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><title>Connexion Portail</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-dark text-white d-flex align-items-center justify-content-center" style="min-height:100vh;">
<div class="card p-4 text-dark" style="width:100%; max-width:500px;">
    <h3 class="text-center mb-4">OMEGA PORTAIL</h3>
    <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
    <form method="post">
        <select name="type" class="form-select mb-3"><option value="client" <?= $type=='client'?'selected':'' ?>>Client</option><option value="fournisseur" <?= $type=='fournisseur'?'selected':'' ?>>Fournisseur</option></select>
        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
        <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>
        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>
    <div class="mt-4 p-3 bg-light border rounded small">
        <strong>Identifiants de test (Mot de passe: admin123) :</strong>
        <ul class="list-unstyled mt-2 mb-0">
            <li>Clients : <code>mamadou.diop@email.sn</code>, <code>aicha.fall@email.sn</code>, <code>contact@ndiaye.sn</code>, <code>oumar.sow@email.sn</code>, <code>commercial@dieng.sn</code></li>
            <li>Fournisseurs : <code>contact@sunutech.sn</code>, <code>commercial@express-info.sn</code>, <code>contact@materielplus.sn</code></li>
        </ul>
    </div>
</div>
</body></html>
