# Segurança

Controles incluídos:

- prepared statements PDO e emulação desativada;
- hash e verificação de senha pela API nativa do PHP;
- token CSRF em toda operação de alteração;
- escape HTML centralizado pela função `e`;
- sessão com modo estrito, cookies HttpOnly e SameSite Lax;
- opção de cookie Secure para HTTPS;
- regeneração do identificador após login;
- expiração automática por inatividade;
- autorização por perfil;
- resposta neutra na recuperação de senha;
- auditoria de login e alterações administrativas;
- logs estruturados;
- cabeçalhos CSP, anti-sniffing, anti-frame e política de permissões.

Antes da produção:

- configure HTTPS e `SESSION_SECURE=true`;
- defina credenciais exclusivas e fortes no `.env`;
- conecte a recuperação de senha a um serviço de e-mail;
- aplique limitação de tentativas de login no Apache, proxy ou serviço dedicado;
- revise a política CSP caso ativos locais substituam o CDN;
- realize testes de segurança e restauração de backup.

