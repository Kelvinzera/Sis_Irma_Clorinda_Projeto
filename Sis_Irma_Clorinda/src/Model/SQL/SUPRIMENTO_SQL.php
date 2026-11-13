<?php

namespace Src\Model\SQL;


class SUPRIMENTO_SQL
{

//#region CADASTRO DE ALIMENTO

    public static function INSERIR_ALIMENTO()
    {
        $sql = "INSERT INTO tb_alimento
                            (nome_alimento,
                            valor_referencia_alimento,
                            categoria_alimento_id_alimento,
                            und_medida_id_alimento)
                    VALUES (?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_ALIMENTO()
    {
        $sql = "UPDATE tb_alimento
                   SET nome_alimento = ?,
                       valor_referencia_alimento = ?,
                       categoria_alimento_id_alimento = ?,
                       und_medida_id_alimento = ?
                 WHERE id_alimento = ?";

        return $sql;
    }

    public static function CARREGAR_ALIMENTO()
    {

        $sql = "SELECT ta.id_alimento,
                ta.nome_alimento,
                ta.valor_referencia_alimento,
                ta.categoria_alimento_id_alimento,
                ta.und_medida_id_alimento,

                item_categoria.valor_dominio_item as categoria_alimento,
                item_und_medida.valor_dominio_item as und_medida
               
           FROM tb_alimento as ta

        
           INNER JOIN tb_dominio_item as item_categoria
           ON ta.categoria_alimento_id_alimento = item_categoria.id_dominio_item
           AND item_categoria.dominio_grupo_id_dominio_item = ?

           
           INNER JOIN tb_dominio_item as item_und_medida
           ON ta.und_medida_id_alimento = item_und_medida.id_dominio_item
           AND item_und_medida.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function EXCLUIR_ALIMENTO()
    {

        $sql = "DELETE FROM tb_alimento
              WHERE id_alimento = ?";

        return $sql;
    }

    //--------- APOIO 

    public static function VERIFICAR_NOME_ALIMENTO()
    {
        $sql = "SELECT count(nome_alimento) as nome
                  FROM tb_alimento
                 WHERE nome_alimento = ?";

        return $sql;
    }

    public static function DETALHAR_CATEGORIA_ALIMENTO()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_UND_MEDIDA_ALIMENTO()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function FILTRAR_ALIMENTO()
    {
        $sql = "SELECT ta.id_alimento,
                ta.nome_alimento,
                ta.valor_referencia_alimento,
                ta.categoria_alimento_id_alimento,
                ta.und_medida_id_alimento,

                item_categoria.valor_dominio_item as categoria_alimento,
                item_und_medida.valor_dominio_item as und_medida
               
           FROM tb_alimento as ta

           INNER JOIN tb_dominio_item as item_categoria
           ON ta.categoria_alimento_id_alimento = item_categoria.id_dominio_item

           
           INNER JOIN tb_dominio_item as item_und_medida
           ON ta.und_medida_id_alimento = item_und_medida.id_dominio_item
           
           WHERE ta.nome_alimento like ?";

        return $sql;
    }


//#endregion

    //#region 
    //#endregion



}
