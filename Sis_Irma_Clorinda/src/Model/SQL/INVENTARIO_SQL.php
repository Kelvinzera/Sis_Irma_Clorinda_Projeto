<?php

namespace Src\Model\SQL;


class INVENTARIO_SQL
{

//#region CADASTRO ITEM GERAL DE INVENTARIO

    public static function INSERIR_ITEM_GERAL()
    {
        $sql = "INSERT INTO tb_item_geral
                            (nome_item_geral,
                            und_medida_id_item_geral,
                            valor_referencia_item_geral,
                            descricao_item_geral,
                            qtd_item_geral)
                    VALUES (?,?,?,?,?)";

        return $sql;
    }

    public static function ALTERAR_ITEM_GERAL()
    {
        $sql = "UPDATE tb_item_geral
                   SET nome_item_geral = ?,
                       und_medida_id_item_geral = ?,
                       valor_referencia_item_geral = ?,
                       descricao_item_geral = ?,
                       qtd_item_geral = ?
                       
                 WHERE id_item_geral = ?";

        return $sql;
    }

    public static function CARREGAR_ITEM_GERAL()
    {

        $sql = "SELECT ig.id_item_geral,
                ig.nome_item_geral,
                ig.und_medida_id_item_geral,
                ig.descricao_item_geral,
                ig.valor_referencia_item_geral,
                ig.qtd_item_geral,

                item_und_medida.valor_dominio_item as und_medida
               
           FROM tb_item_geral as ig

           LEFT JOIN tb_dominio_item as item_und_medida
           ON ig.und_medida_id_item_geral = item_und_medida.id_dominio_item
           AND item_und_medida.dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function EXCLUIR_ITEM_GERAL()
    {

        $sql = "DELETE FROM tb_item_geral
              WHERE id_item_geral = ?";

        return $sql;
    }

    public static function FILTRAR_ITEM_GERAL()
    {
        $sql = "SELECT ig.id_item_geral,
                ig.nome_item_geral,
                ig.und_medida_id_item_geral,
                ig.descricao_item_geral,
                ig.valor_referencia_item_geral,
                ig.qtd_item_geral,

                item_und_medida.valor_dominio_item as und_medida
               
           FROM tb_item_geral as ig

           INNER JOIN tb_dominio_item as item_und_medida
           ON ig.und_medida_id_item_geral = item_und_medida.id_dominio_item
           
           WHERE ig.nome_item_geral like ?";

        return $sql;
    }

    //--------- CADASTRO DE APOIO

    public static function DETALHAR_UND_MEDIDA_ITEM_GERAL()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function VERIFICAR_NOME_INVENTARIO()
    {

        $sql = "SELECT count(nome_item_geral) as nome
                  FROM tb_item_geral
                 WHERE nome_item_geral = ?";

        return $sql;
    }


//#endregion



}
