<?php

namespace Src\Model\SQL;


class USUARIO_SQL
{

    public static function ALTERAR_USUARIO()
    {
        $sql =  'UPDATE tb_usuario 
                    SET nome_usuario = ?,
                        telefone_usuario = ?,
                        cpf_cnpj_usuario = ?,
                        tipo_usuario_id_usuario = ?,
                        email_usuario = ?
                WHERE   id_usuario = ?';

        return $sql;
    }


    public static function CADASTRAR_USUARIO(): string
    {
        $sql = 'INSERT INTO tb_usuario
                           (nome_usuario, 
                           telefone_usuario, 
                           cpf_cnpj_usuario, 
                           email_usuario, 
                           tipo_usuario_id_usuario, 
                           senha_usuario, 
                           status_usuario)
                    VALUES (?,?,?,?,?,?,?)';
        return $sql;
    }


    //-----------
    public static function FILTRAR_USUARIO()
    {
        $sql = 'SELECT usu.id_usuario, 
                       usu.nome_usuario, 
                       usu.tipo_usuario_id_usuario, 
                       usu.status_usuario,
                       usu.cpf_cnpj_usuario,
                       usu.telefone_usuario,
                       usu.email_usuario,

                    en.rua_endereco,
                    en.bairro_endereco,
                    en.cep_endereco,
                    en.id_endereco,
                    en.id_cidade_endereco,

                       est.sigla_estado,

                       cid.nome_cidade,
                       tipo_usu.valor_dominio_item as nome_tipo_usuario

                  FROM tb_usuario as usu

            INNER JOIN tb_dominio_item as tipo_usu
                    ON usu.tipo_usuario_id_usuario = tipo_usu.id_dominio_item

            
            LEFT JOIN tb_endereco as en
                    ON usu.id_usuario = en.id_usuario_endereco

            LEFT JOIN tb_cidade as cid
                    ON en.id_cidade_endereco = cid.id_cidade

            LEFT JOIN tb_estado as est
                    ON cid.id_estado_cidade = est.id_estado
                    
                 WHERE nome_usuario like ?';

        return $sql;
    }
    //--------


    //-----------
    public static function DETALHAR_TIPO_USUARIO()
    {
        $sql = "SELECT id_dominio_item,
                       valor_dominio_item
                  FROM tb_dominio_item
                 WHERE dominio_grupo_id_dominio_item = ?";

        return $sql;
    }
    //--------



    public static function ALTERAR_STATUS(): string
    {
        $sql = 'UPDATE tb_usuario 
                   SET status_usuario = ? 
                 WHERE id_usuario = ?';
        return $sql;
    }


    public static function DETALHAR_USUARIO(): string
    {
        $sql = 'SELECT usu.id_usuario,
                       usu.nome_usuario, 
                       usu.telefone_usuario, 
                       usu.cpf_cnpj_usuario, 
                       usu.email_usuario, 
                       usu.tipo_usuario_id_usuario,
                       usu.status_usuario,

                       tipo_usu.valor_dominio_item as nome_tipo_usuario,

                       en.rua_endereco,
                       en.bairro_endereco,
                       en.cep,
                       en.id_endereco,
                       en.id_cidade_endereco,

                       cid.nome_cidade as cidade,

                       est.sigla_estado

                  FROM tb_usuario as usu

            INNER JOIN tb_endereco as en
                    ON usu.id_usuario = en.id_usuario_endereco

            INNER JOIN tb_cidade as cid
                    ON en.id_cidade_endereco = cid.id_cidade

            INNER JOIN tb_estado as est
                    ON cid.id_estado_cidade = est.id_estado
                    

            INNER JOIN tb_dominio_item as tipo_usu
                    ON usu.tipo_usuario_id_usuario = tipo_usu.id_dominio_item
                    
                 WHERE usu.id_usuario = ?';

        return $sql;
    }

    public static function CONSULTAR_USUARIO(): string
    {
        $sql = 'SELECT id_projeto,
                   nome_projeto,
                   cod_interno_projeto,
                   tipo_projeto
              FROM tb_projeto     
          ORDER BY nome_projeto';

        return $sql;
    }


    //********************** importante isso ak ***********************

    // SQL DE ACESSO. ISSO VAI EM TODOS OS ARQUIVOS SQL? NÃO, VAI SOMENTE NO USUARIO
    // nome_usuario é uma informação que não precisa, a principio. Pensa assim, onde o nome vai no login?
    /*aqui a regra é que para logar, precisa do cpf e precisa estar ATIVO: WHERE cpf_usuario = ? AND status_usuario = ?';*/
    //   Sobre LEFT e RIGHT JOIN:
    //
    //   LEFT JOIN tb_funcionario as fu ON us.id = fu.usuario_id
    //-> nesse caso, a informação prioritária estão na tabela usuario.
    //
    //   Se a informação prioritária fosse os da tabela funcionario, utilizariamos a sintax:
    //-> RIGHT JOIN tb_funcionario as fu ON us.id = fu.usuario_id
    // O MESMO PARA TECNICO E/OU MAIS USUARIOS QUE O SISTEMA TIVER

