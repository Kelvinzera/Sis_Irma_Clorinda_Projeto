<?php

namespace Src\Model\SQL;


class EVENTO_SQL
{

    //#region EVENTO

    public static function INSERIR_EVENTO_SERIE(): string
    {
        $sql = "INSERT INTO tb_evento_serie
                    (usuario_id_evento_serie, 
                    data_criacao_evento_serie, 
                    frequencia_id_evento_serie,
                    intervalo_evento_serie, 
                    dias_semana_evento_serie, 
                    data_inicio_evento_serie,
                    data_fim_evento_serie)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }

    public static function INSERIR_EVENTO(): string
    {
        $sql = "INSERT INTO tb_evento
                    (usuario_id_evento, 
                    evento_serie_id_evento, 
                    titulo_evento, 
                    data_criacao_evento,
                    data_inicio_evento, 
                    data_fim_evento, 
                    tipo_evento_id_evento, 
                    local_evento,
                    dia_inteiro_evento, obs_evento)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }

    public static function INSERIR_EVENTO_PACIENTE(): string
    {
        $sql = "INSERT INTO tb_evento_paciente
                    (evento_id_evento_paciente, 
                    paciente_id_evento_paciente, 
                    presenca_id_evento_paciente)
                VALUES (?, ?, ?)";

        return $sql;
    }

    public static function INSERIR_EVENTO_PESSOA(): string
    {
        $sql = "INSERT INTO tb_evento_pessoa
                    (evento_id_evento_pessoa, 
                    pessoa_id_evento_pessoa, 
                    papel_designado_id_evento_pessoa)
                VALUES (?, ?, ?)";

        return $sql;
    }

    // Feed do calendário. Binds: 1 = fim do intervalo, 2 = início do intervalo
    public static function LISTAR_EVENTOS_INTERVALO(): string
    {
        $sql = "SELECT
                    e.id_evento,
                    e.titulo_evento,
                    e.data_inicio_evento,
                    e.data_fim_evento,
                    e.dia_inteiro_evento,
                    e.local_evento,
                    e.evento_serie_id_evento,
                    e.tipo_evento_id_evento,
                    dt.valor_dominio_item AS tipo_evento,
                    dt.dominio_grupo_id_dominio_item AS tipo_pai_id_evento,
                    dt.valor_dominio_item AS tipo_evento,

                    CASE
                        WHEN e.data_cancelamento_evento IS NOT NULL THEN " . CANCELADO . "
                        WHEN e.data_fim_evento < NOW() THEN " . REALIZADO . "
                        WHEN e.data_inicio_evento <= NOW() THEN " . EM_ANDAMENTO . "
                        ELSE " . AGENDADO . "
                    END AS status_evento,
                    GROUP_CONCAT(DISTINCT p.nome_pessoa ORDER BY p.nome_pessoa SEPARATOR ', ') AS pacientes

                FROM tb_evento e
                INNER JOIN tb_dominio_item dt 
                ON dt.id_dominio_item = e.tipo_evento_id_evento

                LEFT JOIN tb_evento_paciente ep 
                ON ep.evento_id_evento_paciente = e.id_evento

                LEFT JOIN tb_pessoa p 
                ON p.id_pessoa = ep.paciente_id_evento_paciente

                WHERE e.data_inicio_evento < ?
                  AND e.data_fim_evento > ?

                GROUP BY e.id_evento
                ORDER BY e.data_inicio_evento";

        return $sql;
    }

    // Detalhe: cabeçalho. Bind: 1 = id do evento
    public static function BUSCAR_EVENTO_POR_ID(): string
    {
        $sql = "SELECT
                e.id_evento,
                e.usuario_id_evento,
                e.atualizado_por_usuario_id_evento,
                e.evento_serie_id_evento,
                e.titulo_evento,
                e.data_criacao_evento,
                e.data_inicio_evento,
                e.data_fim_evento,
                e.tipo_evento_id_evento,
                e.local_evento,
                e.dia_inteiro_evento,
                e.data_cancelamento_evento,
                e.usuario_cancelamento_id_evento,
                e.motivo_cancelamento_id_evento,
                e.obs_evento,
                dt.valor_dominio_item AS tipo_evento,
                dt.dominio_grupo_id_dominio_item AS tipo_pai_id_evento,
                dm.valor_dominio_item AS motivo_cancelamento,
                uc.nome_usuario AS criado_por,
                ua.nome_usuario AS atualizado_por,
                ucan.nome_usuario AS cancelado_por,
                s.frequencia_id_evento_serie,
                s.intervalo_evento_serie,
                s.dias_semana_evento_serie,
                s.data_fim_evento_serie

            FROM tb_evento e

            INNER JOIN tb_dominio_item dt 
            ON dt.id_dominio_item = e.tipo_evento_id_evento

            LEFT JOIN tb_dominio_item dm 
            ON dm.id_dominio_item = e.motivo_cancelamento_id_evento

            INNER JOIN tb_usuario uc 
            ON uc.id_usuario = e.usuario_id_evento

            LEFT JOIN tb_usuario ua 
            ON ua.id_usuario = e.atualizado_por_usuario_id_evento
             
            LEFT JOIN tb_usuario ucan 
            ON ucan.id_usuario = e.usuario_cancelamento_id_evento

            LEFT JOIN tb_evento_serie s 
            ON s.id_evento_serie = e.evento_serie_id_evento

            WHERE e.id_evento = ?";

        return $sql;
    }

