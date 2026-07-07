<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();
$pdo = getPDO();

$error = $success = '';

$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll();
$fournisseurs = $pdo->query("SELECT id, nom FROM fournisseurs ORDER BY nom")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prix_vente = (float)($_POST['prix_vente'] ?? 0);
    $image_path = null;

    if (!$nom || $prix_vente <= 0) {
        $error = "Le nom et le prix de vente sont requis.";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../uploads/';
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = uniqid('prod_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $filename)) {
                $image_path = $filename;
            }
        }

        try {
            // On n'envoie pas le code, le trigger le générera
            $sql = "INSERT INTO produits (nom, description, categorie_id, prix_vente, prix_achat, tva, quantite_stock, fournisseur_principal, image) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $nom, $_POST['description'] ?? '', 
                !empty($_POST['categorie_id']) ? $_POST['categorie_id'] : null,
                $prix_vente, $_POST['prix_achat'] ?? 0, 
                $_POST['tva'] ?? 18.00, $_POST['quantite_stock'] ?? 0,
                !empty($_POST['fournisseur_id']) ? $_POST['fournisseur_id'] : null,
                $image_path
            ]);
            $success = "Produit ajouté avec succès.";
        } catch (PDOException $e) { $error = "Erreur SQL: " . $e->getMessage(); }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="UTF-8"><title>Ajouter Produit</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
    
    <div class="container mt-4">
        <h2>Ajouter un produit</h2>
        <?php if ($error): ?><div class="alert alert-danger"><?= escape($error) ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert alert-success"><?= escape($success) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3"><label>Nom du produit *</label><input type="text" name="nom" class="form-control" required></div>
            <div class="mb-3"><label>Image</label><input type="file" name="image" class="form-control" accept="image/*"></div>
            <div class="mb-3"><label>Description</label><textarea name="description" class="form-control"></textarea></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label>Catégorie</label><select name="categorie_id" class="form-control"><option value="">-- Choisir --</option><?php foreach($categories as $c): ?><option value="<?= $c['id'] ?>"><?= escape($c['nom']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-6 mb-3"><label>Fournisseur</label><select name="fournisseur_id" class="form-control"><option value="">-- Choisir --</option><?php foreach($fournisseurs as $f): ?><option value="<?= $f['id'] ?>"><?= escape($f['nom']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label>Prix Vente *</label><input type="number" step="0.01" name="prix_vente" class="form-control" required></div>
                <div class="col-md-4 mb-3"><label>Prix Achat</label><input type="number" step="0.01" name="prix_achat" class="form-control"></div>
                <div class="col-md-4 mb-3"><label>Stock Initial</label><input type="number" name="quantite_stock" class="form-control" value="0"></div>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="liste.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>
