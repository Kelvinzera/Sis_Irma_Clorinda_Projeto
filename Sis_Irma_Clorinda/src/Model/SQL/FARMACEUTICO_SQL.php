<?php

namespace Src\Model\SQL;


class FARMACEUTICO_SQL
{

//#region CADASTRO_MEDICAMENTO

    public static function INSERIR_MEDICAMENTO()
    {
        return "INSERT INTO tb_medicamento

                    (criado_por_usuario_id_medicamento,
                    nome_medicamento,
                    valor_referencia_medicamento,
                    tipo_medicamento_id_medicamento,
                    medicamento_controlado,
                    nivel_controle_medicamento_id_medicamento,
                    und_base_estoque_id_medicamento)

            VALUES (?,?,?,?,?,?,?)";
    }

    public static function ALTERAR_MEDICAMENTO()
    {
        return "UPDATE tb_medicamento

                    SET atualizado_por_usuario_id_medicamento = ?,
                        nome_medicamento = ?,
                        valor_referencia_medicamento = ?,
                        tipo_medicamento_id_medicamento = ?,
                        medicamento_controlado = ?,
                        nivel_controle_medicamento_id_medicamento = ?,
                        und_base_estoque_id_medicamento = ?

                    WHERE id_medicamento = ?";
    }

    public static function CARREGAR_MEDICAMENTO()
    {
        // Usamos GROUP_CONCAT para juntar a composição: "Substância A 500mg, Substância B 10g"
        $sql = "SELECT tm.id_medicamento,
                       tm.nome_medicamento,
                       tm.valor_referencia_medicamento,
                       tm.tipo_medicamento_id_medicamento,
                       tm.medicamento_controlado,
                       tm.nivel_controle_medicamento_id_medicamento,
                       tm.und_base_estoque_id_medicamento,

                       item_tipo_medicamento.valor_dominio_item as tipo_medicamento,
                       item_nivel_controle.valor_dominio_item as nivel_controle,
                       item_und_base_estoque.valor_dominio_item as item_und_base_estoque,
                       
                       -- Trazendo a composição agrupada
                       GROUP_CONCAT(
                           CONCAT(item_principio.valor_dominio_item, ' ', tc.qtd_medicamento_composicao, ' ', item_und.valor_dominio_item)
                           SEPARATOR ', '
                       ) as composicao_formatada,

                       GROUP_CONCAT(
                            CONCAT_WS(':', tc.principio_ativo_id_medicamento_composicao, tc.qtd_medicamento_composicao, tc.und_medida_concentracao_id_medicamento_composicao)
                            SEPARATOR '|'
                        ) as composicao_ids

                  FROM tb_medicamento as tm

                LEFT JOIN tb_dominio_item as item_tipo_medicamento
                       ON tm.tipo_medicamento_id_medicamento = item_tipo_medicamento.id_dominio_item
                      AND item_tipo_medicamento.dominio_grupo_id_dominio_item = ?

                LEFT JOIN tb_dominio_item as item_nivel_controle
                       ON tm.nivel_controle_medicamento_id_medicamento = item_nivel_controle.id_dominio_item
                      AND item_nivel_controle.dominio_grupo_id_dominio_item = ?

                -- Joins para buscar a composição
                LEFT JOIN tb_medicamento_composicao as tc
                       ON tm.id_medicamento = tc.medicamento_id_medicamento_composicao

                LEFT JOIN tb_dominio_item as item_principio
                       ON tc.principio_ativo_id_medicamento_composicao = item_principio.id_dominio_item

                LEFT JOIN tb_dominio_item as item_und
                       ON tc.und_medida_concentracao_id_medicamento_composicao = item_und.id_dominio_item

                -- item de medida de estoque
                LEFT JOIN tb_dominio_item as item_und_base_estoque
                       ON tm.und_base_estoque_id_medicamento = item_und_base_estoque.id_dominio_item

                -- É fundamental agrupar pelo ID do medicamento para o GROUP_CONCAT funcionar
                -- Se for erro de SQL, aparecerá a mensagem, e a correção costuma ser incluir as colunas dos joins no GROUP BY
                GROUP BY tm.id_medicamento,
                         item_tipo_medicamento.valor_dominio_item,
                         item_nivel_controle.valor_dominio_item,
                         item_und_base_estoque.valor_dominio_item";

        return $sql;
    }

    public static function EXCLUIR_MEDICAMENTO()
    {

        $sql = "DELETE FROM tb_medicamento
                      WHERE id_medicamento = ?";

        return $sql;
    }


    public static function FILTRAR_MEDICAMENTO()
    {
        $sql = "SELECT tm.id_medicamento,
                       tm.nome_medicamento,
                       tm.valor_referencia_medicamento,
                       tm.tipo_medicamento_id_medicamento,
                       tm.medicamento_controlado,
                       tm.nivel_controle_medicamento_id_medicamento,

                       item_tipo_medicamento.valor_dominio_item as tipo_medicamento,
                       item_nivel_controle.valor_dominio_item as nivel_controle

                  FROM tb_medicamento as tm

                LEFT JOIN tb_dominio_item as item_tipo_medicamento
                        ON tm.tipo_medicamento_id_medicamento = item_tipo_medicamento.id_dominio_item

                LEFT JOIN tb_dominio_item as item_nivel_controle
                        ON tm.nivel_controle_medicamento_id_medicamento = item_nivel_controle.id_dominio_item

                 WHERE tm.nome_medicamento LIKE ?";

        return $sql;
    }

    //--------- suporte cadastro_medicamento

    public static function DETALHAR_COMPOSICAO_MEDICAMENTO()
    {
        return "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";
    }

    public static function DETALHAR_UNIDADE_MEDIDA_CONCENTRACAO_MEDICAMENTO()
    {
        return "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";
    }

    public static function DETALHAR_UNIDADE_BASE_ESTOQUE_MEDICAMENTO()
    {
        return "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";
    }

    public static function DETALHAR_TIPO_MEDICAMENTO()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_NIVEL_CONTROLE_MEDICAMENTO()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function VERIFICAR_NOME_MEDICAMENTO()
    {
        $sql = "SELECT count(nome_medicamento) as nome

                  FROM tb_medicamento
                 WHERE nome_medicamento = ?";

        return $sql;
    }

    //#endregion

    //#region MEDICAMENTO_COMPOSICAO

    public static function INSERIR_MEDICAMENTO_COMPOSICAO()
    {
        $sql = "INSERT INTO tb_medicamento_composicao 
                            (medicamento_id_medicamento_composicao, 
                            principio_ativo_id_medicamento_composicao, 
                            qtd_medicamento_composicao, 
                            und_medida_concentracao_id_medicamento_composicao)

                    VALUES (?, ?, ?, ?)";

        return $sql;
    }

