<?php
// On s'assure que les chemins sont corrects selon le dossier
$path = (file_exists('includes/header.php')) ? 'includes/' : '../includes/';
require_once $path . 'header.php';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/index.php">Oméga Portail</a>
        <div class="navbar-nav">
            <a class="nav-link" href="/index.php">Dashboard</a>
            <a class="nav-link" href="/produits/liste.php">Produits</a>
            <a class="nav-link" href="/commandes/ajouter.php">Ventes</a>
            <a class="nav-link" href="/fournisseurs/liste.php">Fournisseurs</a>
            <a class="nav-link" href="/clients/liste.php">Clients</a>
        </div>
        <a class="btn btn-danger btn-sm" href="/logout.php">Déconnexion</a>
    </div>
</nav>
<div class="container mt-4">
    <?php if (isset($error) && $error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <?php if (isset($success) && $success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
