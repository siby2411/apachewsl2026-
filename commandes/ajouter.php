<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';
requireLogin();
$pdo = getPDO();

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo->beginTransaction();
        $num = generateOrderNumber();
        $stmt = $pdo->prepare("INSERT INTO commandes (numero_commande, type_commande, client_id, total_ttc, date_commande, statut) VALUES (?, 'vente', ?, ?, NOW(), 'confirmée')");
        $stmt->execute([$num, $_POST['client_id'], $_POST['total_general']]);
        $c_id = $pdo->lastInsertId();
        $stmtL = $pdo->prepare("INSERT INTO lignes_commande (commande_id, produit_id, quantite, prix_unitaire, total_ht, total_ttc) VALUES (?, ?, ?, ?, ?, ?)");
        
        foreach ($_POST['produits'] as $i => $pid) {
            $qte = $_POST['quantites'][$i]; $pu = $_POST['prix'][$i]; $tot = $qte * $pu;
            $stmtL->execute([$c_id, $pid, $qte, $pu, $tot, $tot]);
            $pdo->prepare("UPDATE produits SET quantite_stock = quantite_stock - ? WHERE id = ?")->execute([$qte, $pid]);
        }
        $pdo->commit(); $success = "Facture $num enregistrée avec succès !";
    } catch (Exception $e) { $pdo->rollBack(); $error = $e->getMessage(); }
}

$prods = $pdo->query("SELECT id, code, nom, prix_vente FROM produits")->fetchAll();
$clients = $pdo->query("SELECT id, nom FROM clients")->fetchAll();

require_once '../includes/header.php';
require_once '../includes/menu.php'; // Menu financier
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            
            <?php if($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
            <?php if($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h4 class="mb-0"><i class="fas fa-shopping-cart"></i> Nouvelle Facture de Vente</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold">Client</label>
                            <select name="client_id" class="form-select form-select-lg border-primary" required>
                                <option value="">-- Sélectionner un client --</option>
                                <?php foreach($clients as $c): ?><option value="<?=$c['id']?>"><?=$c['nom']?></option><?php endforeach; ?>
                            </select>
                        </div>

                        <div class="table-responsive mb-4">
                            <table class="table table-bordered align-middle" id="table-prods">
                                <thead class="table-light">
                                    <tr><th>Produit</th><th>Qté</th><th>PU</th><th>Total</th><th class="text-center">Action</th></tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-outline-primary" onclick="ajouterLigne()"><i class="fas fa-plus"></i> Ajouter Produit</button>
                            <div class="text-end">
                                <h5 class="text-muted">Total TTC</h5>
                                <h2 class="text-primary mb-0"><span id="total-gen">0</span> FCFA</h2>
                            </div>
                        </div>
                        
                        <input type="hidden" name="total_general" id="input-total">
                        <hr>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">Valider et Enregistrer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function calculer() {
    let tot = 0;
    document.querySelectorAll('#table-prods tbody tr').forEach(r => {
        const s = r.querySelector('.p-select');
        const p = parseFloat(s.options[s.selectedIndex].dataset.prix) || 0;
        const q = parseFloat(r.querySelector('.qty').value) || 0;
        r.querySelector('.price').value = p;
        r.querySelector('.sub').value = p * q;
        tot += (p * q);
    });
    document.getElementById('total-gen').innerText = tot.toLocaleString();
    document.getElementById('input-total').value = tot;
}
function ajouterLigne() {
    const tbody = document.querySelector('#table-prods tbody');
    tbody.innerHTML += `<tr>
        <td><select name="produits[]" class="form-select p-select" onchange="calculer()"><?php foreach($prods as $p): ?><option value="<?=$p['id']?>" data-prix="<?=$p['prix_vente']?>"><?=$p['code']?> - <?=$p['nom']?></option><?php endforeach; ?></select></td>
        <td><input type="number" name="quantites[]" class="form-control qty" value="1" oninput="calculer()"></td>
        <td><input type="text" name="prix[]" class="form-control price bg-white" readonly></td>
        <td><input type="text" class="form-control sub bg-white" readonly></td>
        <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.parentElement.remove(); calculer();"><i class="fas fa-trash"></i></button></td>
    </tr>`;
    calculer();
}
</script>