    public static function ALTERAR_MEDICAMENTO_COMPOSICAO()
    {
        $sql = "UPDATE tb_medicamento_composicao 

                   SET (medicamento_id_medicamento_composicao = ?, 
                        principio_ativo_id_medicamento_composicao = ?, 
                        qtd_medicamento_composicao = ?, 
                        und_medida_concentracao_id_medicamento_composicao = ?
                        
                WHERE id_medicamento_composicao = ?";

        return $sql;
    }

    public static function EXCLUIR_MEDICAMENTO_COMPOSICAO_POR_MEDICAMENTO()
    {
        $sql = "DELETE FROM tb_medicamento_composicao
        
                      WHERE medicamento_id_medicamento_composicao = ?";

        return $sql;
    }

    //#endregion


    //#region MOV_MEDICAMENTOS

    ///!!!!

    //#endregion


    //#region CADASTRO RECEITA MÉDICA

    public static function INSERIR_RECEITA_MEDICA()
    {
        $sql = "INSERT INTO tb_receita
                            (criado_por_usuario_id_receita,
                            tipo_receita_id_receita,
                            paciente_id_receita,
                            pessoa_medico_id_receita,
                            data_emissao_receita,
                            data_vencimento_receita,
                            num_notificacao_receita)
                    VALUES (?,?,?,?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_RECEITA_MEDICA()
    {
        $sql = "UPDATE tb_receita
                   SET atualizado_por_usuario_id_receita = ?,
                       tipo_receita_id_receita = ?,
                       paciente_id_receita = ?,
                       pessoa_medico_id_receita = ?,
                       data_emissao_receita = ?,
                       data_vencimento_receita = ?,
                       num_notificacao_receita = ?

                 WHERE id_receita = ?";

        return $sql;
    }

    public static function CARREGAR_RECEITA_MEDICA()
    {
        $sql = "SELECT  tr.id_receita,
                    tr.tipo_receita_id_receita,
                    tr.paciente_id_receita,
                    tr.pessoa_medico_id_receita,
                    tr.data_emissao_receita,
                    tr.data_vencimento_receita,
                    tr.num_notificacao_receita,

                    CASE 
                        WHEN CURDATE() BETWEEN tr.data_emissao_receita AND tr.data_vencimento_receita THEN 1
                        ELSE 0
                    END AS status_receita_atual,

                    item_tipo_receita.valor_dominio_item as tipo_receita,
                    item_tipo_receita.descricao_dominio_item as descricao_tipo_receita,
                    
                    pessoa_paciente_receita.nome_pessoa as nome_paciente,
                    pessoa_medico_receita.nome_pessoa as nome_medico,
                    pessoa_medico_receita.num_certificado_profissional_pessoa as certificado_medico
   
               FROM tb_receita as tr

          LEFT JOIN tb_dominio_item as item_tipo_receita
                 ON tr.tipo_receita_id_receita = item_tipo_receita.id_dominio_item
                AND item_tipo_receita.dominio_grupo_id_dominio_item = ?

          LEFT JOIN tb_paciente as paciente_receita
                 ON tr.paciente_id_receita = paciente_receita.pessoa_id_paciente

          LEFT JOIN tb_pessoa as pessoa_paciente_receita
                 ON paciente_receita.pessoa_id_paciente = pessoa_paciente_receita.id_pessoa

          LEFT JOIN tb_pessoa as pessoa_medico_receita
                 ON tr.pessoa_medico_id_receita = pessoa_medico_receita.id_pessoa";

        return $sql;
    }

    public static function EXCLUIR_RECEITA_MEDICA()
    {

        $sql = "DELETE FROM tb_receita
                      WHERE id_receita = ?";

        return $sql;
    }

    public static function FILTRAR_RECEITA_MEDICA()
    {
        $sql = "SELECT  tr.id_receita,
                    tr.tipo_receita_id_receita,
                    tr.paciente_id_receita,
                    tr.pessoa_medico_id_receita,
                    tr.data_emissao_receita,
                    tr.data_vencimento_receita,
                    tr.num_notificacao_receita,

                    CASE 
                        WHEN CURDATE() BETWEEN tr.data_emissao_receita AND tr.data_vencimento_receita THEN 1
                        ELSE 0
                    END AS status_receita_atual,

                    item_tipo_receita.valor_dominio_item as tipo_receita,
                    item_tipo_receita.descricao_dominio_item as descricao_tipo_receita,
                    
                    pessoa_paciente_receita.nome_pessoa as nome_paciente,
                    pessoa_medico_receita.nome_pessoa as nome_medico,
                    pessoa_medico_receita.num_certificado_profissional_pessoa as certificado_medico

               FROM tb_receita as tr

          LEFT JOIN tb_dominio_item as item_tipo_receita
                 ON tr.tipo_receita_id_receita = item_tipo_receita.id_dominio_item
                AND item_tipo_receita.dominio_grupo_id_dominio_item = ?

          LEFT JOIN tb_paciente as paciente_receita
                 ON tr.paciente_id_receita = paciente_receita.pessoa_id_paciente

          LEFT JOIN tb_pessoa as pessoa_paciente_receita
                 ON paciente_receita.pessoa_id_paciente = pessoa_paciente_receita.id_pessoa

          LEFT JOIN tb_pessoa as pessoa_medico_receita
                 ON tr.pessoa_medico_id_receita = pessoa_medico_receita.id_pessoa
           
                WHERE pessoa_paciente_receita.nome_pessoa like ?";

        return $sql;
    }

    //--------- SUPORTE

    public static function DETALHAR_PACIENTE_RECEITA_MEDICA()
    {
        $sql = 'SELECT  tpc.pessoa_id_paciente,

                        tp.nome_pessoa as nome_pessoa           
                             
                   FROM tb_paciente as tpc

               LEFT JOIN tb_pessoa as tp
                      ON tpc.pessoa_id_paciente = tp.id_pessoa

                   WHERE tp.tipo_pessoa_id_pessoa = ?';

        return $sql;
    }

    public static function DETALHAR_MEDICO_RECEITA_MEDICA()
    {
        $sql = 'SELECT  tp.id_pessoa,

                        tp.nome_pessoa          
                             
                   FROM tb_pessoa as tp

                   WHERE tp.tipo_pessoa_id_pessoa = ?';

        return $sql;
    }

    public static function DETALHAR_TIPO_RECEITA_MEDICA()
    {
        $sql = 'SELECT id_dominio_item,
                        valor_dominio_item,
                        descricao_dominio_item
                             
                   FROM tb_dominio_item

                  WHERE dominio_grupo_id_dominio_item = ?';

        return $sql;
    }


    //#endregion


    //#region ENTRADA_MEDICAMENTO

    public static function INSERIR_ENTRADA_MEDICAMENTO()
    {
        $sql = "INSERT INTO tb_estoque_medicamento

                            (criado_por_usuario_id_estoque_medicamento,
                            medicamento_id_estoque_medicamento,
                            lote_identificacao_estoque_medicamento,
                            origem_mov_medicamento_id_estoque_medicamento,

                            qtd_embalagem_estoque_medicamento,
                            qtd_inicial_estoque_medicamento,
                            qtd_atual_estoque_medicamento,

                            data_fabricacao_estoque_medicamento,
                            data_entrada_estoque_medicamento,
                            data_vencimento_estoque_medicamento,

                            mov_financeira_id_estoque_medicamento,
                            paciente_id_estoque_medicamento,
                            valor_financeiro_total_entrada_estoque_medicamento)

                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }

    public static function SELECT_ESTOQUE_PARA_ALTERACAO()
    {
        $sql = "SELECT origem_mov_medicamento_id_estoque_medicamento,
                       qtd_inicial_estoque_medicamento,
                       qtd_atual_estoque_medicamento,
                       qtd_embalagem_estoque_medicamento,
                       valor_financeiro_total_entrada_estoque_medicamento,
                       data_vencimento_estoque_medicamento

                  FROM tb_estoque_medicamento
                  
                 WHERE id_estoque_medicamento = ?

            FOR UPDATE";

        return $sql;
    }

    public static function ALTERAR_ENTRADA_MEDICAMENTO()
    {
        $sql = "UPDATE tb_estoque_medicamento

               SET criado_por_usuario_id_estoque_medicamento = ?,
                   lote_identificacao_estoque_medicamento = ?,
                   qtd_embalagem_estoque_medicamento = ?,
                   qtd_inicial_estoque_medicamento = ?,
                   qtd_atual_estoque_medicamento = ?,
                   data_fabricacao_estoque_medicamento = ?,
                   data_vencimento_estoque_medicamento = ?,
                   mov_financeira_id_estoque_medicamento = ?,
                   paciente_id_estoque_medicamento = ?,
                   valor_financeiro_total_entrada_estoque_medicamento = ?

             WHERE id_estoque_medicamento = ?";

        return $sql;
    }

    public static function VERIFICAR_MOVIMENTACAO_LOTE()
    {
        $sql = "SELECT (
                    (SELECT COUNT(*) FROM tb_aprazamento_estoque_medicamento WHERE estoque_medicamento_id_aprazamento_estoque_medicamento = ?) +
                    (SELECT COUNT(*) FROM tb_outros_mov_medicamento WHERE estoque_medicamento_id_outros_mov_medicamento = ?)
                ) AS total";

        return $sql;
    }



    public static function LISTAGEM_MEDICAMENTO_ESTOQUE_ENTRADA_MEDICAMENTO()
    {
        $sql = "SELECT 
                        m.id_medicamento,
                        m.nome_medicamento,
                        m.valor_referencia_medicamento,

                        und.valor_dominio_item as und_medida,

                        (SELECT GROUP_CONCAT(
                                    CONCAT(ip.valor_dominio_item, ' ', tc.qtd_medicamento_composicao, ' ', iu.valor_dominio_item)
                                    SEPARATOR ', ')
                        FROM tb_medicamento_composicao as tc
                    LEFT JOIN tb_dominio_item as ip
                            ON tc.principio_ativo_id_medicamento_composicao = ip.id_dominio_item
                    LEFT JOIN tb_dominio_item as iu
                            ON tc.und_medida_concentracao_id_medicamento_composicao = iu.id_dominio_item
                        WHERE tc.medicamento_id_medicamento_composicao = m.id_medicamento
                        ) AS composicao_formatada,

                        -- SEPARAÇÃO DE SALDOS E LOTES
                        SUM(CASE WHEN e.data_vencimento_estoque_medicamento >= CURDATE() THEN e.qtd_atual_estoque_medicamento ELSE 0 END) AS saldo_disponivel,
                        SUM(CASE WHEN e.data_vencimento_estoque_medicamento < CURDATE() THEN e.qtd_atual_estoque_medicamento ELSE 0 END) AS saldo_vencido,
                        
                        SUM(CASE WHEN e.data_vencimento_estoque_medicamento >= CURDATE() THEN 1 ELSE 0 END) AS lotes_disponiveis,
                        SUM(CASE WHEN e.data_vencimento_estoque_medicamento < CURDATE() THEN 1 ELSE 0 END) AS lotes_vencidos,
                        
                        SUM(e.qtd_atual_estoque_medicamento) AS saldo_total_fisico
                        
                FROM tb_medicamento as m

            INNER JOIN tb_estoque_medicamento as e 
                    ON m.id_medicamento = e.medicamento_id_estoque_medicamento

            LEFT JOIN tb_dominio_item as und 
                    ON und.id_dominio_item = m.und_base_estoque_id_medicamento

                WHERE e.qtd_atual_estoque_medicamento > 0 

                GROUP BY 
                        m.id_medicamento, 
                        m.nome_medicamento,
                        m.valor_referencia_medicamento,
                        und.valor_dominio_item

                ORDER BY m.nome_medicamento ASC";

        return $sql;
    }


    public static function LISTAR_LOTES_DISPONIVEIS_MEDICAMENTO()
    {
        $sql = "SELECT 
                -- Colunas originais de tb_estoque_medicamento
                e.id_estoque_medicamento,
                e.medicamento_id_estoque_medicamento,
                e.origem_mov_medicamento_id_estoque_medicamento,
                e.mov_financeira_id_estoque_medicamento,
                e.paciente_id_estoque_medicamento,
                e.lote_identificacao_estoque_medicamento,
                e.qtd_embalagem_estoque_medicamento,
                e.valor_financeiro_total_entrada_estoque_medicamento,
                e.qtd_inicial_estoque_medicamento,
                e.qtd_atual_estoque_medicamento,

                (SELECT GROUP_CONCAT(
                            CONCAT(ip.valor_dominio_item, ' ', tc.qtd_medicamento_composicao, ' ', iu.valor_dominio_item)
                            SEPARATOR ', ')

                   FROM tb_medicamento_composicao as tc

              LEFT JOIN tb_dominio_item as ip
                     ON tc.principio_ativo_id_medicamento_composicao = ip.id_dominio_item

              LEFT JOIN tb_dominio_item as iu
                     ON tc.und_medida_concentracao_id_medicamento_composicao = iu.id_dominio_item

                  WHERE tc.medicamento_id_medicamento_composicao = m.id_medicamento

                ) AS composicao_formatada,

                -- Datas formatadas em YYYY-MM-DD mantendo os nomes originais
                DATE_FORMAT(e.data_fabricacao_estoque_medicamento, '%Y-%m-%d') AS data_fabricacao_estoque_medicamento,
                DATE_FORMAT(e.data_vencimento_estoque_medicamento, '%Y-%m-%d') AS data_vencimento_estoque_medicamento,

                -- Colunas de JOINs e expressões calculadas
                m.nome_medicamento,
                und_med.valor_dominio_item AS und_estoque_descricao,
                origem.valor_dominio_item AS tipo_entrada_descricao,
                
                ROUND(e.qtd_inicial_estoque_medicamento / NULLIF(e.qtd_embalagem_estoque_medicamento, 0), 3) AS und_por_embalagem,
                (e.qtd_inicial_estoque_medicamento - e.qtd_atual_estoque_medicamento) AS quantidade_consumida

            FROM tb_estoque_medicamento AS e

            INNER JOIN tb_medicamento AS m 
                ON e.medicamento_id_estoque_medicamento = m.id_medicamento

            LEFT JOIN tb_dominio_item AS und_med 
                ON m.und_base_estoque_id_medicamento = und_med.id_dominio_item

            LEFT JOIN tb_dominio_item AS origem 
                ON e.origem_mov_medicamento_id_estoque_medicamento = origem.id_dominio_item

            WHERE e.medicamento_id_estoque_medicamento = ?
              AND e.qtd_atual_estoque_medicamento > 0

            ORDER BY e.data_vencimento_estoque_medicamento ASC,
                     e.id_estoque_medicamento ASC";

        return $sql;
    }


    public static function SELECT_LOTE_PARA_EXCLUSAO()
    {
        $sql = "SELECT id_estoque_medicamento

                  FROM tb_estoque_medicamento

                 WHERE id_estoque_medicamento = ?

                  FOR UPDATE";

        return $sql;
    }

    public static function COUNT_CONSUMO_DO_LOTE()
    {
        $sql = "SELECT COUNT(*)
                FROM tb_aprazamento_estoque_medicamento
                WHERE estoque_medicamento_id_aprazamento_estoque_medicamento = ?";

        return $sql;
    }

    public static function DELETE_LOTE_ESTOQUE()
    {
        $sql = "DELETE FROM tb_estoque_medicamento
                      WHERE id_estoque_medicamento = ?";

        return $sql;
    }


    //--------- apoio ao cadastro 

    // Busca medicamentos para o select (traz o valor_referencia para preenchimento dinâmico)
    public static function SELECT_MEDICAMENTOS_ENTRADA_MEDICAMENTO()
    {
        return "SELECT 
                m.id_medicamento, 
                m.nome_medicamento, 
                m.valor_referencia_medicamento,
                m.tipo_medicamento_id_medicamento,
                m.nivel_controle_medicamento_id_medicamento,
                m.und_base_estoque_id_medicamento,

                item_und_base_estoque.valor_dominio_item as und_base_estoque,
                tipo_medicamento.valor_dominio_item as tipo_medicamento,
                nivel_controle.valor_dominio_item as nivel_controle,

                (SELECT GROUP_CONCAT(
                            CONCAT(ip.valor_dominio_item, ' ', tc.qtd_medicamento_composicao, ' ', iu.valor_dominio_item)
                            SEPARATOR ', ')

                   FROM tb_medicamento_composicao as tc

              LEFT JOIN tb_dominio_item as ip
                     ON tc.principio_ativo_id_medicamento_composicao = ip.id_dominio_item

              LEFT JOIN tb_dominio_item as iu
                     ON tc.und_medida_concentracao_id_medicamento_composicao = iu.id_dominio_item

                  WHERE tc.medicamento_id_medicamento_composicao = m.id_medicamento

                ) AS composicao_formatada

            FROM tb_medicamento as m

        LEFT JOIN tb_dominio_item as item_und_base_estoque 
               ON m.und_base_estoque_id_medicamento = item_und_base_estoque.id_dominio_item

        LEFT JOIN tb_dominio_item as tipo_medicamento 
               ON m.tipo_medicamento_id_medicamento = tipo_medicamento.id_dominio_item

        LEFT JOIN tb_dominio_item as nivel_controle 
               ON m.nivel_controle_medicamento_id_medicamento = nivel_controle.id_dominio_item

        ORDER BY m.nome_medicamento ASC";
    }

    // Busca os tipos de entrada (Compra, Doação, Ajuste...) cadastrados no domínio
    public static function SELECT_TIPOS_ENTRADA_MEDICAMENTO()
    {
        return "SELECT 
                     id_dominio_item, 
                     valor_dominio_item, 
                     descricao_dominio_item 

                FROM tb_dominio_item 
               WHERE dominio_grupo_id_dominio_item = ? 
            ORDER BY valor_dominio_item ASC";
    }

    // Busca as movimentações financeiras ativas para vincular à compra
    public static function SELECT_MOV_FINANCEIRA_ENTRADA_MEDICAMENTO()
    {
        return "SELECT 
                 mf.id_mov_financeira, 
                 mf.descricao_mov_financeira, 
                 mf.valor_liquido_mov_financeira, 
                 mf.data_emissao_mov_financeira,
                 mf.tipo_movimentacao_id_mov_financeiro

            FROM tb_mov_financeira AS mf

       LEFT JOIN tb_cobranca_paciente AS cp 
              ON cp.mov_financeira_id_cobranca_paciente = mf.id_mov_financeira

           WHERE mf.data_cancelamento_mov_financeira IS NULL
             AND mf.tipo_movimentacao_id_mov_financeiro = ?
             AND cp.id_cobranca_paciente IS NULL

        ORDER BY mf.data_emissao_mov_financeira DESC, 
                 mf.id_mov_financeira DESC

           LIMIT 50";
    }


    public static function DETALHAR_PACIENTE_ENTRADA_MEDICAMENTO()
    {
        $sql = 'SELECT  tpc.pessoa_id_paciente,

                        tp.nome_pessoa as nome_pessoa           
                             
                   FROM tb_paciente as tpc

               LEFT JOIN tb_pessoa as tp
                      ON tpc.pessoa_id_paciente = tp.id_pessoa

                   WHERE tp.tipo_pessoa_id_pessoa = ?';

        return $sql;
    }

    //---apoio a modal de ajuste de lote

    // Verifica se a justificativa pertence ao grupo correto (82 entrada / 83 saída)
    public static function VERIFICAR_ITEM_NO_GRUPO_DOMINIO()
    {
        $sql = "SELECT COUNT(*)
                    FROM tb_dominio_item
                    WHERE id_dominio_item = ?
                      AND dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    // Atualiza o saldo do lote (soma ou subtrai)
    public static function ATUALIZAR_SALDO_LOTE()
    {
        $sql =  "UPDATE tb_estoque_medicamento
                    SET qtd_atual_estoque_medicamento = ?,
                        atualizado_por_usuario_id_estoque_medicamento = ?
                  WHERE id_estoque_medicamento = ?";

        return $sql;
    }

    public static function INSERIR_OUTRO_MOV_MEDICAMENTO()
    {
        $sql = "INSERT INTO tb_outros_mov_medicamento (
                            medicamento_id_outros_mov_medicamento,
                            estoque_medicamento_id_outros_mov_medicamento,
                            usuario_id_outros_mov_medicamento,
                            tipo_movimentacao_id_outros_mov_medicamento,
                            qtd_outros_mov_medicamento,
                            data_outros_mov_medicamento,
                            motivo_id_outros_mov_medicamento,
                            obs_outros_mov_medicamento
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }

    // Para listar as justificativas no front
    public static function SELECT_JUSTIFICATIVAS_POR_GRUPO()
    {
        $sql = "SELECT id_dominio_item, 
                        valor_dominio_item,
                        descricao_dominio_item

                    FROM tb_dominio_item 
                    WHERE dominio_grupo_id_dominio_item = ? 
                ORDER BY valor_dominio_item ASC";

        return $sql;
    }


    //#endregion



    //#region CADASTRO RECEITA MEDICA ITEM + APRAZAMENTO

    public static function INSERIR_RECEITA_MEDICA_ITEM()
    {
        $sql = "INSERT INTO tb_receita_item

                            (criado_por_usuario_id_receita_item,
                            receita_id_receita_item,
                            medicamento_id_receita_item,
                            tipo_aprazamento_id_receita_item,

                            qtd_receita_item,

                            data_inicio_tratamento_receita_item,
                            data_fim_tratamento_receita_item,
                            
                            intervalo_minuto_receita_item,
                            intervalo_minimo_minuto_receita_item,
                            
                            primeira_hora_receita_item,
                            
                            status_receita_item,

                            qtd_maxima_dia_receita_item,
                            criterio_uso_receita_item,
                            duracao_minuto_receita_item)

                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        return $sql;
    }

    //bloco alterar


    // Trava o item durante a edição e lê o que não pode vir do front
    public static function BUSCAR_RECEITA_ITEM_PARA_EDICAO()
    {
        return "SELECT tipo_aprazamento_id_receita_item,
                   data_fim_tratamento_receita_item,
                   data_suspensao_receita_item
              FROM tb_receita_item
             WHERE id_receita_item = ?
               FOR UPDATE";
    }

    // Sem administração: edita tudo (menos medicamento e tipo)
    public static function ATUALIZAR_RECEITA_MEDICA_ITEM_COMPLETO()
    {
        return "UPDATE tb_receita_item
               SET atualizado_por_usuario_id_receita_item = ?,
                   qtd_receita_item = ?,
                   data_inicio_tratamento_receita_item = ?,
                   data_fim_tratamento_receita_item = ?,
                   intervalo_minuto_receita_item = ?,
                   intervalo_minimo_minuto_receita_item = ?,
                   primeira_hora_receita_item = ?,
                   qtd_maxima_dia_receita_item = ?,
                   criterio_uso_receita_item = ?,
                   duracao_minuto_receita_item = ?
             WHERE id_receita_item = ?";
    }

    // Com administração: só o que não mexe na grade
    public static function ATUALIZAR_RECEITA_MEDICA_ITEM_RESTRITO()
    {
        return "UPDATE tb_receita_item
               SET atualizado_por_usuario_id_receita_item = ?,
                   data_fim_tratamento_receita_item = ?,
                   intervalo_minimo_minuto_receita_item = ?,
                   qtd_maxima_dia_receita_item = ?,
                   criterio_uso_receita_item = ?
             WHERE id_receita_item = ?";
    }




    public static function BUSCAR_RECEITA_ITEM_POR_ID()
    {
        $sql = "SELECT tri.id_receita_item,
                        tri.medicamento_id_receita_item,
                        tri.data_inicio_tratamento_receita_item,
                        tri.data_fim_tratamento_receita_item,
                        tri.primeira_hora_receita_item,
                        tri.intervalo_minuto_receita_item,
                        tri.tipo_aprazamento_id_receita_item,
                        tri.intervalo_minimo_minuto_receita_item,
                        tri.qtd_maxima_dia_receita_item,
                        tri.duracao_minuto_receita_item

                   FROM tb_receita_item as tri
                  WHERE tri.id_receita_item = ?";

        return $sql;
    }

    public static function RESUMO_ADMINISTRACOES_RECEITA_ITEM()
    {
        return 'SELECT 
                    MAX(data_administracao_real_aprazamento) as ultima_administracao,
                    COALESCE(SUM(data_administracao_real_aprazamento >= DATE_SUB(?, INTERVAL 24 HOUR)), 0) AS qtd_24h
                FROM tb_aprazamento
               WHERE receita_item_id_aprazamento = ?
                 AND data_administracao_real_aprazamento IS NOT NULL';
    }


    public static function INSERIR_ADMINISTRACAO_LIVRE_APRAZAMENTO()
    {
        return 'INSERT INTO tb_aprazamento

                            (criado_por_usuario_id_aprazamento,
                            receita_item_id_aprazamento, 
                            administracao_usuario_id_aprazamento,
                            tipo_aprazamento_id_aprazamento,
                            data_administracao_real_aprazamento, 
                            dose_real_administrada_aprazamento, 
                            obs_geral_aprazamento)

                     VALUES (?, ?, ?, ?, ?, ?, ?)';
    }


    public static function CARREGAR_RECEITA_MEDICA_ITEM()
    {
        $sql = "SELECT  
                tri.id_receita_item,
                tri.receita_id_receita_item,
                tri.medicamento_id_receita_item,
                tri.tipo_aprazamento_id_receita_item,

                tri.qtd_receita_item,

                tri.data_inicio_tratamento_receita_item,
                tri.data_fim_tratamento_receita_item,
                tri.intervalo_minimo_minuto_receita_item,

                tri.primeira_hora_receita_item,
                tri.data_suspensao_receita_item,
                tri.motivo_suspensao_receita_item,
                tri.status_receita_item,
                tri.qtd_maxima_dia_receita_item,
                tri.criterio_uso_receita_item,
                tri.duracao_minuto_receita_item,
                tri.intervalo_minuto_receita_item,   -- intervalo da grade (o seu atual traz só o mínimo do SOS)
                med.und_base_estoque_id_medicamento,
                
                med.nome_medicamento as medicamento_nome,
                item_tipo.valor_dominio_item as tipo_aprazamento_descricao,

                receita.num_notificacao_receita as num_notificacao_receita,
                nome_pessoa_paciente.nome_pessoa as nome_paciente,

                und_medida.valor_dominio_item as und_medida,

                (SELECT GROUP_CONCAT(
                        CONCAT(ip.valor_dominio_item, ' ', tc.qtd_medicamento_composicao, ' ', iu.valor_dominio_item)
                        SEPARATOR ', ')

               FROM tb_medicamento_composicao as tc

          LEFT JOIN tb_dominio_item as ip
                 ON tc.principio_ativo_id_medicamento_composicao = ip.id_dominio_item

          LEFT JOIN tb_dominio_item as iu
                 ON tc.und_medida_concentracao_id_medicamento_composicao = iu.id_dominio_item

              WHERE tc.medicamento_id_medicamento_composicao = med.id_medicamento

                ) AS composicao_formatada_medicamento_item,

                (SELECT CONCAT(em.lote_identificacao_estoque_medicamento, ' · vence ', DATE_FORMAT(em.data_vencimento_estoque_medicamento, '%d/%m/%Y'))
                    
                    FROM tb_estoque_medicamento as em

                   WHERE em.medicamento_id_estoque_medicamento = tri.medicamento_id_receita_item
                     AND em.qtd_atual_estoque_medicamento > 0
                     AND em.data_vencimento_estoque_medicamento >= CURDATE()

                ORDER BY em.data_vencimento_estoque_medicamento ASC,
                         em.id_estoque_medicamento ASC
                LIMIT 1

                ) as lote_fefo_descricao,

                (SELECT ta_ata.dose_ataque_aprazamento

                   FROM tb_aprazamento AS ta_ata

                  WHERE ta_ata.receita_item_id_aprazamento = tri.id_receita_item
                    AND ta_ata.dose_ataque_aprazamento IS NOT NULL
                    
               ORDER BY ta_ata.id_aprazamento

                LIMIT 1) as dose_ataque_receita_item,

                (SELECT COUNT(*)
                        FROM tb_aprazamento ta_prev
                        WHERE ta_prev.receita_item_id_aprazamento = tri.id_receita_item
                            AND ta_prev.data_administracao_calc_aprazamento IS NOT NULL
                        ) AS qtd_doses_previstas,

                        (SELECT COUNT(*)
                        FROM tb_aprazamento ta_ab
                        WHERE ta_ab.receita_item_id_aprazamento = tri.id_receita_item
                            AND ta_ab.data_administracao_calc_aprazamento IS NOT NULL
                            AND ta_ab.data_administracao_real_aprazamento IS NULL
                            AND ta_ab.data_recusa_real_aprazamento IS NULL
                        ) AS qtd_doses_abertas,

                        (SELECT COALESCE(SUM(ta_v.dose_real_administrada_aprazamento), 0)
                        FROM tb_aprazamento ta_v
                        WHERE ta_v.receita_item_id_aprazamento = tri.id_receita_item
                            AND ta_v.data_administracao_real_aprazamento IS NOT NULL
                            AND ta_v.data_estorno_aprazamento IS NULL
                        ) AS volume_administrado,

                        (tri.data_fim_tratamento_receita_item < CURDATE()) AS periodo_encerrado,
                        (tri.data_fim_tratamento_receita_item < CURDATE() - INTERVAL 1 DAY) AS periodo_encerrado_folga,

                EXISTS (
                        SELECT 1

                        FROM tb_aprazamento as ta_adm

                        WHERE ta_adm.receita_item_id_aprazamento = tri.id_receita_item
                          AND (ta_adm.data_administracao_real_aprazamento IS NOT NULL
                               OR ta_adm.data_recusa_real_aprazamento IS NOT NULL)

                        ) AS possui_administracao_receita_item,

                    -- Traz apenas os horários (HH:MM) de cada data única, separados por vírgula
                    GROUP_CONCAT(DISTINCT TIME_FORMAT(ta.data_administracao_calc_aprazamento, '%H:%i') SEPARATOR ',') AS horarios_irregulares

           FROM tb_receita_item as tri

        LEFT JOIN tb_aprazamento AS ta
             ON tri.id_receita_item = ta.receita_item_id_aprazamento

      LEFT JOIN tb_medicamento AS med
             ON tri.medicamento_id_receita_item = med.id_medicamento

      LEFT JOIN tb_dominio_item AS item_tipo
             ON tri.tipo_aprazamento_id_receita_item = item_tipo.id_dominio_item

      LEFT JOIN tb_dominio_item AS und_medida
             ON med.und_base_estoque_id_medicamento = und_medida.id_dominio_item

      LEFT JOIN tb_receita as receita
             ON tri.receita_id_receita_item = receita.id_receita
      
      LEFT JOIN tb_paciente as paciente
             ON receita.paciente_id_receita = paciente.pessoa_id_paciente
      
      LEFT JOIN tb_pessoa as nome_pessoa_paciente
             ON paciente.pessoa_id_paciente = nome_pessoa_paciente.id_pessoa
            
        GROUP BY tri.id_receita_item

        ORDER BY tri.id_receita_item DESC";

        return $sql;
    }



    public static function LISTAR_GRADE_APRAZAMENTO()
    {
        $sql = "WITH estoque_fefo AS (
                    SELECT em.id_estoque_medicamento,
                        em.medicamento_id_estoque_medicamento,
                        em.lote_identificacao_estoque_medicamento,
                        em.qtd_atual_estoque_medicamento,
                        em.data_vencimento_estoque_medicamento,
                        
                        COALESCE(SUM(em.qtd_atual_estoque_medicamento) OVER (
                            PARTITION BY em.medicamento_id_estoque_medicamento
                            ORDER BY em.data_vencimento_estoque_medicamento, em.id_estoque_medicamento
                            ROWS BETWEEN UNBOUNDED PRECEDING AND 1 PRECEDING
                        ), 0) AS qtd_acumulada_antes
                    FROM tb_estoque_medicamento AS em
                    WHERE em.qtd_atual_estoque_medicamento > 0
                    AND em.data_vencimento_estoque_medicamento >= CURDATE()
                )

                SELECT x.id_aprazamento,
                    x.data_administracao_calc_aprazamento,
                    x.dose_ataque_aprazamento,
                    x.data_administracao_real_aprazamento,
                    x.data_recusa_real_aprazamento,
                    x.dose_real_administrada_aprazamento,
                    x.obs_geral_aprazamento,
                    x.dose_necessaria,
                    x.nome_medicamento,
                    x.composicao_formatada_medicamento_item,
                    x.data_estorno_aprazamento,

                    GROUP_CONCAT(
                        DISTINCT CONCAT(
                            COALESCE(x.lote_baixa, 'N/D'),
                            CASE WHEN x.qtd_consumida > 0 THEN CONCAT(' (', x.qtd_consumida, ')') ELSE '' END
                        ) SEPARATOR ', '
                    ) AS lotes_descricao,

                    CONCAT(
                        GROUP_CONCAT(
                            DISTINCT CASE WHEN x.qtd_lote_sugerido > 0
                                THEN CONCAT(x.lote_sugerido, ' - venc. ', DATE_FORMAT(x.vencimento_sugerido, '%d/%m/%Y'))
                            END
                            ORDER BY x.vencimento_sugerido
                            SEPARATOR ' + '
                        )
                    ) AS lote_sugerido_descricao,

                    CASE WHEN COALESCE(SUM(x.qtd_atual_estoque_medicamento), 0) < x.dose_necessaria
                            THEN 'ESTOQUE INSUFICIENTE'
                    END AS alerta_estoque

                FROM (
                        SELECT ta.id_aprazamento,
                            ta.data_administracao_calc_aprazamento,
                            ta.dose_ataque_aprazamento,
                            ta.data_administracao_real_aprazamento,
                            ta.data_recusa_real_aprazamento,
                            ta.dose_real_administrada_aprazamento,
                            ta.obs_geral_aprazamento,
                            ta.data_estorno_aprazamento,

                            COALESCE(ri.qtd_receita_item, 0) AS dose_necessaria,
                            med.nome_medicamento,

                            em_baixa.lote_identificacao_estoque_medicamento AS lote_baixa,
                            tae.qtd_consumida_aprazamento_estoque_medicamento AS qtd_consumida,

                            ef.lote_identificacao_estoque_medicamento AS lote_sugerido,
                            ef.data_vencimento_estoque_medicamento AS vencimento_sugerido,
                            ef.qtd_atual_estoque_medicamento,

                            LEAST(
                                GREATEST(COALESCE(ri.qtd_receita_item, 0) - ef.qtd_acumulada_antes, 0),
                                ef.qtd_atual_estoque_medicamento
                            ) AS qtd_lote_sugerido,

                            (SELECT MIN(CONCAT(ip.valor_dominio_item, ' ', tc.qtd_medicamento_composicao, ' ', iu.valor_dominio_item))
                                FROM tb_medicamento_composicao AS tc
                            LEFT JOIN tb_dominio_item AS ip ON tc.principio_ativo_id_medicamento_composicao = ip.id_dominio_item
                            LEFT JOIN tb_dominio_item AS iu ON tc.und_medida_concentracao_id_medicamento_composicao = iu.id_dominio_item
                                WHERE tc.medicamento_id_medicamento_composicao = ri.medicamento_id_receita_item
                            ) AS composicao_formatada_medicamento_item

                        FROM tb_aprazamento AS ta
                    LEFT JOIN tb_receita_item AS ri     ON ta.receita_item_id_aprazamento = ri.id_receita_item
                    LEFT JOIN tb_medicamento AS med ON ri.medicamento_id_receita_item = med.id_medicamento
                    LEFT JOIN tb_aprazamento_estoque_medicamento AS tae ON tae.aprazamento_id_aprazamento_estoque_medicamento = ta.id_aprazamento
                    LEFT JOIN tb_estoque_medicamento AS em_baixa ON em_baixa.id_estoque_medicamento = tae.estoque_medicamento_id_aprazamento_estoque_medicamento
                    LEFT JOIN estoque_fefo AS ef ON ef.medicamento_id_estoque_medicamento = ri.medicamento_id_receita_item

                        WHERE ta.receita_item_id_aprazamento = ?

                        AND NOT (ri.tipo_aprazamento_id_receita_item IN (?, ?, ?)
                            AND ta.data_estorno_aprazamento IS NOT NULL)
                        
                    ) AS x
                GROUP BY x.id_aprazamento
                ORDER BY COALESCE(x.data_administracao_calc_aprazamento, x.data_administracao_real_aprazamento), x.id_aprazamento";

        return $sql;
    }

    //---consultas para popular modal VISUALIZAR RECITA ITEM
    // O item com nomes e a suspensão:
    public static function DETALHAR_RECEITA_ITEM()
    {
        $sql = "SELECT tri.id_receita_item,
                   tri.tipo_aprazamento_id_receita_item,
                   tri.qtd_receita_item,
                   tri.data_inicio_tratamento_receita_item,
                   tri.data_fim_tratamento_receita_item,
                   tri.primeira_hora_receita_item,
                   tri.intervalo_minuto_receita_item,
                   tri.intervalo_minimo_minuto_receita_item,
                   tri.duracao_minuto_receita_item,
                   tri.qtd_maxima_dia_receita_item,
                   tri.criterio_uso_receita_item,
                   tri.data_suspensao_receita_item,
                   tri.motivo_suspensao_receita_item AS texto_motivo_suspensao,

                   med.nome_medicamento                AS medicamento_nome,
                   und.valor_dominio_item              AS und_medida,
                   item_tipo.valor_dominio_item        AS tipo_aprazamento_descricao,
                   rec.num_notificacao_receita,
                   pes.nome_pessoa                     AS nome_paciente,

                   u_cri.nome_usuario AS usuario_cadastro,
                   u_atu.nome_usuario AS usuario_ultima_alteracao,
                   u_sus.nome_usuario AS usuario_suspensao,
                   m_sus.valor_dominio_item AS motivo_suspensao,

                   (SELECT GROUP_CONCAT(
                           CONCAT(ip.valor_dominio_item, ' ', tc.qtd_medicamento_composicao, ' ', iu.valor_dominio_item)
                           SEPARATOR ', ')
                      FROM tb_medicamento_composicao AS tc
                 LEFT JOIN tb_dominio_item AS ip ON tc.principio_ativo_id_medicamento_composicao = ip.id_dominio_item
                 LEFT JOIN tb_dominio_item AS iu ON tc.und_medida_concentracao_id_medicamento_composicao = iu.id_dominio_item
                     WHERE tc.medicamento_id_medicamento_composicao = med.id_medicamento
                   ) AS composicao_formatada_medicamento_item,

                   (SELECT ta_ata.dose_ataque_aprazamento
                      FROM tb_aprazamento AS ta_ata
                     WHERE ta_ata.receita_item_id_aprazamento = tri.id_receita_item
                       AND ta_ata.dose_ataque_aprazamento IS NOT NULL
                  ORDER BY ta_ata.id_aprazamento
                     LIMIT 1
                   ) AS dose_ataque

              FROM tb_receita_item AS tri
         LEFT JOIN tb_medicamento  AS med       ON tri.medicamento_id_receita_item = med.id_medicamento
         LEFT JOIN tb_dominio_item AS und       ON med.und_base_estoque_id_medicamento = und.id_dominio_item
         LEFT JOIN tb_dominio_item AS item_tipo ON tri.tipo_aprazamento_id_receita_item = item_tipo.id_dominio_item
         LEFT JOIN tb_receita      AS rec       ON tri.receita_id_receita_item = rec.id_receita
         LEFT JOIN tb_paciente     AS pac       ON rec.paciente_id_receita = pac.pessoa_id_paciente
         LEFT JOIN tb_pessoa       AS pes       ON pac.pessoa_id_paciente = pes.id_pessoa
         LEFT JOIN tb_usuario      AS u_cri     ON u_cri.id_usuario = tri.criado_por_usuario_id_receita_item
         LEFT JOIN tb_usuario      AS u_atu     ON u_atu.id_usuario = tri.atualizado_por_usuario_id_receita_item
         LEFT JOIN tb_usuario      AS u_sus     ON u_sus.id_usuario = tri.usuario_suspensao_id_receita_item
         LEFT JOIN tb_dominio_item AS m_sus     ON m_sus.id_dominio_item = tri.motivo_suspensao_id_receita_item

             WHERE tri.id_receita_item = ?";

        return $sql;
    }

    // O andamento, em uma consulta só. Uma dose conta como “aberta” 
    // quando ainda não foi resolvida, ou quando foi estornada (como o seu EstadoDose trata). 
    // A linha estornada de SOS, ACM e Volume fica fora, como na grade:

    public static function ANDAMENTO_RECEITA_ITEM()
    {
        $sql = "SELECT COUNT(*) AS total_doses,

                   COALESCE(SUM(x.estornada = 0 AND x.data_administracao_real_aprazamento IS NOT NULL), 0) AS administradas,
                   COALESCE(SUM(x.estornada = 0 AND x.data_administracao_real_aprazamento IS NULL
                                AND x.data_recusa_real_aprazamento IS NOT NULL), 0)                         AS recusadas,
                   COALESCE(SUM(x.aberta = 1 AND x.data_administracao_calc_aprazamento IS NOT NULL
                                AND x.data_administracao_calc_aprazamento < NOW()), 0)                      AS atrasadas,
                   COALESCE(SUM(x.aberta = 1 AND NOT (x.data_administracao_calc_aprazamento IS NOT NULL
                                AND x.data_administracao_calc_aprazamento < NOW())), 0)                     AS pendentes,
                   COALESCE(SUM(x.estornada), 0)                                                            AS estornadas,

                   COALESCE(SUM(CASE WHEN x.estornada = 0 AND x.data_administracao_real_aprazamento IS NOT NULL
                                     THEN x.dose_real_administrada_aprazamento ELSE 0 END), 0)              AS volume_administrado,

                   COALESCE(SUM(CASE WHEN x.aberta = 1
                                     THEN COALESCE(x.dose_ataque_aprazamento, x.qtd_receita_item) ELSE 0 END), 0) AS qtd_a_administrar,

                   MIN(CASE WHEN x.aberta = 1 AND x.data_administracao_calc_aprazamento >= NOW()
                            THEN x.data_administracao_calc_aprazamento END)                                 AS proxima_dose

              FROM (SELECT ta.data_administracao_calc_aprazamento,
                           ta.data_administracao_real_aprazamento,
                           ta.data_recusa_real_aprazamento,
                           ta.dose_real_administrada_aprazamento,
                           ta.dose_ataque_aprazamento,
                           ri.qtd_receita_item,
                           (ta.data_estorno_aprazamento IS NOT NULL) AS estornada,
                           (ta.data_estorno_aprazamento IS NOT NULL
                            OR (ta.data_administracao_real_aprazamento IS NULL
                                AND ta.data_recusa_real_aprazamento IS NULL)) AS aberta
                      FROM tb_aprazamento AS ta
                      JOIN tb_receita_item AS ri ON ri.id_receita_item = ta.receita_item_id_aprazamento
                     WHERE ta.receita_item_id_aprazamento = ?
                       AND NOT (ri.tipo_aprazamento_id_receita_item IN (?, ?, ?)
                                AND ta.data_estorno_aprazamento IS NOT NULL)
                   ) AS x";

        return $sql;
    }


    // Os horários do tipo irregular:
    public static function HORARIOS_IRREGULARES_RECEITA_ITEM()
    {
        return "SELECT DISTINCT TIME_FORMAT(TIME(data_administracao_calc_aprazamento), '%H:%i') AS horario
              FROM tb_aprazamento
             WHERE receita_item_id_aprazamento = ?
               AND data_administracao_calc_aprazamento IS NOT NULL
          ORDER BY horario";
    }




    //---consultas (prox. 2) para popular modal VISUALIZAR APRAZAMENTO
    public static function DETALHAR_DOSE_APRAZAMENTO()
    {
        return "SELECT ta.id_aprazamento,
                   ta.data_administracao_calc_aprazamento,
                   ta.dose_ataque_aprazamento,
                   ta.data_administracao_real_aprazamento,
                   ta.dose_real_administrada_aprazamento,
                   ta.data_recusa_real_aprazamento,
                   ta.obs_geral_aprazamento,
                   ta.data_estorno_aprazamento,

                   u_adm.nome_usuario  AS usuario_administracao,
                   u_est.nome_usuario  AS usuario_estorno,
                   u_cri.nome_usuario  AS usuario_criacao,

                   j.valor_dominio_item   AS justificativa_fora_horario,
                   mna.valor_dominio_item AS motivo_nao_administracao,
                   me.valor_dominio_item  AS motivo_estorno

              FROM tb_aprazamento AS ta

         LEFT JOIN tb_usuario AS u_adm 
                ON u_adm.id_usuario = ta.administracao_usuario_id_aprazamento
         LEFT JOIN tb_usuario AS u_est 
                ON u_est.id_usuario = ta.usuario_estorno_aprazamento
         LEFT JOIN tb_usuario AS u_cri 
                ON u_cri.id_usuario = ta.criado_por_usuario_id_aprazamento

         LEFT JOIN tb_dominio_item AS j   
                ON j.id_dominio_item   = ta.justificativa_baixa_fora_horario_id_aprazamento
         LEFT JOIN tb_dominio_item AS mna 
                ON mna.id_dominio_item = ta.motivo_nao_administracao_id_aprazamento
         LEFT JOIN tb_dominio_item AS me  
                ON me.id_dominio_item  = ta.motivo_estorno_id_aprazamento

             WHERE ta.id_aprazamento = ?";
    }

    public static function DETALHAR_LOTES_DOSE_APRAZAMENTO()
    {
        return "SELECT em.lote_identificacao_estoque_medicamento AS lote,
                   em.data_vencimento_estoque_medicamento    AS vencimento,
                   tae.qtd_consumida_aprazamento_estoque_medicamento AS qtd_consumida

              FROM tb_aprazamento_estoque_medicamento AS tae

         LEFT JOIN tb_estoque_medicamento AS em
                ON em.id_estoque_medicamento = tae.estoque_medicamento_id_aprazamento_estoque_medicamento

             WHERE tae.aprazamento_id_aprazamento_estoque_medicamento = ?

          ORDER BY em.data_vencimento_estoque_medicamento ASC";
    }

    //processo de exclusão da receita item 
    // 1. Verifica se o item possui alguma administração ou recusa
    public static function VERIFICAR_ADMINISTRACAO_RECEITA_ITEM()
    {
        $sql = "SELECT COUNT(*) AS qtd 
                    FROM tb_aprazamento 
                    WHERE receita_item_id_aprazamento = ?
                    AND (data_administracao_real_aprazamento IS NOT NULL 
                            OR data_recusa_real_aprazamento IS NOT NULL)
                    AND data_estorno_aprazamento IS NULL";

        return $sql;
    }

    // 2. Conta quantos aprazamentos existem no total
    public static function CONTAR_APRAZAMENTOS_RECEITA_ITEM()
    {
        $sql = "SELECT COUNT(*) AS qtd 
              FROM tb_aprazamento 
             WHERE receita_item_id_aprazamento = ?";
        return $sql;
    }

    // 3. Se não houver administração, apaga todos os aprazamentos pendentes primeiro
    public static function EXCLUIR_TODOS_APRAZAMENTOS_RECEITA_ITEM()
    {
        $sql = "DELETE FROM tb_aprazamento 
             WHERE receita_item_id_aprazamento = ?";
        return $sql;
    }

    // 4. Apaga o item do receituário
    public static function EXCLUIR_RECEITA_MEDICA_ITEM()
    {
        $sql = "DELETE FROM tb_receita_item 
             WHERE id_receita_item = ?";
        return $sql;
    }



    public static function FILTRAR_RECEITA_MEDICA_ITEM()
    {
        $sql = "SELECT  tri.id_receita_item,
                    tri.receita_id_receita_item,
                    tri.medicamento_id_receita_item,
                    tri.qtd_receita_item,
                    tri.data_inicio_tratamento_receita_item,
                    tri.data_fim_tratamento_receita_item,
                    tri.intervalo_minuto_receita_item,

                    tri.primeira_hora_receita_item,

                    receita.num_notificacao_receita as num_notificacao_receita,
                    nome_pessoa_paciente.nome_pessoa as nome_paciente,
                    item_und_med.valor_dominio_item as und_medida

               FROM tb_receita_item as tri


          LEFT JOIN tb_receita as receita
                 ON tri.receita_id_receita_item = receita.id_receita
          
          LEFT JOIN tb_paciente as paciente
                 ON receita.paciente_id_receita = paciente.pessoa_id_paciente
          
          LEFT JOIN tb_pessoa as nome_pessoa_paciente
                 ON paciente.pessoa_id_paciente = nome_pessoa_paciente.id_pessoa
           
                WHERE nome_pessoa_paciente.nome_paciente like ?";

        return $sql;
    }

    //--------- 

    public static function DETALHAR_RECEITA_MEDICA()
    {
        $sql = 'SELECT 
                tr.id_receita,
                tr.tipo_receita_id_receita,
                tr.paciente_id_receita,
                tr.pessoa_medico_id_receita,
                tr.data_emissao_receita,
                tr.data_vencimento_receita,
                tr.num_notificacao_receita,

                tp.nome_pessoa AS nome_paciente

           FROM tb_receita AS tr

      LEFT JOIN tb_paciente AS tpc 
             ON tr.paciente_id_receita = tpc.pessoa_id_paciente

      LEFT JOIN tb_pessoa AS tp 
             ON tpc.pessoa_id_paciente = tp.id_pessoa

          WHERE tr.data_vencimento_receita >= CURRENT_DATE()

       ORDER BY tr.data_emissao_receita DESC';

        return $sql;
    }


    public static function DETALHAR_MEDICAMENTO_RECEITA_MEDICA_ITEM()
    {
        $sql = 'SELECT  tm.id_medicamento,

                        tm.nome_medicamento          
                             
                   FROM tb_medicamento as tm

                   WHERE tm.nome_medicamento = ?';

        return $sql;
    }


    public static function DETALHAR_UND_MEDIDA_RECEITA_MEDICA_ITEM()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }


    public static function DETALHAR_MOTIVO_SUSPENSAO_MEDICA_ITEM()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_receita_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }


