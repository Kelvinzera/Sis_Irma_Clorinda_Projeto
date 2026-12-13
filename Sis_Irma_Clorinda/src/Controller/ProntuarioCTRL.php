<?php

namespace Src\Controller;

use Src\_Public\Util;
use DateTime;
use Src\Model\ProntuarioMODEL;
use Src\VO\TriagemRiscoVO; // VO final da cadeia
use Src\VO\TriagemVO;

class ProntuarioCTRL
{
    private ProntuarioMODEL $model;

    public function __construct()
    {
        $this->model = new ProntuarioMODEL;
    }

    /**
     * Controller do Prontuário - bloco da Triagem.
     * Só valida (obrigatórios, flags 0/1, datas, tamanho) e repassa ao Model.
     * Regras que dependem do banco (entrada/saída únicas, uso de medicamento) ficam no Model.
     *
     * Constante nova (arquivo de constantes): TRIAGEM_DADOS_INVALIDOS = -6
     */

    //#region TRIAGEM

    public function CadastrarTriagemCTRL(TriagemVO $vo)
    {
        if (
            empty($vo->getUsuarioIdTriagem())
            || empty($vo->getInternacaoIdTriagem())
            || empty($vo->getTipoTriagemIdTriagem())
            || !$this->camposTriagemValidos($vo)
        ) {

            return TRIAGEM_DADOS_INVALIDOS;
        }

        $paSis = $vo->getPressaoArterialSistolicaTriagem();
        $paDia = $vo->getPressaoArterialDiastolicaTriagem();

        $temSis = !is_null($paSis) && $paSis !== '';
        $temDia = !is_null($paDia) && $paDia !== '';

        // Se preencheu apenas um dos dois, retorna erro específico (ou TRIAGEM_DADOS_INVALIDOS)
        if ($temSis !== $temDia) {
            return TRIAGEM_PA_INCOMPLETA; // ou o código/constante que você usa em MensagemProntuario()
        }

        return $this->model->CadastrarTriagemMODEL($vo);
    }

    public function AtualizarTriagemCTRL(TriagemVO $vo)
    {
        if (empty($vo->getId()) || !$this->camposTriagemValidos($vo)) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->AtualizarTriagemMODEL($vo);
    }

    public function DetalharTriagemCTRL(TriagemVO $vo)
    {
        if (empty($vo->getId())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        $triagem = $this->model->DetalharTriagemMODEL($vo);

        if (is_array($triagem) && !$triagem) {
            return TRIAGEM_NAO_ENCONTRADA;
        }

        return $triagem;
    }

    // Tipo 0 = todos os tipos
    public function ListarTriagensInternacaoCTRL(TriagemVO $vo)
    {
        if (empty($vo->getInternacaoIdTriagem()) || $vo->getTipoTriagemIdTriagem() < 0) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ListarTriagensInternacaoMODEL($vo);
    }


    public function BuscarTriagemEntradaInternacaoCTRL(TriagemVO $vo)
    {
        if (empty($vo->getInternacaoIdTriagem())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->BuscarTriagemEntradaInternacaoMODEL($vo);
    }


    //---- apoio triagem

    public function DetalharNivelConscienciaTriagemCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharNivelConscienciaTriagemMODEL($vo);
    }

    public function DetalharCondicaoFisicaTriagemCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharCondicaoFisicaTriagemMODEL($vo);
    }

