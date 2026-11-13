SELECT * FROM der_irma_clorinda.tb_categoria_despesa;

SELECT  cd.id_categoria_despesa,
                        cd.categoria_despesa_id_categoria_despesa,
                        cd.nome_categoria_despesa,
                        cd.descricao_categoria_despesa,
                        cd.status_categoria_id_categoria_despesa,
                        cd.tipo_categoria_id_categoria_despesa,

                        -- Aqui está o nome pai
                pai.nome_categoria_despesa as nome_categoria_despesa_pai,

                item_tipo_categoria.valor_dominio_item as tipo_categoria,
                item_status_categoria.valor_dominio_item as status_categoria,
                item_cor_categoria.descricao_dominio_item as cor_categoria
 
           FROM tb_categoria_despesa as cd

           -- O SELF JOIN: Relacionando a tabela com ela mesma
           LEFT JOIN tb_categoria_despesa as pai 
           ON cd.categoria_despesa_id_categoria_despesa = pai.id_categoria_despesa


           INNER JOIN tb_dominio_item as item_tipo_categoria
           ON cd.tipo_categoria_id_categoria_despesa = item_tipo_categoria.id_dominio_item
           AND item_tipo_categoria.dominio_grupo_id_dominio_item = 50


           INNER JOIN tb_dominio_item as item_status_categoria
           ON cd.status_categoria_id_categoria_despesa = item_status_categoria.id_dominio_item
           AND item_status_categoria.dominio_grupo_id_dominio_item = 51
           
           
           LEFT JOIN tb_dominio_item as item_cor_categoria
           ON IFNULL(cd.cor_categoria_despesa_id_categoria_despesa, pai.cor_categoria_despesa_id_categoria_despesa) = item_cor_categoria.id_dominio_item
           AND item_cor_categoria.dominio_grupo_id_dominio_item = 52
           
           -- Ordenação adicionada aqui:
           ORDER BY 
                -- 1. Agrupa pelo ID do pai. Se a categoria já for um pai, usa o seu próprio ID
                COALESCE(cd.categoria_despesa_id_categoria_despesa, cd.id_categoria_despesa) ASC,
    
                -- 2. Garante que o Pai venha primeiro que os filhos dentro do grupo
                CASE WHEN cd.categoria_despesa_id_categoria_despesa IS NULL THEN 0 ELSE 1 END ASC,
    
                -- 3. Ordena as subcategorias entre si (opcional, ex: por nome ou ID)
                cd.nome_categoria_despesa ASC