    // 1. Marca o item da receita como Suspenso/Encerrado
    public static function SUSPENDER_RECEITA_MEDICA_ITEM()
    {
        $sql = "UPDATE tb_receita_item 

                    SET status_receita_item = ?,
                        motivo_suspensao_id_receita_item = ?,
                        motivo_suspensao_receita_item = ?,
                        data_suspensao_receita_item = ?,
                        usuario_suspensao_id_receita_item = ?
                        
                    WHERE id_receita_item = ?";

        return $sql;
    }


    // 2. Apaga os aprazamentos PENDENTES (que não foram administrados, nem recusados, nem estornados)
    public static function EXCLUIR_APRAZAMENTOS_PENDENTES()
    {
        $sql = "DELETE FROM tb_aprazamento 

                      WHERE receita_item_id_aprazamento = ?

                        AND data_administracao_real_aprazamento IS NULL 
                        AND data_recusa_real_aprazamento IS NULL";

        return $sql;
    }


    public static function VERIFICAR_NOME_MEDICAMENTO_ALOCADO()
    {
        $sql = "SELECT COUNT(tri.id_receita_item) as alocado
                    FROM tb_receita_item as tri

                   WHERE tri.receita_id_receita_item = ?

                     AND tri.medicamento_id_receita_item = ?";

        return $sql;
    }

