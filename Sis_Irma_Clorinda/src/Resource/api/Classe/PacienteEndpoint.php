<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\Resource\api\Classe\ApiRequest;
use Src\Controller\PacienteCTRL;
use Src\VO\PacienteVO;
use Src\VO\PessoaVO;


//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class PacienteEndpoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new PacienteCTRL;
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


//#region ALIMENTO

    public function CadastrarPacienteAPI()
    {
        $vo = new PacienteVO();

        $vo->setPessoaIdPaciente($this->params['pessoa_id_paciente']);
        
        $vo->setDataEntradaPaciente($this->params['data_entrada_paciente']);
        $vo->setDataSaidaPaciente($this->params['data_saida_paciente']);
        $vo->setStatusIdPaciente($this->params['status_id_paciente']);
        $vo->setObsPaciente($this->params['obs_paciente']);
        $vo->setPessoaResponsavelIdPaciente($this->params['pessoa_responsavel_id_paciente']);

        return $this->ctrl_user->CadastrarPacienteCTRL($vo);
    }

    public function ConsultarPacienteAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new PacienteVO();

        $vo->setStatusIdPaciente(GRUPO_STATUS_PACIENTE);
        //$vo->setPessoaResponsavelIdPaciente($this->params['pessoa_responsavel_id_paciente']);

        return $this->ctrl_user->ConsultarPacienteCTRL($vo);
    }

    public function AlterarPacienteAPI()
    {
        $vo = new PacienteVO();

        $vo->setDataEntradaPaciente($this->params['alterar_data_entrada_paciente']);
        $vo->setDataSaidaPaciente($this->params['alterar_data_saida_paciente']);
        $vo->setStatusIdPaciente($this->params['alterar_status_id_paciente']);
        $vo->setObsPaciente($this->params['alterar_obs_paciente']);
        $vo->setPessoaResponsavelIdPaciente($this->params['alterar_pessoa_responsavel_id_paciente']);
        
        $vo->setPessoaIdPaciente($this->params['alterar_pessoa_id_paciente']);

        return $this->ctrl_user->AlterarPacienteCTRL($vo);
    }

    public function ExcluirPacienteAPI()
    {
        $vo = new PacienteVO();

        $vo->setPessoaIdPaciente($this->params['pessoa_id_paciente']);

        return $this->ctrl_user->ExcluirPacienteCTRL($vo);
    }

    public function FiltrarPacienteAPI()
    {
        $vo = new PacienteVO();

        $vo->setStatusIdPaciente($this->params['status_id_paciente']);
        //$vo->setPessoaResponsavelIdPaciente($this->params['pessoa_responsavel_id_paciente']);
        $vo->setNomePaciente($this->params['nome_paciente']);

        return $this->ctrl_user->FiltrarPacienteCTRL($vo);
    }


    //---------- COMPLEMENTARES


    public function DetalharPacienteNaoCadastradoAPI()
    {
        $vo = new PessoaVO();

        $vo->setTipoPessoaIdPessoa($this->params['tipo_pessoa']);

        return $this->ctrl_user->DetalharPacienteNaoCadastradoCTRL($vo);
    }

    public function DetalharStatusPacienteAPI()
    {
        $vo = new PacienteVO();

        $vo->setStatusIdPaciente(GRUPO_STATUS_PACIENTE);

        return $this->ctrl_user->DetalharStatusPacienteCTRL($vo);
    }

    public function DetalharPessoaResponsavelPacienteAPI()
    {
        $vo = new PessoaVO();

        $vo->setTipoPessoaIdPessoa($this->params['pessoa_responsavel_id_paciente']);

        return $this->ctrl_user->DetalharPacienteNaoCadastradoCTRL($vo);
    }



//#endegion 



    //#region 

    //#endegion

}
