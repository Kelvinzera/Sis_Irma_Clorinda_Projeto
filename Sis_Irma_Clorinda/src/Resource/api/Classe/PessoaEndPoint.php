<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\Resource\api\Classe\ApiRequest;
use Src\Controller\PessoaCTRL;
use Src\VO\PessoaVO;


//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class PessoaEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new PessoaCTRL;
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


//#region PESSOA

    public function CadastrarPessoaAPI()
    {
        // Instancia os dois objetos separados
        $vo = new PessoaVO();


        // Popula o VO de Pessoa
        $vo->setNomePessoa($this->params['nome_pessoa']);
        $vo->setEmailPessoa($this->params['email_pessoa']);
        $vo->setDataNascimentoPessoa($this->params['data_nascimento_pessoa']);
        $vo->setCpfCnpjPessoa($this->params['cpf_cnpj_pessoa']);
        $vo->setRgPessoa($this->params['rg_pessoa']);
        $vo->setTelefonePessoa($this->params['telefone_pessoa']);
        $vo->setSexoPessoaIdPessoa($this->params['sexo_pessoa_id_pessoa']);
        $vo->setTipoPessoaIdPessoa($this->params['tipo_pessoa_id_pessoa']);

        $vo->setProfissaoIdPessoa($this->params['profissao_pessoa_id_pessoa']);
        $vo->setNumCertificadoProfissionalPessoa($this->params['identificacao']);

        // Popula o VO de Endereço (agora usando o objeto correto)
        $vo->setCidade($this->params['cidade']);
        $vo->setEstado($this->params['estado']);
        $vo->setRua($this->params['rua']);
        $vo->setBairro($this->params['bairro']);
        $vo->setCEP($this->params['cep']);

        // Passa os dois VOs para a Controller separar o processo
        return $this->ctrl_user->CadastrarPessoaCTRL($vo);
    }

    public function CarregarPessoaAPI()
    {
        $vo = new PessoaVO();

        $vo->setTipoPessoaIdPessoa($this->params['tipo_pessoa']);
        $vo->setSexoPessoaIdPessoa($this->params['sexo_pessoa']);
        $vo->setProfissaoIdPessoa($this->params['profissao_pessoa']);

        return $this->ctrl_user->CarregarPessoaCTRL($vo);
    }

    public function AlterarPessoaAPI()
    {
        // Instancia os dois objetos separados
        $vo = new PessoaVO();

        // Popula o VO de Pessoa
        $vo->setidPessoa($this->params['id_pessoa']);

        $vo->setNomePessoa($this->params['nome_pessoa']);
        $vo->setEmailPessoa($this->params['email_pessoa']);
        $vo->setDataNascimentoPessoa($this->params['data_nascimento_pessoa']);
        $vo->setCpfCnpjPessoa($this->params['cpf_cnpj_pessoa']);
        $vo->setRgPessoa($this->params['rg_pessoa']);
        $vo->setTelefonePessoa($this->params['telefone_pessoa']);
        $vo->setNumCertificadoProfissionalPessoa($this->params['identificacao']);

        $vo->setSexoPessoaIdPessoa($this->params['sexo_pessoa_id_pessoa']);
        $vo->setTipoPessoaIdPessoa($this->params['tipo_pessoa_id_pessoa']);
        $vo->setProfissaoIdPessoa($this->params['profissao_pessoa_id_pessoa']);

        // Popula o VO de Endereço 
        $vo->setCidade($this->params['cidade']);
        $vo->setEstado($this->params['estado']);
        $vo->setRua($this->params['rua']);
        $vo->setBairro($this->params['bairro']);
        $vo->setCEP($this->params['cep']);

        // Passa os dois VOs para a Controller separar o processo
        return $this->ctrl_user->AlterarPessoaCTRL($vo);
    }

    public function ExcluirPessoaAPI()
    {
        // Instancia os dois objetos separados
        $vo = new PessoaVO();

        $vo->setidPessoa($this->params['id_excluir_pessoa']);

        // Passa os dois VOs para a Controller separar o processo
        return $this->ctrl_user->ExcluirPessoaCTRL($vo);
    }

    public function FiltrarPessoaAPI()
    {
        // Instancia os dois objetos separados
        $vo = new PessoaVO();

        $vo->setNomePessoa($this->params['filtrar_pessoa']);

        // Passa os dois VOs para a Controller separar o processo
        return $this->ctrl_user->FiltrarPessoaCTRL($vo);
    }

    //-------------COMPLEMENTAR

    public function VerificarNomePessoaAPI()
    {
        $vo = new PessoaVO();

        $vo->setNomePessoa($this->params['nome_pessoa']);

        return $this->ctrl_user->VerificarNomePessoaCTRL($vo);
    }

    public function DetalharSexoPessoaAPI()
    {
        $vo = new PessoaVO();

        $vo->setSexoPessoaIdPessoa($this->params['id_sexo_pessoa']);

        return $this->ctrl_user->DetalharSexoPessoaCTRL($vo);
    }

    public function DetalharTipoPessoaAPI()
    {
        $vo = new PessoaVO();

        $vo->setTipoPessoaIdPessoa($this->params['id_tipo_pessoa']);

        return $this->ctrl_user->DetalharTipoPessoaCTRL($vo);
    }

    public function DetalharProfissaoPessoaAPI()
    {
        $vo = new PessoaVO();

        $vo->setProfissaoIdPessoa($this->params['id_profissao_pessoa']);

        return $this->ctrl_user->DetalharProfissaoPessoaCTRL($vo);
    }
}