    // Detalhe: pacientes. Bind: 1 = id do evento
    public static function LISTAR_PACIENTES_DO_EVENTO(): string
    {
        $sql = "SELECT
                    ep.paciente_id_evento_paciente AS id_paciente,
                    p.nome_pessoa,
                    ep.presenca_id_evento_paciente,
                    dp.valor_dominio_item AS presenca

                FROM tb_evento_paciente ep

                INNER JOIN tb_pessoa p 
                ON p.id_pessoa = ep.paciente_id_evento_paciente

                LEFT JOIN tb_dominio_item dp 
                ON dp.id_dominio_item = ep.presenca_id_evento_paciente

                WHERE ep.evento_id_evento_paciente = ?

                ORDER BY p.nome_pessoa";

        return $sql;
    }

    // Detalhe: demais participantes. Bind: 1 = id do evento
    public static function LISTAR_PESSOAS_DO_EVENTO(): string
    {
        $sql = "SELECT
                    epe.pessoa_id_evento_pessoa AS id_pessoa,
                    p.nome_pessoa,
                    epe.papel_designado_id_evento_pessoa,
                    dpa.valor_dominio_item AS papel

                FROM tb_evento_pessoa epe

                INNER JOIN tb_pessoa p
                 ON p.id_pessoa = epe.pessoa_id_evento_pessoa

                LEFT JOIN tb_dominio_item dpa 
                ON dpa.id_dominio_item = epe.papel_designado_id_evento_pessoa

                WHERE epe.evento_id_evento_pessoa = ?

                ORDER BY p.nome_pessoa";

        return $sql;
    }

    // Eventos do paciente (prontuário). Binds: 1 = id do paciente, 2 = limite, 3 = offset
    public static function LISTAR_EVENTOS_DO_PACIENTE(): string
    {
        $sql = "SELECT
                    e.id_evento,
                    e.titulo_evento,
                    e.data_inicio_evento,
                    e.data_fim_evento,
                    dt.valor_dominio_item AS tipo_evento,
                    dt.dominio_grupo_id_dominio_item AS tipo_pai_id_evento,
                    dp.valor_dominio_item AS presenca,
                    CASE
                        WHEN e.data_cancelamento_evento IS NOT NULL THEN " . CANCELADO . "
                        WHEN e.data_fim_evento < NOW() THEN " . REALIZADO . "
                        WHEN e.data_inicio_evento <= NOW() THEN " . EM_ANDAMENTO . "
                        ELSE " . AGENDADO . "
                    END AS status_evento

                FROM tb_evento_paciente ep

                INNER JOIN tb_evento e 
                ON e.id_evento = ep.evento_id_evento_paciente

                INNER JOIN tb_dominio_item dt 
                ON dt.id_dominio_item = e.tipo_evento_id_evento

                LEFT JOIN tb_dominio_item dp 
                ON dp.id_dominio_item = ep.presenca_id_evento_paciente

                WHERE ep.paciente_id_evento_paciente = ?
                ORDER BY e.data_inicio_evento DESC
                LIMIT ? OFFSET ?";

        return $sql;
    }

    //---consulta de apoio a ctrl

    public static function CONTAR_ITEM_DOMINIO_NO_GRUPO()
    {
        $sql = "SELECT COUNT(id_dominio_item) 
                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ? AND id_dominio_item = ?";
        return $sql;
    }

    public static function CONTAR_PACIENTE_EXISTENTE()
    {
        $sql = "SELECT COUNT(pessoa_id_paciente) 

                  FROM tb_paciente 
                  WHERE pessoa_id_paciente = ?";

        return $sql;
    }

    public static function CONTAR_PESSOA_EXISTENTE()
    {
        $sql = "SELECT COUNT(id_pessoa) 
                  FROM tb_pessoa 
                 WHERE id_pessoa = ?";

        return $sql;
    }

