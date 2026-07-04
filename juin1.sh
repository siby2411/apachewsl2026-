#!/bin/bash
echo "🚀 DÉPLOIEMENT OMEGA SUITE 2026 - FLOTTE COMPLÈTE"
service mariadb restart
pkill -f "php -S"

BASE="/root/shared/htdocs/apachewsl2026"

# 1. Lancement du Serveur Principal
nohup php -S 0.0.0.0:8080 -t $BASE > /dev/null 2>&1 &
echo "  -> [Port 8080] Accueil Suite : Lancé"

# Fonction de lancement
launch() {
    PORT=$1
    DIR=$2
    # Gestion du répertoire /public pour les applications spécifiques
    if [[ "$DIR" == "piece_auto" || "$DIR" == "report" || "$DIR" == "ecommerce" ]]; then
        TARGET="$BASE/$DIR/public"
    else
        TARGET="$BASE/$DIR"
    fi

    if [ -d "$TARGET" ]; then
        nohup php -S 0.0.0.0:$PORT -t "$TARGET" > /dev/null 2>&1 &
        echo "  -> [$PORT] $DIR : Lancé"
    else
        echo "  -> [$PORT] $DIR : ERREUR (Dossier introuvable)"
    fi
}

# --- LISTE DES APPLICATIONS ---
launch 8094 "ingenierie"
launch 8095 "banque"
launch 8096 "syscohada"
launch 8097 "syscoa"
launch 8098 "gestion_previsionnelle"
launch 8100 "pme"
launch 8101 "gestion_commerciale"
launch 8102 "ecommerce"
launch 8103 "gestion_ecommerciale"
launch 8104 "restau"
launch 8110 "auto"
launch 8111 "gestion_auto"
launch 8112 "piece_auto"
launch 8091 "gestion_ecole"
launch 8092 "pressing"
launch 8093 "gestion_pointage"
launch 8120 "clinique"
launch 8130 "report"
launch 8140 "centrediop"
launch 8141 "charcuterie1"
launch 8142 "foot"
launch 8143 "librairie"
launch 8144 "pharmacie"
launch 8150 "analyse_medicale"
launch 8151 "hotel"
launch 8152 "portail"
launch 8153 "cabinet_radiologie"
launch 8154 "gestion_immobiliere"
launch 8155 "transit"
launch 8156 "agence_voyage"
launch 8157 "annuaire"
launch 8158 "fitness"
launch 8159 "pizzeria"
launch 8160 "scooter"
launch 8161 "parfumerie"
launch 8162 "cosmetique"
launch 8164 "offre_emploi"
launch 8165 "genie_civil"

echo "🌐 TOUT EST LANCÉ. Accès racine : http://localhost:8080"
