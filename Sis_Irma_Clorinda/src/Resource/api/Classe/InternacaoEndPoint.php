<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\_Public\Util;
use Src\Resource\api\Classe\ApiRequest;
use Src\Controller\InternacaoCTRL;
use Src\VO\InternacaoVO;
use Src\VO\TriagemRiscoVO;

//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class InternacaoEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new InternacaoCTRL;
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


    //#region ENDPOINTS

    public function CadastrarInternacaoAPI()
    {
        $vo = new TriagemRiscoVO();

        $vo->setPacienteIdInternacao($this->params['paciente_id']);
        $vo->setPessoaResponsavelIdInternacao($this->params['pessoa_responsavel_id']);
        $vo->setModalidadeInternacaoIdInternacao($this->params['modalidade_internacao_id']);
        $vo->setMotivoEntradaIdInternacao($this->params['motivo_entrada_id']);
        $vo->setOrigemEncaminhamentoIdInternacao($this->params['origem_encaminhamento_id']);
        $vo->setDataEntradaPacienteInternacao($this->params['data_entrada']);

        return $this->ctrl_user->CadastrarInternacaoCTRL($vo);
    }

    // UPDATE de alta
    public function AtualizarInternacaoAPI()
    {
        $vo = new TriagemRiscoVO();

        $vo->setIdInternacao($this->params['id']);
        $vo->setMotivoSaidaIdInternacao($this->params['motivo_saida_id']);
        $vo->setDataSaidaPacienteInternacao($this->params['data_saida']);

        return $this->ctrl_user->AtualizarInternacaoCTRL($vo);
    }


    /*
    public function DetalharInternacaoAPI()
    {
        $vo = new TriagemRiscoVO();

        $vo->setIdInternacao($this->params['id']);

        return $this->ctrl_user->DetalharInternacaoCTRL($vo);
    }
    */

    // Lê: paciente_id_internacao (0 = todos), nome_filtro, status_internacao (0 = todos)
    public function ListarInternacoesAPI()
    {
        $vo = new TriagemRiscoVO();

        $vo->setIdInternacao((int) ($dados['id_internacao'] ?? 0));

        return $this->ctrl_user->ListarInternacoesCTRL($vo);
    }

    public function CancelarInternacaoAPI()
    {
        $vo = new TriagemRiscoVO();

        $vo->setIdInternacao($this->params['id']);
        $vo->setMotivoSaidaIdInternacao($this->params['motivo_cancelamento_id']);
        $vo->setDataSaidaPacienteInternacao($this->params['data_cancelamento']);

        return $this->ctrl_user->CancelarInternacaoCTRL($vo);
    }


    //#endregion ENDPOINTS


    //APOIO

    public function DetalharStatusInternacaoAPI()
    {
        $vo = new InternacaoVO();

        return $this->ctrl_user->DetalharStatusInternacaoCTRL($vo);
    }


    public function DetalharPacienteInternacaoAPI()
    {
        $vo = new InternacaoVO();

        return $this->ctrl_user->DetalharPacienteInternacaoCTRL($vo);
    }

    public function DetalharModalidadeInternacaoAPI()
    {
        $vo = new InternacaoVO();

        return $this->ctrl_user->DetalharModalidadeInternacaoCTRL($vo);
    }

    public function DetalharMotivoEntradaGatilhoInternacaoAPI()
    {
        $vo = new InternacaoVO();

        return $this->ctrl_user->DetalharMotivoEntradaGatilhoInternacaoCTRL($vo);
    }

    public function DetalharOrigemEncaminhamentoInternacaoAPI()
    {
        $vo = new InternacaoVO();

        return $this->ctrl_user->DetalharOrigemEncaminhamentoInternacaoCTRL($vo);
    }
}
