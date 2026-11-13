-- ============================================================
-- QUERIES — Módulo Plano de Pagamento
-- (tb_plano_financeiro / tb_cobranca_paciente / tb_mov_financeira)
--
-- Convenções assumidas (ajuste se divergir do seu schema real):
--   - tabela de paciente: tb_paciente (id_paciente, nome)
--   - status da parcela é sempre DERIVADO da mov_financeira
--     (mesmo CASE que você já usa hoje em outras telas de mov)
--   - status_id_plano_financeiro: NÃO uso esse campo pra decidir
--     Ativo/Quitado/Renegociado/Cancelado abaixo — calculo tudo via
--     CASE/agregação, pelo mesmo motivo de não guardar status bruto
--     em mov_financeira (evita ficar sincronizando campo toda hora
--     que uma parcela muda). Se preferir usar o campo mesmo assim,
--     me avisa que eu reescrevo pra UPDATE explícito.
-- ============================================================


-- ------------------------------------------------------------
-- 1) CADASTRO DO PLANO (em lote — dentro de uma transação)
-- ------------------------------------------------------------

-- 1a) Cria o plano
INSERT INTO tb_plano_financeiro (
    paciente_id_plano_financeiro,
    usuario_id_plano_financeiro,
    planlo_financeiro_id_plano_financeiro, -- NULL se não for renegociação
    descricao_plano_financeiro,
    valor_total_plano_financeiro,
    qtd_parcelas_plano,
    data_criacao_plano_financeiro,
    data_inicio_plano_financeiro,
    data_fim_plano_financeiro,             -- vencimento da última parcela
    status_id_plano_financeiro
) VALUES (
    :paciente_id,
    :usuario_id,
    :plano_origem_id,
    :descricao,
    :valor_total,
    :qtd_parcelas,
    NOW(),
    :data_inicio,
    :data_fim,
    :status_id
);
-- $plano_id = PDO::lastInsertId()

-- 1b) Uma execução por parcela — cria a movimentação
INSERT INTO tb_mov_financeira (
    usuario_id_mov_financeira,
    paciente_id_mov_financeira,
    descricao_mov_financeira,
    valor_mov_financeira,
    data_emissao_mov_financeira,
    data_vencimento_mov_financeira,
    tipo_movimentacao_id_mov_financeira,   -- ex: Receita
    categoria_receita_id_mov_financeira    -- ex: "Plano de Pagamento"
) VALUES (
    :usuario_id,
    :paciente_id,
    :descricao_parcela,                    -- ex: "Plano #12 - Parcela 3/6"
    :valor_parcela,
    NOW(),
    :vencimento_parcela,
    :tipo_movimentacao_id,
    :categoria_receita_id
);
-- $mov_financeira_id = PDO::lastInsertId()

-- 1c) Uma execução por parcela — cria a cobrança, ligando plano + mov
INSERT INTO tb_cobranca_paciente (
    plano_id_cobranca_paciente,
    usuario_id_cobranca_paciente,
    mov_financeira_id_cobranca_paciente,
    valor_cobranca_paciente,
    data_vencimento_cobranca_paciente
) VALUES (
    :plano_id,
    :usuario_id,
    :mov_financeira_id,
    :valor_parcela,
    :vencimento_parcela
);

-- (1b) e (1c) rodam N vezes dentro do mesmo loop, dentro da mesma
-- transação de (1a) — commit só no final, rollback se qualquer
-- insert falhar.


-- ------------------------------------------------------------
-- 2) LISTAGEM DE PLANOS (por paciente e/ou geral)
-- ------------------------------------------------------------

SELECT
    pf.id_plano_financeiro,
    pf.descricao_plano_financeiro,
    pf.valor_total_plano_financeiro,
    pf.qtd_parcelas_plano,
    pf.data_inicio_plano_financeiro,
    pac.nome AS nome_paciente,
    filho.id_plano_financeiro AS plano_renegociado_para,
    pf.planlo_financeiro_id_plano_financeiro AS plano_origem_id,
    SUM(
        CASE WHEN mf.data_pagamento_mov_financeira IS NULL
              AND mf.data_cancelamento_mov_financeira IS NULL
              AND mf.data_estorno_mov_financeira IS NULL
             THEN mf.valor_mov_financeira ELSE 0 END
    ) AS saldo_em_aberto,
    CASE
        WHEN filho.id_plano_financeiro IS NOT NULL
            THEN 'Renegociado'
        WHEN SUM(
                CASE WHEN mf.data_pagamento_mov_financeira IS NULL
                      AND mf.data_cancelamento_mov_financeira IS NULL
                      AND mf.data_estorno_mov_financeira IS NULL
                     THEN 1 ELSE 0 END
             ) > 0
            THEN 'Ativo'
        WHEN SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 1 ELSE 0 END)
             = COUNT(cp.id_cobranca_paciente)
            THEN 'Quitado'
        ELSE 'Cancelado'
    END AS status_plano