    public function DetalharCondicaoPsicologicaTriagemCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharCondicaoPsicologicaTriagemMODEL($vo);
    }

    public function DetalharComportamentoTriagemCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharComportamentoTriagemMODEL($vo);
    }

    public function DetalharEstadoEmocionalTriagemCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharEstadoEmocionalTriagemMODEL($vo);
    }

    public function DetalharAlimentacaoTriagemCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharAlimentacaoTriagemMODEL($vo);
    }

    public function DetalharSonoTriagemCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharSonoTriagemMODEL($vo);
    }

    public function DetalharEstadoGeralTriagemCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharEstadoGeralTriagemMODEL($vo);
    }




    //#endregion TRIAGEM


    //#region USO DE SUBSTÂNCIAS

    public function CadastrarTriagemSubstanciaCTRL(int $triagemId, array $listaSubstancias)
    {
        if ($triagemId <= 0 || empty($listaSubstancias)) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        foreach ($listaSubstancias as $vo) {

            $vo->setTriagemIdSubstancia($triagemId);
            if (!$this->substanciaValida($vo)) {
                return TRIAGEM_DADOS_INVALIDOS;
            }
        }

        return $this->model->CadastrarTriagemSubstanciaMODEL($triagemId, $listaSubstancias);
    }

    public function AtualizarTriagemSubstanciaCTRL(TriagemVO $vo)
    {
        if (
            empty($vo->getIdUsoSubstancia())
            || empty($vo->getTriagemIdSubstancia())
            || !$this->substanciaValida($vo)
        ) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->AtualizarTriagemSubstanciaMODEL($vo);
    }

    public function ExcluirTriagemSubstanciaCTRL(TriagemVO $vo)
    {
        if (empty($vo->getIdUsoSubstancia()) || empty($vo->getTriagemIdSubstancia())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ExcluirTriagemSubstanciaMODEL($vo);
    }

    public function ListarTriagemSubstanciaCTRL(TriagemVO $vo)
    {
        if (empty($vo->getTriagemIdSubstancia())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ListarTriagemSubstanciaMODEL($vo);
    }

    //----apoio cadastro uso substancia


    public function DetalharGrupoSubstanciaCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharGrupoSubstanciaMODEL($vo);
    }


    public function DetalharViaAdmSubstanciaCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharViaAdmSubstanciaMODEL($vo);
    }


    public function DetalharFrequenciaUsoSubstanciaCTRL(TriagemVO $vo)
    {
        return $this->model->DetalharFrequenciaUsoSubstanciaMODEL($vo);
    }



    //#endregion USO DE SUBSTÂNCIAS


    //#region CONDIÇÕES DE SAÚDE E ALERGIAS

    public function CadastrarTriagemCondicaoSaudeCTRL(int $triagemId, array $listaCondicoes, array $listaAlergias)
    {
        if ($triagemId <= 0 || (empty($listaCondicoes) && empty($listaAlergias))) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        foreach ($listaCondicoes as $vo) {
            if (!($vo instanceof TriagemVO)) {
                return TRIAGEM_DADOS_INVALIDOS;
            }
            $vo->setTriagemIdCondicaoSaude($triagemId);
            if (!$this->condicaoSaudeValida($vo)) {
                return TRIAGEM_DADOS_INVALIDOS;
            }
        }

        foreach ($listaAlergias as $vo) {
            if (!($vo instanceof TriagemVO)) {
                return TRIAGEM_DADOS_INVALIDOS;
            }
            $vo->setTriagemIdAlergia($triagemId);
            if (!$this->alergiaValida($vo)) {
                return TRIAGEM_DADOS_INVALIDOS;
            }
        }

        return $this->model->CadastrarTriagemCondicaoSaudeMODEL($triagemId, $listaCondicoes, $listaAlergias);
    }

    public function AtualizarTriagemCondicaoSaudeCTRL(TriagemVO $vo)
    {
        if (
            empty($vo->getIdCondicaoSaude())
            || empty($vo->getTriagemIdCondicaoSaude())
            || !$this->condicaoSaudeValida($vo)
        ) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->AtualizarTriagemCondicaoSaudeMODEL($vo);
    }

    public function ExcluirTriagemCondicaoSaudeCTRL(TriagemVO $vo)
    {
        if (empty($vo->getIdCondicaoSaude()) || empty($vo->getTriagemIdCondicaoSaude())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ExcluirTriagemCondicaoSaudeMODEL($vo);
    }

    public function ListarTriagemCondicaoSaudeCTRL(TriagemVO $vo)
    {
        if (empty($vo->getTriagemIdCondicaoSaude())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ListarTriagemCondicaoSaudeMODEL($vo);
    }

    public function AtualizarTriagemAlergiaCTRL(TriagemVO $vo)
    {
        if (
            empty($vo->getIdTriagemAlergia())
            || empty($vo->getTriagemIdAlergia())
            || !$this->alergiaValida($vo)
        ) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->AtualizarTriagemAlergiaMODEL($vo);
    }

    public function ExcluirTriagemAlergiaCTRL(TriagemVO $vo)
    {
        if (empty($vo->getIdTriagemAlergia()) || empty($vo->getTriagemIdAlergia())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ExcluirTriagemAlergiaMODEL($vo);
    }

    public function ListarTriagemAlergiaCTRL(TriagemVO $vo)
    {
        if (empty($vo->getTriagemIdAlergia())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ListarTriagemAlergiaMODEL($vo);
    }

    //#endregion CONDIÇÕES DE SAÚDE E ALERGIAS


    //#region RISCOS

    public function CadastrarTriagemRiscoCTRL(TriagemVO $vo)
    {
        if (empty($vo->getTriagemIdTriagemRisco()) || !$this->riscoValido($vo)) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->CadastrarTriagemRiscoMODEL($vo);
    }

    public function AtualizarTriagemRiscoCTRL(TriagemVO $vo)
    {
        if (
            empty($vo->getIdTriagemRisco())
            || empty($vo->getTriagemIdTriagemRisco())
            || !$this->riscoValido($vo)
        ) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->AtualizarTriagemRiscoMODEL($vo);
    }

    public function ExcluirTriagemRiscoCTRL(TriagemVO $vo)
    {
        if (empty($vo->getIdTriagemRisco()) || empty($vo->getTriagemIdTriagemRisco())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ExcluirTriagemRiscoMODEL($vo);
    }

    public function ListarTriagemRiscoCTRL(TriagemVO $vo)
    {
        if (empty($vo->getTriagemIdTriagemRisco())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ListarTriagemRiscoMODEL($vo);
    }

    //#endregion RISCOS


    //#region MEDICAMENTOS

    public function CadastrarTriagemMedicamentoCTRL(TriagemVO $vo)
    {
        if (empty($vo->getTriagemIdTriagemMedicamento()) || !$this->medicamentoValido($vo)) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->CadastrarTriagemMedicamentoMODEL($vo);
    }

    public function AtualizarTriagemMedicamentoCTRL(TriagemVO $vo)
    {
        if (
            empty($vo->getIdTriagemMedicamento())
            || empty($vo->getTriagemIdTriagemMedicamento())
            || !$this->medicamentoValido($vo)
        ) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->AtualizarTriagemMedicamentoMODEL($vo);
    }

    public function ExcluirTriagemMedicamentoCTRL(TriagemVO $vo)
    {
        if (empty($vo->getIdTriagemMedicamento()) || empty($vo->getTriagemIdTriagemMedicamento())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ExcluirTriagemMedicamentoMODEL($vo);
    }

    public function ListarTriagemMedicamentoCTRL(TriagemVO $vo)
    {
        if (empty($vo->getTriagemIdTriagemMedicamento())) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ListarTriagemMedicamentoMODEL($vo);
    }

    //#endregion MEDICAMENTOS


    //#region VALIDAÇÕES

    // Campos da aba "Avaliação geral" (iguais no cadastrar e no atualizar)
    private function camposTriagemValidos(TriagemVO $vo): bool
    {
        if (!$vo->getDataTriagem()) {
            return false;
        }

        if (
            empty($vo->getNivelConscienciaIdTriagem())
            || empty($vo->getEstadoGeralIdTriagem())
            || empty($vo->getCondicaoFisicaIdTriagem())
            || empty($vo->getCondicaoPsicologicaIdTriagem())
            || empty($vo->getComportamentoIdTriagem())
            || empty($vo->getEmocionalIdTriagem())
            || empty($vo->getAlimentacaoIdTriagem())
            || empty($vo->getSonoIdTriagem())
        ) {
            return false;
        }

        return true;
    }

    private function substanciaValida(TriagemVO $vo): bool
    {
        if (
            empty($vo->getSubstanciaIdSubstancia())
            || empty($vo->getViaAdministracaoIdSubstancia())
            || empty($vo->getFrequenciaIdSubstancia())
        ) {
            return false;
        }

        // Último uso é opcional; se vier, precisa ser uma data válida e não pode estar no futuro
        $ultimoUso = $vo->getUltimoUsoIdSubstancia();

        if ($ultimoUso === '') {
            return true;
        }

        return $ultimoUso && $ultimoUso <= date('Y-m-d');
    }

    private function condicaoSaudeValida(TriagemVO $vo): bool
    {
        $emTratamento = $vo->getEmTratmentoCondicaoSaude();
        $alerta = $vo->getAlertaCondicaoSaude();

        return !empty($vo->getTipoCondicaoIdCondicaoSaude())
            && in_array($emTratamento, [0, 1], true)
            && in_array($alerta, [0, 1], true);
    }

    private function alergiaValida(TriagemVO $vo): bool
    {
        $agente = trim($vo->getAgenteAlergiaAlergia());
        $reacao = trim($vo->getReacaoAlergiaAlergia());

        if ($agente === '' || mb_strlen($agente) > 100 || mb_strlen($reacao) > 100) {
            return false;
        }

        return !empty($vo->getTipoAlergiaIdAlergia())
            && !empty($vo->getGravidadeAlergiaIdAlergia());
    }

    private function riscoValido(TriagemVO $vo): bool
    {
        return !empty($vo->getTipoRiscoIdTriagemRisco())
            && !empty($vo->getGravidadeIdTriagemRisco());
    }

    private function medicamentoValido(TriagemVO $vo): bool
    {
        $dosagem = trim($vo->getDosagemTriagemMedicamento());

        if ($dosagem === '' || mb_strlen($dosagem) > DOSAGEM_TAMANHO_MAXIMO) {
            return false;
        }

        return !empty($vo->getMedicamentoIdTriagemMedicamento())
            && !empty($vo->getFrequenciaIdTriagemMedicamento())
            && $vo->getUsoContinuoTriagemMedicamento();
    }

    // Id vazio/não informado chega como 0
    /*
    private function idInvalido($valor): bool
    {
        return (int) $valor <= 0;
    }

    private function flagValida(int $valor): bool
    {
        return $valor === 0 || $valor === 1;
    }

    // Formato esperado: 2024-05-24 10:30:00
    private function dataHoraValida(string $valor): bool
    {
        $data = DateTime::createFromFormat('Y-m-d H:i:s', $valor);

        return $data !== false && $data->format('Y-m-d H:i:s') === $valor;
    }

    // Formato esperado: 2024-05-24
    private function dataValida(string $valor): bool
    {
        $data = DateTime::createFromFormat('Y-m-d', $valor);

        return $data !== false && $data->format('Y-m-d') === $valor;
    }
*/
    //#endregion VALIDAÇÕES


    public function ConcluirAbaTriagemEntradaCTRL(int $triagemId, int $statusAba)
    {
        if (
            $triagemId <= 0
            || $statusAba < ABA_STATUS_USO_SUBSTANCIA_CONCLUIDO
            || $statusAba > ABA_STATUS_MEDICAMENTO_E_TRIAGEM_ENTRADA_CONCLUIDO
        ) {
            return TRIAGEM_DADOS_INVALIDOS;
        }

        return $this->model->ConcluirAbaTriagemEntradaMODEL($triagemId, $statusAba);
    }
}
