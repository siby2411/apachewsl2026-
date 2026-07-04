<?php
$host = "http://localhost";
$apps = [
    "Ingénierie" => ["url" => $host . ":8094/", "logo" => "🔧"],
    "Banque" => ["url" => $host . ":8095/", "logo" => "🏦"],
    "Syscohada" => ["url" => $host . ":8096/", "logo" => "⚖️"],
    "Syscoa" => ["url" => $host . ":8097/", "logo" => "📊"],
    "Gestion Prévisionnelle" => ["url" => $host . ":8098/", "logo" => "📈"],
    "PME" => ["url" => $host . ":8100/", "logo" => "🏢"],
    "Gestion Commerciale" => ["url" => $host . ":8101/", "logo" => "📦"],
    "E-commerce" => ["url" => $host . ":8102/", "logo" => "🛒"],
    "Gestion E-commerciale" => ["url" => $host . ":8103/", "logo" => "💳"],
    "Restauration" => ["url" => $host . ":8104/", "logo" => "🍽️"],
    "Auto" => ["url" => $host . ":8110/", "logo" => "🚘"],
    "Gestion Auto" => ["url" => $host . ":8111/", "logo" => "🔧"],
    "Pièce Auto" => ["url" => $host . ":8112/", "logo" => "⚙️"],
    "Gestion École" => ["url" => $host . ":8091/", "logo" => "🎓"],
    "Pressing" => ["url" => $host . ":8092/", "logo" => "👔"],
    "Gestion Pointage" => ["url" => $host . ":8093/", "logo" => "⏱️"],
    "Clinique" => ["url" => $host . ":8120/", "logo" => "🏥"],
    "Report" => ["url" => $host . ":8130/", "logo" => "📋"],
    "Centre DIOP" => ["url" => $host . ":8140/", "logo" => "🏨"],
    "Charcuterie" => ["url" => $host . ":8141/", "logo" => "🍖"],
    "Foot" => ["url" => $host . ":8142/", "logo" => "⚽"],
    "Librairie" => ["url" => $host . ":8143/", "logo" => "📚"],
    "Pharmacie" => ["url" => $host . ":8144/", "logo" => "💊"],
    "Analyse Médicale" => ["url" => $host . ":8150/", "logo" => "🧪"],
    "Hôtel" => ["url" => $host . ":8151/", "logo" => "🛏️"],
    "Portail" => ["url" => $host . ":8152/", "logo" => "🌐"],
    "Cabinet Radiologie" => ["url" => $host . ":8153/", "logo" => "☢️"],
    "Gestion Immobilière" => ["url" => $host . ":8154/", "logo" => "🏠"],
    "Transit" => ["url" => $host . ":8155/", "logo" => "🚛"],
    "Agence Voyage" => ["url" => $host . ":8156/", "logo" => "✈️"],
    "Annuaire" => ["url" => $host . ":8157/", "logo" => "📇"],
    "Fitness" => ["url" => $host . ":8158/", "logo" => "🏋️"],
    "Pizzeria" => ["url" => $host . ":8159/", "logo" => "🍕"],
    "Scooter" => ["url" => $host . ":8160/", "logo" => "🛵"],
    "Parfumerie" => ["url" => $host . ":8161/", "logo" => "✨"],
    "Cosmétique" => ["url" => $host . ":8162/", "logo" => "🧴"],
    "Offre Emploi" => ["url" => $host . ":8164/", "logo" => "💼"],
    "Génie Civil" => ["url" => $host . ":8165/", "logo" => "🏗️"]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>OMEGA Suite 2026</title>
    <link href="/assets/bootstrap/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #212529; color: white; }
        .card:hover { transform: scale(1.05); transition: 0.2s; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">🚀 OMEGA INFORMATIQUE - FLOTTE 2026</h1>
        <div class="row">
            <?php foreach($apps as $name => $app): ?>
                <div class="col-md-3 mb-4">
                    <div class="card p-3 h-100 bg-light text-dark">
                        <a href="<?= $app['url'] ?>" class="text-decoration-none text-dark">
                            <div class="h2"><?= $app['logo'] ?></div>
                            <strong><?= $name ?></strong>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
