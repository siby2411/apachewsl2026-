<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm mb-4">
    <div class="container-fluid">
        <div class="navbar-nav w-100 justify-content-center">
            <a href="/index.php" class="nav-link px-3"><i class="fas fa-home"></i> Dashboard</a>
            
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle px-3" data-bs-toggle="dropdown">Ventes</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="/commandes/ajouter.php">Nouvelle Facture</a></li>
                    <li><a class="dropdown-item" href="/clients/liste.php">Gestion Clients</a></li>
                </ul>
            </div>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle px-3" data-bs-toggle="dropdown">Fournisseurs</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="/commandes_fournisseur/ajouter.php">Commande Fournisseur</a></li>
                    <li><a class="dropdown-item" href="/fournisseurs/liste.php">Répertoire Fournisseurs</a></li>
                </ul>
            </div>

            <a href="/produits/liste.php" class="nav-link px-3">Stock</a>

            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle px-3 text-warning" data-bs-toggle="dropdown">États Financiers</a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="/rapports/financiers.php?type=journalier">CA Journalier</a></li>
                    <li><a class="dropdown-item" href="/rapports/financiers.php?type=mensuel">CA Mensuel</a></li>
                    <li><a class="dropdown-item" href="/rapports/financiers.php?type=produit">Analyse Stocks</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>