    // Binds: 1 = id do tipo (item), 2 = domínio dos tipos de evento
    // AJUSTE: nomes da tabela e das colunas do grupo
    public static function BUSCAR_GRUPO_DO_TIPO_EVENTO(): string
    {
        $sql = "SELECT i.dominio_grupo_id_dominio_item

                  FROM tb_dominio_item as i

            INNER JOIN tb_dominio_grupo as g 
                    ON g.id_dominio_grupo = i.dominio_grupo_id_dominio_item

                 WHERE i.id_dominio_item = ?

                   AND g.dominio_id_dominio_grupo = ?";

        return $sql;
    }

    //---cancelamento

    public static function BUSCAR_EVENTO_PARA_CANCELAMENTO(): string
    {
        $sql = "SELECT id_evento, 
                        evento_serie_id_evento, 
                        data_inicio_evento,
                        data_fim_evento, 
                        data_cancelamento_evento

                   FROM tb_evento

                  WHERE id_evento = ?";

        return $sql;
    }

    // Só esta. Binds: 1 = data do cancelamento, 2 = usuário, 3 = motivo, 4 = id do evento
    public static function CANCELAR_EVENTO(): string
    {
        $sql = "UPDATE tb_evento
                    SET data_cancelamento_evento = ?,
                        usuario_cancelamento_id_evento = ?,
                        motivo_cancelamento_id_evento = ?

                 WHERE id_evento = ?

                    AND data_cancelamento_evento IS NULL";

        return $sql;
    }

    // Esta e as seguintes. Binds: 1 = data do cancelamento, 2 = usuário, 3 = motivo,
    // 4 = id da série, 5 = início do evento de referência
    public static function CANCELAR_EVENTOS_DA_SERIE_A_PARTIR_DE(): string
    {
        $sql = "UPDATE tb_evento
            SET data_cancelamento_evento = ?,
                usuario_cancelamento_id_evento = ?,
                motivo_cancelamento_id_evento = ?
            WHERE evento_serie_id_evento = ?
              AND data_inicio_evento >= ?
              AND data_cancelamento_evento IS NULL";

        return $sql;
    }


    public static function CONTAR_PACIENTE_NO_EVENTO(): string
    {
        $sql = "SELECT COUNT(paciente_id_evento_paciente)
                  FROM tb_evento_paciente
                 WHERE evento_id_evento_paciente = ?
                   AND paciente_id_evento_paciente = ?";

        return $sql;
    }

    // Binds: 1 = presença, 2 = id do evento, 3 = id do paciente
    public static function REGISTRAR_PRESENCA_PACIENTE(): string
    {
        $sql = "UPDATE tb_evento_paciente
                   SET presenca_id_evento_paciente = ?
                 WHERE evento_id_evento_paciente = ?
                   AND paciente_id_evento_paciente = ?";

        return $sql;
    }


    //---alteração

    // Binds: 1 = id do evento. Bloqueia a linha durante a transação
    public static function BUSCAR_EVENTO_PARA_EDICAO_BLOQUEANDO(): string
    {
        $sql = "SELECT evento_serie_id_evento, 
                       data_inicio_evento, 
                       data_cancelamento_evento
                  FROM tb_evento
                 WHERE id_evento = ?
                FOR UPDATE";

        return $sql;
    }

    // Só esta. Binds: 1 título, 2 tipo, 3 local, 4 dia inteiro, 5 início, 6 fim, 7 obs,
    // 8 atualizado por, 9 data da atualização, 10 id do evento
    public static function ATUALIZAR_EVENTO(): string
    {
        $sql = "UPDATE tb_evento
                SET titulo_evento = ?,
                    tipo_evento_id_evento = ?,
                    local_evento = ?,
                    dia_inteiro_evento = ?,
                    data_inicio_evento = ?,
                    data_fim_evento = ?,
                    obs_evento = ?,
                    atualizado_por_usuario_id_evento = ?,
                    data_atualizacao_evento = ?

                WHERE id_evento = ?
                  AND data_cancelamento_evento IS NULL";

        return $sql;
    }

    // Bind: 1 = id do evento
    public static function EXCLUIR_PACIENTES_DO_EVENTO(): string
    {
        $sql = "DELETE FROM tb_evento_paciente 
                      WHERE evento_id_evento_paciente = ?";

        return $sql;
    }

    public static function EXCLUIR_PESSOAS_DO_EVENTO(): string
    {
        $sql = "DELETE FROM tb_evento_pessoa 
                      WHERE evento_id_evento_pessoa = ?";

        return $sql;
    }

