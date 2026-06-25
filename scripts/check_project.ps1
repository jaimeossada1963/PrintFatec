$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot

$required = @(
    'bootstrap.php',
    'public/index.php',
    'public/.htaccess',
    'database/schema.sql',
    'app/Core/Router.php',
    'app/Security/Csrf.php',
    'app/Controllers/AuthController.php',
    'app/Controllers/DashboardController.php',
    'app/Controllers/UsuarioController.php',
    'app/Controllers/ImpressoraController.php',
    'app/Controllers/CotaController.php',
    'README.md'
)

$missing = $required | Where-Object { -not (Test-Path -LiteralPath (Join-Path $root $_)) }
if ($missing) {
    throw "Arquivos obrigatórios ausentes: $($missing -join ', ')"
}

$viewFiles = Get-ChildItem -LiteralPath (Join-Path $root 'app/Views') -Recurse -File -Filter '*.php'
$sqlPattern = '(?i)(SELECT\s+.+\s+FROM|INSERT\s+INTO|UPDATE\s+\w+\s+SET|DELETE\s+FROM)'
$sqlInViews = $viewFiles | Select-String -Pattern $sqlPattern
if ($sqlInViews) {
    $paths = ($sqlInViews.Path | Sort-Object -Unique) -join ', '
    throw "SQL encontrado em view: $paths"
}

$schema = Get-Content -LiteralPath (Join-Path $root 'database/schema.sql') -Raw
$tables = @('usuarios', 'perfis', 'impressoras', 'cotas', 'trabalhos_impressao', 'solicitacoes_cota', 'logs_auditoria')
$missingTables = $tables | Where-Object { $schema -notmatch "CREATE TABLE IF NOT EXISTS $_" }
if ($missingTables) {
    throw "Tabelas ausentes no schema: $($missingTables -join ', ')"
}

$php = Get-Command php -ErrorAction SilentlyContinue
if ($php) {
    $phpFiles = Get-ChildItem -LiteralPath $root -Recurse -File -Filter '*.php'
    foreach ($file in $phpFiles) {
        & $php.Source -l $file.FullName | Out-Null
        if ($LASTEXITCODE -ne 0) {
            throw "Erro de sintaxe PHP em $($file.FullName)"
        }
    }
    Write-Host "Sintaxe PHP validada em $($phpFiles.Count) arquivos."
} else {
    Write-Warning 'PHP não está no PATH; a etapa php -l foi ignorada.'
}

Write-Host 'Estrutura, separação MVC e schema validados com sucesso.'
