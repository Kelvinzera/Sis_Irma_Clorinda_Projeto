<?php

namespace Src\Model\SQL;


class PRONTUARIO_SQL
{

    //#region 

  

    // =====================================================================
    // TRIAGEM (tb_triagem)
    // =====================================================================

    /**
     * Ordem dos parâmetros:
     * 1 usuario_id_triagem, 2 internacao_id_triagem, 3 tipo_triagem_id_triagem, 4 data_triagem,
     * 5 pressao_arterial_sistolica_triagem, 6 pressao_arterial_diastolica_triagem,
     * 7 frequencia_cardiaca_triagem, 8 temperatura_corporal_triagem,
     * 9 saturacao_oxigenio_triagem, 10 glicemia_capilar_triagem,
     * 11 nivel_consciencia_id_triagem, 12 condicao_fisica_id_triagem,
     * 13 condicao_psicologica_id_triagem, 14 comportamento_id_triagem,
     * 15 emocional_id_triagem, 16 alimentacao_id_triagem,
     * 17 sono_id_triagem, 18 estado_geral_id_triagem, 19 obs_geral_triagem
     */
    public static function INSERIR_TRIAGEM(): string
    {
        return "INSERT INTO tb_triagem (
                    usuario_id_triagem,
                    internacao_id_triagem,
                    tipo_triagem_id_triagem,
                    data_triagem,
                    pressao_arterial_sistolica_triagem,
                    pressao_arterial_diastolica_triagem,
                    frequencia_cardiaca_triagem,
                    temperatura_corporal_triagem,
                    saturacao_oxigenio_triagem,
                    glicemia_capilar_triagem,
                    nivel_consciencia_id_triagem,
                    condicao_fisica_id_triagem,
                    condicao_psicologica_id_triagem,
                    comportamento_id_triagem,
                    emocional_id_triagem,
                    alimentacao_id_triagem,
                    sono_id_triagem,
                    estado_geral_id_triagem,
                    obs_geral_triagem
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    }

    /**
     * Ordem dos parâmetros:
     * 1 data_triagem,
     * 2 pressao_arterial_sistolica_triagem, 3 pressao_arterial_diastolica_triagem,
     * 4 frequencia_cardiaca_triagem, 5 temperatura_corporal_triagem,
     * 6 saturacao_oxigenio_triagem, 7 glicemia_capilar_triagem,
     * 8 nivel_consciencia_id_triagem, 9 condicao_fisica_id_triagem,
     * 10 condicao_psicologica_id_triagem, 11 comportamento_id_triagem,
     * 12 emocional_id_triagem, 13 alimentacao_id_triagem,
     * 14 sono_id_triagem, 15 estado_geral_id_triagem, 16 obs_geral_triagem,
     * 17 id_triagem
     * (usuário, internação e tipo não mudam na edição)
     */
    public static function ATUALIZAR_TRIAGEM(): string
    {
        return "UPDATE tb_triagem
                   SET data_triagem = ?,
                       pressao_arterial_sistolica_triagem = ?,
                       pressao_arterial_diastolica_triagem = ?,
                       frequencia_cardiaca_triagem = ?,
                       temperatura_corporal_triagem = ?,
                       saturacao_oxigenio_triagem = ?,
                       glicemia_capilar_triagem = ?,
                       nivel_consciencia_id_triagem = ?,
                       condicao_fisica_id_triagem = ?,
                       condicao_psicologica_id_triagem = ?,
                       comportamento_id_triagem = ?,
                       emocional_id_triagem = ?,
                       alimentacao_id_triagem = ?,
                       sono_id_triagem = ?,
                       estado_geral_id_triagem = ?,
                       obs_geral_triagem = ?
                 WHERE id_triagem = ?";
    }

