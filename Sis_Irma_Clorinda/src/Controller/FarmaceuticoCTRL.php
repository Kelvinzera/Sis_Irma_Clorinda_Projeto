<?php

namespace Src\Controller;

use datetime;
use Src\_Public\Util;
use Src\VO\MedicamentoVO;
use Src\VO\MedicamentoComposicaoVO;
use Src\VO\ReceitaItemVO;
use Src\VO\AprazamentoVO;
use Src\VO\AprazamentoEstoqueMedicamentoVO;
use Src\VO\EstoqueMedicamentoVO;
use Src\Model\FarmaceuticoMODEL;
use Src\VO\OutrosMovMedicamentoVO;
use Src\VO\ReceitaMedicaVO;

class FarmaceuticoCTRL
{
    private FarmaceuticoMODEL $model;

    public function __construct()
    {
        $this->model = new FarmaceuticoMODEL;
    }

    //#region MEIDICAMENTO

    public function CadastrarMedicamentoCTRL(MedicamentoVO $vo)
    {

        if (
            empty($vo->getNomeMedicamento()) ||
            empty($vo->getTipoMedicamentoIdMedicamento()) ||
            empty($vo->getComposicoes())
        )
            return -1;

        return $this->model->CadastrarMedicamentoMODEL($vo);
    }

    public function ConsultarMedicamentoCTRL(MedicamentoVO $vo)
    {
        if (
            empty($vo->getTipoMedicamentoIdMedicamento()) ||
            empty($vo->getNivelControleMedicamentoIdMedicamento())
        ) {
            return -1;
        }

        return $this->model->ConsultarMedicamentoMODEL($vo);
    }

    public function AlterarMedicamentoCTRL(MedicamentoVO $vo)
    {
        if (
            empty($vo->getNomeMedicamento()) ||
            empty($vo->getTipoMedicamentoIdMedicamento()) ||
            empty($vo->getComposicoes()) ||

            empty($vo->getId())
        ) {
            return -1;
        }

        return $this->model->AlterarMedicamentoMODEL($vo);
    }

    public function ExcluirMedicamentoCTRL(MedicamentoVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirMedicamentoMODEL($vo);
    }

    public function FiltrarMedicamentoCTRL(MedicamentoVO $vo)
    {
        if (
            empty($vo->getNomeMedicamento())
        ) {
            return -1;
        }

        return $this->model->FitrarMedicamentoMODEL($vo);
    }

    ///-------- apoio cadastro_medicamento

    public function DetalharComposicaoMedicamentoCTRL(MedicamentoVO $vo)
    {

        return $this->model->DetalharComposicaoMedicamentoMODEL($vo);
    }


    public function DetalharUnidadeMedidaConcentracaoMedicamentoCTRL(MedicamentoVO $vo)
    {
        if (empty($vo->getUndMedidaConcentracaoIdMedicamento())) {
            return -1;
        }
        return $this->model->DetalharUnidadeMedidaMedicamentoMODEL($vo);
    }


    public function DetalharUnidadeBaseEstoqueIdMedicamentoCTRL(MedicamentoVO $vo)
    {
        if (empty($vo->getUndBaseEstoqueIdMedicamento())) {
            return -1;
        }
        return $this->model->DetalharUnidadeBaseEstoqueIdMedicamentoMODEL($vo);
    }


    public function DetalharTipoMedicamentoCTRL(MedicamentoVO $vo)
    {
        if (
            empty($vo->getTipoMedicamentoIdMedicamento())
        ) {
            return -1;
        }
        return $this->model->DetalharTipoMedicamentoMODEL($vo);
    }

    public function DetalharNivelControleMedicamentoCTRL(MedicamentoVO $vo)
    {
        if (
            empty($vo->getNivelControleMedicamentoIdMedicamento())
        ) {
            return -1;
        }
        return $this->model->DetalharNivelControleMedicamentoMODEL($vo);
    }

    public function VerificarNomeMedicamentoCTRL(MedicamentoVO $vo)
    {
        if (
            empty($vo->getNomeMedicamento())
        ) {
            return -1;
        }
        return $this->model->VerificarNomeMedicamentoMODEL($vo);
    }

    //#endregion


    //#region RECEITA MÉDICA

