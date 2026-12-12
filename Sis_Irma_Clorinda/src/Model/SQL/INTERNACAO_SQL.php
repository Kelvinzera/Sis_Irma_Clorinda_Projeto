<?php

namespace Src\Model\SQL;


class INTERNACAO_SQL
{

//#region INTERNACAO_SQL

    // =====================================================================
    // INTERNAÇÃO (tb_internacao)
    // =====================================================================

  /**
   * Ordem dos parâmetros:
   * 1 paciente_id, 2 pessoa_responsavel_id, 3 motivo_entrada_id,
   * 4 data_entrada, 5 status
   * (data_saida e motivo_saida ficam NULL na entrada — vêm no UPDATE de alta)
   */
  public static function INSERIR_INTERNACAO(): string
  {
    return "INSERT INTO tb_internacao (
                    paciente_id_internacao,
                    pessoa_responsavel_id_internacao,
                    modalidade_internacao_id_internacao,
                    motivo_entrada_id_internacao,
                    origem_encaminhamento_id_internacao,
                    data_entrada_paciente_internacao,
                    status_internacao
                ) VALUES (?, ?, ?, ?, ?, ?, ?)";
  }

  /**
   * Ordem dos parâmetros:
   * 1 data_saida, 2 motivo_saida_id, 3 status, 4 id_internacao
   * (paciente, responsável, motivo de entrada e data de entrada não mudam na alta)
   */
  public static function ATUALIZAR_INTERNACAO(): string
  {
    return "UPDATE tb_internacao
                   SET data_saida_paciente_internacao = ?,
                       motivo_saida_id_internacao = ?,
                       status_internacao = ?
                 WHERE id_internacao = ?";
  }

  /** Parâmetros: 1 id_internacao. Devolve os dados para pré-preencher a tela de detalhe. */
  public static function DETALHAR_INTERNACAO(): string
  {
    return "SELECT id_internacao,
                       paciente_id_internacao,
                       pessoa_responsavel_id_internacao,
                       motivo_entrada_id_internacao,
                       data_entrada_paciente_internacao,
                       data_saida_paciente_internacao,
                       status_internacao,
                       motivo_saida_id_internacao
                  FROM tb_internacao
                 WHERE id_internacao = ?";
  }

  /**
   * Lista geral de internações (tela internacoes.php).
   * Ordem dos parâmetros:
   * 1 e 2 paciente_id (0 = todos; o mesmo valor nos dois),
   * 3 e 4 nome do paciente (NULL = sem filtro; o mesmo valor nos dois),
   * 5 e 6 status (0 = todos; o mesmo valor nos dois),
   * 7 e 8 data inicial (NULL = sem filtro; o mesmo valor nos dois),
   * 9 e 10 data final (NULL = sem filtro; o mesmo valor nos dois)
   * O nome do paciente vem de tb_pessoa (tb_paciente não tem nome).
   */
  public static function LISTAR_INTERNACOES(bool $filtrarPorId = false): string
  {

    $where = $filtrarPorId ? "WHERE i.id_internacao = ?" : "";

    return "SELECT  i.id_internacao,
                        i.paciente_id_internacao AS paciente_id,
                        pac.nome_pessoa AS paciente_nome,
                        pac.cpf_cnpj_pessoa AS paciente_cpf,
                        pac.rg_pessoa AS paciente_rg,
              DATE_FORMAT(pac.data_nascimento_pessoa, '%d/%m/%Y') AS paciente_data_nascimento,
                        p.status_id_paciente AS paciente_status_id,
                        p.obs_paciente AS paciente_obs,

                        i.pessoa_responsavel_id_internacao AS responsavel_id,
                        resp.nome_pessoa AS responsavel_nome,
                        resp.cpf_cnpj_pessoa AS responsavel_cpf_cnpj,
                        resp.rg_pessoa AS responsavel_rg,
                        resp.telefone_pessoa AS responsavel_telefone,

                        i.modalidade_internacao_id_internacao AS modalidade_internacao_id,
                        mod_dom.valor_dominio_item AS modalidade_internacao_nome,
                        mod_dom.descricao_dominio_item AS modalidade_internacao_descricao,

                        i.motivo_entrada_id_internacao AS motivo_entrada_id,
                        me_dom.valor_dominio_item AS motivo_entrada_nome,
                        me_dom.descricao_dominio_item AS motivo_entrada_descricao,

                        i.origem_encaminhamento_id_internacao AS origem_encaminhamento_id,
                        orig_dom.valor_dominio_item AS origem_encaminhamento_nome,
                        orig_dom.descricao_dominio_item AS origem_encaminhamento_descricao,

                        i.data_entrada_paciente_internacao AS data_entrada_raw,
                        DATE_FORMAT(i.data_entrada_paciente_internacao, '%d/%m/%Y %H:%i') AS data_entrada,

                        i.data_saida_paciente_internacao AS data_saida_raw,
                        DATE_FORMAT(i.data_saida_paciente_internacao, '%d/%m/%Y %H:%i') AS data_saida,

                        DATEDIFF(
                            COALESCE(i.data_saida_paciente_internacao, NOW()),
                            i.data_entrada_paciente_internacao
                        ) AS dias_internacao,

                        i.status_internacao,
                        st_dom.valor_dominio_item AS status_nome,
                        st_dom.descricao_dominio_item AS status_descricao,

                        i.motivo_saida_id_internacao AS motivo_saida_id,
                        ms_dom.valor_dominio_item AS motivo_saida_nome,
                        ms_dom.descricao_dominio_item AS motivo_saida_descricao

                  FROM  tb_internacao AS i

             INNER JOIN  tb_pessoa AS pac
                    ON  pac.id_pessoa = i.paciente_id_internacao

             LEFT JOIN  tb_paciente AS p
                    ON  p.pessoa_id_paciente = i.paciente_id_internacao

             INNER JOIN  tb_pessoa AS resp
                    ON  resp.id_pessoa = i.pessoa_responsavel_id_internacao

             LEFT JOIN  tb_dominio_item AS mod_dom
                    ON  mod_dom.id_dominio_item = i.modalidade_internacao_id_internacao
                   AND  mod_dom.dominio_grupo_id_dominio_item = ?

             LEFT JOIN  tb_dominio_item AS me_dom
                    ON  me_dom.id_dominio_item = i.motivo_entrada_id_internacao
                   AND  me_dom.dominio_grupo_id_dominio_item = ?

             LEFT JOIN  tb_dominio_item AS orig_dom
                    ON  orig_dom.id_dominio_item = i.origem_encaminhamento_id_internacao
                   AND  orig_dom.dominio_grupo_id_dominio_item = ?

             LEFT JOIN  tb_dominio_item AS st_dom
                    ON  st_dom.id_dominio_item = i.status_internacao
                   AND  st_dom.dominio_grupo_id_dominio_item = ?

             LEFT JOIN  tb_dominio_item AS ms_dom
                    ON  ms_dom.id_dominio_item = i.motivo_saida_id_internacao
                   AND  ms_dom.dominio_grupo_id_dominio_item = ?

                        {$where}

              ORDER BY  i.data_entrada_paciente_internacao DESC,
                        i.id_internacao DESC";
  }

  /**
   * Parâmetros: 1 id_internacao.
   * Versão "ficha" (para as telas): traz nomes prontos e dias de internação.
   * O DETALHAR_INTERNACAO (cru) continua existindo para uso interno da MODEL.
   */
  /*
  public static function DETALHAR_INTERNACAO_FICHA(): string
  {
    return "SELECT i.id_internacao,
                       i.paciente_id_internacao,
                       pac.nome_pessoa AS paciente_nome,
                       i.pessoa_responsavel_id_internacao,
                       resp.nome_pessoa AS responsavel_nome,
                       i.motivo_entrada_id_internacao,
                       me.descricao_dominio_item AS motivo_entrada_descricao,
                       DATE_FORMAT(i.data_entrada_paciente_internacao, '%d/%m/%Y %H:%i') AS data_entrada,
                       DATE_FORMAT(i.data_saida_paciente_internacao, '%d/%m/%Y %H:%i') AS data_saida,
                       i.status_internacao,
                       st.descricao_dominio_item AS status_descricao,
                       i.motivo_saida_id_internacao,
                       ms.descricao_dominio_item AS motivo_saida_descricao,
                       DATEDIFF(COALESCE(i.data_saida_paciente_internacao, NOW()),
                                i.data_entrada_paciente_internacao) AS dias_internacao
                  FROM tb_internacao i

                 INNER JOIN tb_paciente p 
                    ON p.id_paciente = i.paciente_id_internacao

                 INNER JOIN tb_pessoa pac 
                    ON pac.id_pessoa = p.pessoa_id_paciente

                 INNER JOIN tb_pessoa resp 
                    ON resp.id_pessoa = i.pessoa_responsavel_id_internacao

                  LEFT JOIN tb_dominio_item st 
                    ON st.id_dominio_item = i.status_internacao

                  LEFT JOIN tb_dominio_item me 
                    ON me.id_dominio_item = i.motivo_entrada_id_internacao

                  LEFT JOIN tb_dominio_item ms 
                    ON ms.id_dominio_item = i.motivo_saida_id_internacao

                 WHERE i.id_internacao = ?";
  }*/

  /** Parâmetros: 1 paciente_id, 2 status. Regra: quantas internações ativas o paciente tem. */
  public static function CONTAR_INTERNACAO_STATUS_PACIENTE(): string
  {
    return "SELECT COUNT(id_internacao) AS total
                  FROM tb_internacao
                 WHERE paciente_id_internacao = ?
                   AND status_internacao = ?";
  }


  /** Parâmetros: 1 novo_status, 2 id_internacao */
  public static function ATUALIZAR_STATUS_INTERNACAO(): string
  {
    return "UPDATE tb_internacao
               SET status_internacao = ?
             WHERE id_internacao = ?";
  }

  /**
   * Cancelamento (297) — usado quando a triagem contraindica a internação
   * ou o paciente desiste antes dela.
   * Parâmetros: 1 motivo_cancelamento, 2 data_cancelamento, 3 id_internacao
   */
  public static function CANCELAR_INTERNACAO(): string
  {
    return "UPDATE tb_internacao
               SET status_internacao = ?,
                   motivo_saida_id_internacao = ?,
                   data_saida_paciente_internacao = ?
             WHERE id_internacao = ?";
  }

  //#endregion


  //#region ADMISSAO DA INTERNACAO

  //seleciona pacientes filtrados considerando: reinternações e status inicial do paciente const=92
  public static function CARREGAR_PACIENTE_ADMISSAO()
  {
    $sql = "SELECT  tpc.pessoa_id_paciente,
                    tpc.status_id_paciente,
                    tpc.obs_paciente,

                    item_status_paciente.valor_dominio_item AS nome_status_paciente,
                    nome_pessoa.nome_pessoa AS nome_paciente,
                    nome_pessoa.cpf_cnpj_pessoa AS cpf,
                    nome_pessoa.rg_pessoa AS rg,
                    nome_pessoa.data_nascimento_pessoa AS data_nascimento

              FROM  tb_paciente AS tpc

         LEFT JOIN  tb_dominio_item AS item_status_paciente
                ON  tpc.status_id_paciente = item_status_paciente.id_dominio_item
               AND  item_status_paciente.dominio_grupo_id_dominio_item = ?

         LEFT JOIN  tb_pessoa AS nome_pessoa
                ON  tpc.pessoa_id_paciente = nome_pessoa.id_pessoa

             WHERE  tpc.status_id_paciente = ?
               AND  NOT EXISTS (
                        SELECT  1
                          FROM  tb_internacao AS ti
                         WHERE  ti.paciente_id_internacao = tpc.pessoa_id_paciente
                           AND  ti.data_saida_paciente_internacao IS NULL
                    )

          ORDER BY  nome_pessoa.nome_pessoa ASC";

    return $sql;
  }


  /*aqui vou trazer 
  Modalidade da internação; Motivo e gatilho de entrada; Origem do encaminhamento*/
  public static function DETALHAR_CARACTERISTICAS_DE_ADMINSSAO_INTERNAMENTO()
  {
    $sql = "SELECT id_dominio_item,
                   valor_dominio_item,
                   descricao_dominio_item

              FROM tb_dominio_item
             WHERE dominio_grupo_id_dominio_item = ?";

    return $sql;
  }

  //#endregion

}