    /**
     * Parâmetros: 1 id_triagem.
     * Devolve os dados da triagem principal + extensões (entrada e diária) via LEFT JOIN.
     */
    public static function DETALHAR_TRIAGEM(): string
    {
        return "SELECT t.id_triagem,
                       t.usuario_id_triagem,
                       t.internacao_id_triagem,
                       t.tipo_triagem_id_triagem,
                       t.data_triagem,
                       t.pressao_arterial_sistolica_triagem,
                       t.pressao_arterial_diastolica_triagem,
                       t.frequencia_cardiaca_triagem,
                       t.temperatura_corporal_triagem,
                       t.saturacao_oxigenio_triagem,
                       t.glicemia_capilar_triagem,
                       t.nivel_consciencia_id_triagem,
                       t.condicao_fisica_id_triagem,
                       t.condicao_psicologica_id_triagem,
                       t.comportamento_id_triagem,
                       t.emocional_id_triagem,
                       t.alimentacao_id_triagem,
                       t.sono_id_triagem,
                       t.estado_geral_id_triagem,
                       t.obs_geral_triagem,

                       te.sinal_alerta_abstinencia_triagem_entrada,
                       te.sinal_alerta_psiquiatrico_triagem_entrada,
                       te.sinal_alerta_infeccioso_triagem_entrada,
                       te.conduta_alerta_triagem_entrada,
                       te.status_triagem_entrada,

                       td.rotina_diaria_id_triagem_diaria,
                       td.intensidade_fissura_id_triagem_diaria,
                       td.adesao_medicamentosa_id_triagem_diaria,
                       td.participacao_rotina_id_triagem_diaria,
                       td.intercorrencia_triagem_diaria,
                       td.descricao_intercorrencia_triagem_diaria
                  FROM tb_triagem t
                  LEFT JOIN tb_triagem_entrada te
                    ON te.triagem_id_triagem_entrada = t.id_triagem
                  LEFT JOIN tb_triagem_diaria td
                    ON td.triagem_id_triagem_diaria = t.id_triagem
                 WHERE t.id_triagem = ?";
    }

    /**
     * Lista da aba Triagens do prontuário.
     * Ordem dos parâmetros:
     * 1 internacao_id,
     * 2 e 3 tipo_triagem_id (0 = todos; o mesmo valor nos dois),
     * 4 e 5 data inicial (NULL = sem filtro; o mesmo valor nos dois),
     * 6 e 7 data final (NULL = sem filtro; o mesmo valor nos dois)
     */
    public static function LISTAR_TRIAGENS_INTERNACAO(): string
    {
        return "SELECT t.id_triagem,
                       t.tipo_triagem_id_triagem AS tipo_triagem_id,
                       tipo.valor_dominio_item AS tipo_triagem_descricao,
                       DATE_FORMAT(t.data_triagem, '%d/%m/%Y %H:%i') AS data_triagem,
                       u.nome_usuario AS usuario_nome,
                       eg.valor_dominio_item AS estado_geral_descricao,
                       nc.valor_dominio_item AS nivel_consciencia_descricao,
                       te.status_triagem_entrada,
                       td.intercorrencia_triagem_diaria
                  FROM tb_triagem t
                 INNER JOIN tb_dominio_item tipo 
                    ON tipo.id_dominio_item = t.tipo_triagem_id_triagem
                  LEFT JOIN tb_usuario u 
                    ON u.id_usuario = t.usuario_id_triagem
                  LEFT JOIN tb_dominio_item eg 
                    ON eg.id_dominio_item = t.estado_geral_id_triagem
                  LEFT JOIN tb_dominio_item nc 
                    ON nc.id_dominio_item = t.nivel_consciencia_id_triagem
                  LEFT JOIN tb_triagem_entrada te
                    ON te.triagem_id_triagem_entrada = t.id_triagem
                  LEFT JOIN tb_triagem_diaria td
                    ON td.triagem_id_triagem_diaria = t.id_triagem
                 WHERE t.internacao_id_triagem = ?
                   AND (? = 0 OR t.tipo_triagem_id_triagem = ?)
                   AND (? IS NULL OR DATE(t.data_triagem) >= ?)
                   AND (? IS NULL OR DATE(t.data_triagem) <= ?)
                 ORDER BY t.data_triagem DESC, t.id_triagem DESC";
    }