    public function CadastrarReceitaMedicaCTRL(ReceitaMedicaVO $vo)
    {

        if (
            empty($vo->getTipoReceitaIdReceita()) ||
            empty($vo->getPacienteIdReceita()) ||
            empty($vo->getPessoaMedicoIdReceita()) ||
            empty($vo->getDataEmissaoReceita()) ||
            empty($vo->getDataVencimentoReceita()) ||
            empty($vo->getNumNotificacaoReceita())
        )
            return -1;

        return $this->model->CadastrarReceitaMedicaMODEL($vo);
    }

    public function ConsultarReceitaMedicaCTRL(ReceitaMedicaVO $vo)
    {
        if (
            empty($vo->getTipoReceitaIdReceita())
            // empty($vo->getPessoaMedicoIdReceita())
        ) {
            return -1;
        }

        return $this->model->ConsultarReceitaMedicaMODEL($vo);
    }

    public function AlterarReceitaMedicaCTRL(ReceitaMedicaVO $vo)
    {
        if (
            empty($vo->getTipoReceitaIdReceita()) ||
            empty($vo->getPacienteIdReceita()) ||
            empty($vo->getPessoaMedicoIdReceita()) ||
            empty($vo->getDataEmissaoReceita()) ||
            empty($vo->getDataVencimentoReceita()) ||
            empty($vo->getNumNotificacaoReceita()) ||

            empty($vo->getIdReceita())
        ) {
            return -1;
        }

        return $this->model->AlterarReceitaMedicaMODEL($vo);
    }

    public function ExcluirReceitaMedicaCTRL(ReceitaMedicaVO $vo): int
    {
        if (
            empty($vo->getIdReceita())
        )
            return 0;

        return $this->model->ExcluirReceitaMedicaMODEL($vo);
    }

    public function FiltrarReceitaMedicaCTRL(ReceitaMedicaVO $vo)
    {
        if (
            //empty($vo->getTipoReceitaIdReceita()) ||
            //empty($vo->getPessoaMedicoIdReceita()) ||
            empty($vo->getNomePaciente())
        ) {
            return -1;
        }

        return $this->model->FitrarReceitaMedicaMODEL($vo);
    }


    ///-------- APOIO

    public function DetalharpacienteReceitaMedicaCTRL(ReceitaMedicaVO $vo)
    {
        if (
            empty($vo->getTipoPessoaIdPessoa())
        ) {
            return -1;
        }

        return $this->model->DetalharPacienteReceitaMedicaMODEL($vo);
    }

    public function DetalharMedicoReceitaMedicaCTRL(ReceitaMedicaVO $vo)
    {
        if (
            empty($vo->getPessoaMedicoIdReceita())
        ) {
            return -1;
        }
        return $this->model->DetalharMedicoReceitaMedicaMODEL($vo);
    }

    public function DetalharTipoReceitaMedicaCTRL(ReceitaMedicaVO $vo)
    {
        if (
            empty($vo->getTipoReceitaIdReceita())
        ) {
            return -1;
        }
        return $this->model->DetalharTipoReceitaMedicaMODEL($vo);
    }

    //#endregion


    //#region RECEITA MÉDICA ITEM + APRAZAMENTO