    //REFAZER CONSULTA APÓS TERMINO DE MOV_MEDICAMENTOS. pEGAR INFO DIRETO DE LÁ !!!
    public static function LISTA_MEDICAMENTO_NAO_VENCIDO()
    {
        $sql = "SELECT 
                    tm.id_medicamento,
                    
                    -- Nome do medicamento + todas as composições unificadas na mesma linha
                    CONCAT(tm.nome_medicamento, ' ', comp.composicao_completa) AS nome_medicamento,

                    und_base.id_dominio_item                         AS und_estoque_id,
                    und_base.valor_dominio_item                      AS und_estoque_descricao,
                    
                    tem.paciente_id_estoque_medicamento              AS paciente_id,
                    p.nome_pessoa                                    AS nome_paciente,

                    SUM(tem.qtd_atual_estoque_medicamento)           AS saldo_total,
                    COUNT(DISTINCT tem.id_estoque_medicamento)       AS total_lotes_ativos,
                    MIN(tem.data_vencimento_estoque_medicamento)     AS proximo_vencimento,

                    GROUP_CONCAT(
                        CONCAT(tem.lote_identificacao_estoque_medicamento, ' (', tem.qtd_atual_estoque_medicamento, ')')
                        ORDER BY tem.data_vencimento_estoque_medicamento ASC
                        SEPARATOR ', '
                    ) AS lotes_descricao

                FROM tb_medicamento AS tm

                -- Subconsulta que concatena N composições em 1 única string por medicamento
                LEFT JOIN (
                    SELECT 
                        tmc.medicamento_id_medicamento_composicao,
                        GROUP_CONCAT(
                            CONCAT(
                                tmc.qtd_medicamento_composicao, ' ', 
                                und_conc.valor_dominio_item, ' (', 
                                pa.valor_dominio_item, ')'
                            )
                            ORDER BY tmc.id_medicamento_composicao ASC
                            SEPARATOR ' + '
                        ) AS composicao_completa
                    FROM tb_medicamento_composicao AS tmc
                    LEFT JOIN tb_dominio_item AS und_conc 
                        ON tmc.und_medida_concentracao_id_medicamento_composicao = und_conc.id_dominio_item
                    LEFT JOIN tb_dominio_item AS pa 
                        ON tmc.principio_ativo_id_medicamento_composicao = pa.id_dominio_item
                    GROUP BY tmc.medicamento_id_medicamento_composicao
                ) AS comp 
                    ON tm.id_medicamento = comp.medicamento_id_medicamento_composicao

                INNER JOIN tb_estoque_medicamento AS tem
                        ON tm.id_medicamento = tem.medicamento_id_estoque_medicamento
                    AND tem.data_vencimento_estoque_medicamento >= CURRENT_DATE()
                    AND tem.qtd_atual_estoque_medicamento > 0

                LEFT JOIN tb_dominio_item AS und_base
                    ON tm.und_base_estoque_id_medicamento = und_base.id_dominio_item

                LEFT JOIN tb_pessoa AS p
                    ON tem.paciente_id_estoque_medicamento = p.id_pessoa

                GROUP BY 
                    tm.id_medicamento, 
                    tm.nome_medicamento,
                    comp.composicao_completa,
                    und_base.id_dominio_item,
                    und_base.valor_dominio_item,
                    tem.paciente_id_estoque_medicamento,
                    p.nome_pessoa

                ORDER BY tm.nome_medicamento ASC";

        return $sql;
    }


