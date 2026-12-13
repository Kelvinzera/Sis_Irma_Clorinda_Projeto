<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\_Public\Util;
use Src\Resource\api\Classe\ApiRequest;
use Src\Controller\ProntuarioCTRL;
use Src\VO\TriagemRiscoVO;
use Src\VO\TriagemVO;

//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class ProntuarioEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new ProntuarioCTRL;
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



    //#region TRIAGEM

    private function intOuNulo($valor): ?int
    {
        if ($valor === null || $valor === '') {
            return null;
        }
        return (int) $valor;
    }

    private function popularCamposTriagemVO(TriagemVO $vo): void
    {
        $vo->setId((int) ($this->params['id_triagem'] ?? 0));
        $vo->setUsuarioIdTriagem(Util::CodigoLogado());

        $vo->setInternacaoIdTriagem((int) ($this->params['internacao_id_triagem'] ?? 0));
        $vo->setTipoTriagemIdTriagem((int) ($this->params['tipo_triagem_id_triagem'] ?? 0));
        $vo->setDataTriagem(Util::DataHoraAtual());

        // Sinais vitais (opcionais -> null se vazio)
        $vo->setPressaoArterialSistolicaTriagem($this->intOuNulo($this->params['pressao_arterial_sistolica_triagem'] ?? null));
        $vo->setPressaoArterialDiastolicaTriagem($this->intOuNulo($this->params['pressao_arterial_diastolica_triagem'] ?? null));
        $vo->setFrequenciaCardiacaTriagem($this->intOuNulo($this->params['frequencia_cardiaca_triagem'] ?? null));
        $vo->setTemperaturaCorporalTriagem($this->params['temperatura_corporal_triagem'] !== '' && isset($this->params['temperatura_corporal_triagem'])
            ? trim((string) $this->params['temperatura_corporal_triagem'])
            : null);
        $vo->setSaturacaoOxigenioTriagem($this->intOuNulo($this->params['saturacao_oxigenio_triagem'] ?? null));
        $vo->setGlicemiaCapilarTriagem($this->intOuNulo($this->params['glicemia_capilar_triagem'] ?? null));

        // Avaliação geral
        $vo->setNivelConscienciaIdTriagem((int) ($this->params['nivel_consciencia_id_triagem'] ?? 0));
        $vo->setCondicaoFisicaIdTriagem((int) ($this->params['condicao_fisica_id_triagem'] ?? 0));
        $vo->setCondicaoPsicologicaIdTriagem((int) ($this->params['condicao_psicologica_id_triagem'] ?? 0));
        $vo->setComportamentoIdTriagem((int) ($this->params['comportamento_id_triagem'] ?? 0));
        $vo->setEmocionalIdTriagem((int) ($this->params['emocional_id_triagem'] ?? 0));
        $vo->setAlimentacaoIdTriagem((int) ($this->params['alimentacao_id_triagem'] ?? 0));
        $vo->setSonoIdTriagem((int) ($this->params['sono_id_triagem'] ?? 0));
        $vo->setEstadoGeralIdTriagem((int) ($this->params['estado_geral_id_triagem'] ?? 0));

        $obsGeral = trim((string) ($this->params['obs_geral_triagem'] ?? ''));
        $vo->setObsGeralTriagem($obsGeral !== '' ? $obsGeral : null);

        // Extensão: Triagem de Entrada
        $vo->setSinalAlertaAbstinenciaTriagemEntrada((int) ($this->params['sinal_alerta_abstinencia_triagem_entrada'] ?? 0));
        $vo->setSinalAlertaPsiquiatricoTriagemEntrada((int) ($this->params['sinal_alerta_psiquiatrico_triagem_entrada'] ?? 0));
        $vo->setSinalAlertaInfecciosoTriagemEntrada((int) ($this->params['sinal_alerta_infeccioso_triagem_entrada'] ?? 0));

        $condutaAlerta = trim((string) ($this->params['conduta_alerta_triagem_entrada'] ?? ''));
        $vo->setCondutaAlertaTriagemEntrada($condutaAlerta !== '' ? $condutaAlerta : null);
        $vo->setStatusTriagemEntrada((int) ($this->params['status_triagem_entrada'] ?? 0));

        // Extensão: Triagem Diária
        $vo->setRotinaDiariaIdTriagemDiaria($this->intOuNulo($this->params['rotina_diaria_id_triagem_diaria'] ?? null));
        $vo->setIntensidadeFissuraIdTriagemDiaria($this->intOuNulo($this->params['intensidade_fissura_id_triagem_diaria'] ?? null));
        $vo->setAdesaoMedicamentosaIdTriagemDiaria($this->intOuNulo($this->params['adesao_medicamentosa_id_triagem_diaria'] ?? null));
        $vo->setParticipacaoRotinaIdTriagemDiaria($this->intOuNulo($this->params['participacao_rotina_id_triagem_diaria'] ?? null));
        $vo->setIntercorrenciaTriagemDiaria((int) ($this->params['intercorrencia_triagem_diaria'] ?? 0));

        $descIntercorrencia = trim((string) ($this->params['descricao_intercorrencia_triagem_diaria'] ?? ''));
        $vo->setDescricaoIntercorrenciaTriagemDiaria($descIntercorrencia !== '' ? $descIntercorrencia : null);
    }

    public function CadastrarTriagemAPI()
    {
        $vo = new TriagemVO();
        $this->popularCamposTriagemVO($vo);

        return $this->ctrl_user->CadastrarTriagemCTRL($vo);
    }

    public function AtualizarTriagemAPI()
    {
        $vo = new TriagemVO();
        $this->popularCamposTriagemVO($vo);

        return $this->ctrl_user->AtualizarTriagemCTRL($vo);
    }

    public function DetalharTriagemAPI()
    {
        $vo = new TriagemVO();
        $vo->setId((int) ($this->params['id_triagem'] ?? 0));

        return $this->ctrl_user->DetalharTriagemCTRL($vo);
    }

    //---listagens de triagem entrada
    public function ListarTriagensInternacaoAPI()
    {
        $vo = new TriagemVO();
        $vo->setInternacaoIdTriagem((int) ($this->params['internacao_id_triagem'] ?? 0));
        $vo->setTipoTriagemIdTriagem((int) ($this->params['tipo_triagem_id_triagem'] ?? 0));

        return $this->ctrl_user->ListarTriagensInternacaoCTRL($vo);
    }

    public function BuscarTriagemEntradaInternacaoAPI()
    {
        $vo = new TriagemVO();
        $vo->setInternacaoIdTriagem((int) ($this->params['internacao_id_triagem'] ?? $this->params['id_internacao'] ?? 0));

        return $this->ctrl_user->BuscarTriagemEntradaInternacaoCTRL($vo);
    }

    //--- apoio ao cadastro triagem

    public function DetalharNivelConscienciaTriagemAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharNivelConscienciaTriagemCTRL($vo);
    }

    public function DetalharCondicaoFisicaTriagemAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharCondicaoFisicaTriagemCTRL($vo);
    }

    public function DetalharCondicaoPsicologicaTriagemAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharCondicaoPsicologicaTriagemCTRL($vo);
    }

    public function DetalharComportamentoTriagemAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharComportamentoTriagemCTRL($vo);
    }

    public function DetalharEstadoEmocionalTriagemAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharEstadoEmocionalTriagemCTRL($vo);
    }

    public function DetalharAlimentacaoTriagemAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharAlimentacaoTriagemCTRL($vo);
    }

    public function DetalharSonoTriagemAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharSonoTriagemCTRL($vo);
    }

    public function DetalharEstadoGeralTriagemAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharEstadoGeralTriagemCTRL($vo);
    }



    //#endregion TRIAGEM


    //#region USO DE SUBSTÂNCIAS

    public function CadastrarTriagemSubstanciaAPI()
    {
        $triagemId = (int) ($this->params['triagem_id_substancia'] ?? 0);
        $rawSubstancias = $this->params['substancias'] ?? [];

        if (!is_array($rawSubstancias)) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        $listaSubstancias = [];
        foreach ($rawSubstancias as $item) {
            if (!is_array($item)) {
                continue;
            }

            $vo = new TriagemVO();
            $vo->setIdUsoSubstancia((int) ($item['id_triagem_substancia'] ?? $item['id_uso_substancia'] ?? 0));
            $vo->setTriagemIdSubstancia($triagemId);
            $vo->setSubstanciaIdSubstancia((int) ($item['substancia_id_triagem_substancia'] ?? 0));
            $vo->setViaAdministracaoIdSubstancia((int) ($item['via_administracao_id_triagem_substancia'] ?? 0));
            $vo->setFrequenciaIdSubstancia((int) ($item['frequencia_id_triagem_substancia'] ?? 0));
            $vo->setUltimoUsoIdSubstancia(trim((string) ($item['ultimo_uso_triagem_substancia'] ?? '')));
            $vo->setObsTriagemIdSubstancia(trim((string) ($item['obs_triagem_substancia'] ?? '')));

            $listaSubstancias[] = $vo;
        }

        return $this->ctrl_user->CadastrarTriagemSubstanciaCTRL($triagemId, $listaSubstancias);
    }



    public function AtualizarTriagemSubstanciaAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdUsoSubstancia((int) ($this->params['id_uso_substancia'] ?? 0));
        $vo->setTriagemIdSubstancia((int) ($this->params['triagem_id_substancia'] ?? 0));
        $vo->setSubstanciaIdSubstancia((int) ($this->params['substancia_id_triagem_substancia'] ?? 0));
        $vo->setViaAdministracaoIdSubstancia((int) ($this->params['via_administracao_id_triagem_substancia'] ?? 0));
        $vo->setFrequenciaIdSubstancia((int) ($this->params['frequencia_id_triagem_substancia'] ?? 0));
        $vo->setUltimoUsoIdSubstancia(trim((string) ($this->params['ultimo_uso_triagem_substancia'] ?? '')));
        $vo->setObsTriagemIdSubstancia(trim((string) ($this->params['obs_triagem_substancia'] ?? '')));

        return $this->ctrl_user->AtualizarTriagemSubstanciaCTRL($vo);
    }

    public function ExcluirTriagemSubstanciaAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdUsoSubstancia((int) ($this->params['id_uso_substancia'] ?? 0));
        $vo->setTriagemIdSubstancia((int) ($this->params['triagem_id_substancia'] ?? 0));

        return $this->ctrl_user->ExcluirTriagemSubstanciaCTRL($vo);
    }

    public function ListarTriagemSubstanciaAPI()
    {
        $vo = new TriagemVO();

        $vo->setTriagemIdSubstancia((int) ($this->params['triagem_id_substancia'] ?? 0));

        return $this->ctrl_user->ListarTriagemSubstanciaCTRL($vo);
    }

    //----apoio cadastro uso substancia

    public function DetalharGrupoSubstanciaAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharGrupoSubstanciaCTRL($vo);
    }

    public function DetalharViaAdmSubstanciaAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharViaAdmSubstanciaCTRL($vo);
    }

    public function DetalharFrequenciaUsoSubstanciaAPI()
    {
        $vo = new TriagemVO();

        return $this->ctrl_user->DetalharFrequenciaUsoSubstanciaCTRL($vo);
    }


    //#endregion USO DE SUBSTÂNCIAS


    //#region CONDIÇÕES DE SAÚDE E ALERGIAS

    public function CadastrarTriagemCondicaoSaudeAPI()
    {
        $triagemId = (int) ($this->params['triagem_id_condicao_saude'] ?? $this->params['id_triagem'] ?? 0);
        $rawCondicoes = $this->params['condicoes_saude'] ?? [];
        $rawAlergias = $this->params['alergias'] ?? [];

        if (!is_array($rawCondicoes) || !is_array($rawAlergias)) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        $listaCondicoes = [];
        foreach ($rawCondicoes as $item) {
            if (!is_array($item)) {
                continue;
            }

            $vo = new TriagemVO();
            $vo->setIdCondicaoSaude((int) ($item['id_condicao_saude'] ?? 0));
            $vo->setTriagemIdCondicaoSaude($triagemId);
            $vo->setTipoCondicaoIdCondicaoSaude((int) ($item['tipo_condicao_id_condicao_saude'] ?? 0));
            $vo->setEmTratamentoCondicaoSaude((int) ($item['em_tratamento_condicao_saude'] ?? 0));
            $vo->setAlertaCondicaoSaude((int) ($item['alerta_condicao_saude'] ?? 0));
            $vo->setObsCondicaoSaude(trim((string) ($item['obs_condicao_saude'] ?? '')));

            $listaCondicoes[] = $vo;
        }

        $listaAlergias = [];
        foreach ($rawAlergias as $item) {
            if (!is_array($item)) {
                continue;
            }

            $vo = new TriagemVO();
            $vo->setIdTriagemAlergia((int) ($item['id_triagem_alergia'] ?? 0));
            $vo->setTriagemIdAlergia($triagemId);
            $vo->setTipoAlergiaIdAlergia((int) ($item['tipo_alergia_id_alergia'] ?? 0));
            $vo->setAgenteAlergiaAlergia(trim((string) ($item['agente_alergia'] ?? '')));
            $vo->setReacaoAlergiaAlergia(trim((string) ($item['reacao_alergia'] ?? '')));
            $vo->setGravidadeAlergiaIdAlergia((int) ($item['gravidade_id_alergia'] ?? 0));

            $listaAlergias[] = $vo;
        }

        return $this->ctrl_user->CadastrarTriagemCondicaoSaudeCTRL($triagemId, $listaCondicoes, $listaAlergias);
    }

    public function AtualizarTriagemCondicaoSaudeAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdCondicaoSaude((int) ($this->params['id_condicao_saude'] ?? 0));
        $vo->setTriagemIdCondicaoSaude((int) ($this->params['triagem_id_condicao_saude'] ?? 0));
        $vo->setTipoCondicaoIdCondicaoSaude((int) ($this->params['tipo_condicao_id_condicao_saude'] ?? 0));
        $vo->setEmTratamentoCondicaoSaude((int) ($this->params['em_tratamento_condicao_saude'] ?? 0));
        $vo->setAlertaCondicaoSaude((int) ($this->params['alerta_condicao_saude'] ?? 0));
        $vo->setObsCondicaoSaude(trim((string) ($this->params['obs_condicao_saude'] ?? '')));

        return $this->ctrl_user->AtualizarTriagemCondicaoSaudeCTRL($vo);
    }

    public function ExcluirTriagemCondicaoSaudeAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdCondicaoSaude((int) ($this->params['id_condicao_saude'] ?? 0));
        $vo->setTriagemIdCondicaoSaude((int) ($this->params['triagem_id_condicao_saude'] ?? 0));

        return $this->ctrl_user->ExcluirTriagemCondicaoSaudeCTRL($vo);
    }

    public function ListarTriagemCondicaoSaudeAPI()
    {
        $vo = new TriagemVO();

        $vo->setTriagemIdCondicaoSaude((int) ($this->params['triagem_id_condicao_saude'] ?? 0));

        return $this->ctrl_user->ListarTriagemCondicaoSaudeCTRL($vo);
    }

    public function AtualizarTriagemAlergiaAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdTriagemAlergia((int) ($this->params['id_triagem_alergia'] ?? 0));
        $vo->setTriagemIdAlergia((int) ($this->params['triagem_id_alergia'] ?? 0));
        $vo->setTipoAlergiaIdAlergia((int) ($this->params['tipo_alergia_id_alergia'] ?? 0));
        $vo->setAgenteAlergiaAlergia(trim((string) ($this->params['agente_alergia'] ?? '')));
        $vo->setReacaoAlergiaAlergia(trim((string) ($this->params['reacao_alergia'] ?? '')));
        $vo->setGravidadeAlergiaIdAlergia((int) ($this->params['gravidade_id_alergia'] ?? 0));

        return $this->ctrl_user->AtualizarTriagemAlergiaCTRL($vo);
    }

    public function ExcluirTriagemAlergiaAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdTriagemAlergia((int) ($this->params['id_triagem_alergia'] ?? 0));
        $vo->setTriagemIdAlergia((int) ($this->params['triagem_id_alergia'] ?? 0));

        return $this->ctrl_user->ExcluirTriagemAlergiaCTRL($vo);
    }

    public function ListarTriagemAlergiaAPI()
    {
        $vo = new TriagemVO();

        $vo->setTriagemIdAlergia((int) ($this->params['triagem_id_alergia'] ?? 0));

        return $this->ctrl_user->ListarTriagemAlergiaCTRL($vo);
    }

    //#endregion CONDIÇÕES DE SAÚDE E ALERGIAS


    //#region RISCOS

    public function CadastrarTriagemRiscoAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdTriagemRisco((int) ($this->params['id_triagem_risco'] ?? 0));
        $vo->setTriagemIdTriagemRisco((int) ($this->params['triagem_id_triagem_risco'] ?? 0));
        $vo->setTipoRiscoIdTriagemRisco((int) ($this->params['tipo_risco_id_triagem_risco'] ?? 0));
        $vo->setGravidadeIdTriagemRisco((int) ($this->params['gravidade_id_triagem_risco'] ?? 0));
        $vo->setObsIdTriagemRisco(trim((string) ($this->params['obs_triagem_risco'] ?? '')));

        return $this->ctrl_user->CadastrarTriagemRiscoCTRL($vo);
    }

    public function AtualizarTriagemRiscoAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdTriagemRisco((int) ($this->params['id_triagem_risco'] ?? 0));
        $vo->setTriagemIdTriagemRisco((int) ($this->params['triagem_id_triagem_risco'] ?? 0));
        $vo->setTipoRiscoIdTriagemRisco((int) ($this->params['tipo_risco_id_triagem_risco'] ?? 0));
        $vo->setGravidadeIdTriagemRisco((int) ($this->params['gravidade_id_triagem_risco'] ?? 0));
        $vo->setObsIdTriagemRisco(trim((string) ($this->params['obs_triagem_risco'] ?? '')));

        return $this->ctrl_user->AtualizarTriagemRiscoCTRL($vo);
    }

    public function ExcluirTriagemRiscoAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdTriagemRisco((int) ($this->params['id_triagem_risco'] ?? 0));
        $vo->setTriagemIdTriagemRisco((int) ($this->params['triagem_id_triagem_risco'] ?? 0));

        return $this->ctrl_user->ExcluirTriagemRiscoCTRL($vo);
    }

    public function ListarTriagemRiscoAPI()
    {
        $vo = new TriagemVO();

        $vo->setTriagemIdTriagemRisco((int) ($this->params['triagem_id_triagem_risco'] ?? 0));

        return $this->ctrl_user->ListarTriagemRiscoCTRL($vo);
    }

    //#endregion RISCOS


    //#region MEDICAMENTOS

    public function CadastrarTriagemMedicamentoAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdTriagemMedicamento((int) ($this->params['id_triagem_medicamento'] ?? 0));
        $vo->setTriagemIdTriagemMedicamento((int) ($this->params['triagem_id_triagem_medicamento'] ?? 0));
        $vo->setMedicamentoIdTriagemMedicamento((int) ($this->params['medicamento_id_triagem_medicamento'] ?? 0));
        $vo->setDosagemTriagemMedicamento(trim((string) ($this->params['dosagem_triagem_medicamento'] ?? '')));
        $vo->setFrequenciaIdTriagemMedicamento((int) ($this->params['frequencia_id_triagem_medicamento'] ?? 0));
        $vo->setUsoContinuoTriagemMedicamento((int) ($this->params['uso_continuo_triagem_medicamento'] ?? 0));
        $vo->setObservacaoTriagemMedicamento(trim((string) ($this->params['obs_triagem_medicamento'] ?? '')));

        return $this->ctrl_user->CadastrarTriagemMedicamentoCTRL($vo);
    }

    public function AtualizarTriagemMedicamentoAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdTriagemMedicamento((int) ($this->params['id_triagem_medicamento'] ?? 0));
        $vo->setTriagemIdTriagemMedicamento((int) ($this->params['triagem_id_triagem_medicamento'] ?? 0));
        $vo->setMedicamentoIdTriagemMedicamento((int) ($this->params['medicamento_id_triagem_medicamento'] ?? 0));
        $vo->setDosagemTriagemMedicamento(trim((string) ($this->params['dosagem_triagem_medicamento'] ?? '')));
        $vo->setFrequenciaIdTriagemMedicamento((int) ($this->params['frequencia_id_triagem_medicamento'] ?? 0));
        $vo->setUsoContinuoTriagemMedicamento((int) ($this->params['uso_continuo_triagem_medicamento'] ?? 0));
        $vo->setObservacaoTriagemMedicamento(trim((string) ($this->params['obs_triagem_medicamento'] ?? '')));

        return $this->ctrl_user->AtualizarTriagemMedicamentoCTRL($vo);
    }

    public function ExcluirTriagemMedicamentoAPI()
    {
        $vo = new TriagemVO();

        $vo->setIdTriagemMedicamento((int) ($this->params['id_triagem_medicamento'] ?? 0));
        $vo->setTriagemIdTriagemMedicamento((int) ($this->params['triagem_id_triagem_medicamento'] ?? 0));

        return $this->ctrl_user->ExcluirTriagemMedicamentoCTRL($vo);
    }

    public function ListarTriagemMedicamentoAPI()
    {
        $vo = new TriagemVO();

        $vo->setTriagemIdTriagemMedicamento((int) ($this->params['triagem_id_triagem_medicamento'] ?? 0));

        return $this->ctrl_user->ListarTriagemMedicamentoCTRL($vo);
    }

    //#endregion MEDICAMENTOS

}
