#!/usr/bin/env bash
set -euo pipefail

sudo apt update
sudo apt install -y apache2 postgresql php8.3 libapache2-mod-php8.3 php8.3-pgsql php8.3-mbstring
sudo a2enmod rewrite headers ssl

echo "Pacotes instalados. Consulte docs/DEPLOY.md para configurar o VirtualHost e o PostgreSQL."

