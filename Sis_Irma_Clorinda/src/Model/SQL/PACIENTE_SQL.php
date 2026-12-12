<?php

namespace Src\Model\SQL;


class PACIENTE_SQL
{

        //#region PACIENTE

        public static function INSERIR_PACIENTE()
        {
                $sql = "INSERT INTO tb_paciente
                            (pessoa_id_paciente,
                            data_entrada_paciente,
                            data_saida_paciente,
                            status_id_paciente,
                            obs_paciente,
                            pessoa_responsavel_id_paciente)

                    VALUES (?,?,?,?,?,?)";

                return $sql;
        }

        public static function CARREGAR_PACIENTE()
        {
                $sql = "SELECT  tpc.pessoa_id_paciente,
  
                        tpc.status_id_paciente,
                        tpc.obs_paciente,
   
                        item_status_paciente.valor_dominio_item as nome_status_paciente,
                        nome_pessoa.nome_pessoa as nome_paciente,
                        nome_pessoa.cpf_cnpj_pessoa as cpf,
                        nome_pessoa.rg_pessoa as rg,
                        nome_pessoa.data_nascimento_pessoa as data_nascimento  

                  FROM  tb_paciente as tpc
                    
             LEFT JOIN  tb_dominio_item as item_status_paciente
                    ON  tpc.status_id_paciente = item_status_paciente.id_dominio_item
                   AND  item_status_paciente.dominio_grupo_id_dominio_item = ?
 
             LEFT JOIN  tb_pessoa as nome_pessoa
                    ON  tpc.pessoa_id_paciente = nome_pessoa.id_pessoa";

                return $sql;
        }

        public static function ALTERAR_PACIENTE()
        {
                $sql = "UPDATE  tb_paciente
                   SET  data_entrada_paciente = ?,
                        data_saida_paciente = ?,
                        status_id_paciente = ?,
                        obs_paciente = ?,
                        pessoa_responsavel_id_paciente = ?

                  WHERE pessoa_id_paciente = ?";

                return $sql;
        }

        // A exclusão será lógica, não física. Porém vou ocultar 
        public static function EXCLUIR_PACIENTE()
        {
                $sql = "DELETE FROM tb_paciente
                   
                      WHERE pessoa_id_paciente = ?";

                return $sql;
        }


        public static function FILTRAR_PACIENTE()
        {
                $sql = "SELECT  tpc.data_entrada_paciente,
         
                        tpc.status_id_paciente,
                        tpc.obs_paciente,
                       
                        item_status_paciente.id_dominio_item as status_paciente

                  FROM  tb_paciente as tpc
                    
             LEFT JOIN  tb_dominio_item as item_status_paciente
                    ON  tpc.status_id_paciente = item_status_paciente.id_dominio_item
                   AND  item_status_paciente.dominio_grupo_id_dominio_item = ?
 
                 WHERE nome_pessoa like ?";



                return $sql;
        }

        //-----COMPLEMENTARES

        public static function DETALHAR_PACIENTE_NAO_CADASTRADO()
        {
                $sql = "SELECT  tp.id_pessoa as id_pessoa,
                                tp.nome_pessoa,
                                tp.cpf_cnpj_pessoa,
                                tp.rg_pessoa,
                                tp.data_nascimento_pessoa,
                                tp.telefone_pessoa,
                                tp.grau_parentesco_pessoa
                             
                           FROM tb_pessoa as tp

                     LEFT JOIN tb_paciente as tpc
                            ON tp.id_pessoa = tpc.pessoa_id_paciente

                         WHERE tp.tipo_pessoa_id_pessoa = ?

                        -- Me traga quem pertence ao Grupo 1 (Nunca foi paciente)
                           AND (tpc.pessoa_id_paciente IS NULL)";

                return $sql;
        }


        public static function DETALHAR_STATUS_PACIENTE()
        {
                $sql = 'SELECT  id_dominio_item,
                                valor_dominio_item
                             
                           FROM tb_dominio_item

                          WHERE dominio_grupo_id_dominio_item = ?';

                return $sql;
        }

        
        public static function DETALHAR_PESSOA_RESPONSAVEL_PACIENTE()
        {
                $sql = 'SELECT  tp.id_pessoa as id_pessoa,
                                tp.nome_pessoa
                             
                           FROM tb_pessoa as tp

                          WHERE tp.tipo_pessoa_id_pessoa = ?';

                return $sql;
        }
}