    // Método pica de validação CADASTRAR E ALTERAR
    private function AgendaAprazamentoValida(AprazamentoVO $vo)
    {
        $tipo = (int)$vo->getTipoAprazamentoIdAprazamento();

        $obrigatorios = [
            $vo->getQtdReceitaItem(),
            $vo->getDataInicioTratamentoReceitaItem(),
        ];

        $temGrade = false;

        if (!is_numeric($vo->getQtdReceitaItem()) || (float)$vo->getQtdReceitaItem() <= 0) {
            return false;
        }

        switch ($tipo) {

            case TIPO_APRAZ_HORARIO_FIXO:
            case TIPO_APRAZ_ATAQUE_MANUTENCAO:
                $temGrade = true;
                $obrigatorios[] = $vo->getDataFimTratamentoReceitaItem();
                $obrigatorios[] = $vo->getPrimeiraHoraReceitaItem();

                $intervalo = $vo->getIntervaloMinutoReceitaItem();
                if (!is_numeric($intervalo) || (int)$intervalo <= 0) {
                    return false;
                }
                $vo->setIntervaloMinutoReceitaItem((int)$intervalo);

                if ($tipo === TIPO_APRAZ_ATAQUE_MANUTENCAO) {
                    $ataque = $vo->getDoseAtaqueAprazamento();
                    if (!is_numeric($ataque) || (float)$ataque <= 0) {
                        return false;
                    }
                }
                break;

            case TIPO_APRAZ_DOSE_UNICA:
                $temGrade = true;
                $obrigatorios[] = $vo->getPrimeiraHoraReceitaItem();
                $vo->setDataFimTratamentoReceitaItem($vo->getDataInicioTratamentoReceitaItem());
                $vo->setIntervaloMinutoReceitaItem(0);
                break;

            case TIPO_APRAZ_SOS:
                $obrigatorios[] = $vo->getDataFimTratamentoReceitaItem();
                $obrigatorios[] = trim((string)$vo->getCriterioUsoReceitaItem());

                $minimo = $vo->getIntervaloMinimoMinutoReceitaItem();
                $maxDia = $vo->getQtdMaximaReceitaItem();

                if (!is_numeric($minimo) || (int)$minimo <= 0) {
                    return false;
                }
                if (!is_numeric($maxDia) || (int)$maxDia <= 0) {
                    return false;
                }

                $vo->setIntervaloMinutoReceitaItem(0);
                $vo->setPrimeiraHoraReceitaItem(null);
                break;

            case TIPO_APRAZ_ACM:
                $obrigatorios[] = $vo->getDataFimTratamentoReceitaItem();

                $vo->setIntervaloMinutoReceitaItem(0);
                $vo->setPrimeiraHoraReceitaItem(null);
                break;


            case TIPO_APRAZ_VOLUME_EM_PERIODO:
                $inicio  = $vo->getDataInicioTratamentoReceitaItem();
                $hora    = $vo->getPrimeiraHoraReceitaItem();
                $duracao = $vo->getDuracaoMinutoReceitaItem();

                if (empty($inicio)) return "ERRO: Data de início vazia";
                if (empty($hora)) return "ERRO: Hora de início vazia";
                if (!is_numeric($duracao) || (int)$duracao <= 0) return "ERRO: Duração inválida";

                // 1. Tenta pegar o ID que veio no Cadastro
                $medicamentoId = $vo->getMedicamentoIdReceitaItem();

                // 2. Se estiver vazio E tiver um ID de item (é uma Alteração), busca na Model
                if (empty($medicamentoId) && !empty($vo->getIdReceitaItem())) {
                    $dadosItem = $this->model->BuscarReceitaItemPorIdMODEL($vo->getIdReceitaItem());
                    if ($dadosItem && !empty($dadosItem['medicamento_id_receita_item'])) {
                        $medicamentoId = (int)$dadosItem['medicamento_id_receita_item'];
                        $vo->setMedicamentoIdReceitaItem($medicamentoId);
                    }
                }

                // 3. Valida com o ID (seja do cadastro ou da alteração)
                if (!$this->model->MedicamentoAceitaVolumeMODEL($medicamentoId)) {
                    return DOSE_SOMENTE_VOLUME_ML;
                }

                // data fim derivada
                $fim = Util::CalcularFimVolumeEmPeriodo($inicio, $hora, (int)$duracao);
                $vo->setDataFimTratamentoReceitaItem($fim->format('Y-m-d'));

                $vo->setIntervaloMinutoReceitaItem(0);
                break;






            case TIPO_APRAZ_HORARIO_IRREGULAR:
                $obrigatorios[] = $vo->getDataFimTratamentoReceitaItem();

                $horarios = $vo->getDataAdministracaoIrregularAprazamento();
                if (!is_array($horarios) || !$horarios) {
                    return false;
                }
                foreach ($horarios as $h) {
                    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', (string)$h)) {
                        return false;
                    }
                }
                if (count($horarios) !== count(array_unique($horarios))) {
                    return false;
                }

                $vo->setIntervaloMinutoReceitaItem(0);
                $vo->setPrimeiraHoraReceitaItem(null);
                break;

            default:
                return false;
        }

        foreach ($obrigatorios as $valor) {
            if (empty($valor) && $valor !== '0') {
                return false;
            }
        }

