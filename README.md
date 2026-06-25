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
vendor/             # Reservado para dependências futuras
```

## Requisitos

- PHP 8.3+ com extensões `pdo_pgsql` e `mbstring`;
- PostgreSQL 14+;
- Apache 2.4;
- acesso de escrita do servidor web a `storage/logs` e `storage/uploads`.

## Instalação local

1. Copie o arquivo de ambiente: `cp .env.example .env`
2. Crie o banco: `createdb -U postgres printfatec`
3. Aplique o schema: `psql -U postgres -d printfatec -f database/schema.sql`
4. Ajuste as credenciais e `APP_URL` no `.env`.
5. Crie o administrador: `php scripts/criar_admin.php "Administrador" admin@instituicao.edu.br "senha-segura"`
6. Aponte o `DocumentRoot` do Apache para `public/`.

Consulte `docs/DEPLOY.md`, `docs/ARQUITETURA.md` e `docs/SEGURANCA.md`.

## Validação

```powershell
powershell -ExecutionPolicy Bypass -File scripts/check_project.ps1
```

## Roadmap

- CUPS e filas reais;
- LDAP e Active Directory;
- recuperação por e-mail;
- API REST;
- dashboard em tempo real;
- relatórios institucionais;
- testes automatizados e CI.

## Licença

MIT.