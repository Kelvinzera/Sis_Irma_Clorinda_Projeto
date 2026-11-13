<?php

namespace Src\Model\SQL;


class PESSOA_SQL
{

//#region CONTA BANCÁRIA

    public static function INSERIR_PESSOA()
    {
        $sql = "INSERT INTO tb_pessoa
                            (nome_pessoa,
                            email_pessoa,
                            data_nascimento_pessoa,
                            cpf_cnpj_pessoa,
                            rg_pessoa,
                            telefone_pessoa,
                            sexo_pessoa_id_pessoa,
                            tipo_pessoa_id_pessoa,
                            profissao_id_pessoa,
                            num_certificado_profissional_pessoa)

                    VALUES (?,?,?,?,?,?,?,?,?,?)";

        return $sql;
    }

    public static function CARREGAR_PESSOA()
    {
        $sql = "SELECT tp.id_pessoa,
                       tp.nome_pessoa,
                       tp.email_pessoa,
                       tp.data_nascimento_pessoa,
                       tp.cpf_cnpj_pessoa,
                       tp.rg_pessoa,
                       tp.telefone_pessoa,
                       tp.sexo_pessoa_id_pessoa,
                       tp.tipo_pessoa_id_pessoa,
                       tp.profissao_id_pessoa,
                       tp.num_certificado_profissional_pessoa,

                       en.rua_endereco,
                       en.bairro_endereco,
                       en.cep_endereco,
                       en.id_endereco,
                       en.id_cidade_endereco,

                       cid.nome_cidade as cidade,

                       est.sigla_estado,

                       itp.valor_dominio_item as item_tipo_pessoa,
                       isp.valor_dominio_item as item_sexo_pessoa,
                       ipp.valor_dominio_item as item_profissao_pessoa

                  FROM tb_pessoa as tp

            LEFT JOIN tb_endereco as en
                    ON tp.id_pessoa = en.id_pessoa_endereco

            LEFT JOIN tb_cidade as cid
                    ON en.id_cidade_endereco = cid.id_cidade

            LEFT JOIN tb_estado as est
                    ON cid.id_estado_cidade = est.id_estado
                    

            INNER JOIN tb_dominio_item as itp
                    ON tp.tipo_pessoa_id_pessoa = itp.id_dominio_item
                   AND itp.dominio_grupo_id_dominio_item = ?
                  
            INNER JOIN tb_dominio_item as isp
                    ON tp.sexo_pessoa_id_pessoa = isp.id_dominio_item
                   AND isp.dominio_grupo_id_dominio_item = ?
 
            INNER JOIN tb_dominio_item as ipp
                    ON tp.profissao_id_pessoa = ipp.id_dominio_item
                   AND ipp.dominio_grupo_id_dominio_item = ?";



        return $sql;
    }

    public static function ALTERAR_PESSOA()
    {
        $sql = "UPDATE tb_pessoa
                    SET     nome_pessoa = ?,
                            email_pessoa = ?,
                            data_nascimento_pessoa = ?,
                            cpf_cnpj_pessoa = ?,
                            rg_pessoa = ?,
                            telefone_pessoa = ?,
                            sexo_pessoa_id_pessoa = ?,
                            tipo_pessoa_id_pessoa = ?,
                            profissao_id_pessoa = ?,
                            num_certificado_profissional_pessoa = ?

                    WHERE id_pessoa = ?";

        return $sql;
    }

    public static function EXCLUIR_PESSOA()
    {
        $sql = "DELETE FROM tb_pessoa
                   
                      WHERE id_pessoa = ?";

        return $sql;
    }

    public static function EXCLUIR_ENDERECO_PESSOA()
    {
        $sql = "DELETE FROM tb_endereco
                   
                      WHERE id_pessoa_endereco = ?";

        return $sql;
    }

    public static function FILTRAR_PESSOA()
    {
        $sql = "SELECT tp.id_pessoa,
                       tp.nome_pessoa,
                       tp.email_pessoa,
                       tp.data_nascimento_pessoa,
                       tp.cpf_cnpj_pessoa,
                       tp.rg_pessoa,
                       tp.telefone_pessoa,
                       tp.sexo_pessoa_id_pessoa,
                       tp.tipo_pessoa_id_pessoa,
                       tp.profissao_id_pessoa,
                       tp.num_certificado_profissional_pessoa,

                       en.rua_endereco,
                       en.bairro_endereco,
                       en.cep_endereco,
                       en.id_endereco,
                       en.id_cidade_endereco,

                       cid.nome_cidade as cidade,

                       est.sigla_estado,

                       itp.valor_dominio_item as item_tipo_pessoa,
                       isp.valor_dominio_item as item_sexo_pessoa,
                       ipp.valor_dominio_item as item_profissao_pessoa

                  FROM tb_pessoa as tp

            LEFT JOIN tb_endereco as en
                    ON tp.id_pessoa = en.id_pessoa_endereco

            LEFT JOIN tb_cidade as cid
                    ON en.id_cidade_endereco = cid.id_cidade

            LEFT JOIN tb_estado as est
                    ON cid.id_estado_cidade = est.id_estado
                    

            INNER JOIN tb_dominio_item as itp
                    ON tp.tipo_pessoa_id_pessoa = itp.id_dominio_item
                  
            INNER JOIN tb_dominio_item as isp
                    ON tp.sexo_pessoa_id_pessoa = isp.id_dominio_item
 
            INNER JOIN tb_dominio_item as ipp
                    ON tp.profissao_id_pessoa = ipp.id_dominio_item
                   
                WHERE tp.nome_pessoa like ?";



        return $sql;
    }

    //-----COMPLEMENTARES

    public static function VERIFICAR_NOME_PESSOA()
    {

        $sql = "SELECT count(nome_pessoa) as nome
                  FROM tb_pessoa
                 WHERE nome_pessoa = ?";

        return $sql;
    }

    public static function DETALHAR_SEXO_PESSOA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_TIPO_PESSOA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function DETALHAR_PROFISSAO_PESSOA()
    {

        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }

    public static function CADASTRAR_ENDERECO_PESSOA(): string
    {
        $sql = 'INSERT INTO tb_endereco
                           (rua_endereco, 
                           bairro_endereco, 
                           cep_endereco, 
                           id_cidade_endereco, 
                           id_pessoa_endereco)
                    VALUES (?,?,?,?,?)';
        return $sql;
    }

    public static function ALTERAR_ENDERECO_PESSOA(): string
    {
        $sql = 'UPDATE tb_endereco
                    SET    rua_endereco = ?, 
                           bairro_endereco = ?, 
                           cep_endereco = ?, 
                           id_cidade_endereco = ?
                           
                    WHERE id_pessoa_endereco = ?';
        return $sql;
    }
}