        // Data final não pode ser anterior a hoje
        $hoje   = new DateTime('today');
        $dataFim = new DateTime($vo->getDataFimTratamentoReceitaItem());
        $dataFim->setTime(0, 0, 0);

        if ($dataFim < $hoje) {
            return DATA_FINAL_INVALIDA;
        }

        // Coerência de datas
        if ($temGrade) {
            $horaInicio = new DateTime($vo->getDataInicioTratamentoReceitaItem() . ' ' . $vo->getPrimeiraHoraReceitaItem());
            $horaFim    = new DateTime($vo->getDataFimTratamentoReceitaItem() . ' 23:59:59');
            return $horaInicio <= $horaFim;
        }

        return $vo->getDataInicioTratamentoReceitaItem() <= $vo->getDataFimTratamentoReceitaItem();
    }



    //CADASTRAR receita_item + aprazamento
    public function CadastrarReceitaItemAprazamentoCTRL(AprazamentoVO $vo)
    {
        $validacao = $this->AgendaAprazamentoValida($vo);

        if ($validacao !== true) {
            return $validacao; // Retorna exatamente o código de erro ou false original
        }

        return $this->model->CadastrarReceitaItemAprazamentoMODEL($vo);
    }



    //ALTERAR receita_item + aprazamento
    public function AlterarReceitaItemAprazamentoCTRL(AprazamentoVO $vo)
    {
        if (!$this->AgendaAprazamentoValida($vo)) {
            return -1;
        }
        return $this->model->AlterarReceitaItemAprazamentoMODEL($vo);
    }


    //EXCLUIR receita_item
    public function ExcluirReceitaItemCTRL(ReceitaItemVO $vo)
    {

        return $this->model->ExcluirReceitaItemMODEL($vo);
    }

    //CONSULTA receita_item
    public function ConsultarReceitaItemCTRL(ReceitaItemVO $vo)
    {
        return $this->model->ConsultarReceitaItemMODEL($vo);
    }


    //CONSULTA aprazamento
    public function ConsultarAprazamentoCTRL(AprazamentoVO $vo)
    {
        /*
        if (
            empty($vo->getTipoAprazamentoIdAprazamento()) ||
            empty($vo->getTipoIntervaloIdAprazamento())
            // empty($vo->getPessoaMedicoIdReceita())
        ) {
            return -1;
        }
        */

        return $this->model->ConsultarAprazamentoMODEL($vo);
    }


    public function ListarGradeAprazamentoCTRL(AprazamentoVO $vo)
    {
        if (empty($vo->getReceitaItemIdAprazamento())) {
            return -1;
        }
        return $this->model->ListarGradeAprazamentoMODEL($vo);
    }


    //RECUSA/ não adm medicamento
    public function NaoAdministrarAprazamentoCTRL(AprazamentoVO $vo)
    {
        if (empty($vo->getIdAprazamento()) || empty($vo->getMotivoNaoAdministracaoIdAprazamento())) {
            return DADOS_INVALIDOS;
        }

        if (
            $vo->getMotivoNaoAdministracaoIdAprazamento() == OUTRO_MOTIVO_NAO_ADMINISTRACAO
            && trim((string)$vo->getObsGeralAprazamento()) === ''
        ) {
            return DADOS_INVALIDOS;
        }

        return $this->model->NaoAdministrarAprazamentoMODEL($vo);
    }

    /*
    public function RecusarAprazamentoCTRL(AprazamentoVO $vo)
    {
        if (empty($vo->getIdAprazamento()) || empty($vo->getDataRecusaRealAprazamento()) || empty(trim((string)$vo->getObsGeralAprazamento()))) {
            return -1;
        }
        return $this->model->RecusarAprazamentoMODEL($vo);
    }*/


    //ADMINISTRAR aprazamento
    public function AdministrarAprazamentoCTRL(AprazamentoEstoqueMedicamentoVO $vo)
    {
        // dose da grade traz o id do aprazamento; registro livre traz o id do item
        $registroLivre = empty($vo->getIdAprazamento());

        if (
            ($registroLivre && empty($vo->getIdReceitaItem())) ||
            empty($vo->getDataAdministracaoRealAprazamento()) ||
            (float)$vo->getDoseRealAprazamento() <= 0 ||
            (float)$vo->getQtdConsumidaAprazamentoEstoqueMedicamento() <= 0
        ) {
            return DADOS_INVALIDOS;
        }

        return $this->model->AdministrarAprazamentoMODEL($vo);
    }


    public function SuspenderReceitaItemCTRL(ReceitaItemVO $vo)
    {
        // 1. Valida se o ID veio
        if (empty($vo->getIdReceitaItem())) {
            return -1; // Ou retorne o seu padrão de erro de dados inválidos
        }

        return $this->model->SuspenderReceitaItemMODEL($vo);
    }


    public function EstornarAdministracaoAprazamentoCTRL(AprazamentoVO $vo)
    {

        return $this->model->EstornarAdministracaoAprazamentoMODEL($vo);
    }



    public function DetalharReceitaItemCTRL(AprazamentoVO $vo)
    {

        return $this->model->DetalharReceitaItemMODEL($vo);
    }

    public function DetalharDoseAprazamentoCTRL(AprazamentoVO $vo)
    {

        return $this->model->DetalharDoseAprazamentoMODEL($vo);
    }



    public function DetalharReceitaCTRL(AprazamentoVO $vo)
    {

        return $this->model->DetalharReceitaMODEL($vo);
    }


    public function VerificarNomeMedicamentoAlocadoCTRL(ReceitaItemVO $vo)
    {
        if (
            empty($vo->getReceitaIdReceitaItem())
            // empty($vo->getPessoaMedicoIdReceita())
        ) {
            return -1;
        }

        return $this->model->VerificarNomeMedicamentoAlocadoMODEL($vo);
    }


    public function ListarMedicamentoNaoVencidoCTRL(ReceitaItemVO $vo)
    {
        /*if (
            empty($vo->getReceitaIdReceitaItem()) 
            // empty($vo->getPessoaMedicoIdReceita())
        ) {
            return -1;
        }*/

        return $this->model->ListarMedicamentoNaoVencidoMODEL($vo);
    }


    public function DetalharTipoAprazamentoCTRL(AprazamentoVO $vo)
    {
        return $this->model->DetalharTipoAprazamentoMODEL($vo);
    }


    public function DetalharJustificativaBaixaForaHorarioIdAprazamentoCTRL(AprazamentoVO $vo)
    {
        return $this->model->DetalharJustificativaBaixaForaHorarioIdAprazamentoMODEL($vo);
    }


    public function DetalharMotivoNaoAdmIdAprazamentoCTRL(AprazamentoVO $vo)
    {
        return $this->model->DetalharMotivoNaoAdmIdAprazamentoMODEL($vo);
    }


    public function DetalharMotivoEstornoIdAprazamentoCTRL(AprazamentoVO $vo)
    {
        return $this->model->DetalharMotivoEstornoIdAprazamentoMODEL($vo);
    }


    public function DetalharMotivoSuspensaoIdAprazamentoCTRL(AprazamentoVO $vo)
    {

        return $this->model->DetalharMotivoEstornoIdAprazamentoMODEL($vo);
    }


    //#endregion RECEITA MÉDICA ITEM + APRAZAMENTO


    //#region ENTRADA_ESTOQUE_MEDICAMENTO

    public function InserirEntradaMedicamentoCTRL(EstoqueMedicamentoVO $vo): int
    {
        if (
            empty($vo->getMedicamentoIdEstoqueMedicamento()) ||
            empty($vo->getLoteEstoqueMedicamento()) ||
            empty($vo->getOrigemMovMedicamentoIdEstoqueMedicamento()) ||
            empty($vo->getQtdEmbalagemEstoqueMedicamento()) ||

            empty($vo->getDataVencimentoEstoqueMedicamento()) ||
            $vo->getQtdInicialEstoqueMedicamento() <= 0
        ) {
            return 0;
        }

        $origem = $vo->getOrigemMovMedicamentoIdEstoqueMedicamento();

        if ($origem == COMPRA_CLINICA && empty($vo->getMovFinanceiraIdEstoqueMedicamento()))
            return 0;

        if ($origem == COMPRA_DEDICADA_PACIENTE && empty($vo->getPacienteIdEstoqueMedicamento()))
            return 0;

        $vo->setQtdFinalEstoqueMedicamento($vo->getQtdInicialEstoqueMedicamento());

        $vo->setDataEntradaEstoqueMedicamento(Util::DataAtual());

        return $this->model->InserirEntradaMedicamentoMODEL($vo);
    }


    public function AlterarEntradaMedicamentoCTRL(EstoqueMedicamentoVO $vo)
    {
        if ($vo->getIdEstoqueMedicamento() <= 0) {
            return ENTRADA_NAO_ENCONTRADA;
        }

        // Obrigatórios básicos (Lote)
        if ($vo->getLoteEstoqueMedicamento() === '' || $vo->getLoteEstoqueMedicamento() === null) {
            return ENTRADA_DADOS_INVALIDOS;
        }

        // Datas
        $fab  = \DateTime::createFromFormat('Y-m-d', $vo->getDataFabricacaoEstoqueMedicamento());
        $venc = \DateTime::createFromFormat('Y-m-d', $vo->getDataVencimentoEstoqueMedicamento());

        if (!$fab || !$venc || $venc < $fab) {
            return ENTRADA_DADOS_INVALIDOS;
        }

      

        // Repassa para a MODEL (ela vai buscar o tipo e as quantidades do banco)
        return $this->model->AlterarEntradaMedicamentoMODEL($vo);
    }





    public function AjustarSaldoLoteCTRL(OutrosMovMedicamentoVO $vo)
    {
        return $this->model->AjustarSaldoLoteMODEL($vo);
    }



    public function ListarEstoqueMedicamentoCTRL()
    {
        return $this->model->ListarEstoqueMedicamentoMODEL();
    }


    public function ListarLotesPorMedicamentoCTRL(EstoqueMedicamentoVO $vo)
    {
        if (empty($vo->getMedicamentoIdEstoqueMedicamento())) {
            return 0;
        }
        return $this->model->ListarLotesPorMedicamentoMODEL($vo);
    }


    public function ExcluirEntradaMedicamentoCTRL(EstoqueMedicamentoVO $vo): int
    {
        if ((int) $vo->getIdEstoqueMedicamento() <= 0) {
            return -1; //LOTE_NAO_ENCONTRADO;
        }
        return $this->model->ExcluirEntradaMedicamentoMODEL($vo);
    }

    //------------ apoio ao cadastro


    public function DetalharJustificativaAjusteSaidaCTRL(EstoqueMedicamentoVO $vo)
    {
        return $this->model->DetalharJustificativaAjusteSaidaMODEL($vo);
    }

    public function DetalharJustificativaAjusteEntradaCTRL(EstoqueMedicamentoVO $vo)
    {
        return $this->model->DetalharJustificativaAjusteEntradaMODEL($vo);
    }



    public function CarregarSelectMedicamentosCTRL(EstoqueMedicamentoVO $vo)
    {
        return $this->model->CarregarSelectMedicamentosMODEL($vo);
    }


    public function CarregarSelectTiposEntradaCTRL(EstoqueMedicamentoVO $vo)
    {
        if (empty($vo->getOrigemMovMedicamentoIdEstoqueMedicamento())) {
            return -1;
        }
        return $this->model->CarregarSelectTiposEntradaMODEL($vo);
    }


    public function CarregarSelectMovFinanceiraCTRL(EstoqueMedicamentoVO $vo): array
    {
        $dados = $this->model->CarregarSelectMovFinanceiraMODEL($vo);

        // Formatação composta do texto do Select para facilitar a exibição no Front-End
        // Exemplo: "NF 85803 - Distribuidora Saúde - R$ 1.500,00 (20/01/2026)"
        return array_map(function ($item) {

            $valorFormatado = number_format($item['valor_liquido_mov_financeira'] / 100, 2, ',', '.');

            $dataFormatada = date('d/m/Y', strtotime($item['data_emissao_mov_financeira']));

            $item['label_select'] = "#{$item['id_mov_financeira']} - {$item['descricao_mov_financeira']} | R$ {$valorFormatado} ({$dataFormatada})";
            return $item;
        }, $dados);
    }

    public function DetalharPacienteEntradaMedicamentoCTRL(ReceitaMedicaVO $vo)
    {
        if (
            empty($vo->getTipoPessoaIdPessoa())
        ) {
            return -1;
        }

        return $this->model->DetalharPacienteEntradaMedicamentoMODEL($vo);
    }

    //#endregion ENTRADA_ESTOQUE_MEDICAMENTO
}
