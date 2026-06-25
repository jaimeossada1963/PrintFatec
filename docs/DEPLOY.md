# Implantação em Ubuntu Server

## 1. Pacotes

Execute:

```bash
chmod +x scripts/install_ubuntu.sh
./scripts/install_ubuntu.sh
```

Confirme que a versão do PHP é 8.3 ou superior:

```bash
php -v
php -m | grep -E 'pdo|pgsql|mbstring'
```

## 2. PostgreSQL

```bash
sudo -u postgres psql
CREATE USER printfatec WITH PASSWORD 'senha-forte';
CREATE DATABASE printfatec OWNER printfatec ENCODING 'UTF8';
\q

psql -U printfatec -h 127.0.0.1 -d printfatec -f database/schema.sql
```

## 3. Aplicação

```bash
sudo mkdir -p /var/www/printfatec
sudo cp -R . /var/www/printfatec
cd /var/www/printfatec
sudo cp .env.example .env
sudo chown -R www-data:www-data storage
sudo chmod -R 750 storage
```

Edite `.env` com a URL e as credenciais reais. Em produção use:

```dotenv
APP_ENV=production
APP_DEBUG=false
SESSION_SECURE=true
APP_URL=https://print.instituicao.edu.br
```

Crie o administrador:

```bash
php scripts/criar_admin.php "Administrador" admin@instituicao.edu.br "senha-segura"
```

## 4. Apache

Crie `/etc/apache2/sites-available/printfatec.conf`:

```apache
<VirtualHost *:80>
    ServerName print.instituicao.edu.br
    DocumentRoot /var/www/printfatec/public

    <Directory /var/www/printfatec/public>
        AllowOverride All
        Options -Indexes
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/printfatec-error.log
    CustomLog ${APACHE_LOG_DIR}/printfatec-access.log combined
</VirtualHost>
```

Ative o site:

```bash
sudo a2ensite printfatec
sudo a2dissite 000-default
sudo apache2ctl configtest
sudo systemctl reload apache2
```

## 5. HTTPS

Instale e execute o Certbot ou use o certificado institucional. Após habilitar HTTPS, altere `APP_URL` para `https://` e `SESSION_SECURE=true`.

## 6. Operação

- mantenha `storage/logs` gravável somente pelo usuário do Apache;
- não exponha `.env` nem a raiz do projeto como `DocumentRoot`;
- faça backup periódico do PostgreSQL;
- configure rotação para `storage/logs`;
- mantenha Ubuntu, Apache, PostgreSQL e PHP atualizados.

