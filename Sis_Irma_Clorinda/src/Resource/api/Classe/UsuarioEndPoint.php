<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\_Public\Util;
use Src\Resource\api\Classe\ApiRequest;
use Src\Controller\UsuarioCTRL;
use Src\VO\UsuarioVO;

//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class UsuarioEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new UsuarioCTRL;
    }

    //vai guardar o n1, n2, endpoint... todo pacote de informação que o cliente vai passar
    //propriedade que vai receber o 
    private $params;

    //receber os dados vindo do Request
    public function AddParameters($p)
    {
        $this->params = $p;
    }

    //verifica se existe o endpoint dentro daquela classe
    //checar se o endpoint é válido
    public function CheckEndPoint($endpoint)
    {
        //função dentro de uma classe, a nomenclatura é method
        return method_exists($this, $endpoint);
    }


    //--------------------------------------- INICIANDO OBJETOS DE NEGÓCIO


    //----------------------VALIDAR LOGIN API FUNCIONARIO-----------------------------//
    public function ValidarLoginAPI(): int | string
    {
        return $this->ctrl_user->ValidarLoginApiCTRL(
            $this->params['login'],
            $this->params['senha']
        );
    }


    //-------------------.AGORA ENTRA REGRA ACESSO. REGRA DE NEGOCIO FICA PARA CTRL.--------------------// 


    /*public function DetalharUsuarioAPI(): array | int
    {
        $dados_usuario = $this->ctrl_user->DetalharUsuarioCTRL($this->params['id_user']);
        return $dados_usuario;
    }*/




    public function VerificarEmailDuplicadoAPI()
    {
        $vo = new UsuarioVO();
        $vo->setEmailUsuario(trim($this->params['email_usuario']));

        return (new UsuarioCTRL)->VerificarEmailDuplicadoCTRL($vo->getEmailUsuario());
    }


    // Segue CRUD normal

    public function CadastrarUsuarioAPI()
    {

        $tipo_usuario_recebido = $this->params["tipo_usuario"];


        $vo = new UsuarioVO();

        // Populaa os campos comuns a todos os tipos de usuário
        // Garante que VO foi instanciado
        $vo->setNomeUsuario($this->params["nome_usuario"]);
        $vo->setTelefoneUsuario($this->params["telefone_usuario"]);
        $vo->setCpfCnpjUsuario($this->params["cpf_cnpj_usuario"]);
        $vo->setEmailUsuario($this->params["email_usuario"]);
        $vo->setTipoUsuarioIdUsuario($tipo_usuario_recebido); // Definir o tipo de usuário no VO

        // Campos de endereço
        $vo->setRua($this->params["rua"]);
        $vo->setBairro($this->params["bairro"]);
        $vo->setCEP($this->params["cep"]);

        $vo->setCidade($this->params["cidade"]);
        $vo->setEstado($this->params["estado"]);

        // Chame o controlador com o VO populado
        return $this->ctrl_user->CadastrarUsuarioCTRL($vo);
    }


    public function FiltrarUsuarioAPI()
    {

        $nome = $this->params["nome_filtro_usuario"];


        return $this->ctrl_user->FiltrarUsuarioCTRL($nome);
    }


    public function DetalharUsuarioAPI()
    {
        $vo = new UsuarioVO();

        $vo->setId((int)$this->params['id_usuario']);

        return $this->ctrl_user->DetalharUsuarioCTRL($vo);
    }

    public function DetalharTipoUsuarioAPI()
    {
        $vo = new UsuarioVO();

        $vo->setTipoUsuarioIdUsuario(GRUPO_TIPO_USUARIO);

        return $this->ctrl_user->DetalharTipoUsuarioCTRL($vo);
    }


    public function AlterarUsuarioAPI()
    {
        //$tipo_usuario_recebido = $this->params["tipo_usuario"];

        /*
        // Instancie o VO correto com base no tipo de usuário
        switch ($tipo_usuario_recebido) {
            case USUARIO_ADM:
            case USUARIO_FUNCIONARIO:
                $vo = new FuncionarioVO(); // Use UsuarioVO para ADM e Funcionário
                $vo->setIdentificacaoFuncionario($this->params["identificacao_funcionario"]);
                break;
            case USUARIO_TRANSPORTE:
                $vo = new TransporteVO(); // Use TransporteVO para Transportador
                $vo->setIdentificacaoTransporte($this->params["identificacao_transporte"]);
                $vo->setIdTipoTransporte((int)$this->params["id_tipo_transporte"]);
                //$vo->getIdUsusarioTransporte($this->params["id_usuario_transporte"]);
                break;
            case USUARIO_DESTINO:
                $vo = new DestinoVO(); // Use DestinoVO para Destino
                $vo->setIdentificacaoDestino($this->params["identificacao_destino"]);
                $vo->setTipoDestino($this->params["id_tipo_destino"]);

                break;
            default:
                return -1;
        }*/

        // Popule os campos comuns a todos os tipos de usuário
        $vo = new UsuarioVO(); // Garante que um VO foi instanciado

        $vo->setId($this->params["id_usuario"]);
        $vo->setTipoUsuarioIdUsuario($this->params["alterar_tipo_usuario"]);

        $vo->setNomeUsuario($this->params["alterar_nome_usuario"]);
        $vo->setTelefoneUsuario($this->params["alterar_telefone_usuario"]);
        $vo->setCpfCnpjUsuario($this->params["alterar_cpf_cnpj_usuario"]);
        $vo->setEmailUsuario($this->params["alterar_email_usuario"]);


        // Campos de endereço
        $vo->setRua($this->params["rua"]);
        $vo->setBairro($this->params["bairro"]);
        $vo->setCEP($this->params["cep"]);
        $vo->setCidade($this->params["cidade"]);
        $vo->setEstado($this->params["estado"]);

        // Chame o controlador com o VO populado
        return $this->ctrl_user->AlterarUsuarioCTRL($vo);
    }


    public function AlterarStatusUsuarioAPI()
    {

        $vo = new UsuarioVO;
        $vo->setId($this->params['id_usuario']);
        $vo->setStatusUsuario($this->params['status_usuario']);

        return $this->ctrl_user->AlterarStatusUsuarioCTRL($vo);
    }

    //-----------------------------------


    // --- tudo relacionado a senhas
    public function AlterarSenhaAPI(): int
    {
        $vo = new UsuarioVO();
        $vo->setId(Util::CodigoLogado());
        $vo->setSenhaUsuario($this->params['nova_senha']);

        return $this->ctrl_user->AlterarSenhaCTRL($vo, false);
    }


    public function VerificarSenhaAPI(): int
    {
        return $this->ctrl_user->VerificarSenhaCTRL(Util::CodigoLogado(), $this->params['senha_digitada']);
    }

    
    // --- recuperação de senha por email

    public function SolicitarRecuperacaoAPI()
    {
        $vo = new UsuarioVO();

        $vo->setEmailUsuario($this->params['email_usuario']);

        return $this->ctrl_user->SolicitarRecuperacaoCTRL($vo);
    }

    public function ValidarTokenAPI()
    {
        $vo = new UsuarioVO();

        $vo->setTokenRecuperacaoUsuario($this->params['token_recuperacao_usuario']);

        return $this->ctrl_user->ValidarTokenCTRL($vo);
    }

    public function RedefinirSenhaAPI()
    {
        $vo = new UsuarioVO();

        $vo->setTokenRecuperacaoUsuario($this->params['token_recuperacao_usuario']);
        $vo->setSenhaUsuario($this->params['senha_usuario']);
        $vo->setRepSenhaUsuario($this->params['rep_senha_usuario']);

        return $this->ctrl_user->RedefinirSenhaCTRL($vo);
    }
}
