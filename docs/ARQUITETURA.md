# Arquitetura do PrintFatec

## Visão geral

O sistema utiliza uma arquitetura MVC própria, sem framework PHP:

- `public/index.php`: front controller, cabeçalhos de segurança e registro de rotas;
- `app/Controllers`: recebe requisições, valida entrada e coordena respostas;
- `app/Models`: concentra consultas SQL com PDO e prepared statements;
- `app/Services`: regras de autenticação, auditoria e agregação do dashboard;
- `app/Views`: HTML com escape de saída e nenhum acesso direto ao banco;
- `app/Core`: infraestrutura de ambiente, banco, sessão, roteamento e renderização;
- `app/Security`: autenticação e CSRF;
- `app/Helpers`: funções pequenas de apresentação.

## Fluxo de requisição

1. O Apache encaminha a URL para `public/index.php`.
2. O bootstrap registra o autoloader, carrega `.env` e inicia a sessão segura.
3. O roteador encontra o controller correspondente.
4. O controller verifica autenticação, perfil e CSRF quando aplicável.
5. Models e services executam a regra de negócio.
6. A view recebe somente os dados necessários e aplica escape XSS.

## Extensões futuras

- CUPS: use `impressoras.cups_nome` e `trabalhos_impressao.identificador_cups`;
- LDAP/AD: implemente um provedor em `app/Services` mantendo `AuthService` como fachada;
- API REST: adicione um front controller em `public/api.php` ou rotas com resposta JSON;
- filas: inclua workers em `scripts/` e estados já previstos em `trabalhos_impressao`;
- tempo real: publique eventos por WebSocket ou Server-Sent Events;
- relatórios: agregue consultas em services dedicados, sem SQL nas views.