    // Esta e as seguintes. Binds: 1 = id da série, 2 = início do evento de referência
    public static function EXCLUIR_PACIENTES_DA_SERIE_A_PARTIR_DE(): string
    {
        $sql = "DELETE ep
                  FROM tb_evento_paciente as ep
            INNER JOIN tb_evento e 
                    ON e.id_evento = ep.evento_id_evento_paciente
                 WHERE e.evento_serie_id_evento = ?
                   AND e.data_inicio_evento >= ?";

        return $sql;
    }

    public static function EXCLUIR_PESSOAS_DA_SERIE_A_PARTIR_DE(): string
    {
        $sql = "DELETE epe
                  FROM tb_evento_pessoa epe
            INNER JOIN tb_evento e ON e.id_evento = epe.evento_id_evento_pessoa
                 WHERE e.evento_serie_id_evento = ?
                   AND e.data_inicio_evento >= ?";

        return $sql;
    }

    public static function EXCLUIR_EVENTOS_DA_SERIE_A_PARTIR_DE(): string
    {
        $sql = "DELETE FROM tb_evento

                      WHERE evento_serie_id_evento = ?
                        AND data_inicio_evento >= ?";

        return $sql;
    }

    // Bind: 1 = id da série
    public static function CONTAR_EVENTOS_DA_SERIE(): string
    {
        $sql = "SELECT COUNT(id_evento) 
                  FROM tb_evento 
                 WHERE evento_serie_id_evento = ?";

        return $sql;
    }

    // Binds: 1 = nova data fim, 2 = id da série
    public static function ENCERRAR_SERIE(): string
    {
        $sql = "UPDATE tb_evento_serie 
                   SET data_fim_evento_serie = ? 
                 WHERE id_evento_serie = ?";

        return $sql;
    }

    // Bind: 1 = id da série
    public static function EXCLUIR_SERIE(): string
    {
        $sql = "DELETE FROM tb_evento_serie 
                      WHERE id_evento_serie = ?";

        return $sql;
    }

    // Binds: 1 = id da série, 2 = início do evento de referência
    public static function BUSCAR_FIM_OCORRENCIA_ANTERIOR_DA_SERIE(): string
    {
        $sql = "SELECT MAX(data_fim_evento)
                  FROM tb_evento
                 WHERE evento_serie_id_evento = ?
                   AND data_inicio_evento < ?";

        return $sql;
    }


    //---apoio ao cadastro

    public static function DETALHAR_GRUPOS_TIPOS_EVENTO()
    {
        $sql = "SELECT id_dominio_grupo,
                       nome_dominio_grupo,
                       descricao_dominio_grupo

                  FROM tb_dominio_grupo

                 WHERE dominio_id_dominio_grupo = ?";

        return $sql;
    }

    public static function DETALHAR_ITENS_TIPOS_EVENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_PACIENTE_EVENTO()
    {
        $sql = 'SELECT  tpc.pessoa_id_paciente,

                        tp.nome_pessoa as nome_pessoa           
                             
                   FROM tb_paciente as tpc

               LEFT JOIN tb_pessoa as tp
                      ON tpc.pessoa_id_paciente = tp.id_pessoa

                   WHERE tp.tipo_pessoa_id_pessoa = ?';

        return $sql;
    }

    public static function DETALHAR_PESSOA_EVENTO()
    {

        $sql = "SELECT id_pessoa,
                       nome_pessoa

                  FROM tb_pessoa
                 WHERE tipo_pessoa_id_pessoa != ?";

        return $sql;
    }

    public static function PAPEL_DESIGNADO_PESSOA_EVENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_TIPO_FREQUENCIA_EVENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_MOTIVO_CANCELAMENTO_EVENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_STATUS_PRESENCA_EVENTO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item

                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    //--- consultas de conflito de horário

    // Checa se há eventos sobrepostos para os pacientes/pessoas informados. 
    // Binds: 1 = id do evento a ignorar, 2 = novo_fim, 3 = novo_inicio
    public static function VALIDAR_CONFLITO_HORARIO(): string
    {
        $sql = "SELECT COUNT(e.id_evento) 
              FROM tb_evento e
         LEFT JOIN tb_evento_paciente ep 
                ON ep.evento_id_evento_paciente = e.id_evento

         LEFT JOIN tb_evento_pessoa epe 
                ON epe.evento_id_evento_pessoa = e.id_evento

             WHERE e.data_cancelamento_evento IS NULL
               AND e.id_evento != ?
               AND e.data_inicio_evento < ? 
               AND e.data_fim_evento > ?";

        // O filtro de pacientes/pessoas será concatenado dinamicamente no Model
        return $sql;
    }



    //#endregion EVENTO



}