    /**
     * Parâmetros: 1 internacao_id.
     * Retorna os dados principais da triagem + dados da tb_triagem_entrada
     * relacionados à internação informada.
     */
    public static function BUSCAR_TRIAGEM_ENTRADA_POR_INTERNACAO(): string
    {
        return "SELECT t.id_triagem,
                       t.usuario_id_triagem,
                       t.internacao_id_triagem,
                       t.tipo_triagem_id_triagem,
                       t.data_triagem,
                       t.pressao_arterial_sistolica_triagem,
                       t.pressao_arterial_diastolica_triagem,
                       t.frequencia_cardiaca_triagem,
                       t.temperatura_corporal_triagem,
                       t.saturacao_oxigenio_triagem,
                       t.glicemia_capilar_triagem,
                       t.nivel_consciencia_id_triagem,
                       t.condicao_fisica_id_triagem,
                       t.condicao_psicologica_id_triagem,
                       t.comportamento_id_triagem,
                       t.emocional_id_triagem,
                       t.alimentacao_id_triagem,
                       t.sono_id_triagem,
                       t.estado_geral_id_triagem,
                       t.obs_geral_triagem,

                       te.triagem_id_triagem_entrada,
                       te.sinal_alerta_abstinencia_triagem_entrada,
                       te.sinal_alerta_psiquiatrico_triagem_entrada,
                       te.sinal_alerta_infeccioso_triagem_entrada,
                       te.conduta_alerta_triagem_entrada,
                       te.status_triagem_entrada

                  FROM tb_triagem t
            INNER JOIN tb_triagem_entrada te
                    ON te.triagem_id_triagem_entrada = t.id_triagem

                 WHERE t.internacao_id_triagem = ?
                 
              ORDER BY t.id_triagem DESC
                 LIMIT 1";
    }



    /** Parâmetros: 1 internacao_id, 2 tipo_triagem_id. Regra: quantas triagens desse tipo a internação já tem. */
    public static function CONTAR_TRIAGEM_TIPO_INTERNACAO(): string
    {
        return "SELECT COUNT(id_triagem) AS total
                  FROM tb_triagem
                 WHERE internacao_id_triagem = ?
                   AND tipo_triagem_id_triagem = ?";
    }

    //---- apoio a triagem

    //A principio detalha os itens da triagem da aba "Avaliação Geral"
    public static function DETALHAR_ITENS_TRIAGEM()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    // =====================================================================
    // TRIAGEM ENTRADA (tb_triagem_entrada) e TRIAGEM DIÁRIA (tb_triagem_diaria)
    // =====================================================================

