# PrintFatec

Aplicação web para gerenciamento de cotas de impressão acadêmica. A primeira versão oferece autenticação, dashboards por perfil, CRUD de usuários, impressoras e cotas, histórico de impressão e solicitações de cota extra.

O projeto usa PHP puro e uma arquitetura MVC própria, mantendo regras de negócio, persistência e apresentação separadas.

## Tecnologias

- PHP 8.3 ou superior;
- PostgreSQL;
- PDO;
- Apache 2.4 com `mod_rewrite`;
- Bootstrap 5.3;
- JavaScript ES6, HTML5 e CSS3;
- Ubuntu Server como ambiente de produção.

## Estrutura

```text
app/
├── Controllers/   # Entrada HTTP e coordenação
├── Models/        # Persistência PostgreSQL
├── Views/         # Templates HTML
├── Services/      # Regras e casos de uso
├── Core/          # Infraestrutura MVC
├── Security/      # Autenticação e CSRF
└── Helpers/       # Funções auxiliares
config/            # Configuração da aplicação e banco
database/          # Schema e seed
public/            # Único diretório exposto pelo Apache
storage/           # Logs e uploads
scripts/           # Instalação e administração
docs/              # Arquitetura, deploy e segurança
vendor/            # Reservado para dependências futuras
```

## Requisitos

- PHP 8.3+ com extensões `pdo_pgsql` e `mbstring`;
- PostgreSQL 14+;
- Apache 2.4;
- acesso de escrita do servidor web a `storage/logs` e `storage/uploads`.

## Instalação local

1. Copie o arquivo de ambiente:

   ```bash
   cp .env.example .env
   ```

2. Crie o banco e aplique o schema:

   ```bash
   createdb -U postgres printfatec
   psql -U postgres -d printfatec -f database/schema.sql
   ```

3. Ajuste as credenciais e `APP_URL` no `.env`.

4. Crie o primeiro administrador:

   ```bash
   php scripts/criar_admin.php "Administrador" admin@instituicao.edu.br "senha-segura"
   ```

5. Aponte o `DocumentRoot` do Apache para a pasta `public/`.

Para Ubuntu e Apache, consulte [docs/DEPLOY.md](docs/DEPLOY.md).

## Segurança

O sistema inclui prepared statements, password hashing, CSRF, escape XSS, cookies seguros, timeout, autorização por perfil, logs e auditoria. Veja [docs/SEGURANCA.md](docs/SEGURANCA.md).

## Git

O script `scripts/commit_etapas.ps1` inicializa o Git e cria commits por etapa sem realizar push:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/commit_etapas.ps1
```

Revise o conteúdo e configure `user.name` e `user.email` antes da execução.

## Validação

Execute a verificação estrutural e, quando o PHP estiver no PATH, o lint de todos os arquivos:

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check_project.ps1
```

## Roadmap

- integração com CUPS e filas reais;
- autenticação LDAP e Active Directory;
- recuperação de senha por e-mail;
- API REST institucional;
- atualização do dashboard em tempo real;
- aprovação administrativa de solicitações;
- relatórios e exportações;
- cotas por curso, disciplina e período letivo;
- testes automatizados e pipeline de CI.

## Licença

Distribuído sob a licença MIT. Consulte [LICENSE](LICENSE).
