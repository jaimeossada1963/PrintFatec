BEGIN;

CREATE TABLE IF NOT EXISTS perfis (
    id BIGSERIAL PRIMARY KEY,
    nome VARCHAR(40) NOT NULL UNIQUE,
    descricao VARCHAR(160),
    criado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS usuarios (
    id BIGSERIAL PRIMARY KEY,
    perfil_id BIGINT NOT NULL REFERENCES perfis(id),
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    ativo BOOLEAN NOT NULL DEFAULT TRUE,
    token_recuperacao_hash VARCHAR(255),
    token_recuperacao_expira_em TIMESTAMPTZ,
    ultimo_login_em TIMESTAMPTZ,
    criado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS impressoras (
    id BIGSERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    patrimonio VARCHAR(60) UNIQUE,
    localizacao VARCHAR(160) NOT NULL,
    endereco_ip INET,
    modelo VARCHAR(100),
    status VARCHAR(20) NOT NULL DEFAULT 'ativa' CHECK (status IN ('ativa', 'manutencao', 'inativa')),
    cups_nome VARCHAR(120),
    criado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cotas (
    id BIGSERIAL PRIMARY KEY,
    usuario_id BIGINT NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
    periodo_inicio DATE NOT NULL,
    periodo_fim DATE NOT NULL,
    quantidade_total INTEGER NOT NULL CHECK (quantidade_total >= 0),
    quantidade_utilizada INTEGER NOT NULL DEFAULT 0 CHECK (quantidade_utilizada >= 0),
    observacao TEXT,
    criado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (periodo_fim >= periodo_inicio),
    CHECK (quantidade_utilizada <= quantidade_total),
    UNIQUE (usuario_id, periodo_inicio, periodo_fim)
);

CREATE TABLE IF NOT EXISTS trabalhos_impressao (
    id BIGSERIAL PRIMARY KEY,
    usuario_id BIGINT NOT NULL REFERENCES usuarios(id),
    impressora_id BIGINT NOT NULL REFERENCES impressoras(id),
    cota_id BIGINT REFERENCES cotas(id),
    nome_documento VARCHAR(255) NOT NULL,
    paginas INTEGER NOT NULL CHECK (paginas > 0),
    copias INTEGER NOT NULL DEFAULT 1 CHECK (copias > 0),
    total_folhas INTEGER NOT NULL CHECK (total_folhas > 0),
    status VARCHAR(20) NOT NULL DEFAULT 'concluido' CHECK (status IN ('pendente', 'processando', 'concluido', 'erro', 'cancelado')),
    identificador_cups VARCHAR(120),
    impresso_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS solicitacoes_cota (
    id BIGSERIAL PRIMARY KEY,
    usuario_id BIGINT NOT NULL REFERENCES usuarios(id),
    quantidade_solicitada INTEGER NOT NULL CHECK (quantidade_solicitada > 0),
    justificativa TEXT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente' CHECK (status IN ('pendente', 'aprovada', 'rejeitada')),
    analisada_por BIGINT REFERENCES usuarios(id),
    resposta TEXT,
    criada_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    analisada_em TIMESTAMPTZ
);

CREATE TABLE IF NOT EXISTS logs_auditoria (
    id BIGSERIAL PRIMARY KEY,
    usuario_id BIGINT REFERENCES usuarios(id) ON DELETE SET NULL,
    acao VARCHAR(80) NOT NULL,
    entidade VARCHAR(80),
    entidade_id BIGINT,
    dados JSONB NOT NULL DEFAULT '{}'::jsonb,
    endereco_ip INET,
    user_agent VARCHAR(500),
    criado_em TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX IF NOT EXISTS idx_usuarios_perfil ON usuarios(perfil_id);
CREATE INDEX IF NOT EXISTS idx_cotas_usuario_periodo ON cotas(usuario_id, periodo_inicio, periodo_fim);
CREATE INDEX IF NOT EXISTS idx_trabalhos_usuario_data ON trabalhos_impressao(usuario_id, impresso_em DESC);
CREATE INDEX IF NOT EXISTS idx_logs_usuario_data ON logs_auditoria(usuario_id, criado_em DESC);

INSERT INTO perfis (nome, descricao) VALUES
    ('administrador', 'Acesso administrativo completo'),
    ('professor', 'Acesso às próprias cotas e impressões')
ON CONFLICT (nome) DO NOTHING;

COMMIT;