    /**
     * Ordem dos parâmetros:
     * 1 triagem_id_triagem_entrada, 2 sinal_alerta_abstinencia_triagem_entrada,
     * 3 sinal_alerta_psiquiatrico_triagem_entrada, 4 sinal_alerta_infeccioso_triagem_entrada,
     * 5 conduta_alerta_triagem_entrada, 6 status_triagem_entrada
     */
    public static function INSERIR_TRIAGEM_ENTRADA(): string
    {
        return "INSERT INTO tb_triagem_entrada (
                    triagem_id_triagem_entrada,
                    sinal_alerta_abstinencia_triagem_entrada,
                    sinal_alerta_psiquiatrico_triagem_entrada,
                    sinal_alerta_infeccioso_triagem_entrada,
                    conduta_alerta_triagem_entrada,
                    status_triagem_entrada
                ) VALUES (?, ?, ?, ?, ?, ?)";
    }

    /**
     * Ordem dos parâmetros:
     * 1 sinal_alerta_abstinencia_triagem_entrada, 2 sinal_alerta_psiquiatrico_triagem_entrada,
     * 3 sinal_alerta_infeccioso_triagem_entrada, 4 conduta_alerta_triagem_entrada,
     * 5 status_triagem_entrada, 6 triagem_id_triagem_entrada
     */
    public static function ATUALIZAR_TRIAGEM_ENTRADA(): string
    {
        return "UPDATE tb_triagem_entrada
                   SET sinal_alerta_abstinencia_triagem_entrada = ?,
                       sinal_alerta_psiquiatrico_triagem_entrada = ?,
                       sinal_alerta_infeccioso_triagem_entrada = ?,
                       conduta_alerta_triagem_entrada = ?,
                       status_triagem_entrada = ?
                 WHERE triagem_id_triagem_entrada = ?";
    }

    /**
     * Ordem dos parâmetros:
     * 1 triagem_id_triagem_diaria, 2 rotina_diaria_id_triagem_diaria,
     * 3 intensidade_fissura_id_triagem_diaria, 4 adesao_medicamentosa_id_triagem_diaria,
     * 5 participacao_rotina_id_triagem_diaria, 6 intercorrencia_triagem_diaria,
     * 7 descricao_intercorrencia_triagem_diaria
     */
    public static function INSERIR_TRIAGEM_DIARIA(): string
    {
        return "INSERT INTO tb_triagem_diaria (
                    triagem_id_triagem_diaria,
                    rotina_diaria_id_triagem_diaria,
                    intensidade_fissura_id_triagem_diaria,
                    adesao_medicamentosa_id_triagem_diaria,
                    participacao_rotina_id_triagem_diaria,
                    intercorrencia_triagem_diaria,
                    descricao_intercorrencia_triagem_diaria
                ) VALUES (?, ?, ?, ?, ?, ?, ?)";
    }

    /**
     * Ordem dos parâmetros:
     * 1 rotina_diaria_id_triagem_diaria, 2 intensidade_fissura_id_triagem_diaria,
     * 3 adesao_medicamentosa_id_triagem_diaria, 4 participacao_rotina_id_triagem_diaria,
     * 5 intercorrencia_triagem_diaria, 6 descricao_intercorrencia_triagem_diaria,
     * 7 triagem_id_triagem_diaria
     */
    public static function ATUALIZAR_TRIAGEM_DIARIA(): string
    {
        return "UPDATE tb_triagem_diaria
                   SET rotina_diaria_id_triagem_diaria = ?,
                       intensidade_fissura_id_triagem_diaria = ?,
                       adesao_medicamentosa_id_triagem_diaria = ?,
                       participacao_rotina_id_triagem_diaria = ?,
                       intercorrencia_triagem_diaria = ?,
                       descricao_intercorrencia_triagem_diaria = ?
                 WHERE triagem_id_triagem_diaria = ?";
    }


    // =====================================================================
    // USO DE SUBSTÂNCIAS (tb_triagem_substancia)
    // =====================================================================

    /** Parâmetros: 1 triagem_id, 2 substancia_id, 3 via_administracao_id, 4 frequencia_id, 5 ultimo_uso (NULL se vazio), 6 obs */
    public static function INSERIR_TRIAGEM_SUBSTANCIA(): string
    {
        return "INSERT INTO tb_triagem_substancia (
                    triagem_id_substancia,
                    substancia_id_triagem_substancia,
                    via_administracao_id_triagem_substancia,
                    frequencia_id_triagem_substancia,
                    ultimo_uso_triagem_substancia,
                    obs_triagem_substancia
                ) VALUES (?, ?, ?, ?, ?, ?)";
    }

    public static function VERIFICAR_SUBSTANCIA_EXISTENTE_TRIAGEM(): string
    {
        return "SELECT COUNT(*)
            FROM tb_triagem_substancia ts
            INNER JOIN tb_triagem t ON t.id_triagem = ts.triagem_id_substancia
            WHERE ts.triagem_id_substancia = ?
              AND ts.substancia_id_triagem_substancia = ?
              AND t.internacao_id_triagem = (
                  SELECT t2.internacao_id_triagem
                  FROM tb_triagem t2
                  WHERE t2.id_triagem = ?
                  LIMIT 1
              )";
    }

    /** Parâmetros: 1 substancia_id, 2 via_administracao_id, 3 frequencia_id, 4 ultimo_uso, 5 obs, 6 id_uso_substancia, 7 triagem_id */
    public static function ATUALIZAR_TRIAGEM_SUBSTANCIA(): string
    {
        return "UPDATE tb_triagem_substancia
                   SET substancia_id_triagem_substancia = ?,
                       via_administracao_id_triagem_substancia = ?,
                       frequencia_id_triagem_substancia = ?,
                       ultimo_uso_triagem_substancia = ?,
                       obs_triagem_substancia = ?
                 WHERE id_uso_substancia = ?
                   AND triagem_id_substancia = ?";
    }

    /** Parâmetros: 1 id_uso_substancia, 2 triagem_id */
    public static function EXCLUIR_TRIAGEM_SUBSTANCIA(): string
    {
        return "DELETE FROM tb_triagem_substancia
                 WHERE id_uso_substancia = ?
                   AND triagem_id_substancia = ?";
    }

    /** Parâmetros: 1 triagem_id */
    public static function LISTAR_TRIAGEM_SUBSTANCIA(): string
    {
        return "SELECT s.id_uso_substancia AS id,
                       s.substancia_id_triagem_substancia AS substancia_id,
                       sub.descricao_dominio_item AS substancia_descricao,
                       s.via_administracao_id_triagem_substancia AS via_id,
                       via.descricao_dominio_item AS via_descricao,
                       s.frequencia_id_triagem_substancia AS frequencia_id,
                       fre.descricao_dominio_item AS frequencia_descricao,
                       s.ultimo_uso_triagem_substancia AS ultimo_uso,
                       s.obs_triagem_substancia AS obs
                  FROM tb_triagem_substancia s
                 INNER JOIN tb_dominio_item sub ON sub.id_dominio_item = s.substancia_id_triagem_substancia
                 INNER JOIN tb_dominio_item via ON via.id_dominio_item = s.via_administracao_id_triagem_substancia
                 INNER JOIN tb_dominio_item fre ON fre.id_dominio_item = s.frequencia_id_triagem_substancia
                 WHERE s.triagem_id_substancia = ?
                 ORDER BY s.id_uso_substancia";
    }


    //----apoio cadastro uso substancia

    //A principio detalha os itens da triagem da aba "Uso Substancia"

    public static function DETALHAR_GRUPO_CARACTERISTICA_USO_SUBSTANCIA()
    {
        $sql = "SELECT g.id_dominio_grupo,
                   g.nome_dominio_grupo,
                   g.descricao_dominio_grupo,
                   i.id_dominio_item,
                   i.valor_dominio_item,
                   i.descricao_dominio_item
              FROM tb_dominio_grupo g
         LEFT JOIN tb_dominio_item i
                ON i.dominio_grupo_id_dominio_item = g.id_dominio_grupo
             WHERE g.dominio_id_dominio_grupo = ?
          ORDER BY g.nome_dominio_grupo ASC,
                   i.valor_dominio_item ASC";

        return $sql;
    }

    public static function DETALHAR_ITENS_SUBSTANCIA()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    // =====================================================================
    // CONDIÇÕES DE SAÚDE (tb_triagem_condicao_saude)
    // =====================================================================

    /** Parâmetros: 1 triagem_id, 2 tipo_condicao_id, 3 em_tratamento, 4 alerta, 5 obs */
    public static function INSERIR_TRIAGEM_CONDICAO_SAUDE(): string
    {
        return "INSERT INTO tb_triagem_condicao_saude (
                    triagem_id_condicao_saude,
                    tipo_condicao_id_condicao_saude,
                    em_tratamento_condicao_saude,
                    alerta_condicao_saude,
                    obs_condicao_saude
                ) VALUES (?, ?, ?, ?, ?)";
    }

    /** Parâmetros: 1 tipo_condicao_id, 2 em_tratamento, 3 alerta, 4 obs, 5 id_condicao_saude, 6 triagem_id */
    public static function ATUALIZAR_TRIAGEM_CONDICAO_SAUDE(): string
    {
        return "UPDATE tb_triagem_condicao_saude
                   SET tipo_condicao_id_condicao_saude = ?,
                       em_tratamento_condicao_saude = ?,
                       alerta_condicao_saude = ?,
                       obs_condicao_saude = ?
                 WHERE id_condicao_saude = ?
                   AND triagem_id_condicao_saude = ?";
    }

    /** Parâmetros: 1 id_condicao_saude, 2 triagem_id */
    public static function EXCLUIR_TRIAGEM_CONDICAO_SAUDE(): string
    {
        return "DELETE FROM tb_triagem_condicao_saude
                 WHERE id_condicao_saude = ?
                   AND triagem_id_condicao_saude = ?";
    }

    /** Parâmetros: 1 triagem_id */
    public static function LISTAR_TRIAGEM_CONDICAO_SAUDE(): string
    {
        return "SELECT c.id_condicao_saude AS id,
                       c.tipo_condicao_id_condicao_saude AS tipo_id,
                       tip.descricao_dominio_item AS tipo_descricao,
                       c.em_tratamento_condicao_saude AS em_tratamento,
                       c.alerta_condicao_saude AS alerta,
                       c.obs_condicao_saude AS obs
                  FROM tb_triagem_condicao_saude c
                 INNER JOIN tb_dominio_item tip ON tip.id_dominio_item = c.tipo_condicao_id_condicao_saude
                 WHERE c.triagem_id_condicao_saude = ?
                 ORDER BY c.id_condicao_saude";
    }

    // =====================================================================
    // ALERGIAS (tb_triagem_alergia)
    // =====================================================================

    /** Parâmetros: 1 triagem_id, 2 tipo_alergia_id, 3 agente, 4 reacao, 5 gravidade_id */
    public static function INSERIR_TRIAGEM_ALERGIA(): string
    {
        return "INSERT INTO tb_triagem_alergia (
                    triagem_id_alergia,
                    tipo_alergia_id_alergia,
                    agente_alergia,
                    reacao_alergia,
                    gravidade_id_alergia
                ) VALUES (?, ?, ?, ?, ?)";
    }

    /** Parâmetros: 1 tipo_alergia_id, 2 agente, 3 reacao, 4 gravidade_id, 5 id_triagem_alergia, 6 triagem_id */
    public static function ATUALIZAR_TRIAGEM_ALERGIA(): string
    {
        return "UPDATE tb_triagem_alergia
                   SET tipo_alergia_id_alergia = ?,
                       agente_alergia = ?,
                       reacao_alergia = ?,
                       gravidade_id_alergia = ?
                 WHERE id_triagem_alergia = ?
                   AND triagem_id_alergia = ?";
    }

    /** Parâmetros: 1 id_triagem_alergia, 2 triagem_id */
    public static function EXCLUIR_TRIAGEM_ALERGIA(): string
    {
        return "DELETE FROM tb_triagem_alergia
                 WHERE id_triagem_alergia = ?
                   AND triagem_id_alergia = ?";
    }

    /** Parâmetros: 1 triagem_id */
    public static function LISTAR_TRIAGEM_ALERGIA(): string
    {
        return "SELECT a.id_triagem_alergia AS id,
                       a.tipo_alergia_id_alergia AS tipo_id,
                       tip.descricao_dominio_item AS tipo_descricao,
                       a.agente_alergia AS agente,
                       a.reacao_alergia AS reacao,
                       a.gravidade_id_alergia AS gravidade_id,
                       gra.descricao_dominio_item AS gravidade_descricao
                  FROM tb_triagem_alergia a
                 INNER JOIN tb_dominio_item tip ON tip.id_dominio_item = a.tipo_alergia_id_alergia
                 INNER JOIN tb_dominio_item gra ON gra.id_dominio_item = a.gravidade_id_alergia
                 WHERE a.triagem_id_alergia = ?
                 ORDER BY a.id_triagem_alergia";
    }

    // =====================================================================
    // RISCOS (tb_triagem_risco)
    // =====================================================================

    /** Parâmetros: 1 triagem_id, 2 tipo_risco_id, 3 gravidade_id, 4 obs */
    public static function INSERIR_TRIAGEM_RISCO(): string
    {
        return "INSERT INTO tb_triagem_risco (
                    triagem_id_triagem_risco,
                    tipo_risco_id_triagem_risco,
                    gravidade_id_triagem_risco,
                    obs_triagem_risco
                ) VALUES (?, ?, ?, ?)";
    }

    /** Parâmetros: 1 tipo_risco_id, 2 gravidade_id, 3 obs, 4 id_triagem_risco, 5 triagem_id */
    public static function ATUALIZAR_TRIAGEM_RISCO(): string
    {
        return "UPDATE tb_triagem_risco
                   SET tipo_risco_id_triagem_risco = ?,
                       gravidade_id_triagem_risco = ?,
                       obs_triagem_risco = ?
                 WHERE id_triagem_risco = ?
                   AND triagem_id_triagem_risco = ?";
    }

    /** Parâmetros: 1 id_triagem_risco, 2 triagem_id */
    public static function EXCLUIR_TRIAGEM_RISCO(): string
    {
        return "DELETE FROM tb_triagem_risco
                 WHERE id_triagem_risco = ?
                   AND triagem_id_triagem_risco = ?";
    }

    /** Parâmetros: 1 triagem_id */
    public static function LISTAR_TRIAGEM_RISCO(): string
    {
        return "SELECT r.id_triagem_risco AS id,
                       r.tipo_risco_id_triagem_risco AS tipo_id,
                       tip.descricao_dominio_item AS tipo_descricao,
                       r.gravidade_id_triagem_risco AS gravidade_id,
                       gra.descricao_dominio_item AS gravidade_descricao,
                       r.obs_triagem_risco AS obs
                  FROM tb_triagem_risco r
                 INNER JOIN tb_dominio_item tip ON tip.id_dominio_item = r.tipo_risco_id_triagem_risco
                 INNER JOIN tb_dominio_item gra ON gra.id_dominio_item = r.gravidade_id_triagem_risco
                 WHERE r.triagem_id_triagem_risco = ?
                 ORDER BY r.id_triagem_risco";
    }

    // =====================================================================
    // MEDICAMENTOS (tb_triagem_medicamento)
    // =====================================================================

    /** Parâmetros: 1 triagem_id, 2 medicamento_id, 3 dosagem, 4 frequencia_id, 5 uso_continuo, 6 obs */
    public static function INSERIR_TRIAGEM_MEDICAMENTO(): string
    {
        return "INSERT INTO tb_triagem_medicamento (
                    triagem_id_triagem_medicamento,
                    medicamento_id_triagem_medicamento,
                    dosagem_triagem_medicamento,
                    frequencia_id_triagem_medicamento,
                    uso_continuo_triagem_medicamento,
                    obs_triagem_medicamento
                ) VALUES (?, ?, ?, ?, ?, ?)";
    }

    /** Parâmetros: 1 medicamento_id, 2 dosagem, 3 frequencia_id, 4 uso_continuo, 5 obs, 6 id_triagem_medicamento, 7 triagem_id */
    public static function ATUALIZAR_TRIAGEM_MEDICAMENTO(): string
    {
        return "UPDATE tb_triagem_medicamento
                   SET medicamento_id_triagem_medicamento = ?,
                       dosagem_triagem_medicamento = ?,
                       frequencia_id_triagem_medicamento = ?,
                       uso_continuo_triagem_medicamento = ?,
                       obs_triagem_medicamento = ?
                 WHERE id_triagem_medicamento = ?
                   AND triagem_id_triagem_medicamento = ?";
    }

    /** Parâmetros: 1 id_triagem_medicamento, 2 triagem_id */
    public static function EXCLUIR_TRIAGEM_MEDICAMENTO(): string
    {
        return "DELETE FROM tb_triagem_medicamento
                 WHERE id_triagem_medicamento = ?
                   AND triagem_id_triagem_medicamento = ?";
    }

    /** Parâmetros: 1 triagem_id */
    public static function LISTAR_TRIAGEM_MEDICAMENTO(): string
    {
        return "SELECT tm.id_triagem_medicamento AS id,
                       tm.medicamento_id_triagem_medicamento AS medicamento_id,
                       m.nome_medicamento AS medicamento_nome,
                       tm.dosagem_triagem_medicamento AS dosagem,
                       tm.frequencia_id_triagem_medicamento AS frequencia_id,
                       fre.descricao_dominio_item AS frequencia_descricao,
                       tm.uso_continuo_triagem_medicamento AS uso_continuo,
                       tm.obs_triagem_medicamento AS obs
                  FROM tb_triagem_medicamento tm
                 INNER JOIN tb_medicamento m ON m.id_medicamento = tm.medicamento_id_triagem_medicamento
                 INNER JOIN tb_dominio_item fre ON fre.id_dominio_item = tm.frequencia_id_triagem_medicamento
                 WHERE tm.triagem_id_triagem_medicamento = ?
                 ORDER BY tm.id_triagem_medicamento";
    }

    /** Parâmetros: 1 triagem_id. Regra: não desligar "faz uso de medicamentos" com medicamentos listados. */
    public static function CONTAR_TRIAGEM_MEDICAMENTO(): string
    {
        return "SELECT COUNT(id_triagem_medicamento) AS total
                  FROM tb_triagem_medicamento
                 WHERE triagem_id_triagem_medicamento = ?";
    }

    //#endregion

    public static function ATUALIZAR_STATUS_TRIAGEM_ENTRADA(): string
    {
        return "UPDATE tb_triagem_entrada
               SET status_triagem_entrada = ?
             WHERE triagem_id_triagem_entrada = ?";
    }

    //----apoio ao status da triagem entrada e das abas da pagina

    public static function AVANCAR_STATUS_TRIAGEM_ENTRADA(): string
    {
        return "UPDATE tb_triagem_entrada
               SET status_triagem_entrada = GREATEST(status_triagem_entrada, ?)
             WHERE triagem_id_triagem_entrada = ?";
    }
}