    public static function VALIDAR_LOGIN()
    {
        $sql = 'SELECT us.id_usuario, 
                       us.nome_usuario,
                       us.senha_usuario
                     
                  FROM tb_usuario as us 

                 WHERE cpf_cnpj_usuario = ?
                   AND status_usuario = ?';

        return $sql;
    }



    public static function ALTERAR_SENHA()
    {
        $sql = 'UPDATE tb_usuario 
                   SET senha_usuario = ? 
                 WHERE id_usuario = ?';

        return $sql;
    }

    //buscar SENHA CRIPTOGRAFADA no banco de dados
    public static function BUSCAR_SENHA()
    {
        $sql = 'SELECT senha_usuario
                  FROM tb_usuario
                 WHERE id_usuario = ?';

        return $sql;
    }


    //Seguinte, ass procedures estão funcionando. Porém estou mantendo a consulta por aqui como backup (mas que estão como principais atualmente)


    public static function REGISTRAR_ACESSO_USUARIO(): string
    {
        $sql = 'INSERT INTO tb_log (data_acesso_log, usuario_id)
                 VALUES(now(),?)';

        return $sql;
    }



    //---- APOIO AO CADASTRO

    //Verificações
    public static function VERIFICAR_EMAIL()
    {
        $sql = 'SELECT count(email_usuario) as contar_email
                FROM tb_usuario

                WHERE email_usuario = ?';

        return $sql;
    }


    public static function VERIFICAR_CIDADE_CADASTRADA(): string
    {
        $sql = 'SELECT ci.id_cidade as id_cidade
                  FROM tb_cidade as ci

            INNER JOIN tb_estado as es
                    ON ci.id_estado_cidade = es.id_estado

                 WHERE ci.nome_cidade = ?

                   AND es.sigla_estado = ?';
        return $sql;
    }

    public static function VERIFICAR_ESTADO_CADASTRADO(): string
    {
        $sql = 'SELECT id_estado, nome_estado, sigla_estado

                  FROM tb_estado

                 WHERE sigla_estado = ?';

        return $sql;
    }

    //CRUD Estado/Cidade/Endereço
    public static function CADASTRAR_ESTADO(): string
    {
        $sql = 'INSERT INTO tb_estado (nome_estado, sigla_estado)
                     VALUES (?, ?)';
        return $sql;
    }

    public static function CADASTRAR_CIDADE(): string
    {
        $sql = 'INSERT INTO tb_cidade(nome_cidade, id_estado_cidade)
                     VALUES (?,?)';
        return $sql;
    }

    public static function CADASTRAR_ENDERECO_USUARIO(): string
    {
        $sql = 'INSERT INTO tb_endereco
                           (rua_endereco, 
                           bairro_endereco, 
                           cep_endereco, 
                           id_cidade_endereco, 
                           id_usuario_endereco)
                    VALUES (?,?,?,?,?)';
        return $sql;
    }

    public static function ALTERAR_ENDERECO_USUARIO()
    {
        $sql = 'UPDATE tb_endereco 
                     SET rua_endereco = ?,
                         bairro_endereco = ?,
                         cep_endereco = ?,
                         id_cidade_endereco = ?
                   WHERE id_usuario_endereco = ?';

        return $sql;
    }

    public static function ALTERAR_ESTADO()
    {
        $sql = 'UPDATE tb_estado 
                   SET nome_estado = ?,
                       sigla_estado = ?
                 WHERE id_estado = ?';

        return $sql;
    }

    public static function ALTERAR_CIDADE()
    {
        $sql = 'UPDATE tb_cidade 
                   SET nome_cidade = ?,
                       id_estado_cidade = ?
                 WHERE id_cidade = ?';

        return $sql;
    }


    // --- recuperação de senha por e-mail

    public static function BUSCAR_LOGIN_USUARIO()
    {
        $sql =  'SELECT id_usuario, 
                        nome_usuario, 
                        email_usuario 
                   FROM tb_usuario 
                  WHERE email_usuario = ?';

        return $sql;
    }

    public static function SALVAR_TOKEN_RECUPERACAO_USUARIO()
    {
        $sql =  'UPDATE tb_usuario 
                    SET token_recuperacao_usuario = ?, 
                        token_expiracao_usuario = ?
                  WHERE id_usuario = ?';

        return $sql;
    }

    public static function VALIDAR_TOKEN_USUARIO()
    {
        $sql =  'SELECT id_usuario

                   FROM tb_usuario 
                   
                  WHERE token_recuperacao_usuario = ? 
                    AND token_expiracao_usuario > NOW()';

        return $sql;
    }

    public static function REDEFINIR_SENHA_USUARIO()
    {
        $sql =  'UPDATE tb_usuario 
                    SET senha_usuario = ?, 
                        token_recuperacao_usuario = NULL, 
                        token_expiracao_usuario = NULL 
                  WHERE id_usuario = ?';

        return $sql;
    }


}
