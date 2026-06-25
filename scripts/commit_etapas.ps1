$ErrorActionPreference = 'Stop'

if (-not (Get-Command git -ErrorAction SilentlyContinue)) {
    throw 'Git não encontrado no PATH.'
}

if (-not (Test-Path '.git')) {
    git init
}

git add .gitignore .env.example bootstrap.php config app/Core app/Security app/Helpers public/index.php public/.htaccess storage vendor
git commit -m "Initial Project Structure"
git add database scripts/criar_admin.php
git commit -m "Database Schema"
git add app/Controllers/AuthController.php app/Services/AuthService.php app/Services/AuditService.php app/Models/Usuario.php app/Views/auth
git commit -m "Authentication Module"
git add app/Controllers/DashboardController.php app/Services/DashboardService.php app/Views/dashboard
git commit -m "Dashboard"
git add app/Controllers/UsuarioController.php app/Views/usuarios
git commit -m "User CRUD"
git add app/Controllers/ImpressoraController.php app/Models/Impressora.php app/Views/impressoras
git commit -m "Printer CRUD"
git add app/Controllers/CotaController.php app/Controllers/SolicitacaoController.php app/Models/Cota.php app/Views/cotas app/Views/solicitacoes
git commit -m "Quota Module"
git add public/assets app/Views/layouts app/Views/partials docs README.md LICENSE scripts/install_ubuntu.sh
git commit -m "Documentation and Interface"

Write-Host 'Commits criados. Nenhum push foi realizado.'
