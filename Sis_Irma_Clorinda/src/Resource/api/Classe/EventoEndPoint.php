<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\Resource\api\Classe\ApiRequest;
use Src\_Public\Util;
use Src\Controller\EventoCTRL;
use Src\VO\EventoVO;
use Src\VO\EventoPacienteVO;
use Src\VO\EventoPessoaVO;
use Src\VO\EventoSerieVO;
use Src\VO\DominioGrupoVO;
use Src\VO\DominioItemVO;
use Src\VO\DominioVO;

//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class EventoEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new EventoCTRL;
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

    public function CadastrarEventoAPI()
    {
        return $this->ctrl_user->CadastrarEventoCTRL($this->MontarEventoVO());
    }

    public function ListarEventosIntervaloAPI()
    {
        $vo = new EventoVO();
        $vo->setDataInicioEvento($this->params['data_inicio_evento']);
        $vo->setDataFimEvento($this->params['data_fim_evento']);

        return $this->ctrl_user->ListarEventosIntervaloCTRL($vo);
    }

    public function BuscarEventoPorIdAPI()
    {
        $vo = new EventoVO();
        $vo->setId($this->params['id_evento']);

        return $this->ctrl_user->BuscarEventoPorIdCTRL($vo);
    }

    //---cancelamento

    public function CancelarEventoAPI()
    {
        $vo = new EventoVO();

        $vo->setId($this->params['id_evento']);
        $vo->setEscopoAlteracaoEvento($this->params['escopo_alteracao_evento']);
        $vo->setMotivoCancelamentoIdEvento($this->params['motivo_cancelamento_evento']);
        $vo->setUsuarioCancelamentoIdEvento(Util::CodigoLogado()); // AJUSTE: mesmo usuário logado do cadastro
        $vo->setDataCancelamentoEvento(Util::DataHoraAtual());

        return $this->ctrl_user->CancelarEventoCTRL($vo);
    }

    public function RegistrarPresencaAPI()
    {
        $vo = new EventoVO();
        $vo->setId($this->params['id_evento']);
        $vo->setPacienteIdEventoPaciente(array_map('intval', $this->params['pacientes_evento'] ?? []));
        $vo->setPresencaIdEventoPaciente($this->params['presenca_evento']);

        return $this->ctrl_user->RegistrarPresencaCTRL($vo);
    }

    //--- Alteração

    private function MontarEventoVO(): EventoVO
    {
        $vo = new EventoVO();

        $vo->setUsuarioIdEvento(Util::CodigoLogado()); // AJUSTE: usuário logado
        $vo->setDataCriacaoEvento(Util::DataHoraAtual());
        $vo->setTituloEvento($this->params['titulo_evento']);
        $vo->setTipoEventoIdEvento($this->params['tipo_evento']);
        $vo->setDiaInteiroEvento($this->params['dia_inteiro_evento'] ?? 0);
        $vo->setDataInicioEvento($this->params['data_inicio_evento']);
        $vo->setDataFimEvento($this->params['data_fim_evento']);

        $vo->setLocalEvento($this->params['local_evento'] ?? null);
        $vo->setObsEvento($this->params['obs_evento'] ?? null);

        $vo->setPacienteIdEventoPaciente(array_map('intval', $this->params['pacientes_evento'] ?? [])); 
        $vo->setPessoaIdEventoPessoa(array_map('intval', $this->params['pessoas_evento'] ?? []));
        $vo->setPapelDesignadoIdEventoPessoa(array_map('intval', $this->params['papeis_evento'] ?? []));

        $vo->setPresencaIdEventoPaciente(AGUARDANDO_EVENTO);

        // Recorrência: só quando o front enviou a frequência
        $temSerie = !empty($this->params['frequencia_evento_serie']);

        $vo->setFrequenciaIdEventoSerie($temSerie ? $this->params['frequencia_evento_serie'] : null);
        $vo->setIntervaloEventoSerie($temSerie ? ($this->params['intervalo_evento_serie'] ?? 1) : null);
        $vo->setDiasSemanaEventoSerie($temSerie ? array_map('intval', $this->params['dias_semana_evento_serie'] ?? []) : null);
        $vo->setDataFimEventoSerie($temSerie ? ($this->params['data_fim_evento_serie'] ?? '') : null);

        return $vo;
    }



    public function EditarEventoAPI()
    {
        $vo = $this->MontarEventoVO();

        $vo->setId($this->params['id_evento']);
        $vo->setEscopoAlteracaoEvento($this->params['escopo_alteracao_evento']);
        $vo->setAtualizadoPorUsuarioIdEvento(Util::CodigoLogado()); // AJUSTE: mesmo usuário logado
        $vo->setDataAtualizacaoEvento(Util::DataAtual());

        return $this->ctrl_user->EditarEventoCTRL($vo);
    }


    //---apoio ao cadastro

    public function DetalharGrupoTipoEventoAPI()
    {
        $vo = new EventoVO();

        return $this->ctrl_user->DetalharGrupoTipoEventoCTRL($vo);
    }

    public function DetalharItemTipoEventoAPI()
    {
        $vo = new DominioVO();

        $vo->setDominioGrupoIdDominioItem($this->params['dominio_grupo']);

        return $this->ctrl_user->DetalharItemTipoEventoCTRL($vo);
    }

    public function DetalharPacienteEventoAPI()
    {
        $vo = new EventoVO();

        return $this->ctrl_user->DetalharPacienteEventoCTRL($vo);
    }

    public function DetalharPessoaEventoAPI()
    {
        $vo = new EventoVO();

        return $this->ctrl_user->DetalharPessoaEventoCTRL($vo);
    }

    public function DetalharPapelDesignadoPessoaAPI()
    {
        $vo = new EventoVO();

        return $this->ctrl_user->DetalharPapelDesignadoPessoaCTRL($vo);
    }

    public function DetalharTipoFrequenciaAPI()
    {
        $vo = new EventoVO();

        return $this->ctrl_user->DetalharTipoFrequenciaCTRL($vo);
    }

    public function DetalharMotivoCancelamentoAPI()
    {
        $vo = new EventoVO();

        return $this->ctrl_user->DetalharMotivoCancelamentoCTRL($vo);
    }

    public function DetalharStatusPresencaEventoAPI()
    {
        $vo = new EventoVO();

        return $this->ctrl_user->DetalharStatusPresencaEventoCTRL($vo);
    }
}
