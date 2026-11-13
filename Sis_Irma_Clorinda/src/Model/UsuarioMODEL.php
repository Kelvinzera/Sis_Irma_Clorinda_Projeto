<?php
//error_log("DEBUG - Script PHP de entrada foi iniciado!");
//fundamental bindvalues. A ordem é a mesma da ordem na sintax SQL.

namespace Src\Model;

use Exception;
use Src\Model\SQL\FINANCEIRO_SQL;
use Src\VO\UsuarioVO;
use Src\Model\SQL\Conexao;
use Src\Model\SQL\USUARIO_SQL;

class UsuarioMODEL extends Conexao
{
    private $conexao;

    public function __construct()
    {
        $this->conexao = parent::retornarConexao();
    }


    public function AlterarSenhaMODEL(UsuarioVO $vo)
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_SENHA());
        $i = 1;
        $sql->bindValue($i++, $vo->getSenhaUsuario());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            //da o START para gravar o erro técnico e todos os outros erros da LogErroVO
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function BuscarSenhaMODEL(int $id): array|null
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::BUSCAR_SENHA());

        $sql->bindValue(1, $id);
        $sql->execute();

        return $sql->fetch(\PDO::FETCH_ASSOC);
    }

    public function ValidarLoginMODEL(string $login, int $status): null|array|bool
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::VALIDAR_LOGIN());

        $sql->bindValue(1, $login);
        $sql->bindValue(2, $status);
        $sql->execute();

        $login = $sql->fetch(\PDO::FETCH_ASSOC);
        //é fetch pq trará somente 1 linha como resposta

        return $login;
    }

    public function AlterarStatusMODEL(UsuarioVO $vo)
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_STATUS());

        $i = 1;
        $sql->bindValue($i++, $vo->getStatusUsuario());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    public function FiltrarUsuarioMODEL(string $nome)
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::FILTRAR_USUARIO());
        $sql->bindValue(1, "%$nome%"); //%% significa contém
        $sql->execute();
        return $sql->fetchAll(\PDO::FETCH_ASSOC);
    }


    public function DetalharUsuarioMODEL(UsuarioVO $vo): array|bool
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::DETALHAR_USUARIO());
        $sql->bindValue(1, $vo->getId());
        $sql->execute();

        return $sql->fetch(\PDO::FETCH_ASSOC);
    }


    public function VerificarEmailDuplicadoMODEL($email): bool
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_EMAIL());
        $sql->bindValue(1, $email);
        $sql->execute();

        $ver_email = $sql->fetch(\PDO::FETCH_ASSOC);

        //return $ver_email[0]['contar_email'] == 0 ? false : true;
        return $ver_email['contar_email'] > 0;
    }

    //aqui, o parametro é dinamico ($VO), pois pode vir ADM, Tec e Func. 
    //Então, uma 'tipagem dinamica' é não tipar com a classe da vo

    public function CadastrarUsuarioMODEL(UsuarioVO $vo): int
    {
        try {

            $this->conexao->beginTransaction();

            // Prepare e Bind DENTRO do Try
            $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_USUARIO());
            $i = 1;
            $sql->bindValue($i++, $vo->getNomeUsuario());
            $sql->bindValue($i++, $vo->getTelefoneUsuario());
            $sql->bindValue($i++, $vo->getCpfCnpjUsuario());
            $sql->bindValue($i++, $vo->getEmailUsuario());
            $sql->bindValue($i++, $vo->getTipoUsuarioIdUsuario());
            $sql->bindValue($i++, $vo->getSenhaUsuario());
            $sql->bindValue($i++, $vo->getStatusUsuario());

            // Cadastra na tb_usuario
            $sql->execute();

            // Recupera o ID cadastrado
            $id_user = $this->conexao->lastInsertId();

            //PROCESSO QUE GRAVA O ENDERECO
            //1° - verifica se a cidade daquele estado existe
            $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_CIDADE_CADASTRADA());
            $sql->bindValue(1, $vo->getCidade());
            $sql->bindValue(2, $vo->getEstado());

            $sql->execute();

            //Tem cidade? essa variavel recupera a cidade se existir
            $tem_cidade = $sql->fetchAll(\PDO::FETCH_ASSOC);

            $idcidade = 0;

            //verifica se encontrou a cidade
            if (count($tem_cidade) > 0) {
                $idcidade = $tem_cidade[0]['id_cidade'];
            } else {

                $id_estado = 0;

                //2° - VERIFICA SE HÁ O ESTADO
                $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_ESTADO_CADASTRADO());
                $sql->bindValue(1, $vo->getEstado());

                $sql->execute();

                $tem_estado = $sql->fetchAll(\PDO::FETCH_ASSOC);

                //verifica se encontrou o estado
                if (count($tem_estado) > 0) {
                    $id_estado = $tem_estado[0]['id_estado'];
                } else {

                    //ATÉ NÓS VERIFICAMOS SE HÁ A CIDADE CADASTRADA, SE HÁ O ESTADO CADASTRADO. 
                    //SE NÃO HOUVER, CADASTRAMOS UF E CIDADE

                    // CADASTRA O ESTADO
                    $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_ESTADO());
                    $sql->bindValue(1, null);
                    $sql->bindValue(2, $vo->getEstado());
                    $sql->execute();

                    //É NECESSÁRIO RECUPERAR O ULTIMO CADASTRO FEITO (ID). Pq estado é uma chave estrangeira obrigatória em cidade
                    $id_estado = $this->conexao->lastInsertId();
                }
                //CADASTRA CIDADE
                $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_CIDADE());
                $sql->bindValue(1, $vo->getCidade());
                $sql->bindValue(2, $id_estado);
                $sql->execute();
                //É NECESSÁRIO RECUPERAR O ULTIMO CADASTRO FEITO (ID). Pq cidade é uma chave estrangeira obrigatória em endereco
                $idcidade = $this->conexao->lastInsertId();
            }

            $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_ENDERECO_USUARIO());
            $i = 1;
            $sql->bindValue($i++, $vo->getRua());
            $sql->bindValue($i++, $vo->getBairro());
            $sql->bindValue($i++, $vo->getCEP());
            $sql->bindValue($i++, $idcidade);
            $sql->bindValue($i++, $id_user);

            $sql->execute();

            $this->conexao->commit();

            return 1;
        } catch (Exception $ex) {
            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getmessage());
            parent::GravarErroLog($vo);
            return -1;
        }
    }


    public function ConsultarUsuarioAPI()
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::CONSULTAR_USUARIO());
        $sql->execute();

        return $sql->fetchAll(\PDO::FETCH_ASSOC);
    }

    //função mais hardcore entre as MODELs
    public function AlterarUsuarioMODEL(UsuarioVO $vo): int
    {

        $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_USUARIO());

        $i = 1;
        $sql->bindValue($i++, $vo->getNomeUsuario());
        $sql->bindValue($i++, $vo->getTelefoneUsuario());
        $sql->bindValue($i++, $vo->getCpfCnpjUsuario());
        $sql->bindValue($i++, $vo->getTipoUsuarioIdUsuario());
        $sql->bindValue($i++, $vo->getEmailUsuario());
        $sql->bindValue($i++, $vo->getId());

        try {
            $this->conexao->beginTransaction();

            //alterar na tb_usuario
            $sql->execute();


            //PROCESSO QUE GRAVA O ENDEREÇO
            //1° - verifica se a cidade daquele estado existe
            $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_CIDADE_CADASTRADA());
            $sql->bindValue(1, $vo->getCidade());
            $sql->bindValue(2, $vo->getEstado());

            $sql->execute();

            $tem_cidade = $sql->fetchAll(\PDO::FETCH_ASSOC);

            $idcidade = 0;

            //verifica se encontrou a cidade
            if (count($tem_cidade) > 0) {
                $idcidade = $tem_cidade[0]['id_cidade'];
            } else {

                $id_estado = 0;

                //2° - verifica se o estado existe
                $sql = $this->conexao->prepare(USUARIO_SQL::VERIFICAR_ESTADO_CADASTRADO());
                $sql->bindValue(1, $vo->getEstado());

                $sql->execute();

                $tem_estado = $sql->fetchAll(\PDO::FETCH_ASSOC);

                //verifica se encontrou o estado
                if (count($tem_estado) > 0) {
                    $id_estado = $tem_estado[0]['id_estado'];
                } else {
                    //Cadastra o estado
                    $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_ESTADO());
                    $sql->bindValue(1, null);
                    $sql->bindValue(2, $vo->getEstado());
                    $sql->execute();
                    $id_estado = $this->conexao->lastInsertId();
                }

                $sql = $this->conexao->prepare(USUARIO_SQL::CADASTRAR_CIDADE());
                $sql->bindValue(1, $vo->getCidade());
                $sql->bindValue(2, $id_estado);
                $sql->execute();
                $idcidade = $this->conexao->lastInsertId();
            }

            $sql = $this->conexao->prepare(USUARIO_SQL::ALTERAR_ENDERECO_USUARIO());
            $i = 1;
            $sql->bindValue($i++, $vo->getRua());
            $sql->bindValue($i++, $vo->getBairro());
            $sql->bindValue($i++, $vo->getCEP());
            $sql->bindValue($i++, $idcidade);
            $sql->bindValue($i++, $vo->getId());


            $sql->execute();

            $this->conexao->commit();

            return 1;
        } catch (Exception $ex) {

            $this->conexao->rollBack();
            $vo->setErroTecnico($ex->getmessage());
            parent::GravarErroLog($vo);

            return -1;
        }
    }


    //ACESSO//
    //Essa função é chamada na CTRL | $this->model->RegistrarLogAcesso($usuario['id']); |
    public function RegistrarLogAcesso(int $iduser): void
    {
        //$sql = $this->conexao->prepare('proc_registrar_acesso(?)');
        $sql = $this->conexao->prepare(USUARIO_SQL::REGISTRAR_ACESSO_USUARIO());
        $sql->bindValue(1, $iduser);
        $sql->execute();
    }



    //----apoio ao cadastro

    public function DetalharTipoUsuarioMODEL(UsuarioVO $vo)
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::DETALHAR_TIPO_USUARIO());

        $i = 1;

        $sql->bindValue($i++, $vo->getTipoUsuarioIdUsuario());

        try {
            $sql->execute();
            return $sql->fetchAll(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    
    // --- recuperar senha por email

    // [ETAPA 3] Busca usuário por e-mail ou CPF/Login
    public function BuscarLoginUsuarioMODEL(UsuarioVO $vo)
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::BUSCAR_LOGIN_USUARIO());

        $sql->bindValue(1, $vo->getEmailUsuario());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    // [ETAPA 3] Salva o Token gerado e a data de expiração no Banco
    public function SalvarTokenRecuperacaoMODEL(UsuarioVO $vo)
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::SALVAR_TOKEN_RECUPERACAO_USUARIO());

        $i = 1;

        $sql->bindValue($i++, $vo->getTokenRecuperacaoUsuario());
        $sql->bindValue($i++, $vo->getTokenExpiracaoUsuario());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    // [ETAPA 4] Verifica se o Token é válido e se ainda NÃO expirou
    public function ValidarTokenMODEL(UsuarioVO $vo)
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::VALIDAR_TOKEN_USUARIO());


        $sql->bindValue(1, $vo->getTokenRecuperacaoUsuario());

        try {
            $sql->execute();
            return $sql->fetch(\PDO::FETCH_ASSOC);
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }

    // [ETAPA 4] Grava a nova senha e LIMPA o token para evitar reúso
    public function RedefinirSenhaMODEL(UsuarioVO $vo)
    {
        $sql = $this->conexao->prepare(USUARIO_SQL::REDEFINIR_SENHA_USUARIO());

        $i=1;

        $sql->bindValue($i++, $vo->getSenhaUsuario());
        $sql->bindValue($i++, $vo->getId());

        try {
            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            $vo->setErroTecnico($ex->getMessage());
            parent::gravarErroLog($vo);
            return -1;
        }
    }
}