FROM tb_plano_financeiro pf
INNER JOIN tb_paciente pac
        ON pac.id_paciente = pf.paciente_id_plano_financeiro
INNER JOIN tb_cobranca_paciente cp
        ON cp.plano_id_cobranca_paciente = pf.id_plano_financeiro
INNER JOIN tb_mov_financeira mf
        ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
LEFT JOIN tb_plano_financeiro filho
        ON filho.planlo_financeiro_id_plano_financeiro = pf.id_plano_financeiro
WHERE (:paciente_id IS NULL OR pf.paciente_id_plano_financeiro = :paciente_id)
GROUP BY pf.id_plano_financeiro
ORDER BY pf.data_criacao_plano_financeiro DESC;

-- Filtro por status_plano: mais simples aplicar no PHP depois do
-- fetch (é uma coluna calculada), ou envolver a query acima como
-- subquery e filtrar no WHERE externo, se preferir no banco.


-- ------------------------------------------------------------
-- 3) DETALHE DO PLANO
-- ------------------------------------------------------------

-- 3a) Cabeçalho
SELECT
    pf.*,
    pac.nome AS nome_paciente,
    origem.id_plano_financeiro AS plano_origem_id,
    origem.descricao_plano_financeiro AS plano_origem_descricao
FROM tb_plano_financeiro pf
INNER JOIN tb_paciente pac
        ON pac.id_paciente = pf.paciente_id_plano_financeiro
LEFT JOIN tb_plano_financeiro origem
        ON origem.id_plano_financeiro = pf.planlo_financeiro_id_plano_financeiro
WHERE pf.id_plano_financeiro = :plano_id;

-- 3b) Parcelas do plano, com status derivado (mesmo CASE já usado
--     nas telas de mov_financeira)
SELECT
    cp.id_cobranca_paciente,
    mf.id_mov_financeira,
    cp.data_vencimento_cobranca_paciente,
    mf.valor_mov_financeira,
    mf.data_pagamento_mov_financeira,
    cp.num_nota_fiscal_cobranca_paciente,
    cp.obs_cobranca_paciente,
    CASE
        WHEN mf.data_cancelamento_mov_financeira IS NOT NULL THEN 'Cancelado'
        WHEN mf.data_estorno_mov_financeira IS NOT NULL THEN 'Estornado'
        WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 'Pago'
        WHEN mf.data_vencimento_mov_financeira < CURDATE() THEN 'Vencido'
        ELSE 'Em Aberto'
    END AS status_parcela
FROM tb_cobranca_paciente cp
INNER JOIN tb_mov_financeira mf
        ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
WHERE cp.plano_id_cobranca_paciente = :plano_id
ORDER BY cp.data_vencimento_cobranca_paciente ASC;


-- ------------------------------------------------------------
-- 4) RENEGOCIAÇÃO
-- ------------------------------------------------------------

-- 4a) Saldo devedor (soma das parcelas ainda em aberto/vencidas)
-- Calculado no back — nunca confiar em valor vindo do front.
SELECT
    SUM(mf.valor_mov_financeira) AS saldo_devedor,
    COUNT(*) AS qtd_parcelas_em_aberto
FROM tb_cobranca_paciente cp
INNER JOIN tb_mov_financeira mf
        ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
WHERE cp.plano_id_cobranca_paciente = :plano_id
  AND mf.data_pagamento_mov_financeira IS NULL
  AND mf.data_cancelamento_mov_financeira IS NULL
  AND mf.data_estorno_mov_financeira IS NULL;

-- 4b) IDs das mov_financeira em aberto/vencidas do plano original,
--     para cancelar em lote antes de criar o novo plano
SELECT mf.id_mov_financeira
FROM tb_cobranca_paciente cp
INNER JOIN tb_mov_financeira mf
        ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
WHERE cp.plano_id_cobranca_paciente = :plano_id
  AND mf.data_pagamento_mov_financeira IS NULL
  AND mf.data_cancelamento_mov_financeira IS NULL
  AND mf.data_estorno_mov_financeira IS NULL;

-- 4c) Cancelamento em lote — reaproveita o mesmo fluxo/campos de
--     cancelamento que já existe em mov_financeira (sem motivo
--     dedicado à renegociação, conforme combinado)
UPDATE tb_mov_financeira
SET usuario_cancelamento_id_mov_financeira = :usuario_id,
    data_cancelamento_mov_financeira = NOW(),
    motivo_cancelamento_mov_financeira = :motivo
WHERE id_mov_financeira IN (:lista_ids)
  AND data_pagamento_mov_financeira IS NULL
  AND data_cancelamento_mov_financeira IS NULL;

-- 4d) Criação do novo plano — mesma query de (1a), passando
--     :plano_origem_id = id do plano original, e (1b)/(1c) rodando
--     de novo para as novas parcelas geradas a partir do saldo
--     devedor apurado em (4a). Tudo dentro da MESMA transação de
--     (4c), commit só no final.
