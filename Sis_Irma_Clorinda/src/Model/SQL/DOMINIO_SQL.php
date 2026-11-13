<?php

namespace Src\Model\SQL;


class DOMINIO_SQL
{

//#region DOMÍNIO

    public static function INSERIR_DOMINIO()
    {
        $sql = 'INSERT INTO tb_dominio
                        (modulo_dominio, descricao_dominio)
                VALUES  (UPPER(?),?)';

        return $sql;
    }

    public static function CARREGAR_DOMINIO()
    {
        $sql = 'SELECT id_dominio,
                       modulo_dominio,
                       descricao_dominio
                  FROM tb_dominio';

        return $sql;
    }

    public static function ALTERAR_DOMINIO()
    {
        $sql = 'UPDATE tb_dominio
               SET modulo_dominio = UPPER(?),
                   descricao_dominio = ?
             WHERE id_dominio = ?';

        return $sql;
    }

    public static function EXCLUIR_DOMINIO()
    {
        $sql = 'DELETE FROM tb_dominio
                  WHERE id_dominio = ?';

        return $sql;
    }

    //----------- APOIO

    public static function VERIFICAR_NOME_DOMINIO()
    {

        $sql = "SELECT count(modulo_dominio) as nome
                  FROM tb_dominio
                 WHERE modulo_dominio = ?";

        return $sql;
    }

    public static function FILTRAR_DOMINIO()
    {
        $sql = 'SELECT id_dominio, 
                       modulo_dominio, 
                       descricao_dominio 
                  FROM tb_dominio
                 WHERE modulo_dominio like ?';

        return $sql;
    }
    

//#endregion DOMÍNIO


//#region GRUPO DOMÍNIO

    public static function INSERIR_DOMINIO_GRUPO()
    {
        $sql = 'INSERT INTO tb_dominio_grupo
                            (dominio_id_dominio_grupo,
                             nome_dominio_grupo, 
                             descricao_dominio_grupo)
                VALUES  (?,UPPER(?),?)';

        return $sql;
    }

    public static function CARREGAR_DOMINIO_GRUPO()
    {
        $sql = 'SELECT id_dominio_grupo,
                       dominio_id_dominio_grupo,
                       nome_dominio_grupo,
                       descricao_dominio_grupo
                  FROM tb_dominio_grupo
                 WHERE dominio_id_dominio_grupo = ?';

        return $sql;
    }

    public static function ALTERAR_DOMINIO_GRUPO()
    {
        $sql = 'UPDATE tb_dominio_grupo
                   SET nome_dominio_grupo = upper(?),
                       descricao_dominio_grupo = ?
                 WHERE id_dominio_grupo = ?';

        return $sql;
    }

    public static function EXCLUIR_DOMINIO_GRUPO()
    {
        $sql = 'DELETE FROM tb_dominio_grupo
                      WHERE id_dominio_grupo = ?';

        return $sql;
    }

     public static function VERIFICAR_NOME_DOMINIO_GRUPO()
    {
        $sql = "SELECT count(nome_dominio_grupo) as nome
                  FROM tb_dominio_grupo
                 WHERE nome_dominio_grupo = ?";

        return $sql;
    }

//#endregion GRUPO DOMÍNIO


//#region DOMINIO GRUPO VALOR

    public static function INSERIR_DOMINIO_GRUPO_VALOR()
    {
        $sql = 'INSERT INTO tb_dominio_item
                            (dominio_grupo_id_dominio_item,
                             valor_dominio_item, 
                             descricao_dominio_item)
                VALUES  (?,UPPER(?),?)';

        return $sql;
    }

    public static function CARREGAR_DOMINIO_GRUPO_VALOR()
    {
        $sql = 'SELECT id_dominio_item,
                       dominio_grupo_id_dominio_item,
                       valor_dominio_item,
                       descricao_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?';

        return $sql;
    }

    public static function ALTERAR_DOMINIO_GRUPO_VALOR()
    {
        $sql = 'UPDATE tb_dominio_item
                   SET valor_dominio_item = upper(?),
                       descricao_dominio_item = ?
                 WHERE id_dominio_item = ?';

        return $sql;
    }

    public static function EXCLUIR_DOMINIO_GRUPO_ITEM()
    {
        $sql = 'DELETE FROM tb_dominio_item
                      WHERE id_dominio_item = ?';

        return $sql;
    }

    
//#endregion

}
