#!/bin/bash
BOOTSTRAP_DIR="/root/shared/htdocs/apachewsl2026/assets/bootstrap"
mkdir -p $BOOTSTRAP_DIR
wget -nc https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css -O $BOOTSTRAP_DIR/bootstrap.min.css
wget -nc https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js -O $BOOTSTRAP_DIR/bootstrap.bundle.min.js

for app in /root/shared/htdocs/apachewsl2026/*/; do
    if [ -d "${app}" ]; then
        echo "Déploiement vers ${app}..."
        mkdir -p "${app}/assets/bootstrap"
        cp $BOOTSTRAP_DIR/* "${app}/assets/bootstrap/"
    fi
done
