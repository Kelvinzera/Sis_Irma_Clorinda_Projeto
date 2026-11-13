<?php

namespace Src\Model\SQL;


class FINANCEIRO_SQL
{

    //#region CONTA BANCÁRIA

    public static function INSERIR_CONTA_BANCARIA()
    {
        $sql = "INSERT INTO tb_conta
                            (tipo_conta_id_conta,
                            nome_conta,
                            saldo_inicial_conta,
                            status_conta_id_conta)
                    VALUES (?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_CONTA_BANCARIA()
    {
        $sql = "UPDATE tb_conta
            SET tipo_conta_id_conta = ?,
                nome_conta = ?,
                saldo_inicial_conta = ?,
                status_conta_id_conta = ?
            WHERE id_conta = ?";

        return $sql;
    }

    public static function CARREGAR_CONTA_BANCARIA()
    {

        $sql = "SELECT ct.id_conta,
                ct.tipo_conta_id_conta,
                ct.nome_conta,
                ct.saldo_inicial_conta,
                ct.status_conta_id_conta,

                item_tipo_conta.valor_dominio_item as tipo_conta,
                item_tipo_status.valor_dominio_item as status_conta
 
           FROM tb_conta as ct

           INNER JOIN tb_dominio_item as item_tipo_conta
           ON ct.tipo_conta_id_conta = item_tipo_conta.id_dominio_item
           AND item_tipo_conta.dominio_grupo_id_dominio_item = ?

           
           INNER JOIN tb_dominio_item as item_tipo_status
           ON ct.status_conta_id_conta = item_tipo_status.id_dominio_item
           AND item_tipo_status.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function EXCLUIR_CONTA_BANCARIA()
    {

        $sql = "DELETE FROM tb_conta
              WHERE id_conta = ?";

        return $sql;
    }

    public static function FILTRAR_CONTA_BANCARIA()
    {
        $sql = "SELECT ct.id_conta,
                            ct.tipo_conta_id_conta,
                            ct.nome_conta,
                            ct.saldo_inicial_conta,
                            ct.status_conta_id_conta,

                            item_tipo_conta.valor_dominio_item as tipo_conta,
                            item_tipo_status.valor_dominio_item as status_conta
       
                    FROM tb_conta as ct

                    -- Junta com a tabela de domínio para pegar o TEXTO do tipo da conta
                    INNER JOIN tb_dominio_item as item_tipo_conta
                    ON ct.tipo_conta_id_conta = item_tipo_conta.id_dominio_item

                    -- Junta com a tabela de domínio para pegar o TEXTO do status da conta
                    INNER JOIN tb_dominio_item as item_tipo_status
                    ON ct.status_conta_id_conta = item_tipo_status.id_dominio_item
    
                    WHERE ct.nome_conta LIKE ?";

        return $sql;
    }

    //--------- APOIO AO CADASTRO CONTA BANCÁRIA



    public static function DETALHAR_TIPO_CONTA_BANCARIA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_STATUS_CONTA_BANCARIA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    // Preciso poder cadastrar mesmo nome para tipos diferentes de conta, porém os nomes devem ser diferentes para um tipo já vinculado a esse nome
    public static function VERIFICAR_NOME_CONTA_BANCARIA()
    {
        $sql = "SELECT count(nome_conta) as nome
        
                  FROM tb_conta

                 WHERE nome_conta = ?

                   AND tipo_conta_id_conta = ?";

        return $sql;
    }



    //#endregion


    //#region CENTRO CUSTOS

    public static function INSERIR_CENTRO_CUSTOS()
    {
        $sql = "INSERT INTO tb_centro_custos
                            (pessoa_id_centro_custos,
                            tipo_centro_custos_id_dominio_financeira,
                            nome_centro_custos,
                            status_centro_custos_id_centro_custos)
                    VALUES (?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_CENTRO_CUSTOS()
    {
        $sql = "UPDATE tb_centro_custos
            SET pessoa_id_centro_custos = ?,
                tipo_centro_custos_id_dominio_financeira = ?,
                nome_centro_custos = ?,
                status_centro_custos_id_centro_custos = ?

            WHERE id_centro_custos = ?";

        return $sql;
    }

    public static function CARREGAR_CENTRO_CUSTOS()
    {

        $sql = "SELECT cc.id_centro_custos,
                cc.pessoa_id_centro_custos,
                cc.tipo_centro_custos_id_dominio_financeira,
                cc.nome_centro_custos,
                cc.status_centro_custos_id_centro_custos,

                pessoa.nome_pessoa as pessoa,
                item_tipo_centro_custos.valor_dominio_item as tipo_centro_custos,
                item_status_centro_custos.valor_dominio_item as status_centro_custos
 
           FROM tb_centro_custos as cc
           
           LEFT JOIN tb_pessoa as pessoa
           ON cc.pessoa_id_centro_custos = pessoa.id_pessoa

           LEFT JOIN tb_dominio_item as item_tipo_centro_custos
           ON cc.tipo_centro_custos_id_dominio_financeira = item_tipo_centro_custos.id_dominio_item
           AND item_tipo_centro_custos.dominio_grupo_id_dominio_item = ?

           LEFT JOIN tb_dominio_item as item_status_centro_custos
           ON cc.status_centro_custos_id_centro_custos = item_status_centro_custos.id_dominio_item
           AND item_status_centro_custos.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function EXCLUIR_CENTRO_CUSTOS()
    {

        $sql = "DELETE FROM tb_centro_custos
                      WHERE id_centro_custos = ?";

        return $sql;
    }

    public static function FILTRAR_CENTRO_CUSTOS()
    {
        $sql = "SELECT cc.id_centro_custos,
                cc.pessoa_id_centro_custos,
                cc.tipo_centro_custos_id_dominio_financeira,
                cc.nome_centro_custos,
                cc.status_centro_custos_id_centro_custos,

                pessoa.nome_pessoa as pessoa,
                item_tipo_centro_custos.valor_dominio_item as tipo_centro_custos,
                item_status_centro_custos.valor_dominio_item as status_centro_custos
 
           FROM tb_centro_custos as cc
           
           LEFT JOIN tb_pessoa as pessoa
           ON cc.pessoa_id_centro_custos = pessoa.id_pessoa
           

           LEFT JOIN tb_dominio_item as item_tipo_centro_custos
           ON cc.tipo_centro_custos_id_dominio_financeira = item_tipo_centro_custos.id_dominio_item
           

           LEFT JOIN tb_dominio_item as item_status_centro_custos
           ON cc.status_centro_custos_id_centro_custos = item_status_centro_custos.id_dominio_item
           
           WHERE cc.nome_centro_custos like ?";

        return $sql;
    }


    //--------- APOIO AO CADASTRO CONTA BANCÁRIA

    public static function VERIFICAR_NOME_CENTRO_CUSTOS()
    {

        $sql = "SELECT count(nome_centro_custos) as nome
                  FROM tb_centro_custos
                 WHERE nome_centro_custos = ?";

        return $sql;
    }

    public static function DETALHAR_PESSOA_CENTRO_CUSTOS()
    {

        $sql = "SELECT id_pessoa,
                       nome_pessoa
                  FROM tb_pessoa
                 WHERE tipo_pessoa_id_pessoa = ?";

        return $sql;
    }

    public static function DETALHAR_TIPO_CENTRO_CUSTOS()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_STATUS_CENTRO_CUSTOS()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }


    //#endregion


    //#region CATEGORIA_DESPESA

    // ------- CATEGORIA_DESPESA

    public static function INSERIR_CATEGORIA_DESPESA()
    {
        $sql = "INSERT INTO tb_categoria_despesa
                            (categoria_despesa_id_categoria_despesa,
                            nome_categoria_despesa,
                            descricao_categoria_despesa,
                            cor_categoria_despesa_id_categoria_despesa,
                            status_categoria_id_categoria_despesa,
                            tipo_categoria_id_categoria_despesa,
                            centro_custos_id_categoria_despesa)

                    VALUES (?,?,?,?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_CATEGORIA_DESPESA()
    {
        $sql = "UPDATE tb_categoria_despesa
                   SET categoria_despesa_id_categoria_despesa = ?,
                       nome_categoria_despesa = ?,
                       descricao_categoria_despesa = ?,
                       cor_categoria_despesa_id_categoria_despesa = ?,
                       status_categoria_id_categoria_despesa = ?,
                       tipo_categoria_id_categoria_despesa = ?,
                       centro_custos_id_categoria_despesa = ?

                 WHERE id_categoria_despesa = ?";

        return $sql;
    }

    public static function CARREGAR_CATEGORIA_DESPESA()
    {

        $sql = "SELECT  cd.id_categoria_despesa,
                        cd.categoria_despesa_id_categoria_despesa,
                        cd.nome_categoria_despesa,
                        cd.descricao_categoria_despesa,
                        cd.cor_categoria_despesa_id_categoria_despesa,
                        cd.tipo_categoria_id_categoria_despesa,
                        cd.status_categoria_id_categoria_despesa,
                        cd.centro_custos_id_categoria_despesa,

                item_centro_custos.nome_centro_custos as nome_centro_custos,
                        -- Aqui está o nome pai
                pai.nome_categoria_despesa as nome_categoria_despesa_pai,

                item_tipo_categoria.valor_dominio_item as tipo_categoria,
                item_status_categoria.valor_dominio_item as status_categoria,
                item_cor_categoria.descricao_dominio_item as cor_categoria
 
           FROM tb_categoria_despesa as cd

           -- O SELF JOIN: Relacionando a tabela com ela mesma
           LEFT JOIN tb_categoria_despesa as pai 
           ON cd.categoria_despesa_id_categoria_despesa = pai.id_categoria_despesa

           LEFT JOIN tb_centro_custos as item_centro_custos
           ON cd.centro_custos_id_categoria_despesa = item_centro_custos.id_centro_custos

           LEFT JOIN tb_dominio_item as item_tipo_categoria
           ON cd.tipo_categoria_id_categoria_despesa = item_tipo_categoria.id_dominio_item
           AND item_tipo_categoria.dominio_grupo_id_dominio_item = ?

           LEFT JOIN tb_dominio_item as item_status_categoria
           ON cd.status_categoria_id_categoria_despesa = item_status_categoria.id_dominio_item
           AND item_status_categoria.dominio_grupo_id_dominio_item = ?
           
           
           LEFT JOIN tb_dominio_item as item_cor_categoria
           ON IFNULL(cd.cor_categoria_despesa_id_categoria_despesa, pai.cor_categoria_despesa_id_categoria_despesa) = item_cor_categoria.id_dominio_item
           AND item_cor_categoria.dominio_grupo_id_dominio_item = ?
           
           -- Ordenação adicionada aqui:
           ORDER BY 
                -- 1. Agrupa pelo ID do pai. Se a categoria já for um pai, usa o seu próprio ID
                COALESCE(cd.categoria_despesa_id_categoria_despesa, cd.id_categoria_despesa) ASC,
    
                -- 2. Garante que o Pai venha primeiro que os filhos dentro do grupo
                CASE WHEN cd.categoria_despesa_id_categoria_despesa IS NULL THEN 0 ELSE 1 END ASC,
    
                -- 3. Ordena as subcategorias entre si (opcional, ex: por nome ou ID)
                cd.nome_categoria_despesa ASC";

        return $sql;
    }

    public static function EXCLUIR_CATEGORIA_DESPESA()
    {

        $sql = "DELETE FROM tb_categoria_despesa
                      WHERE id_categoria_despesa = ?";

        return $sql;
    }

    public static function FILTRAR_CATEGORIA_DESPESA()
    {
        $sql = "SELECT  cd.id_categoria_despesa,
                        cd.categoria_despesa_id_categoria_despesa,
                        cd.nome_categoria_despesa,
                        cd.descricao_categoria_despesa,
                        cd.cor_categoria_despesa_id_categoria_despesa,
                        cd.tipo_categoria_id_categoria_despesa,
                        cd.status_categoria_id_categoria_despesa,
                        cd.centro_custos_id_categoria_despesa,


                item_centro_custos.nome_centro_custos as nome_centro_custos,

                        -- Aqui está o nome pai
                pai.nome_categoria_despesa as nome_categoria_despesa_pai,

                item_tipo_categoria.valor_dominio_item as tipo_categoria,
                item_status_categoria.valor_dominio_item as status_categoria,
                item_cor_categoria.descricao_dominio_item as cor_categoria
 
           FROM tb_categoria_despesa as cd

           -- O SELF JOIN: Relacionando a tabela com ela mesma
           LEFT JOIN tb_categoria_despesa as pai 
           ON cd.categoria_despesa_id_categoria_despesa = pai.id_categoria_despesa


           LEFT JOIN tb_centro_custos as item_centro_custos
           ON cd.centro_custos_id_categoria_despesa = item_centro_custos.id_centro_custos

           LEFT JOIN tb_dominio_item as item_tipo_categoria
           ON cd.tipo_categoria_id_categoria_despesa = item_tipo_categoria.id_dominio_item

           LEFT JOIN tb_dominio_item as item_status_categoria
           ON cd.status_categoria_id_categoria_despesa = item_status_categoria.id_dominio_item
           
           LEFT JOIN tb_dominio_item as item_cor_categoria
           ON IFNULL(cd.cor_categoria_despesa_id_categoria_despesa, pai.cor_categoria_despesa_id_categoria_despesa) = item_cor_categoria.id_dominio_item
           
           -- O WHERE DEVE VIR AQUI (Depois dos JOINs e antes do ORDER BY)
           WHERE cd.nome_categoria_despesa LIKE ?
   
            -- Ordenação no final:
           ORDER BY 
                -- 1. Agrupa pelo ID do pai. Se a categoria já for um pai, usa o seu próprio ID
                COALESCE(cd.categoria_despesa_id_categoria_despesa, cd.id_categoria_despesa) ASC,
    
                -- 2. Garante que o Pai venha primeiro que os filhos dentro do grupo
                CASE WHEN cd.categoria_despesa_id_categoria_despesa IS NULL THEN 0 ELSE 1 END ASC,
    
                -- 3. Ordena as subcategorias entre si (opcional, ex: por nome ou ID)
                cd.nome_categoria_despesa ASC";

        return $sql;
    }


    //--------- APOIO AO CADASTRO CATEGORIA_DESPESAS


    /*--- Parâmetros para essa função (preciso estudar melhor essa função depois): 
        o nome da categoria principal não pode ser igual ao nome das outras categorias principais;
        o nome da categoria principal não pode ser igual ao nome de nenhuma subcategoria;
        o nome de subcategoria igual a uma categoria principal;
        o nome da subcategoria não pode ser igual ao nome das subcategorias do mesmo pai pertencente, porém pode ser igual ao nome de subcategorias de outros pais;
    */
    // Deixe a de cadastro idêntica a como estava antes (8 parâmetros, sem WHERE)
    public static function VERIFICAR_NOME_CATEGORIA_DESPESA($alteracao = false)
    {
        $sql = 'SELECT
                -- REGRA 1: Nome igual a outra categoria principal
                IFNULL(MAX(CASE
                    WHEN c.categoria_despesa_id_categoria_despesa IS NULL
                    AND c.nome_categoria_despesa = ?
                    THEN 1 ELSE 0
                END), 0) AS bloq_principal_principal,

                -- REGRA 2: Nome igual a qualquer subcategoria
                IFNULL(MAX(CASE
                    WHEN ? IS NULL
                    AND c.categoria_despesa_id_categoria_despesa IS NOT NULL
                    AND c.nome_categoria_despesa = ?
                    THEN 1 ELSE 0
                END), 0) AS bloq_principal_sub,

                -- REGRA 3: Nome igual a subcategoria irmã (mesmo pai)
                IFNULL(MAX(CASE
                    WHEN ? IS NOT NULL
                    AND c.categoria_despesa_id_categoria_despesa = ?
                    AND c.nome_categoria_despesa = ?
                    THEN 1 ELSE 0
                END), 0) AS bloq_sub_irma,

                -- REGRA 4: Nome de subcategoria igual a uma categoria principal
                IFNULL(MAX(CASE
                    WHEN ? IS NOT NULL
                    AND c.categoria_despesa_id_categoria_despesa IS NULL
                    AND c.nome_categoria_despesa = ?
                    THEN 1 ELSE 0
                END), 0) AS bloq_sub_principal,

                -- REGRA 5 AJUSTADA: Bloqueia apenas se estiver TENTANDO DESALOCAR (mudar o pai) tendo filhos
                IFNULL(MAX(CASE
                    WHEN ? IS NOT NULL 
                    AND (
                        -- Cenário A: Era principal (null) e tentou virar subcategoria (not null)
                        (? IS NOT NULL AND c.categoria_despesa_id_categoria_despesa IS NULL)
                        OR
                        -- Cenário B: Mudou o ID do pai atual para outro pai diferente
                        (? IS NOT NULL AND c.categoria_despesa_id_categoria_despesa <> ?)
                    )
                    AND (SELECT COUNT(*) 
                           FROM tb_categoria_despesa 
                           WHERE categoria_despesa_id_categoria_despesa = ?) > 0
                    THEN 1 ELSE 0
                END), 0) AS bloq_exclusao_filhos
                
                FROM tb_categoria_despesa as c';


        if ($alteracao) {
            $sql .= ' WHERE c.id_categoria_despesa <> ?';
        }
        return $sql;
    }

    public static function VERIFICAR_EXCLUIR_CATEGORIA_DESPESA()
    {
        $sql = 'SELECT id_categoria_despesa, 
                       nome_categoria_despesa 

                  FROM tb_categoria_despesa 
                  WHERE categoria_despesa_id_categoria_despesa = ?';

        return $sql;
    }

    public static function DETALHAR_CENTRO_CUSTOS_CATEGORIA_DESPESAS()
    {
        $sql = "SELECT id_centro_custos,
                       nome_centro_custos
                       
                  FROM tb_centro_custos";

        return $sql;
    }

    public static function DETALHAR_COR_CATEGORIA_DESPESAS()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_TIPO_CATEGORIA_DESPESAS()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_STATUS_CATEGORIA_DESPESAS()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_SUPERIOR_CATEGORIA_DESPESA()
    {
        $sql = "SELECT id_categoria_despesa,
                       categoria_despesa_id_categoria_despesa,
                       nome_categoria_despesa

                  FROM tb_categoria_despesa
                 WHERE categoria_despesa_id_categoria_despesa IS NULL";

        return $sql;
    }


    //#endregion


    //#region CATEGORIA_RECEITA

    // ------- CATEGORIA_RECEITA

    public static function INSERIR_CATEGORIA_RECEITA()
    {
        $sql = "INSERT INTO tb_categoria_receita
                            (categoria_receita_id_categoria_receita,
                            nome_categoria_receita,
                            descricao_categoria_receita,
                            cor_categoria_receita_id_categoria_receita,
                            status_categoria_id_categoria_receita,
                            tipo_categoria_id_categoria_receita)

                    VALUES (?,?,?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_CATEGORIA_RECEITA()
    {
        $sql = "UPDATE tb_categoria_receita
                   SET categoria_receita_id_categoria_receita = ?,
                       nome_categoria_receita = ?,
                       descricao_categoria_receita = ?,
                       cor_categoria_receita_id_categoria_receita = ?,
                       status_categoria_id_categoria_receita = ?,
                       tipo_categoria_id_categoria_receita = ?

                 WHERE id_categoria_receita = ?";

        return $sql;
    }

    public static function CARREGAR_CATEGORIA_RECEITA()
    {

        $sql = "SELECT  cd.id_categoria_receita,
                        cd.categoria_receita_id_categoria_receita,
                        cd.nome_categoria_receita,
                        cd.descricao_categoria_receita,
                        cd.cor_categoria_receita_id_categoria_receita,
                        cd.tipo_categoria_id_categoria_receita,
                        cd.status_categoria_id_categoria_receita,

                        -- Aqui está o nome pai
                pai.nome_categoria_receita as nome_categoria_receita_pai,

                item_tipo_categoria.valor_dominio_item as tipo_categoria,
                item_status_categoria.valor_dominio_item as status_categoria,
                item_cor_categoria.descricao_dominio_item as cor_categoria
 
           FROM tb_categoria_receita as cd

           -- O SELF JOIN: Relacionando a tabela com ela mesma
           LEFT JOIN tb_categoria_receita as pai 
           ON cd.categoria_receita_id_categoria_receita = pai.id_categoria_receita


           LEFT JOIN tb_dominio_item as item_tipo_categoria
           ON cd.tipo_categoria_id_categoria_receita = item_tipo_categoria.id_dominio_item
           AND item_tipo_categoria.dominio_grupo_id_dominio_item = ?


           LEFT JOIN tb_dominio_item as item_status_categoria
           ON cd.status_categoria_id_categoria_receita = item_status_categoria.id_dominio_item
           AND item_status_categoria.dominio_grupo_id_dominio_item = ?
           
           
           LEFT JOIN tb_dominio_item as item_cor_categoria
           ON IFNULL(cd.cor_categoria_receita_id_categoria_receita, pai.cor_categoria_receita_id_categoria_receita) = item_cor_categoria.id_dominio_item
           AND item_cor_categoria.dominio_grupo_id_dominio_item = ?
           
           -- Ordenação adicionada aqui:
           ORDER BY 
                -- 1. Agrupa pelo ID do pai. Se a categoria já for um pai, usa o seu próprio ID
                COALESCE(cd.categoria_receita_id_categoria_receita, cd.id_categoria_receita) ASC,
    
                -- 2. Garante que o Pai venha primeiro que os filhos dentro do grupo
                CASE WHEN cd.categoria_receita_id_categoria_receita IS NULL THEN 0 ELSE 1 END ASC,
    
                -- 3. Ordena as subcategorias entre si (opcional, ex: por nome ou ID)
                cd.nome_categoria_receita ASC";

        return $sql;
    }

    public static function EXCLUIR_CATEGORIA_RECEITA()
    {

        $sql = "DELETE FROM tb_categoria_receita
                      WHERE id_categoria_receita = ?";

        return $sql;
    }


    public static function FILTRAR_CATEGORIA_RECEITA()
    {
        $sql = "SELECT  cd.id_categoria_receita,
                        cd.categoria_receita_id_categoria_receita,
                        cd.nome_categoria_receita,
                        cd.descricao_categoria_receita,
                        cd.cor_categoria_receita_id_categoria_receita,
                        cd.tipo_categoria_id_categoria_receita,
                        cd.status_categoria_id_categoria_receita,

                        -- Aqui está o nome pai
                pai.nome_categoria_receita as nome_categoria_receita_pai,

                item_tipo_categoria.valor_dominio_item as tipo_categoria,
                item_status_categoria.valor_dominio_item as status_categoria,
                item_cor_categoria.descricao_dominio_item as cor_categoria
 
           FROM tb_categoria_receita as cd

           -- O SELF JOIN: Relacionando a tabela com ela mesma
           LEFT JOIN tb_categoria_receita as pai 
           ON cd.categoria_receita_id_categoria_receita = pai.id_categoria_receita


           LEFT JOIN tb_dominio_item as item_tipo_categoria
           ON cd.tipo_categoria_id_categoria_receita = item_tipo_categoria.id_dominio_item


           LEFT JOIN tb_dominio_item as item_status_categoria
           ON cd.status_categoria_id_categoria_receita = item_status_categoria.id_dominio_item
           
           
           LEFT JOIN tb_dominio_item as item_cor_categoria
           ON IFNULL(cd.cor_categoria_receita_id_categoria_receita, pai.cor_categoria_receita_id_categoria_receita) = item_cor_categoria.id_dominio_item
           
           -- O WHERE DEVE VIR AQUI (Depois dos JOINs e antes do ORDER BY)
           WHERE cd.nome_categoria_receita LIKE ?
   
            -- Ordenação no final:
           ORDER BY 
                -- 1. Agrupa pelo ID do pai. Se a categoria já for um pai, usa o seu próprio ID
                COALESCE(cd.categoria_receita_id_categoria_receita, cd.id_categoria_receita) ASC,
    
                -- 2. Garante que o Pai venha primeiro que os filhos dentro do grupo
                CASE WHEN cd.categoria_receita_id_categoria_receita IS NULL THEN 0 ELSE 1 END ASC,
    
                -- 3. Ordena as subcategorias entre si (opcional, ex: por nome ou ID)
                cd.nome_categoria_receita ASC";

        return $sql;
    }


    //--------- APOIO AO CADASTRO CATEGORIA_RECEITA


    /*--- Parâmetros para essa função (preciso estudar melhor essa função depois): 
        o nome da categoria principal não pode ser igual ao nome das outras categorias principais;
        o nome da categoria principal não pode ser igual ao nome de nenhuma subcategoria;
        o nome de subcategoria igual a uma categoria principal;
        o nome da subcategoria não pode ser igual ao nome das subcategorias do mesmo pai pertencente, porém pode ser igual ao nome de subcategorias de outros pais;
    */
    // Deixe a de cadastro idêntica a como estava antes (8 parâmetros, sem WHERE)
    public static function VERIFICAR_NOME_CATEGORIA_RECEITA($alteracao = false)
    {
        $sql = 'SELECT
                -- REGRA 1: Nome igual a outra categoria principal
                IFNULL(MAX(CASE
                    WHEN c.categoria_receita_id_categoria_receita IS NULL
                    AND c.nome_categoria_receita = ?
                    THEN 1 ELSE 0
                END), 0) AS bloq_principal_principal,

                -- REGRA 2: Nome igual a qualquer subcategoria
                IFNULL(MAX(CASE
                    WHEN ? IS NULL
                    AND c.categoria_receita_id_categoria_receita IS NOT NULL
                    AND c.nome_categoria_receita = ?
                    THEN 1 ELSE 0
                END), 0) AS bloq_principal_sub,

                -- REGRA 3: Nome igual a subcategoria irmã (mesmo pai)
                IFNULL(MAX(CASE
                    WHEN ? IS NOT NULL
                    AND c.categoria_receita_id_categoria_receita = ?
                    AND c.nome_categoria_receita = ?
                    THEN 1 ELSE 0
                END), 0) AS bloq_sub_irma,

                -- REGRA 4: Nome de subcategoria igual a uma categoria principal
                IFNULL(MAX(CASE
                    WHEN ? IS NOT NULL
                    AND c.categoria_receita_id_categoria_receita IS NULL
                    AND c.nome_categoria_receita = ?
                    THEN 1 ELSE 0
                END), 0) AS bloq_sub_principal,

                -- REGRA 5 AJUSTADA: Bloqueia apenas se estiver TENTANDO DESALOCAR (mudar o pai) tendo filhos
                IFNULL(MAX(CASE
                    WHEN ? IS NOT NULL 
                    AND (
                        -- Cenário A: Era principal (null) e tentou virar subcategoria (not null)
                        (? IS NOT NULL AND c.categoria_receita_id_categoria_receita IS NULL)
                        OR
                        -- Cenário B: Mudou o ID do pai atual para outro pai diferente
                        (? IS NOT NULL AND c.categoria_receita_id_categoria_receita <> ?)
                    )
                    AND (SELECT COUNT(*) 
                           FROM tb_categoria_receita 
                           WHERE categoria_receita_id_categoria_receita = ?) > 0
                    THEN 1 ELSE 0
                END), 0) AS bloq_exclusao_filhos
                
                FROM tb_categoria_receita as c';


        if ($alteracao) {
            $sql .= ' WHERE c.id_categoria_receita <> ?';
        }
        return $sql;
    }

    public static function VERIFICAR_EXCLUIR_CATEGORIA_RECEITA()
    {
        $sql = 'SELECT id_categoria_receita, nome_categoria_receita 
                  FROM tb_categoria_receita 
                  WHERE categoria_receita_id_categoria_receita = ?';

        return $sql;
    }

    public static function DETALHAR_COR_CATEGORIA_RECEITA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item

                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_TIPO_CATEGORIA_RECEITA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_STATUS_CATEGORIA_RECEITA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_SUPERIOR_CATEGORIA_RECEITA()
    {
        $sql = "SELECT id_categoria_receita,
                       categoria_receita_id_categoria_receita,
                       nome_categoria_receita

                  FROM tb_categoria_receita
                 WHERE categoria_receita_id_categoria_receita IS NULL";

        return $sql;
    }

    //#endregion


    //#region MOVIMENTACAO_FINANCEIRA

    // ------- MOV_FINANCEIRA

    public static function INSERIR_EM_ABERTO_MOV_FINANCEIRA()
    {
        $sql = "INSERT INTO tb_mov_financeira

                            (usuario_id_mov_financeira,
                            
                            conta_id_mov_financeira,
                            tipo_movimentacao_id_mov_financeiro,
                            categoria_despesa_id_mov_financeira,
                            categoria_receita_id_mov_financeira,
                            paciente_id_mov_financeira,
                            pessoa_id_mov_financeira,
                            descricao_mov_financeira,
                            valor_mov_financeira,
                            valor_desconto_mov_financeira,
                            valor_liquido_mov_financeira,
                            data_emissao_mov_financeira,
                            data_vencimento_mov_financeira,
                            conciliacao_mov_financeira)

                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_MOV_FINANCEIRA()
    {
        $sql = "UPDATE tb_mov_financeira

                   SET conta_id_mov_financeira = ?,
                       tipo_movimentacao_id_mov_financeiro = ?,
                       categoria_despesa_id_mov_financeira = ?,
                       categoria_receita_id_mov_financeira = ?,
                       paciente_id_mov_financeira = ?,
                       pessoa_id_mov_financeira = ?,
                       descricao_mov_financeira = ?,
                       data_vencimento_mov_financeira = ?
                       
                 WHERE id_mov_financeira = ?";

        return $sql;
    }

    public static function CARREGAR_MOV_FINANCEIRA()
    {
        $sql = "SELECT 
                    tmf.id_mov_financeira,
                    tmf.usuario_id_mov_financeira,
                    
                    tmf.conta_id_mov_financeira,
                    tmf.tipo_movimentacao_id_mov_financeiro,
                    tmf.forma_pagamento_id_mov_financeira,
                    tmf.categoria_despesa_id_mov_financeira,
                    tmf.categoria_receita_id_mov_financeira,
                    tmf.paciente_id_mov_financeira,
                    tmf.pessoa_id_mov_financeira,
                    tmf.descricao_mov_financeira,
                    tmf.valor_mov_financeira,
                    tmf.valor_desconto_mov_financeira,
                    tmf.valor_liquido_mov_financeira,
                    tmf.data_emissao_mov_financeira,
                    tmf.data_vencimento_mov_financeira,
                    tmf.data_pagamento_mov_financeira,

                    tmf.usuario_cancelamento_id_mov_financeira,
                    tmf.data_cancelamento_mov_financeira,
                    tmf.motivo_cancelamento_mov_financeira,

                    tmf.usuario_estorno_id_mov_financeira,
                    tmf.data_estorno_mov_financeira,
                    tmf.motivo_estorno_mov_financeira,

                    tmf.conciliacao_mov_financeira,
                    tmf.usuario_conciliacao_mov_financeira,
                    
                    tmf.usuario_pagamento_id_mov_financeira,

                    cd.centro_custos_id_categoria_despesa AS centro_custos_mov,

                    -- === STATUS ===
                    CASE
                        WHEN tmf.data_cancelamento_mov_financeira IS NOT NULL THEN 'Cancelado'
                        WHEN tmf.data_pagamento_mov_financeira IS NOT NULL THEN 'Pago'
                        WHEN tmf.data_vencimento_mov_financeira < CURDATE() THEN 'Vencido'
                        ELSE 'Em Aberto'
                    END AS status_pagamento_descricao,

                    -- === STATUS ===
                    CASE  
                        WHEN tmf.data_cancelamento_mov_financeira IS NOT NULL THEN 4 -- Cancelado
                        WHEN tmf.data_pagamento_mov_financeira IS NOT NULL THEN 2 -- Pago
                        WHEN tmf.data_vencimento_mov_financeira < CURDATE() THEN 3 -- Vencido
                        ELSE 1 -- Em Aberto
                    END AS status_pagamento,
                    -- =============================

                    -- Dados da Categoria Receita (Filho e Pai) + Cores
                    cr.nome_categoria_receita,
                    cr_pai.nome_categoria_receita AS nome_categoria_receita_pai,
                    cr.cor_categoria_receita_id_categoria_receita AS id_cor_categoria_receita,
                    di_cr.descricao_dominio_item AS codigo_cor_receita,

                    -- Categoria Despesa (Filho e Pai) + Cores
                    cd.nome_categoria_despesa,
                    cd_pai.nome_categoria_despesa AS nome_categoria_despesa_pai,
                    cd.cor_categoria_despesa_id_categoria_despesa AS id_cor_categoria_despesa,
                    di_cd.descricao_dominio_item AS codigo_cor_despesa,

                    u_pag.nome_usuario  AS nome_usuario_baixa,
                    u_canc.nome_usuario AS nome_usuario_cancelamento,
                    u_est.nome_usuario  AS nome_usuario_estorno,

                    -- tipo movimentação
                    tipo_mov.valor_dominio_item AS tipo_movimentacao,
                    
                    -- forma pg movimentação
                    forma_pg_mov.valor_dominio_item AS forma_pg_movimentacao,
                    
                    -- Descrições e Nomes Relacionados
                    u.nome_usuario,
                    cc.nome_centro_custos,
                    c.nome_conta,
                    p.nome_pessoa,

                    -- NOME DO PACIENTE (Buscado via tb_paciente -> tb_pessoa)
                    p_paciente.nome_pessoa AS nome_paciente
                    
                FROM tb_mov_financeira AS tmf

                -- Self Join na tb_categoria_receita para buscar o pai
                LEFT JOIN tb_categoria_receita AS cr 
                    ON tmf.categoria_receita_id_mov_financeira = cr.id_categoria_receita
                LEFT JOIN tb_categoria_receita AS cr_pai 
                    ON cr.categoria_receita_id_categoria_receita = cr_pai.id_categoria_receita

                -- Self Join na tb_categoria_despesa
                LEFT JOIN tb_categoria_despesa AS cd 
                    ON tmf.categoria_despesa_id_mov_financeira = cd.id_categoria_despesa
                LEFT JOIN tb_categoria_despesa AS cd_pai 
                    ON cd.categoria_despesa_id_categoria_despesa = cd_pai.id_categoria_despesa

                -- Joins para buscar as cores na tb_dominio_item
                LEFT JOIN tb_dominio_item AS di_cr 
                    ON cr.cor_categoria_receita_id_categoria_receita = di_cr.id_dominio_item
                LEFT JOIN tb_dominio_item AS di_cd 
                    ON cd.cor_categoria_despesa_id_categoria_despesa = di_cd.id_dominio_item

                -- Joins para buscar os tipos na tb_dominio_item
                LEFT JOIN tb_dominio_item AS tipo_mov 
                    ON tmf.tipo_movimentacao_id_mov_financeiro = tipo_mov.id_dominio_item
                

                -- Joins para buscar os tipos na tb_dominio_item
                LEFT JOIN tb_dominio_item AS forma_pg_mov 
                    ON tmf.forma_pagamento_id_mov_financeira = forma_pg_mov.id_dominio_item
                

                -- Joins das tabelas complementares
                LEFT JOIN tb_usuario AS u 
                    ON tmf.usuario_id_mov_financeira = u.id_usuario

                LEFT JOIN tb_centro_custos AS cc 
                    ON cd.centro_custos_id_categoria_despesa = cc.id_centro_custos

                LEFT JOIN tb_conta AS c 
                    ON tmf.conta_id_mov_financeira = c.id_conta

                LEFT JOIN tb_pessoa AS p 
                    ON tmf.pessoa_id_mov_financeira = p.id_pessoa
                
                -- joins paciente:
                LEFT JOIN tb_paciente AS pac 
                    ON tmf.paciente_id_mov_financeira = pac.pessoa_id_paciente
                LEFT JOIN tb_pessoa AS p_paciente 
                    ON pac.pessoa_id_paciente = p_paciente.id_pessoa
                    
                -- joins modal visualizar (ações de usuarios)
                LEFT JOIN tb_usuario AS u_pag 
                    ON tmf.usuario_pagamento_id_mov_financeira = u_pag.id_usuario

                LEFT JOIN tb_usuario AS u_canc 
                    ON tmf.usuario_cancelamento_id_mov_financeira = u_canc.id_usuario

                LEFT JOIN tb_usuario AS u_est 
                    ON tmf.usuario_estorno_id_mov_financeira = u_est.id_usuario

                WHERE NOT EXISTS (
                    SELECT 1 
                    FROM tb_cobranca_paciente cp 
                    WHERE cp.mov_financeira_id_cobranca_paciente = tmf.id_mov_financeira)";

        return $sql;
    }

    public static function EXCLUIR_MOV_FINANCEIRA()
    {

        $sql = "DELETE FROM tb_mov_financeira
                      WHERE id_mov_fianceira = ?";

        return $sql;
    }

    //---conciliação e fechamento de periodo

    public static function ALTERAR_STATUS_CONCILIACAO_MOV_FINANCEIRA(): string
    {
        $sql = 'UPDATE tb_mov_financeira 
                   SET conciliacao_mov_financeira = ?,
                       usuario_conciliacao_mov_financeira = ?
                 WHERE id_mov_financeira = ?';
        return $sql;
    }


    //---cancelamento

    public static function CANCELAMENTO_MOV_FINANCEIRA()
    {
        $sql = "UPDATE tb_mov_financeira
                    SET data_cancelamento_mov_financeira = ?,
                        motivo_cancelamento_mov_financeira = ?,
                        usuario_cancelamento_id_mov_financeira = ?
                  WHERE id_mov_financeira = ?";

        return $sql;
    }

    //---restaurar mov fin

    public static function RESTAURAR_MOV_FINANCEIRA()
    {
        $sql = "UPDATE tb_mov_financeira
                    SET data_cancelamento_mov_financeira = ?,
                        motivo_cancelamento_mov_financeira = ?,
                        usuario_cancelamento_id_mov_financeira = ?
                  WHERE id_mov_financeira = ?";

        return $sql;
    }

    //---baixa

    public static function BAIXA_MOV_FINANCEIRA()
    {
        $sql =  "UPDATE tb_mov_financeira

                    SET usuario_pagamento_id_mov_financeira = ?, 
                        data_pagamento_mov_financeira = ?, 
                        forma_pagamento_id_mov_financeira = ?

                WHERE id_mov_financeira = ?";

        return $sql;
    }

    //---estorno

    public static function CADASTRAR_ESTORNO_MOV_FINANCEIRA()
    {
        $sql = "UPDATE tb_mov_financeira

                    SET data_pagamento_mov_financeira = ?,
                        forma_pagamento_id_mov_financeira = ?,
                        motivo_estorno_mov_financeira = ?,
                        data_estorno_mov_financeira = ?,
                        usuario_estorno_id_mov_financeira = ?

                    WHERE id_mov_financeira = ?";

        return $sql;
    }


    //---filtrar
    public static function FILTRAR_MOV_FINANCEIRA($rangeEmissao, $statusMovFinanceira)
    {
        $sql = "SELECT 
                    tmf.id_mov_financeira,
                    tmf.usuario_id_mov_financeira,
                   
                    tmf.conta_id_mov_financeira,
                    tmf.tipo_movimentacao_id_mov_financeiro,
                    tmf.forma_pagamento_id_mov_financeira,
                    tmf.categoria_despesa_id_mov_financeira,
                    tmf.categoria_receita_id_mov_financeira,
                    tmf.paciente_id_mov_financeira,
                    tmf.pessoa_id_mov_financeira,
                    tmf.descricao_mov_financeira,
                    tmf.valor_mov_financeira,
                    tmf.valor_desconto_mov_financeira,
                    tmf.valor_liquido_mov_financeira,
                    tmf.data_emissao_mov_financeira,
                    tmf.data_vencimento_mov_financeira,
                    tmf.data_pagamento_mov_financeira,

                    tmf.usuario_cancelamento_id_mov_financeira,
                    tmf.data_cancelamento_mov_financeira,
                    tmf.motivo_cancelamento_mov_financeira,

                    tmf.usuario_estorno_id_mov_financeira,
                    tmf.data_estorno_mov_financeira,
                    tmf.motivo_estorno_mov_financeira,

                    tmf.conciliacao_mov_financeira,
                    tmf.usuario_conciliacao_mov_financeira,

                    cd.centro_custos_id_categoria_despesa AS centro_custos_mov,
                    
                    -- === STATUS ===
                    CASE
                        WHEN tmf.data_cancelamento_mov_financeira IS NOT NULL THEN 'Cancelado'
                        WHEN tmf.data_pagamento_mov_financeira IS NOT NULL THEN 'Pago'
                        WHEN tmf.data_vencimento_mov_financeira < CURDATE() THEN 'Vencido'
                        ELSE 'Em Aberto'
                    END AS status_pagamento_descricao,

                    -- === STATUS ===
                    CASE  
                        WHEN tmf.data_cancelamento_mov_financeira IS NOT NULL THEN 4 -- Cancelado
                        WHEN tmf.data_pagamento_mov_financeira IS NOT NULL THEN 2 -- Pago
                        WHEN tmf.data_vencimento_mov_financeira < CURDATE() THEN 3 -- Vencido
                        ELSE 1 -- Em Aberto
                    END AS status_pagamento,
                    -- =============================

                    -- Dados da Categoria Receita (Filho e Pai) + Cores
                    cr.nome_categoria_receita,
                    cr_pai.nome_categoria_receita AS nome_categoria_receita_pai,
                    cr.cor_categoria_receita_id_categoria_receita AS id_cor_categoria_receita,
                    di_cr.descricao_dominio_item AS codigo_cor_receita,

                    -- Categoria Despesa (Filho e Pai) + Cores
                    cd.nome_categoria_despesa,
                    cd_pai.nome_categoria_despesa AS nome_categoria_despesa_pai,
                    cd.cor_categoria_despesa_id_categoria_despesa AS id_cor_categoria_despesa,
                    di_cd.descricao_dominio_item AS codigo_cor_despesa,

                    -- tipo movimentação
                    tipo_mov.valor_dominio_item AS tipo_movimentacao,
                    
                    -- Descrições e Nomes Relacionados
                    u.nome_usuario,
                    cc.nome_centro_custos,
                    c.nome_conta,
                    p.nome_pessoa,

                    -- NOME DO PACIENTE (Buscado via tb_paciente -> tb_pessoa)
                    p_paciente.nome_pessoa AS nome_paciente
                    
                FROM tb_mov_financeira AS tmf

                -- Self Join na tb_categoria_receita para buscar o pai
                LEFT JOIN tb_categoria_receita AS cr 
                    ON tmf.categoria_receita_id_mov_financeira = cr.id_categoria_receita
                LEFT JOIN tb_categoria_receita AS cr_pai 
                    ON cr.categoria_receita_id_categoria_receita = cr_pai.id_categoria_receita

                -- Self Join na tb_categoria_despesa
                LEFT JOIN tb_categoria_despesa AS cd 
                    ON tmf.categoria_despesa_id_mov_financeira = cd.id_categoria_despesa
                LEFT JOIN tb_categoria_despesa AS cd_pai 
                    ON cd.categoria_despesa_id_categoria_despesa = cd_pai.id_categoria_despesa

                -- Joins para buscar as cores na tb_dominio_item
                LEFT JOIN tb_dominio_item AS di_cr 
                    ON cr.cor_categoria_receita_id_categoria_receita = di_cr.id_dominio_item
                LEFT JOIN tb_dominio_item AS di_cd 
                    ON cd.cor_categoria_despesa_id_categoria_despesa = di_cd.id_dominio_item

                -- Joins para buscar os tipos na tb_dominio_item
                LEFT JOIN tb_dominio_item AS tipo_mov 
                    ON tmf.tipo_movimentacao_id_mov_financeiro = tipo_mov.id_dominio_item
                
                -- Joins das tabelas complementares
                LEFT JOIN tb_usuario AS u 
                    ON tmf.usuario_id_mov_financeira = u.id_usuario

                LEFT JOIN tb_centro_custos AS cc 
                    ON cd.centro_custos_id_categoria_despesa = cc.id_centro_custos

                LEFT JOIN tb_conta AS c 
                    ON tmf.conta_id_mov_financeira = c.id_conta

                LEFT JOIN tb_pessoa AS p 
                    ON tmf.pessoa_id_mov_financeira = p.id_pessoa
                
                -- joins paciente:
                LEFT JOIN tb_paciente AS pac 
                    ON tmf.paciente_id_mov_financeira = pac.pessoa_id_paciente
                LEFT JOIN tb_pessoa AS p_paciente 
                    ON pac.pessoa_id_paciente = p_paciente.id_pessoa";


        // Variável com a regra do CASE para usar no WHERE e manter o código limpo
        $regraStatus = "(CASE 
                            WHEN tmf.data_cancelamento_mov_financeira IS NOT NULL THEN 4 -- Cancelado
                            WHEN tmf.data_pagamento_mov_financeira IS NOT NULL THEN 2 -- Pago
                            WHEN tmf.data_vencimento_mov_financeira < CURDATE() THEN 3 -- Vencido
                            ELSE 1 -- Em Aberto
                        END)";

        if ($rangeEmissao && $statusMovFinanceira) {
            $sql .= " WHERE tmf.data_emissao_mov_financeira BETWEEN ? AND ?
                      AND {$regraStatus} = ?";
        } elseif ($rangeEmissao) {
            $sql .= " WHERE tmf.data_emissao_mov_financeira BETWEEN ? AND ?";
        } elseif ($statusMovFinanceira) {
            $sql .= " WHERE {$regraStatus} = ?";
        }

        return $sql;
    }

    //----------APOIO CADASTRO MOVIMENTACAO_FINANCEIRA


    /*
    public static function DETALHAR_CENTRO_CUSTOS_MOV_FINANCEIRA()
    {
        $sql = "SELECT  tcc.id_centro_custos,
                        tcc.nome_centro_custos

                    FROM tb_centro_custos as tcc";

        return $sql;
    }
    */

    public static function DETALHAR_CONTA_BANCARIA_MOV_FINANCEIRA()
    {
        $sql = "SELECT  tcbancaria.id_conta,
                        tcbancaria.nome_conta,

                        nome_tipo_conta.valor_dominio_item as nome_tipo_cc

                    FROM tb_conta as tcbancaria
                    
                    INNER JOIN tb_dominio_item as nome_tipo_conta
                    ON tcbancaria.tipo_conta_id_conta = nome_tipo_conta.id_dominio_item
                    
                    WHERE nome_tipo_conta.dominio_grupo_id_dominio_item = ?
                    AND tcbancaria.status_conta_id_conta = ?";

        return $sql;
    }

    public static function DETALHAR_TIPO_MOV_FINANCEIRA()
    {
        $sql = "SELECT tipo_mov_financeira.id_dominio_item,
                       tipo_mov_financeira.valor_dominio_item

                    FROM tb_dominio_item as tipo_mov_financeira
                    WHERE tipo_mov_financeira.dominio_grupo_id_dominio_item = ?
                    AND tipo_mov_financeira.id_dominio_item IN (?, ?)";

        return $sql;
    }

    public static function DETALHAR_TIPO_MOV_FINANCEIRA_PLANO()
    {
        $sql = "SELECT tipo_mov_financeira.id_dominio_item,
                       tipo_mov_financeira.valor_dominio_item

                    FROM tb_dominio_item as tipo_mov_financeira
                    WHERE tipo_mov_financeira.dominio_grupo_id_dominio_item = ?
                    AND tipo_mov_financeira.id_dominio_item IN (?, ?)";

        return $sql;
    }

    public static function DETALHAR_DESPESA_MOV_FINANCEIRA()
    {
        $sql = "SELECT cat_desp.id_categoria_despesa,
                        cat_desp.nome_categoria_despesa,
                        cat_desp.categoria_despesa_id_categoria_despesa,
                        cat_desp.descricao_categoria_despesa,
                        cat_desp.tipo_categoria_id_categoria_despesa,

                        tipo_cat.valor_dominio_item as nome_tipo_cat

                    FROM tb_categoria_despesa as cat_desp

                    LEFT JOIN tb_dominio_item as tipo_cat
                    ON cat_desp.tipo_categoria_id_categoria_despesa = tipo_cat.id_dominio_item
                    AND tipo_cat.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_RECEITA_MOV_FINANCEIRA()
    {
        $sql = "SELECT cat_rec.id_categoria_receita,
                        cat_rec.nome_categoria_receita,
                        cat_rec.categoria_receita_id_categoria_receita,
                        cat_rec.descricao_categoria_receita,
                        cat_rec.tipo_categoria_id_categoria_receita,

                        tipo_rec.valor_dominio_item as nome_tipo_rec

                    FROM tb_categoria_receita as cat_rec

                    LEFT JOIN tb_dominio_item as tipo_rec
                    ON cat_rec.tipo_categoria_id_categoria_receita = tipo_rec.id_dominio_item
                    AND tipo_rec.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_FORMA_PG_MOV_FINANCEIRA()
    {
        $sql = "SELECT forma_mov_financeira.id_dominio_item,
                        forma_mov_financeira.valor_dominio_item

                    FROM tb_dominio_item as forma_mov_financeira

                    WHERE forma_mov_financeira.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_PACIENTE_MOV_FINANCEIRA()
    {
        $sql = "SELECT 
                        tpc.pessoa_id_paciente,
                        tp.nome_pessoa

                    FROM 
                        tb_paciente as tpc

                    INNER JOIN 
                        tb_pessoa as tp 
                    ON  tpc.pessoa_id_paciente = tp.id_pessoa

                    ORDER BY 
                        tp.nome_pessoa";

        return $sql;
    }

    public static function DETALHAR_FORNECEDOR_MOV_FINANCEIRA()
    {
        $sql = "SELECT 
                        tp.id_pessoa,
                        tp.nome_pessoa
                    FROM 
                        tb_pessoa as tp
                    LEFT JOIN 
                        tb_paciente as tpc 
                    ON 
                        tp.id_pessoa = tpc.pessoa_id_paciente
                    WHERE 
                        tpc.pessoa_id_paciente IS NULL
                    ORDER BY 
                        tp.nome_pessoa";

        return $sql;
    }


    //#endregion



    //#region FECHAMENTO_FINANCEIRO

    public static function CALCULAR_CONSOLIDADO_FECHAMENTO_FINANCEIRO()
    {
        $sql = "SELECT 
                COALESCE (SUM(CASE WHEN tipo_movimentacao_id_mov_financeiro = " . MOV_ENTRADA . " THEN valor_liquido_mov_financeira ELSE 0 END), 0) AS receita_consolidado,
                COALESCE (SUM(CASE WHEN tipo_movimentacao_id_mov_financeiro = " . MOV_SAIDA . " THEN valor_liquido_mov_financeira ELSE 0 END), 0) AS despesa_consolidado
                    FROM tb_mov_financeira
                   WHERE data_pagamento_mov_financeira IS NOT NULL
                     AND conciliacao_mov_financeira = " . MOV_FINANCEIRA_CONCILIADA .
            " AND MONTH(data_pagamento_mov_financeira) = ?
                      AND YEAR(data_pagamento_mov_financeira) = ?";

        return $sql;
    }



    public static function INSERIR_FECHAMENTO_FINANCEIRO()
    {
        $sql = "INSERT INTO tb_fechamento_financeiro
                        (usuario_fechamento_id_fechamento_financeiro,
                        data_fechamento_financeiro,
                        ano_fechamento_financeiro,
                        mes_fechamento_financeiro,
                        receita_consolidado_fechamento_financeiro,
                        despesa_consolidado_fechamento_financeiro,
                        saldo_consolidado_fechamento_financeiro,
                        status_fechamento_financeiro)

                VALUES (?,?,?,?,?,?,?,?)";

        return $sql;
    }


    public static function ALTERAR_FECHAMENTO_FINANCEIRO()
    {
        // usado no refechamento (depois de reaberto): recalcula os valores e volta status pra 1
        // ano/mes saíram do SET, já que identificam o período e não mudam
        $sql =  "UPDATE tb_fechamento_financeiro

                SET usuario_fechamento_id_fechamento_financeiro = ?,
                    data_fechamento_financeiro = ?,
                    receita_consolidado_fechamento_financeiro = ?,
                    despesa_consolidado_fechamento_financeiro = ?,
                    saldo_consolidado_fechamento_financeiro = ?,
                    status_fechamento_financeiro = ?

                WHERE id_fechamento_financeiro = ?";

        return $sql;
    }


    public static function REABRIR_FECHAMENTO_FINANCEIRO()
    {
        // guard status_fechamento_financeiro = 1 no WHERE evita reabrir 2x e sobrescrever motivo/data de uma reabertura real
        $sql = "UPDATE tb_fechamento_financeiro
                SET status_fechamento_financeiro = ?,
                    data_reabertura_fechamento_financeiro = ?,
                    usuario_reabertura_id_fechamento_financeiro = ?,
                    motivo_reabertura_fechamento_financeiro = ?

                WHERE id_fechamento_financeiro = ?";

        return $sql;
    }



    public static function CARREGAR_FECHAMENTO_FINANCEIRO()
    {
        $sql = "SELECT tff.id_fechamento_financeiro,
                    tff.usuario_fechamento_id_fechamento_financeiro,
                    tff.data_fechamento_financeiro,
                    tff.ano_fechamento_financeiro,
                    tff.mes_fechamento_financeiro,
                    tff.receita_consolidado_fechamento_financeiro,
                    tff.despesa_consolidado_fechamento_financeiro,
                    tff.saldo_consolidado_fechamento_financeiro,
                    tff.status_fechamento_financeiro,
                    tff.data_reabertura_fechamento_financeiro,
                    tff.motivo_reabertura_fechamento_financeiro,

                    usuario.nome_usuario as nome_usuario,
                    d_mes.descricao_dominio_item as nome_mes,
                    d_ano.valor_dominio_item as valor_ano

            FROM tb_fechamento_financeiro as tff

            INNER JOIN tb_usuario as usuario 
            ON tff.usuario_fechamento_id_fechamento_financeiro = usuario.id_usuario

            LEFT JOIN tb_dominio_item as d_mes 
            ON d_mes.id_dominio_item = tff.mes_fechamento_financeiro

            LEFT JOIN tb_dominio_item as d_ano 
            ON d_ano.id_dominio_item = tff.ano_fechamento_financeiro

            ORDER BY CAST(d_ano.valor_dominio_item AS UNSIGNED) DESC, CAST(d_mes.valor_dominio_item AS UNSIGNED) DESC";

        return $sql;
    }

    public static function EXCLUIR_FECHAMENTO_FINANCEIRO()
    {

        $sql = "DELETE FROM tb_fechamento_financeiro
              WHERE id_fechamento_financeiro = ?";

        return $sql;
    }

    public static function FILTRAR_FECHAMENTO_FINANCEIRO()
    {
        $sql = "SELECT tff.id_fechamento_financeiro,
                    tff.usuario_fechamento_id_fechamento_financeiro,
                    tff.data_fechamento_financeiro,
                    tff.ano_fechamento_financeiro,
                    tff.mes_fechamento_financeiro,
                    tff.receita_consolidado_fechamento_financeiro,
                    tff.despesa_consolidado_fechamento_financeiro,
                    tff.saldo_consolidado_fechamento_financeiro,
                    tff.status_fechamento_financeiro,
                    tff.data_reabertura_fechamento_financeiro,
                    tff.motivo_reabertura_fechamento_financeiro,

                    usuario.nome_usuario as nome_usuario

                FROM tb_fechamento_financeiro as tff

        INNER JOIN tb_usuario as usuario 
                ON tff.usuario_fechamento_id_fechamento_financeiro = usuario.id_usuario

                WHERE tff.mes_fechamento_financeiro = ?
                AND tff.ano_fechamento_financeiro = ?";

        return $sql;
    }

    //--------- APOIO AO CADASTRO FECHAMENTO

    public static function DETALHAR_MES_FECHAMENTO_FINANCEIRO()
    {
        $sql = "SELECT mes_fechamento_financeiro.id_dominio_item,
                        mes_fechamento_financeiro.valor_dominio_item

                    FROM tb_dominio_item as mes_fechamento_financeiro

                    WHERE mes_fechamento_financeiro.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_ANO_FECHAMENTO_FINANCEIRO()
    {
        $sql = "SELECT ano_fechamento_financeiro.id_dominio_item,
                        ano_fechamento_financeiro.valor_dominio_item

                    FROM tb_dominio_item as ano_fechamento_financeiro

                    WHERE ano_fechamento_financeiro.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }


    public static function VERIFICAR_MES_FECHADO()
    {
        $sql = "SELECT id_fechamento_financeiro 
              FROM tb_fechamento_financeiro 
             WHERE mes_fechamento_financeiro = ? 
               AND ano_fechamento_financeiro = ?
               AND status_fechamento_financeiro = 1";
        return $sql;
    }


    public static function BUSCAR_ID_FECHAMENTO_POR_PERIODO()
    {
        $sql = "SELECT id_fechamento_financeiro
              FROM tb_fechamento_financeiro
             WHERE mes_fechamento_financeiro = ?
               AND ano_fechamento_financeiro = ?";
        return $sql;
    }


    public static function BUSCAR_RESUMO_FECHAMENTO_FINANCEIRO()
    {
        // bind: 1 => id_mes (ex: 132) | 2 => id_ano (ex: 139)
        $sql = "SELECT
                COALESCE(SUM(CASE WHEN tipo_movimentacao_id_mov_financeiro = " . MOV_ENTRADA . "
                    AND data_pagamento_mov_financeira IS NOT NULL
                    AND MONTH(data_pagamento_mov_financeira) = d_mes.valor_dominio_item
                    AND YEAR(data_pagamento_mov_financeira) = d_ano.valor_dominio_item
                    THEN valor_liquido_mov_financeira ELSE 0 END), 0) AS total_receitas,

                COALESCE(SUM(CASE WHEN tipo_movimentacao_id_mov_financeiro = " . MOV_SAIDA . "
                    AND data_pagamento_mov_financeira IS NOT NULL
                    AND MONTH(data_pagamento_mov_financeira) = d_mes.valor_dominio_item
                    AND YEAR(data_pagamento_mov_financeira) = d_ano.valor_dominio_item
                    THEN valor_liquido_mov_financeira ELSE 0 END), 0) AS total_despesas,

                COALESCE(SUM(CASE WHEN data_pagamento_mov_financeira IS NOT NULL
                    AND conciliacao_mov_financeira = " . MOV_FINANCEIRA_NAO_CONCILIADA . "
                    AND MONTH(data_pagamento_mov_financeira) = d_mes.valor_dominio_item
                    AND YEAR(data_pagamento_mov_financeira) = d_ano.valor_dominio_item
                    THEN 1 ELSE 0 END), 0) AS qtd_pagos_nao_conciliados,

                COALESCE(SUM(CASE WHEN data_pagamento_mov_financeira IS NULL
                    AND MONTH(data_vencimento_mov_financeira) = d_mes.valor_dominio_item
                    AND YEAR(data_vencimento_mov_financeira) = d_ano.valor_dominio_item
                    THEN 1 ELSE 0 END), 0) AS qtd_em_aberto

                FROM tb_mov_financeira

                LEFT JOIN tb_dominio_item AS d_mes 
                        ON d_mes.id_dominio_item = ?

                LEFT JOIN tb_dominio_item AS d_ano 
                        ON d_ano.id_dominio_item = ?

                WHERE (MONTH(data_pagamento_mov_financeira) = d_mes.valor_dominio_item
                       AND YEAR(data_pagamento_mov_financeira) = d_ano.valor_dominio_item)

                   OR (data_pagamento_mov_financeira IS NULL 
                       AND MONTH(data_vencimento_mov_financeira) = d_mes.valor_dominio_item
                       AND YEAR(data_vencimento_mov_financeira) = d_ano.valor_dominio_item)";

        return $sql;
    }

    public static function VERIFICAR_EDICAO_MOV_FINANCEIRA()
    {
        $sql = "SELECT 
                CASE 
                    WHEN mf.data_cancelamento_mov_financeira IS NOT NULL 
                    THEN 1 ELSE 0
                END AS is_cancelado,

                CASE 
                    WHEN mf.data_pagamento_mov_financeira IS NOT NULL 
                    THEN 1 ELSE 0 
                END AS is_pago,

                CASE 
                    WHEN cp.plano_id_cobranca_paciente IS NOT NULL AND EXISTS (
                        SELECT 1 FROM tb_plano_financeiro as pf_filho 
                        WHERE pf_filho.plano_financeiro_id_plano_financeiro = cp.plano_id_cobranca_paciente
                    ) THEN 1 ELSE 0 
                END AS plano_renegociado,

                CASE 
                    WHEN EXISTS (
                        SELECT 1 FROM tb_fechamento_financeiro as ff 
                        INNER JOIN tb_dominio_item as dom_ano 
                                ON ff.ano_fechamento_financeiro = dom_ano.id_dominio_item

                        INNER JOIN tb_dominio_item as dom_mes 
                                ON ff.mes_fechamento_financeiro = dom_mes.id_dominio_item

                        WHERE ff.status_fechamento_financeiro = 1
                          AND LAST_DAY(STR_TO_DATE(CONCAT(dom_ano.valor_dominio_item, '-', dom_mes.valor_dominio_item, '-01'), '%Y-%c-%d')) >= DATE(mf.data_vencimento_mov_financeira)
                    ) THEN 1 ELSE 0
                END AS periodo_fechado,

                -- PERMISSÃO PARA CONCILIAÇÃO / EDIÇÃO:
                CASE 
                    WHEN mf.data_cancelamento_mov_financeira IS NULL 
                    AND NOT EXISTS (
                        SELECT 1 FROM tb_fechamento_financeiro as ff 
                        INNER JOIN tb_dominio_item as dom_ano 
                                ON ff.ano_fechamento_financeiro = dom_ano.id_dominio_item

                        INNER JOIN tb_dominio_item as dom_mes 
                                ON ff.mes_fechamento_financeiro = dom_mes.id_dominio_item

                        WHERE ff.status_fechamento_financeiro = 1
                          AND LAST_DAY(STR_TO_DATE(CONCAT(dom_ano.valor_dominio_item, '-', dom_mes.valor_dominio_item, '-01'), '%Y-%c-%d')) >= DATE(mf.data_vencimento_mov_financeira)
                    )
                    AND (
                        cp.plano_id_cobranca_paciente IS NULL 
                        OR NOT EXISTS (
                            SELECT 1 FROM tb_plano_financeiro as pf_filho
                            WHERE pf_filho.plano_financeiro_id_plano_financeiro = cp.plano_id_cobranca_paciente
                        )
                    )
                    THEN 1 ELSE 0 
                END AS pode_editar

            FROM tb_mov_financeira mf
            LEFT JOIN tb_cobranca_paciente cp ON cp.mov_financeira_id_cobranca_paciente = mf.id_mov_financeira
            WHERE mf.id_mov_financeira = ?";

        return $sql;
    }

    public static function LISTAR_LANCAMENTOS_PAGOS_NAO_CONCILIADOS()
    {
        // bind: 1 => id_dominio_item mes | 2 => id_dominio_item ano
        $sql = "SELECT mf.id_mov_financeira,
                   mf.tipo_movimentacao_id_mov_financeiro,
                   mf.descricao_mov_financeira,
                   mf.valor_liquido_mov_financeira,
                   mf.data_pagamento_mov_financeira,
                   mf.data_vencimento_mov_financeira,

                   pes.nome_pessoa AS nome_pessoa,
                   pes_pac.nome_pessoa AS nome_paciente

              FROM tb_mov_financeira AS mf

              LEFT JOIN tb_pessoa AS pes 
              ON pes.id_pessoa = mf.pessoa_id_mov_financeira

              LEFT JOIN tb_paciente AS pac 
              ON pac.pessoa_id_paciente = mf.paciente_id_mov_financeira

              LEFT JOIN tb_pessoa AS pes_pac 
              ON pes_pac.id_pessoa = pac.pessoa_id_paciente -- confere o nome dessa coluna em tb_paciente

              LEFT JOIN tb_dominio_item AS d_mes 
              ON d_mes.id_dominio_item = ?

              LEFT JOIN tb_dominio_item AS d_ano 
              ON d_ano.id_dominio_item = ?

             WHERE mf.data_pagamento_mov_financeira IS NOT NULL
               AND mf.conciliacao_mov_financeira = " . MOV_FINANCEIRA_NAO_CONCILIADA . "
               AND MONTH(mf.data_pagamento_mov_financeira) = d_mes.valor_dominio_item
               AND YEAR(mf.data_pagamento_mov_financeira) = d_ano.valor_dominio_item

          ORDER BY mf.data_pagamento_mov_financeira DESC";

        return $sql;
    }

    public static function LISTAR_TITULOS_EM_ABERTO_VENCIDOS()
    {
        // bind: 1 => id_dominio_item mes | 2 => id_dominio_item ano
        $sql = "SELECT mf.id_mov_financeira,
                   mf.tipo_movimentacao_id_mov_financeiro,
                   mf.descricao_mov_financeira,
                   mf.valor_liquido_mov_financeira,
                   mf.data_vencimento_mov_financeira,

                   pes.nome_pessoa AS nome_pessoa,
                   pes_pac.nome_pessoa AS nome_paciente
              
              FROM tb_mov_financeira AS mf

              LEFT JOIN tb_pessoa AS pes 
              ON pes.id_pessoa = mf.pessoa_id_mov_financeira

              LEFT JOIN tb_paciente AS pac 
              ON pac.pessoa_id_paciente = mf.paciente_id_mov_financeira

              LEFT JOIN tb_pessoa AS pes_pac 
              ON pes_pac.id_pessoa = pac.pessoa_id_paciente -- confere o nome dessa coluna em tb_paciente

              LEFT JOIN tb_dominio_item AS d_mes 
              ON d_mes.id_dominio_item = ?

              LEFT JOIN tb_dominio_item AS d_ano 
              ON d_ano.id_dominio_item = ?

             WHERE mf.data_pagamento_mov_financeira IS NULL
               AND MONTH(mf.data_vencimento_mov_financeira) = d_mes.valor_dominio_item
               AND YEAR(mf.data_vencimento_mov_financeira) = d_ano.valor_dominio_item

          ORDER BY mf.data_vencimento_mov_financeira ASC";

        return $sql;
    }

    /*
    public static function DETALHAR_TIPO_CONTA_BANCARIA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_STATUS_CONTA_BANCARIA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    // Preciso poder cadastrar mesmo nome para tipos diferentes de conta, porém os nomes devem ser diferentes para um tipo já vinculado a esse nome
    public static function VERIFICAR_NOME_CONTA_BANCARIA()
    {
        $sql = "SELECT count(nome_conta) as nome
        
                  FROM tb_conta

                 WHERE nome_conta = ?

                   AND tipo_conta_id_conta = ?";

        return $sql;
    }*/




    //#region PLANO_FINANCEIRO

    public static function INSERIR_PLANO_FINANCEIRO()
    {
        $sql = "INSERT INTO tb_plano_financeiro

                            (paciente_id_plano_financeiro,
                            usuario_id_plano_financeiro,
                            plano_financeiro_id_plano_financeiro,
                            descricao_plano_financeiro,
                            valor_total_plano_financeiro,
                            valor_desconto_plano_financeiro,
                            valor_liquido_plano_financeiro,
                            qtd_parcelas_plano_financeiro,
                            data_criacao_plano_financeiro,
                            data_inicio_plano_financeiro,
                            data_fim_plano_financeiro)

                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }

    public static function INSERIR_MOV_FIN_PLANO_FINANCEIRO()
    {
        $sql = "INSERT INTO tb_mov_financeira (

                        usuario_id_mov_financeira,
                        paciente_id_mov_financeira,
                        pessoa_id_mov_financeira,
                        conta_id_mov_financeira,
                        descricao_mov_financeira,
                        valor_mov_financeira,
                        valor_desconto_mov_financeira,
                        valor_liquido_mov_financeira,
                        data_emissao_mov_financeira,
                        data_vencimento_mov_financeira,
                        tipo_movimentacao_id_mov_financeiro,
                        categoria_receita_id_mov_financeira,
                        categoria_despesa_id_mov_financeira,
                        conciliacao_mov_financeira)

                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }


    public static function INSERIR_COBRANCA_PACIENTE_PLANO_FINANCEIRO()
    {
        $sql = "INSERT INTO tb_cobranca_paciente (

                            plano_id_cobranca_paciente,
                            usuario_id_cobranca_paciente,
                            mov_financeira_id_cobranca_paciente,
                            valor_cobranca_paciente)

                    VALUES (?, ?, ?, ?)";

        return $sql;
    }



    //------ LISTAGEM DE PLANOS (por paciente e/ou geral)

    public static function CARREGAR_AGRUPADO_PLANO_FINANCEIRO()
    {
        $sql = "SELECT
                        pf.id_plano_financeiro,
                        pf.descricao_plano_financeiro,
                        pf.valor_total_plano_financeiro,
                        pf.valor_desconto_plano_financeiro,
                        pf.valor_liquido_plano_financeiro,
                        pf.qtd_parcelas_plano,
                        pf.data_inicio_plano_financeiro,

                        pes.nome_pessoa AS nome_paciente,
                        filho.id_plano_financeiro AS plano_renegociado_para,
                        pf.plano_financeiro_id_plano_financeiro AS plano_origem_id,
                        SUM(
                            CASE WHEN mf.data_pagamento_mov_financeira IS NULL
                                AND mf.data_cancelamento_mov_financeira IS NULL
                                AND mf.data_estorno_mov_financeira IS NULL
                                THEN mf.valor_liquido_mov_financeira ELSE 0 END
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
                            ON pac.pessoa_id_paciente = pf.paciente_id_plano_financeiro
                            
                    INNER JOIN tb_pessoa as pes
                            ON pes.id_pessoa = pac.pessoa_id_paciente

                    INNER JOIN tb_cobranca_paciente cp
                            ON cp.plano_id_cobranca_paciente = pf.id_plano_financeiro

                    INNER JOIN tb_mov_financeira mf
                            ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente

                    LEFT JOIN tb_plano_financeiro filho
                            ON filho.plano_financeiro_id_plano_financeiro = pf.id_plano_financeiro
                    
                    GROUP BY pf.id_plano_financeiro
                    ORDER BY pf.data_criacao_plano_financeiro DESC";

        return $sql;
    }

    public static function CARREGAR_DETALHADO_MOV_PLANO_FINANCEIRO()
    {
        $sql = "SELECT
            -- Plano
            pf.id_plano_financeiro,
            pf.descricao_plano_financeiro,
            pf.valor_total_plano_financeiro,
            pf.valor_desconto_plano_financeiro,
            pf.valor_liquido_plano_financeiro,
            pf.qtd_parcelas_plano_financeiro,
            pf.data_inicio_plano_financeiro,
            pf.data_criacao_plano_financeiro,
            pf.plano_financeiro_id_plano_financeiro AS plano_origem_id,

            -- Paciente
            pac.pessoa_id_paciente  AS id_paciente,
            pes.nome_pessoa AS nome_paciente,

            -- Renegociação
            filho.id_plano_financeiro AS plano_renegociado_para,

            -- INDICADORES CONSOLIDADOS DO PLANO
            SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NOT NULL AND mf.data_cancelamento_mov_financeira IS NULL THEN mf.valor_liquido_mov_financeira ELSE 0 END) 
                OVER (PARTITION BY pf.id_plano_financeiro) AS total_pago_plano,

            SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NULL AND mf.data_cancelamento_mov_financeira IS NULL THEN mf.valor_liquido_mov_financeira ELSE 0 END) 
                OVER (PARTITION BY pf.id_plano_financeiro) AS saldo_devedor_plano,

            COUNT(CASE WHEN mf.data_pagamento_mov_financeira IS NULL AND mf.data_cancelamento_mov_financeira IS NULL THEN 1 END) 
                OVER (PARTITION BY pf.id_plano_financeiro) AS qtd_parcelas_abertas,

            COUNT(CASE WHEN mf.data_pagamento_mov_financeira IS NOT NULL AND mf.data_cancelamento_mov_financeira IS NULL THEN 1 END) 
                OVER (PARTITION BY pf.id_plano_financeiro) AS qtd_parcelas_pagas,
            
            COUNT(CASE WHEN mf.data_cancelamento_mov_financeira IS NOT NULL THEN 1 END) 
                OVER (PARTITION BY pf.id_plano_financeiro) AS qtd_parcelas_canceladas,
            
            MIN(CASE WHEN mf.data_pagamento_mov_financeira IS NULL AND mf.data_cancelamento_mov_financeira IS NULL 
                THEN mf.data_vencimento_mov_financeira END)
                OVER (PARTITION BY pf.id_plano_financeiro) AS proxima_data_vencimento_aberto,

            FIRST_VALUE(mf.conta_id_mov_financeira) OVER (
                PARTITION BY pf.id_plano_financeiro 
                ORDER BY CASE WHEN mf.data_pagamento_mov_financeira IS NULL 
                                AND mf.data_cancelamento_mov_financeira IS NULL THEN 0 ELSE 1 END,
                        mf.data_vencimento_mov_financeira ASC
            ) AS conta_id_proximo_aberto,

            FIRST_VALUE(mf.pessoa_id_mov_financeira) OVER (
                PARTITION BY pf.id_plano_financeiro 
                ORDER BY CASE WHEN mf.data_pagamento_mov_financeira IS NULL 
                                AND mf.data_cancelamento_mov_financeira IS NULL THEN 0 ELSE 1 END,
                        mf.data_vencimento_mov_financeira ASC
            ) AS pessoa_id_proximo_aberto,

            -- Parcela (cobrança)
            cp.id_cobranca_paciente,

            -- Movimentação vinculada à parcela
            mf.id_mov_financeira,
            mf.valor_liquido_mov_financeira,
            mf.data_emissao_mov_financeira,
            mf.data_vencimento_mov_financeira,
            mf.data_pagamento_mov_financeira,
            mf.data_cancelamento_mov_financeira,
            mf.motivo_cancelamento_mov_financeira, 
            mf.data_estorno_mov_financeira,
            mf.motivo_estorno_mov_financeira,   
            mf.categoria_receita_id_mov_financeira,
            
            mf.pessoa_id_mov_financeira,
            mf.forma_pagamento_id_mov_financeira,
            mf.usuario_pagamento_id_mov_financeira,
            mf.conta_id_mov_financeira,
            mf.tipo_movimentacao_id_mov_financeiro,
            mf.descricao_mov_financeira,
            mf.conciliacao_mov_financeira,

            -- === CAMPOS DECODIFICADOS ===
            tipo_mov.valor_dominio_item AS tipo_movimentacao,
            forma_pg_mov.valor_dominio_item AS forma_pg_movimentacao,
            p.nome_pessoa,
            cat_rec.nome_categoria_receita AS nome_categoria_receita,
            cta.nome_conta AS nome_conta,
            cc.nome_centro_custos AS nome_centro_custos,
            usr.nome_usuario AS nome_usuario,              -- ALIAS normalizado
            usr.nome_usuario AS nome_usuario_lancamento,   -- Mantido para retrocompatibilidade

            mf.usuario_cancelamento_id_mov_financeira,
            mf.usuario_estorno_id_mov_financeira,

            usr_pag.nome_usuario  AS nome_usuario_baixa,
            usr_canc.nome_usuario AS nome_usuario_cancelamento,
            usr_est.nome_usuario  AS nome_usuario_estorno,

            cd.centro_custos_id_categoria_despesa AS centro_custos_mov,

            -- Status individual da parcela
            CASE
                WHEN mf.data_cancelamento_mov_financeira IS NOT NULL THEN 'Cancelado'
                WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 'Pago'
                WHEN mf.data_vencimento_mov_financeira < CURDATE() THEN 'Vencido'
                ELSE 'Em Aberto'
            END AS status_parcela,

            CASE
                WHEN mf.data_cancelamento_mov_financeira IS NOT NULL THEN 'Cancelado'
                WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 'Pago'
                WHEN mf.data_vencimento_mov_financeira < CURDATE() THEN 'Vencido'
                ELSE 'Em Aberto'
            END AS status_pagamento_descricao

            FROM tb_plano_financeiro pf

            INNER JOIN tb_paciente as pac
                    ON pac.pessoa_id_paciente = pf.paciente_id_plano_financeiro

            INNER JOIN tb_pessoa as pes
                    ON pes.id_pessoa = pac.pessoa_id_paciente

            INNER JOIN tb_cobranca_paciente as cp
                    ON cp.plano_id_cobranca_paciente = pf.id_plano_financeiro

            INNER JOIN tb_mov_financeira as mf
                    ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente

            LEFT JOIN tb_plano_financeiro as filho
                    ON filho.plano_financeiro_id_plano_financeiro = pf.id_plano_financeiro

            LEFT JOIN tb_dominio_item AS tipo_mov 
                    ON mf.tipo_movimentacao_id_mov_financeiro = tipo_mov.id_dominio_item

            LEFT JOIN tb_dominio_item AS forma_pg_mov 
                    ON mf.forma_pagamento_id_mov_financeira = forma_pg_mov.id_dominio_item

            LEFT JOIN tb_pessoa AS p 
                    ON mf.pessoa_id_mov_financeira = p.id_pessoa

            LEFT JOIN tb_categoria_receita AS cat_rec
                    ON mf.categoria_receita_id_mov_financeira = cat_rec.id_categoria_receita

            LEFT JOIN tb_conta AS cta
                    ON mf.conta_id_mov_financeira = cta.id_conta
            
            LEFT JOIN tb_categoria_despesa AS cd
                    ON mf.categoria_despesa_id_mov_financeira = cd.id_categoria_despesa

            LEFT JOIN tb_centro_custos AS cc
                    ON cd.centro_custos_id_categoria_despesa = cc.id_centro_custos

            LEFT JOIN tb_usuario AS usr
                    ON mf.usuario_id_mov_financeira = usr.id_usuario 

            LEFT JOIN tb_usuario AS usr_pag 
                    ON mf.usuario_pagamento_id_mov_financeira = usr_pag.id_usuario

            LEFT JOIN tb_usuario AS usr_canc 
                    ON mf.usuario_cancelamento_id_mov_financeira = usr_canc.id_usuario

            LEFT JOIN tb_usuario AS usr_est
                    ON mf.usuario_estorno_id_mov_financeira = usr_est.id_usuario   
            

            ORDER BY pf.data_criacao_plano_financeiro DESC, mf.data_vencimento_mov_financeira ASC";

        return $sql;
    }

    /*
    public static function CARREGAR_DETALHADO_MOV_PLANO_FINANCEIRO()
    {
        $sql = "SELECT
            -- Plano
            pf.id_plano_financeiro,
            pf.descricao_plano_financeiro,
            pf.valor_total_plano_financeiro,
            pf.valor_desconto_plano_financeiro,
            pf.valor_liquido_plano_financeiro,
            pf.qtd_parcelas_plano_financeiro,
            pf.data_inicio_plano_financeiro,
            pf.data_criacao_plano_financeiro,
            pf.plano_financeiro_id_plano_financeiro AS plano_origem_id,

            -- Paciente
            pac.pessoa_id_paciente  AS id_paciente,
            pes.nome_pessoa AS nome_paciente,

            -- Renegociação
            filho.id_plano_financeiro AS plano_renegociado_para,

            -- INDICADORES CONSOLIDADOS DO PLANO (via subquery compatível)
            COALESCE(totais.total_pago_plano, 0) AS total_pago_plano,
            COALESCE(totais.saldo_devedor_plano, 0) AS saldo_devedor_plano,
            COALESCE(totais.qtd_parcelas_abertas, 0) AS qtd_parcelas_abertas,
            COALESCE(totais.qtd_parcelas_pagas, 0) AS qtd_parcelas_pagas,
            COALESCE(totais.qtd_parcelas_canceladas, 0) AS qtd_parcelas_canceladas,
            totais.proxima_data_vencimento_aberto,
            totais.conta_id_proximo_aberto,
            totais.pessoa_id_proximo_aberto,

            -- Parcela (cobrança)
            cp.id_cobranca_paciente,

            -- Movimentação vinculada à parcela
            mf.id_mov_financeira,
            mf.valor_liquido_mov_financeira,
            mf.data_emissao_mov_financeira,
            mf.data_vencimento_mov_financeira,
            mf.data_pagamento_mov_financeira,
            mf.data_cancelamento_mov_financeira,
            mf.motivo_cancelamento_mov_financeira, 
            mf.data_estorno_mov_financeira,
            mf.motivo_estorno_mov_financeira,   
            mf.categoria_receita_id_mov_financeira,
            
            mf.pessoa_id_mov_financeira,
            mf.forma_pagamento_id_mov_financeira,
            mf.usuario_pagamento_id_mov_financeira,
            mf.conta_id_mov_financeira,
            mf.tipo_movimentacao_id_mov_financeiro,
            mf.descricao_mov_financeira,
            mf.conciliacao_mov_financeira,

            -- === CAMPOS DECODIFICADOS ===
            tipo_mov.valor_dominio_item AS tipo_movimentacao,
            forma_pg_mov.valor_dominio_item AS forma_pg_movimentacao,
            p.nome_pessoa,
            cat_rec.nome_categoria_receita AS nome_categoria_receita,
            cta.nome_conta AS nome_conta,
            cc.nome_centro_custos AS nome_centro_custos,
            usr.nome_usuario AS nome_usuario,              -- ALIAS normalizado
            usr.nome_usuario AS nome_usuario_lancamento,   -- Mantido para retrocompatibilidade

            mf.usuario_cancelamento_id_mov_financeira,
            mf.usuario_estorno_id_mov_financeira,

            usr_pag.nome_usuario  AS nome_usuario_baixa,
            usr_canc.nome_usuario AS nome_usuario_cancelamento,
            usr_est.nome_usuario  AS nome_usuario_estorno,

            cd.centro_custos_id_categoria_despesa AS centro_custos_mov,

            -- Status individual da parcela
            CASE
                WHEN mf.data_cancelamento_mov_financeira IS NOT NULL THEN 'Cancelado'
                WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 'Pago'
                WHEN mf.data_vencimento_mov_financeira < CURDATE() THEN 'Vencido'
                ELSE 'Em Aberto'
            END AS status_parcela,

            CASE
                WHEN mf.data_cancelamento_mov_financeira IS NOT NULL THEN 'Cancelado'
                WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 'Pago'
                WHEN mf.data_vencimento_mov_financeira < CURDATE() THEN 'Vencido'
                ELSE 'Em Aberto'
            END AS status_pagamento_descricao

            FROM tb_plano_financeiro pf

            INNER JOIN tb_paciente as pac
                    ON pac.pessoa_id_paciente = pf.paciente_id_plano_financeiro

            INNER JOIN tb_pessoa as pes
                    ON pes.id_pessoa = pac.pessoa_id_paciente

            INNER JOIN tb_cobranca_paciente as cp
                    ON cp.plano_id_cobranca_paciente = pf.id_plano_financeiro

            INNER JOIN tb_mov_financeira as mf
                    ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente

            LEFT JOIN tb_plano_financeiro as filho
                    ON filho.plano_financeiro_id_plano_financeiro = pf.id_plano_financeiro

            -- Subquery de consolidação dos indicadores do plano
            LEFT JOIN (
                SELECT 
                    cp_sub.plano_id_cobranca_paciente AS id_plano,
                    SUM(CASE WHEN mf_sub.data_pagamento_mov_financeira IS NOT NULL AND mf_sub.data_cancelamento_mov_financeira IS NULL THEN mf_sub.valor_liquido_mov_financeira ELSE 0 END) AS total_pago_plano,
                    SUM(CASE WHEN mf_sub.data_pagamento_mov_financeira IS NULL AND mf_sub.data_cancelamento_mov_financeira IS NULL THEN mf_sub.valor_liquido_mov_financeira ELSE 0 END) AS saldo_devedor_plano,
                    COUNT(CASE WHEN mf_sub.data_pagamento_mov_financeira IS NULL AND mf_sub.data_cancelamento_mov_financeira IS NULL THEN 1 END) AS qtd_parcelas_abertas,
                    COUNT(CASE WHEN mf_sub.data_pagamento_mov_financeira IS NOT NULL AND mf_sub.data_cancelamento_mov_financeira IS NULL THEN 1 END) AS qtd_parcelas_pagas,
                    COUNT(CASE WHEN mf_sub.data_cancelamento_mov_financeira IS NOT NULL THEN 1 END) AS qtd_parcelas_canceladas,
                    MIN(CASE WHEN mf_sub.data_pagamento_mov_financeira IS NULL AND mf_sub.data_cancelamento_mov_financeira IS NULL THEN mf_sub.data_vencimento_mov_financeira END) AS proxima_data_vencimento_aberto,
                    SUBSTRING_INDEX(GROUP_CONCAT(mf_sub.conta_id_mov_financeira ORDER BY CASE WHEN mf_sub.data_pagamento_mov_financeira IS NULL AND mf_sub.data_cancelamento_mov_financeira IS NULL THEN 0 ELSE 1 END, mf_sub.data_vencimento_mov_financeira ASC), ',', 1) AS conta_id_proximo_aberto,
                    SUBSTRING_INDEX(GROUP_CONCAT(mf_sub.pessoa_id_mov_financeira ORDER BY CASE WHEN mf_sub.data_pagamento_mov_financeira IS NULL AND mf_sub.data_cancelamento_mov_financeira IS NULL THEN 0 ELSE 1 END, mf_sub.data_vencimento_mov_financeira ASC), ',', 1) AS pessoa_id_proximo_aberto
                FROM tb_cobranca_paciente cp_sub
                INNER JOIN tb_mov_financeira mf_sub 
                        ON mf_sub.id_mov_financeira = cp_sub.mov_financeira_id_cobranca_paciente
                GROUP BY cp_sub.plano_id_cobranca_paciente
            ) AS totais ON totais.id_plano = pf.id_plano_financeiro

            LEFT JOIN tb_dominio_item AS tipo_mov 
                    ON mf.tipo_movimentacao_id_mov_financeiro = tipo_mov.id_dominio_item

            LEFT JOIN tb_dominio_item AS forma_pg_mov 
                    ON mf.forma_pagamento_id_mov_financeira = forma_pg_mov.id_dominio_item

            LEFT JOIN tb_pessoa AS p 
                    ON mf.pessoa_id_mov_financeira = p.id_pessoa

            LEFT JOIN tb_categoria_receita AS cat_rec
                    ON mf.categoria_receita_id_mov_financeira = cat_rec.id_categoria_receita

            LEFT JOIN tb_conta AS cta
                    ON mf.conta_id_mov_financeira = cta.id_conta
            
            LEFT JOIN tb_categoria_despesa AS cd
                    ON mf.categoria_despesa_id_mov_financeira = cd.id_categoria_despesa

            LEFT JOIN tb_centro_custos AS cc
                    ON cd.centro_custos_id_categoria_despesa = cc.id_centro_custos

            LEFT JOIN tb_usuario AS usr
                    ON mf.usuario_id_mov_financeira = usr.id_usuario 

            LEFT JOIN tb_usuario AS usr_pag 
                    ON mf.usuario_pagamento_id_mov_financeira = usr_pag.id_usuario

            LEFT JOIN tb_usuario AS usr_canc 
                    ON mf.usuario_cancelamento_id_mov_financeira = usr_canc.id_usuario

            LEFT JOIN tb_usuario AS usr_est
                    ON mf.usuario_estorno_id_mov_financeira = usr_est.id_usuario   

            ORDER BY pf.data_criacao_plano_financeiro DESC, mf.data_vencimento_mov_financeira ASC";

        return $sql;
    }
*/

    public static function BUSCAR_NOME_PACIENTE()
    {
        $sql = "SELECT pes.nome_pessoa AS nome_paciente
                    FROM tb_paciente pac
                    INNER JOIN tb_pessoa pes ON pes.id_pessoa = pac.pessoa_id_paciente
                    WHERE pac.pessoa_id_paciente = ?";

        return $sql;
    }

    //------DETLAHES DO PLANO

    public static function CABECALHO_DETALHE_PLANO_FINANCEIRO()
    {
        $sql = "SELECT
                        pf.*,
                        pes.nome_pessoa AS nome_paciente,
                        origem.id_plano_financeiro AS plano_origem_id,
                        origem.descricao_plano_financeiro AS plano_origem_descricao

                    FROM tb_plano_financeiro pf

                    INNER JOIN tb_paciente as pac
                            ON pac.pessoa_id_paciente = pf.paciente_id_plano_financeiro

                    INNER JOIN tb_pessoa as pes
                            ON pes.id_pessoa = pac.pessoa_id_paciente

                    LEFT JOIN tb_plano_financeiro origem
                            ON origem.id_plano_financeiro = pf.plano_financeiro_id_plano_financeiro

                    WHERE pf.id_plano_financeiro = :plano_id";

        return $sql;
    }


    public static function PARCELAS_PLANO_FINANCEIRO()
    {
        $sql = "SELECT 
                    tmf.id_mov_financeira,
                    tmf.usuario_id_mov_financeira,
                    
                    tmf.conta_id_mov_financeira,
                    tmf.tipo_movimentacao_id_mov_financeiro,
                    tmf.forma_pagamento_id_mov_financeira,
                    tmf.categoria_despesa_id_mov_financeira,
                    tmf.categoria_receita_id_mov_financeira,
                    tmf.paciente_id_mov_financeira,
                    tmf.pessoa_id_mov_financeira,
                    tmf.descricao_mov_financeira,
                    tmf.valor_mov_financeira,
                    tmf.valor_desconto_mov_financeira,
                    tmf.valor_liquido_mov_financeira,
                    tmf.data_emissao_mov_financeira,
                    tmf.data_vencimento_mov_financeira,
                    tmf.data_pagamento_mov_financeira,

                    tmf.usuario_cancelamento_id_mov_financeira,
                    tmf.data_cancelamento_mov_financeira,
                    tmf.motivo_cancelamento_mov_financeira,

                    tmf.usuario_estorno_id_mov_financeira,
                    tmf.data_estorno_mov_financeira,
                    tmf.motivo_estorno_mov_financeira,

                    tmf.conciliacao_mov_financeira,
                    tmf.usuario_conciliacao_mov_financeira,

                    cd.centro_custos_id_categoria_despesa AS centro_custos_mov,
                    
                    -- === STATUS ===
                    CASE
                        WHEN tmf.data_cancelamento_mov_financeira IS NOT NULL THEN 'Cancelado'
                        WHEN tmf.data_pagamento_mov_financeira IS NOT NULL THEN 'Pago'
                        WHEN tmf.data_vencimento_mov_financeira < CURDATE() THEN 'Vencido'
                        ELSE 'Em Aberto'
                    END AS status_pagamento_descricao,

                    -- === STATUS ===
                    CASE  
                        WHEN tmf.data_cancelamento_mov_financeira IS NOT NULL THEN 4 -- Cancelado
                        WHEN tmf.data_pagamento_mov_financeira IS NOT NULL THEN 2 -- Pago
                        WHEN tmf.data_vencimento_mov_financeira < CURDATE() THEN 3 -- Vencido
                        ELSE 1 -- Em Aberto
                    END AS status_pagamento,
                    -- =============================

                    -- Dados da Categoria Receita (Filho e Pai) + Cores
                    cr.nome_categoria_receita,
                    cr_pai.nome_categoria_receita AS nome_categoria_receita_pai,
                    cr.cor_categoria_receita_id_categoria_receita AS id_cor_categoria_receita,
                    di_cr.descricao_dominio_item AS codigo_cor_receita,

                    -- Categoria Despesa (Filho e Pai) + Cores
                    cd.nome_categoria_despesa,
                    cd_pai.nome_categoria_despesa AS nome_categoria_despesa_pai,
                    cd.cor_categoria_despesa_id_categoria_despesa AS id_cor_categoria_despesa,
                    di_cd.descricao_dominio_item AS codigo_cor_despesa,

                    -- tipo movimentação
                    tipo_mov.valor_dominio_item AS tipo_movimentacao,
                    
                    -- forma pg movimentação
                    forma_pg_mov.valor_dominio_item AS forma_pg_movimentacao,
                    
                    -- Descrições e Nomes Relacionados
                    u.nome_usuario,
                    cc.nome_centro_custos,
                    c.nome_conta,
                    p.nome_pessoa,

                    -- NOME DO PACIENTE (Buscado via tb_paciente -> tb_pessoa)
                    p_paciente.nome_pessoa AS nome_paciente
                    
                FROM tb_mov_financeira AS tmf

                -- Self Join na tb_categoria_receita para buscar o pai
                LEFT JOIN tb_categoria_receita AS cr 
                    ON tmf.categoria_receita_id_mov_financeira = cr.id_categoria_receita
                LEFT JOIN tb_categoria_receita AS cr_pai 
                    ON cr.categoria_receita_id_categoria_receita = cr_pai.id_categoria_receita

                -- Self Join na tb_categoria_despesa
                LEFT JOIN tb_categoria_despesa AS cd 
                    ON tmf.categoria_despesa_id_mov_financeira = cd.id_categoria_despesa
                LEFT JOIN tb_categoria_despesa AS cd_pai 
                    ON cd.categoria_despesa_id_categoria_despesa = cd_pai.id_categoria_despesa

                -- Joins para buscar as cores na tb_dominio_item
                LEFT JOIN tb_dominio_item AS di_cr 
                    ON cr.cor_categoria_receita_id_categoria_receita = di_cr.id_dominio_item
                LEFT JOIN tb_dominio_item AS di_cd 
                    ON cd.cor_categoria_despesa_id_categoria_despesa = di_cd.id_dominio_item

                -- Joins para buscar os tipos na tb_dominio_item
                LEFT JOIN tb_dominio_item AS tipo_mov 
                    ON tmf.tipo_movimentacao_id_mov_financeiro = tipo_mov.id_dominio_item
                

                -- Joins para buscar os tipos na tb_dominio_item
                LEFT JOIN tb_dominio_item AS forma_pg_mov 
                    ON tmf.forma_pagamento_id_mov_financeira = forma_pg_mov.id_dominio_item
                

                -- Joins das tabelas complementares
                LEFT JOIN tb_usuario AS u 
                    ON tmf.usuario_id_mov_financeira = u.id_usuario

                LEFT JOIN tb_centro_custos AS cc 
                    ON cd.centro_custos_id_categoria_despesa = cc.id_centro_custos

                LEFT JOIN tb_conta AS c 
                    ON tmf.conta_id_mov_financeira = c.id_conta

                LEFT JOIN tb_pessoa AS p 
                    ON tmf.pessoa_id_mov_financeira = p.id_pessoa
                
                -- joins paciente:
                LEFT JOIN tb_paciente AS pac 
                    ON tmf.paciente_id_mov_financeira = pac.pessoa_id_paciente
                LEFT JOIN tb_pessoa AS p_paciente 
                    ON pac.pessoa_id_paciente = p_paciente.id_pessoa
                    
                    WHERE cp.plano_id_cobranca_paciente = :plano_id
                    ORDER BY mf.data_vencimento_mov_financeira ASC";

        return $sql;
    }

    //----RENEGOCIACAO

    public static function SALDO_DEVEDOR_PLANO_FINANCEIRO()
    {
        $sql = "SELECT
                        SUM(mf.valor_liquido_mov_financeira) AS saldo_devedor,
                        COUNT(*) AS qtd_parcelas_em_aberto
                    FROM tb_cobranca_paciente cp
                    INNER JOIN tb_mov_financeira mf
                            ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
                    WHERE cp.plano_id_cobranca_paciente = :plano_id
                    AND mf.data_pagamento_mov_financeira IS NULL
                    AND mf.data_cancelamento_mov_financeira IS NULL
                    AND mf.data_estorno_mov_financeira IS NULL";

        return $sql;
    }

    public static function MOV_FINACEIRA_EM_ABERTO_PLANO_FINANCEIRO()
    {
        $sql = "SELECT mf.id_mov_financeira
                  FROM tb_cobranca_paciente cp

            INNER JOIN tb_mov_financeira mf
                     ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
                  WHERE cp.plano_id_cobranca_paciente = :plano_id
                    AND mf.data_pagamento_mov_financeira IS NULL
                    AND mf.data_cancelamento_mov_financeira IS NULL
                    AND mf.data_estorno_mov_financeira IS NULL";

        return $sql;
    }

    public static function CANCELAMENTO_MOV_FINACEIRA_EM_ABERTO_PLANO_FINANCEIRO()
    {
        $sql = "UPDATE tb_mov_financeira
                   SET usuario_cancelamento_id_mov_financeira = :usuario_id,
                       data_cancelamento_mov_financeira = NOW(),
                       motivo_cancelamento_mov_financeira = :motivo
                 WHERE id_mov_financeira IN (:lista_ids)
                   AND data_pagamento_mov_financeira IS NULL
                   AND data_cancelamento_mov_financeira IS NULL";

        return $sql;
    }


    //---- verificar parcelas em aberto do plano financeiro

    public static function VERIFICAR_ULTIMA_MOV_PENDENTE_PLANO_FINANCEIRO()
    {
        $sql = "SELECT COUNT(mf.id_mov_financeira) AS qtd_pendentes
                  FROM tb_cobranca_paciente cp

            INNER JOIN tb_mov_financeira mf 
                    ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
                 WHERE cp.plano_id_cobranca_paciente = 
                    -- Descobre o ID do plano baseado na movimentação que o usuário quer cancelar
                        (SELECT plano_id_cobranca_paciente 
                            FROM tb_cobranca_paciente 
                            WHERE mov_financeira_id_cobranca_paciente = ? 
                            LIMIT 1)
                -- Só conta as que não foram pagas e nem canceladas
                AND mf.data_pagamento_mov_financeira IS NULL 
                AND mf.data_cancelamento_mov_financeira IS NULL";

        return $sql;
    }

    //cancela somente as parcelas pendentes vinculadas àquele ID de plano
    public static function CANCELAR_MOVIMENTACOES_PENDENTES_PLANO_FINANCEIRO()
    {
        $sql = "UPDATE tb_mov_financeira as mf
            INNER JOIN tb_cobranca_paciente as cp 
                    ON cp.mov_financeira_id_cobranca_paciente = mf.id_mov_financeira

                    SET mf.data_cancelamento_mov_financeira = ?,
                        mf.usuario_cancelamento_id_mov_financeira = ?,
                        mf.motivo_cancelamento_mov_financeira = ?
                  WHERE cp.plano_id_cobranca_paciente = ?
                    AND mf.data_pagamento_mov_financeira IS NULL
                    AND mf.data_cancelamento_mov_financeira IS NULL";

        return $sql;
    }

    public static function RESTAURAR_MOVIMENTACOES_PLANO_FINANCEIRO()
    {
        $sql = "UPDATE tb_mov_financeira mf
            INNER JOIN tb_cobranca_paciente cp 
                    ON cp.mov_financeira_id_cobranca_paciente = mf.id_mov_financeira

                    SET mf.data_cancelamento_mov_financeira = NULL,
                        mf.usuario_cancelamento_id_mov_financeira = NULL,
                        mf.motivo_cancelamento_mov_financeira = NULL
                  WHERE cp.plano_id_cobranca_paciente = ?
                    AND mf.data_cancelamento_mov_financeira IS NOT NULL
                    AND mf.data_pagamento_mov_financeira IS NULL";

        return $sql;
    }


    public static function OBTER_STATUS_E_RESUMO_PLANO_FINANCEIRO()
    {
        $sql = "SELECT 
                p.id_plano_financeiro,
                p.descricao_plano_financeiro,
                p.valor_total_plano_financeiro,
                p.valor_desconto_plano_financeiro,
                p.valor_liquido_plano_financeiro,
                p.qtd_parcelas_plano_financeiro,
                
                -- Contadores das parcelas filhas
                COUNT(mf.id_mov_financeira) AS total_parcelas,
                SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 1 ELSE 0 END) AS qtd_pagas,
                SUM(CASE WHEN mf.data_cancelamento_mov_financeira IS NOT NULL THEN 1 ELSE 0 END) AS qtd_canceladas,
                SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NULL AND mf.data_cancelamento_mov_financeira IS NULL THEN 1 ELSE 0 END) AS qtd_pendentes,
                SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NULL AND mf.data_cancelamento_mov_financeira IS NULL AND mf.data_vencimento_mov_financeira < CURDATE() THEN 1 ELSE 0 END) AS qtd_atrasadas,
                
                -- Definição dinâmica do status
                CASE 
                    -- 1. Se não há pendentes e existe ao menos 1 paga
                    WHEN SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NULL AND mf.data_cancelamento_mov_financeira IS NULL THEN 1 ELSE 0 END) = 0 
                         AND SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 1 ELSE 0 END) > 0 
                         THEN 'QUITADO'
                         
                    -- 2. Se existe pelo menos 1 parcela vencida e não paga
                    WHEN SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NULL AND mf.data_cancelamento_mov_financeira IS NULL AND mf.data_vencimento_mov_financeira < CURDATE() THEN 1 ELSE 0 END) > 0 
                         THEN 'INADIMPLENTE'
                         
                    -- 3. Se não há pendentes nem pagas (todas em aberto foram canceladas)
                    WHEN SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NULL AND mf.data_cancelamento_mov_financeira IS NULL THEN 1 ELSE 0 END) = 0 
                         AND SUM(CASE WHEN mf.data_pagamento_mov_financeira IS NOT NULL THEN 1 ELSE 0 END) = 0 
                         THEN 'CANCELADO'
                         
                    -- 4. Caso contrário, ainda existem parcelas a vencer dentro do prazo
                    ELSE 'EM_ANDAMENTO'
                    
                END AS status_plano

            FROM tb_plano_financeiro p
            INNER JOIN tb_cobranca_paciente cp ON cp.plano_id_cobranca_paciente = p.id_plano_financeiro
            INNER JOIN tb_mov_financeira mf ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
            WHERE p.id_plano_financeiro = ?
            GROUP BY p.id_plano_financeiro";

        return $sql;
    }


    //-----atualização plano financeiro (restrito/após ter parcelas pagas)

    public static function BUSCAR_PARCELAS_PENDENTES_PLANO()
    {
        $sql = "SELECT 
                cp.mov_financeira_id_cobranca_paciente,
                cp.id_cobranca_paciente
            FROM tb_cobranca_paciente cp
            INNER JOIN tb_mov_financeira mf ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
            WHERE cp.plano_id_cobranca_paciente = ?
              AND mf.data_pagamento_mov_financeira IS NULL
              AND mf.data_cancelamento_mov_financeira IS NULL
            ORDER BY cp.id_cobranca_paciente ASC";

        return $sql;
    }

    public static function ATUALIZAR_PARCELA_PLANO_RESTRITO()
    {
        $sql = "UPDATE tb_mov_financeira as mf
            INNER JOIN tb_cobranca_paciente as cp 
                    ON cp.mov_financeira_id_cobranca_paciente = mf.id_mov_financeira
               SET mf.data_vencimento_mov_financeira = ?,
                   mf.conta_id_mov_financeira = ?,
                   mf.pessoa_id_mov_financeira = ?
             WHERE cp.mov_financeira_id_cobranca_paciente = ?";

        return $sql;
    }

    public static function ATUALIZAR_VENCIMENTO_PARCELA()
    {
        $sql = "UPDATE tb_mov_financeira as mf

            INNER JOIN tb_cobranca_paciente as cp 
                    ON cp.mov_financeira_id_cobranca_paciente = mf.id_mov_financeira

                    SET mf.data_vencimento_mov_financeira = ?
                  WHERE cp.mov_financeira_id_cobranca_paciente = ?";

        return $sql;
    }

    public static function ATUALIZAR_DATA_FIM_PLANO()
    {
        $sql = "UPDATE tb_plano_financeiro 
                   SET data_fim_plano_financeiro = ? 
                 WHERE id_plano_financeiro = ?";

        return $sql;
    }


    //----atualização completa (mais robusta/quando não há prcelas pagas)

    public static function CONTAR_PARCELAS_BAIXADAS_CANCELADAS_PLANO()
    {
        $sql = "SELECT COUNT(*) as total
              FROM tb_cobranca_paciente cp
              INNER JOIN tb_mov_financeira mf ON mf.id_mov_financeira = cp.mov_financeira_id_cobranca_paciente
             WHERE cp.plano_id_cobranca_paciente = ?
               AND (mf.data_pagamento_mov_financeira IS NOT NULL 
                    OR mf.data_cancelamento_mov_financeira IS NOT NULL)";

        return $sql;
    }

    public static function BUSCAR_DADOS_BASICOS_PLANO()
    {
        $sql = "SELECT paciente_id_plano_financeiro, descricao_plano_financeiro
              FROM tb_plano_financeiro
             WHERE id_plano_financeiro = ?";

        return $sql;
    }

    public static function BUSCAR_MOV_FINANCEIRA_IDS_PLANO()
    {
        $sql = "SELECT cp.mov_financeira_id_cobranca_paciente
              FROM tb_cobranca_paciente cp
             WHERE cp.plano_id_cobranca_paciente = ?";

        return $sql;
    }

    public static function EXCLUIR_COBRANCA_PACIENTE_POR_PLANO()
    {
        $sql = "DELETE FROM tb_cobranca_paciente 
                      WHERE plano_id_cobranca_paciente = ?";

        return $sql;
    }

    public static function EXCLUIR_MOV_FINANCEIRA_POR_ID()
    {
        $sql = "DELETE FROM tb_mov_financeira 
                      WHERE id_mov_financeira = ?";

        return $sql;
    }

    public static function INSERIR_MOV_FINANCEIRA_PARCELA()
    {
        $sql = "INSERT INTO tb_mov_financeira (
                                usuario_id_mov_financeira, 
                                conta_id_mov_financeira, 
                                tipo_movimentacao_id_mov_financeiro,
                                categoria_receita_id_mov_financeira, 
                                paciente_id_mov_financeira, 
                                pessoa_id_mov_financeira,
                                descricao_mov_financeira, 
                                valor_mov_financeira,
                                valor_desconto_mov_financeira,
                                valor_liquido_mov_financeira, 
                                data_emissao_mov_financeira, 
                                data_vencimento_mov_financeira,
                                conciliacao_mov_financeira) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }

    public static function INSERIR_COBRANCA_PACIENTE_PARCELA()
    {
        $sql = "INSERT INTO tb_cobranca_paciente 
                            (usuario_id_cobranca_paciente, 
                            plano_id_cobranca_paciente,
                            mov_financeira_id_cobranca_paciente, 
                            valor_cobranca_paciente) 
                    VALUES (?, ?, ?, ?)";

        return $sql;
    }

    public static function ATUALIZAR_DADOS_PLANO_FINANCEIRO()
    {
        $sql = "UPDATE tb_plano_financeiro
                    SET valor_total_plano_financeiro = ?,
                        valor_desconto_plano_financeiro = ?,
                        valor_liquido_plano_financeiro = ?,
                        qtd_parcelas_plano_financeiro = ?,
                        data_inicio_plano_financeiro = ?,
                        data_fim_plano_financeiro = ?
                    WHERE id_plano_financeiro = ?";

        return $sql;
    }


    //------renegociacao

    // 1. Cancela as parcelas pendentes do plano antigo
    public static function CANCELAR_PARCELAS_RENEGOCIADAS_PLANO()
    {
        $sql = "UPDATE tb_mov_financeira mf
            INNER JOIN tb_cobranca_paciente cp ON cp.mov_financeira_id_cobranca_paciente = mf.id_mov_financeira
                    SET mf.data_cancelamento_mov_financeira = ?,
                        mf.usuario_cancelamento_id_mov_financeira = ?,
                        mf.motivo_cancelamento_mov_financeira = ?
                  WHERE cp.plano_id_cobranca_paciente = ?
                    AND (mf.data_pagamento_mov_financeira IS NULL OR mf.data_pagamento_mov_financeira = '' OR mf.data_pagamento_mov_financeira = '0000-00-00 00:00:00')
                    AND (mf.data_cancelamento_mov_financeira IS NULL OR mf.data_cancelamento_mov_financeira = '' OR mf.data_cancelamento_mov_financeira = '0000-00-00 00:00:00')";

        return $sql;
    }

    // 2. Insere o novo plano com o ID do plano pai (auto-relacionamento)
    public static function INSERIR_PLANO_RENEGOCIADO()
    {
        $sql = "INSERT INTO tb_plano_financeiro (
                            paciente_id_plano_financeiro,
                            usuario_id_plano_financeiro,
                            plano_financeiro_id_plano_financeiro, -- ID DO PLANO ORIGEM/ANTIGO
                            descricao_plano_financeiro,
                            valor_total_plano_financeiro,
                            valor_desconto_plano_financeiro,
                            valor_liquido_plano_financeiro,
                            qtd_parcelas_plano_financeiro,
                            data_criacao_plano_financeiro,
                            data_inicio_plano_financeiro,
                            data_fim_plano_financeiro) 

                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }

    // 3. Insere a nova movimentação financeira no caixa
    public static function INSERIR_MOV_FINANCEIRA_RENEGOCIADA()
    {
        $sql = "INSERT INTO tb_mov_financeira 
        
                            (tipo_movimentacao_id_mov_financeiro,
                            conta_id_mov_financeira,
                            paciente_id_mov_financeira,
                            pessoa_id_mov_financeira,
                            descricao_mov_financeira,
                            valor_mov_financeira,
                            valor_desconto_mov_financeira,
                            valor_liquido_mov_financeira,
                            categoria_despesa_id_mov_financeira,
                            data_vencimento_mov_financeira,
                            data_emissao_mov_financeira,
                            usuario_id_mov_financeira,
                            conciliacao_mov_financeira) 

                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        return $sql;
    }

    // 4. Associa a nova movimentação ao novo plano
    public static function INSERIR_COBRANCA_RENEGOCIADA()
    {
        $sql = "INSERT INTO tb_cobranca_paciente (

                            usuario_id_cobranca_paciente,
                            plano_id_cobranca_paciente,
                            mov_financeira_id_cobranca_paciente,
                            valor_cobranca_paciente)

                     VALUES (?, ?, ?, ?)";

        return $sql;
    }




    //#endregion
}