    public static function MEDICAMENTO_ACEITA_VOLUME()
    {
        return "SELECT 1
                  FROM tb_medicamento
                 WHERE id_medicamento = ?
                   AND und_base_estoque_id_medicamento = ?";
    }

    //#endregion


    //#region CADASTRO_APRAZAMENTO

    public static function INSERIR_APRAZAMENTO()
    {
        $sql = "INSERT INTO tb_aprazamento

                        (criado_por_usuario_id_aprazamento,
                        receita_item_id_aprazamento,
                        data_administracao_calc_aprazamento,
                        tipo_aprazamento_id_aprazamento,
                        dose_ataque_aprazamento,
                        data_administracao_real_aprazamento,
                        data_recusa_real_aprazamento,
                        dose_real_administrada_aprazamento,
                        obs_geral_aprazamento)

            VALUES (?,?,?,?,?,?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_APRAZAMENTO()
    {
        $sql = "UPDATE tb_aprazamento

                   SET atualizado_por_usuario_id_aprazamento = ?,
                       receita_item_id_aprazamento = ?,
                       data_administracao_calc_aprazamento = ?,
                       tipo_aprazamento_id_aprazamento = ?,

                       dose_ataque_aprazamento = ?,
                      
                       data_recusa_real_aprazamento = ?,
                       atualizado_por_usuario_id_aprazamento = ?,
                       data_administracao_real_aprazamento = ?,
                       dose_real_administrada_aprazamento = ?,
                       obs_geral_aprazamento = ?

                 WHERE id_aprazamento = ?";

        return $sql;
    }

    public static function CARREGAR_APRAZAMENTO()
    {
        $sql = "SELECT  ta.id_aprazamento,
                    ta.receita_item_id_aprazamento,
                    ta.data_administracao_calc_aprazamento,
                    ta.tipo_aprazamento_id_aprazamento,

                    ta.dose_ataque_aprazamento,

                    ta.data_recusa_real_aprazamento,
                    ta.data_administracao_real_aprazamento,
                    ta.dose_real_administrada_aprazamento,
                    ta.obs_geral_aprazamento,
                    receita_item.id_receita_item
                    
               FROM tb_aprazamento as ta

          LEFT JOIN tb_receita_item as receita_item
                 ON ta.receita_item_id_aprazamento = receita_item.id_receita_item
          
          LEFT JOIN tb_dominio_item as item_tipo_aprazamento
                 ON ta.tipo_aprazamento_id_aprazamento = item_tipo_aprazamento.id_dominio_item
                AND item_tipo_aprazamento.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }


    public static function EXCLUIR_APRAZAMENTO()
    {

        $sql = "DELETE FROM tb_aprazamento
                      WHERE receita_item_id_aprazamento = ?

                        AND data_administracao_real_aprazamento IS NULL 
                        AND data_recusa_real_aprazamento IS NULL";

        return $sql;
    }

    //--------- suporte ao cadastro

    public static function DETALHAR_TIPO_APRAZAMENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_JUSTIFICATIVA_BAIXA_FORA_HORARIO_APRAZAMENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }


    public static function DETALHAR_MOTIVO_NAO_ADM_APRAZAMENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_MOTIVO_ESTORNO_APRAZAMENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }


    public static function DETALHAR_INTERVALO_APRAZAMENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item

                  FROM tb_dominio_item
                  
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }



    //--------baixa/consumo de estoque
    /*Consome por FEFO: lote que vence primeiro, ignorando vencidos e sem saldo.
    Se a quantidade passa o saldo de um lote, continua no próximo (um consumo pode ocupar 2 lotes).
    Se não houver saldo suficiente no total, desfaz tudo e retorna -2.
    Cada lote usado gera uma linha em tb_aprazamento_estoque_medicamento, o que permite devolver o estoque certo no estorno.
    FOR UPDATE trava as linhas dos lotes na transação. Sem isso, duas enfermeiras baixando ao mesmo tempo poderiam consumir o mesmo saldo.
    */

    // 1. Busca os dados base da linha que sofrerá a ação
    public static function BUSCAR_APRAZAMENTO_POR_ID()
    {
        $sql =  "SELECT ta.receita_item_id_aprazamento,
                        ta.data_administracao_calc_aprazamento,
                        ri.medicamento_id_receita_item,
                        ri.tipo_aprazamento_id_receita_item

                   FROM tb_aprazamento AS ta

             INNER JOIN tb_receita_item AS ri
                     ON ri.id_receita_item = ta.receita_item_id_aprazamento

                  WHERE ta.id_aprazamento = ?";

        return $sql;
    }

    // Lotes disponíveis, vence primeiro sai primeiro (lote sem vencimento fica por último)
    public static function LISTAR_LOTES_FEFO_PARA_CONSUMO()
    {
        $sql =  "SELECT id_estoque_medicamento,
                        qtd_atual_estoque_medicamento

                   FROM tb_estoque_medicamento

                  WHERE medicamento_id_estoque_medicamento = ?
                    AND qtd_atual_estoque_medicamento > 0
                    AND data_vencimento_estoque_medicamento >= CURDATE()

               ORDER BY data_vencimento_estoque_medicamento ASC,
                        id_estoque_medicamento ASC
                        FOR UPDATE";

        return $sql;
    }

    public static function BAIXAR_SALDO_LOTE()
    {
        $sql =  "UPDATE tb_estoque_medicamento
                    SET qtd_atual_estoque_medicamento = qtd_atual_estoque_medicamento - ?
                  WHERE id_estoque_medicamento = ?";

        return $sql;
    }

    public static function INSERIR_CONSUMO_APRAZAMENTO()
    {
        $sql =  "INSERT INTO tb_aprazamento_estoque_medicamento

                    (aprazamento_id_aprazamento_estoque_medicamento,
                     estoque_medicamento_id_aprazamento_estoque_medicamento,
                     qtd_consumida_aprazamento_estoque_medicamento)
                     
             VALUES (?,?,?)";

        return $sql;
    }

    // 2. Atualização Unitária (Baixa da Dose pela Enfermagem)
    public static function REGISTRAR_ADMINISTRACAO_APRAZAMENTO()
    {
        $sql =  "UPDATE tb_aprazamento

            SET data_administracao_real_aprazamento = ?,
                dose_real_administrada_aprazamento = ?,
                obs_geral_aprazamento = ?,
                administracao_usuario_id_aprazamento = ?,
                atualizado_por_usuario_id_aprazamento = ?,
                justificativa_baixa_fora_horario_id_aprazamento = ?,
                
                -- AQUI LIMPAMOS O ESTORNO PARA A DOSE VOLTAR AO NORMAL
                data_estorno_aprazamento = NULL,
                motivo_estorno_id_aprazamento = NULL,
                usuario_estorno_aprazamento = NULL

          WHERE id_aprazamento = ?
            AND (data_administracao_real_aprazamento IS NULL OR data_estorno_aprazamento IS NOT NULL)
            AND data_recusa_real_aprazamento IS NULL";

        return $sql;
    }


    // Verifica se existe dose anterior ainda pendente (não baixada, não recusada)
    public static function EXISTE_DOSE_ANTERIOR_PENDENTE()
    {
        $sql = "SELECT COUNT(*) AS qtd

                  FROM tb_aprazamento

                 WHERE receita_item_id_aprazamento = ?

                   AND data_administracao_calc_aprazamento < ?
                   AND data_administracao_real_aprazamento IS NULL
                   AND data_recusa_real_aprazamento IS NULL";

        return $sql;
    }


    public static function BUSCAR_MINUTOS_TOLERANCIA_APRAZAMENTO()
    {
        $sql =  "SELECT valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }


    //auxilio ao registrar baixa do volume
    public static function TRAVAR_RECEITA_ITEM()
    {
        $sql =  "SELECT id_receita_item 
                   FROM tb_receita_item 
                  WHERE id_receita_item = ? 
                   FOR UPDATE";

        return $sql;
    }


    public static function VOLUME_RESTANTE_RECEITA_ITEM()
    {
        $sql =  "SELECT tri.qtd_receita_item - COALESCE(SUM(ta.dose_real_administrada_aprazamento), 0)

                   FROM tb_receita_item as tri

              LEFT JOIN tb_aprazamento as ta
                     ON ta.receita_item_id_aprazamento = tri.id_receita_item

                    AND ta.data_administracao_real_aprazamento IS NOT NULL

                  WHERE tri.id_receita_item = ?

               GROUP BY tri.id_receita_item, tri.qtd_receita_item";

        return $sql;
    }


    // 3. Efeito Cascata: Desloca as datas calculadas futuras
    public static function CASCATEAR_APRAZAMENTOS_PENDENTES()
    {
        $sql =  "UPDATE tb_aprazamento 
                    SET data_administracao_calc_aprazamento = DATE_ADD(data_administracao_calc_aprazamento, INTERVAL ? MINUTE)

                  WHERE receita_item_id_aprazamento = ? 
                    AND data_administracao_calc_aprazamento > ? 

                    AND data_administracao_real_aprazamento IS NULL 
                    AND data_recusa_real_aprazamento IS NULL";

        return $sql;
    }


    public static function CONTAR_APRAZAMENTOS_DO_ITEM()
    {
        $sql = "SELECT COUNT(*)
                  FROM tb_aprazamento
                 WHERE receita_item_id_aprazamento = ?";

        return $sql;
    }


    public static function BUSCAR_CONSUMO_POR_APRAZAMENTO()
    {
        $sql = "SELECT estoque_medicamento_id_aprazamento_estoque_medicamento, 
                       qtd_consumida_aprazamento_estoque_medicamento

                  FROM tb_aprazamento_estoque_medicamento

                 WHERE aprazamento_id_aprazamento_estoque_medicamento = ?";
        return $sql;
    }


    //--- modais do ciclo de vida do aprazamento (baixa está acima)


    public static function REGISTRAR_NAO_ADMINISTRACAO_APRAZAMENTO()
    {
        $sql = "UPDATE tb_aprazamento

                    SET data_recusa_real_aprazamento = ?,
                        motivo_nao_administracao_id_aprazamento = ?,
                        obs_geral_aprazamento = ?,
                        administracao_usuario_id_aprazamento = ?,
                        atualizado_por_usuario_id_aprazamento = ?

                    WHERE id_aprazamento = ?

                    AND data_administracao_real_aprazamento IS NULL
                    AND data_recusa_real_aprazamento IS NULL";

        return $sql;
    }



    //Estorno
    // 1. Busca os lotes que foram consumidos por este aprazamento
    public static function LISTAR_CONSUMO_APRAZAMENTO()
    {
        $sql = "SELECT estoque_medicamento_id_aprazamento_estoque_medicamento, 
                       qtd_consumida_aprazamento_estoque_medicamento

                  FROM tb_aprazamento_estoque_medicamento 

                 WHERE aprazamento_id_aprazamento_estoque_medicamento = ?";
        return $sql;
    }


    // 2. Devolve o saldo ao lote
    public static function DEVOLVER_SALDO_LOTE()
    {
        $sql = "UPDATE tb_estoque_medicamento

                   SET qtd_atual_estoque_medicamento = qtd_atual_estoque_medicamento + ?

                 WHERE id_estoque_medicamento = ?";
        return $sql;
    }


    // 3. Remove o vínculo do consumo
    public static function EXCLUIR_CONSUMO_APRAZAMENTO()
    {
        $sql = "DELETE FROM tb_aprazamento_estoque_medicamento 

                 WHERE aprazamento_id_aprazamento_estoque_medicamento = ?";

        return $sql;
    }


    // 4. Marca o estorno (mantendo os dados originais de administração)
    public static function ESTORNAR_ADMINISTRACAO_APRAZAMENTO()
    {
        $sql = "UPDATE tb_aprazamento

                    SET motivo_estorno_id_aprazamento             = ?,
                        data_estorno_aprazamento                  = ?,
                        usuario_estorno_aprazamento               = ?,
                        data_administracao_real_aprazamento       = NULL,
                        data_recusa_real_aprazamento              = NULL,
                        motivo_nao_administracao_id_aprazamento   = NULL,
                        obs_geral_aprazamento                     = NULL,
                        dose_real_administrada_aprazamento        = NULL,
                        justificativa_baixa_fora_horario_id_aprazamento= NULL

                    WHERE id_aprazamento = ?
                    AND (
                            data_administracao_real_aprazamento IS NOT NULL
                            OR data_recusa_real_aprazamento IS NOT NULL
                        )";
        return $sql;
    }
    
    //#endregion




}
