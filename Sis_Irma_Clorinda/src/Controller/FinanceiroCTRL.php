<?php

namespace Src\Controller;

use Src\_Public\Util;
use Src\VO\ContaBancariaVO;
use Src\VO\CategoriaDespesaVO;
use Src\VO\CategoriaReceitaVO;
use Src\VO\CentroCustosVO;
use Src\VO\MovFinanceiraVO;
use Src\VO\PlanoFinanceiroVO;
use Src\VO\CobrancaPacienteVO;
use Src\VO\FechamentoFinanceiroVO;
use Src\VO\LogErroVO;
use Src\Model\FinanceiroMODEL;

class FinanceiroCTRL
{
    private FinanceiroMODEL $model;

    public function __construct()
    {
        $this->model = new FinanceiroMODEL;
    }

    //#region CONTA BANCARIA

    public function CadastrarContaBancariaCTRL(ContaBancariaVO $vo)
    {
        if (
            empty($vo->getNomeConta()) || empty($vo->getStatusContaIdConta()) || empty($vo->getTipoContaIdConta()) || empty($vo->getSaldoInicialConta())
        ) {
            return -1;
        }

        return $this->model->CadastrarContaBancariaMODEL($vo);
    }

    public function ConsultarContaBancariaCTRL(ContaBancariaVO $vo)
    {

        if (
            empty($vo->getStatusContaIdConta()) || empty($vo->getTipoContaIdConta())
        ) {
            return -1;
        }

        return $this->model->ConsultarContaBancariaMODEL($vo);
    }

    public function AlterarContaBancariaCTRL(ContaBancariaVO $vo)
    {
        if (
            empty($vo->getNomeConta()) || empty($vo->getStatusContaIdConta()) || empty($vo->getTipoContaIdConta()) || empty($vo->getSaldoInicialConta())
        ) {
            return -1;
        }

        return $this->model->AlterarContaBancariaMODEL($vo);
    }

    public function ExcluirContaBancariaCTRL(ContaBancariaVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirContaBancariaMODEL($vo);
    }

    public function FiltrarContaBancariaCTRL(ContaBancariaVO $vo)
    {

        if (
            empty($vo->getNomeConta())
        ) {
            return -1;
        }

        return $this->model->FitrarContaBancariaMODEL($vo);
    }

    ///-------- APOIO AO CADASTRO CONTA_BANCARIA

    public function VerificarNomeContaBancariaCTRL(ContaBancariaVO $vo)
    {
        if (
            empty($vo->getNomeConta()) || empty($vo->getNomeConta())
        ) {
            return -1;
        }
        return $this->model->VerificarNomeContaBancariaMODEL($vo);
    }

    public function DetalharTipoContaBancariaCTRL(ContaBancariaVO $vo)
    {
        if (
            empty($vo->getTipoContaIdConta())
        ) {
            return -1;
        }
        return $this->model->DetalharTipoContaBancariaMODEL($vo);
    }

    public function DetalharStatusContaBancariaCTRL(ContaBancariaVO $vo)
    {
        if (
            empty($vo->getStatusContaIdConta())
        ) {
            return -1;
        }
        return $this->model->DetalharStatusContaBancariaMODEL($vo);
    }

    //#endregion


    //#region CENTRO_CUSTOS

    public function CadastrarCentroCustosCTRL(CentroCustosVO $vo)
    {
        if (
            empty($vo->getPessoaIdCentroCustos()) ||
            empty($vo->getTipoCentroCustosIdCentroCustos()) ||
            empty($vo->getNomeCentroCustos()) ||
            empty($vo->getStatusCentroCustosIdCentroCustos())
        ) {
            return -1;
        }

        return $this->model->CadastrarCentroCustosMODEL($vo);
    }

    public function ConsultarCentroCustosCTRL(CentroCustosVO $vo)
    {

        if (
            //empty($vo->getPessoaIdCentroCustos()) || 
            empty($vo->getTipoCentroCustosIdCentroCustos()) ||
            empty($vo->getStatusCentroCustosIdCentroCustos())
        ) {
            return -1;
        }

        return $this->model->ConsultarCentroCustosMODEL($vo);
    }

    public function AlterarCentroCustosCTRL(CentroCustosVO $vo)
    {
        if (
            empty($vo->getPessoaIdCentroCustos()) ||
            empty($vo->getTipoCentroCustosIdCentroCustos()) ||
            empty($vo->getNomeCentroCustos()) ||
            empty($vo->getStatusCentroCustosIdCentroCustos()) ||

            empty($vo->getId())
        ) {
            return -1;
        }

        return $this->model->AlterarCentroCustosMODEL($vo);
    }

    public function ExcluirCentroCustosCTRL(CentroCustosVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirCentroCustosMODEL($vo);
    }

    public function FiltrarCentroCustosCTRL(CentroCustosVO $vo)
    {

        if (
            empty($vo->getNomeCentroCustos())
        ) {
            return -1;
        }

        return $this->model->FitrarCentroCustosMODEL($vo);
    }

    ///-------- APOIO AO CADASTRO CENTRO_CUSTOS

    public function VerificarNomeCentroCustosCTRL(CentroCustosVO $vo)
    {
        if (
            empty($vo->getNomeCentroCustos())
        ) {
            return -1;
        }
        return $this->model->VerificarNomeCentroCustosMODEL($vo);
    }


    public function DetalharPessoaCentroCustosCTRL(CentroCustosVO $vo)
    {
        if (
            empty($vo->getPessoaIdCentroCustos())
        ) {
            return -1;
        }
        return $this->model->DetalharPessoaCentroCustosMODEL($vo);
    }

    public function DetalharTipoCentroCustosCTRL(CentroCustosVO $vo)
    {
        if (
            empty($vo->getTipoCentroCustosIdCentroCustos())
        ) {
            return -1;
        }
        return $this->model->DetalharTipoCentroCustosMODEL($vo);
    }

    public function DetalharStatusCentroCustosCTRL(CentroCustosVO $vo)
    {
        if (
            empty($vo->getStatusCentroCustosIdCentroCustos())
        ) {
            return -1;
        }
        return $this->model->DetalharStatusCentroCustosMODEL($vo);
    }

    //#endregion


    //#region CATEGORIA_DESPESA

    public function CadastrarCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {
        if (
            empty($vo->getNomeCategoriaDespesa())
            //empty($vo->getDescricaoCategoriaDespesa()) ||
            //empty($vo->getStatusCategoriaIdCategoriaDespesa()) ||
            //empty($vo->getTipoCategoriaIdCategoriaDespesa())
        ) {
            return -1;
        }

        return $this->model->CadastrarCategoriaDespesaMODEL($vo);
    }

    public function ConsultarCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {

        if (
            empty($vo->getStatusCategoriaIdCategoriaDespesa()) ||
            empty($vo->getTipoCategoriaIdCategoriaDespesa()) ||
            empty($vo->getCorCategoriaIdCategoriaDespesa())
        ) {
            return -1;
        }

        return $this->model->ConsultarCategoriaDespesaMODEL($vo);
    }

    public function AlterarCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {
        if (
            empty($vo->getNomeCategoriaDespesa()) ||
            empty($vo->getDescricaoCategoriaDespesa()) ||
            empty($vo->getStatusCategoriaIdCategoriaDespesa()) ||
            empty($vo->getTipoCategoriaIdCategoriaDespesa()) ||

            empty($vo->getId())
        ) {
            return -1;
        }

        return $this->model->AlterarCategoriaDespesaMODEL($vo);
    }

    public function ExcluirCategoriaDespesaCTRL(CategoriaDespesaVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirCategoriaDespesaMODEL($vo);
    }

    public function FiltrarCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {

        if (
            empty($vo->getNomeCategoriaDespesa())
        ) {
            return -1;
        }

        return $this->model->FitrarCategoriaDespesaMODEL($vo);
    }

    ///-------- APOIO AO CADASTRO CATEGORIA_DESPESA

    public function VerificarNomeCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {
        if (
            empty($vo->getNomeCategoriaDespesa())
        ) {
            return -1;
        }
        return $this->model->VerificarNomeCategoriaDespesaMODEL($vo);
    }

    public function VerificarExcluirNomeCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {
        if (
            empty($vo->getCategoriaDespesaIdCategoriaDespesa())
        ) {
            return -1;
        }
        return $this->model->VerificarExcluirNomeCategoriaDespesaMODEL($vo);
    }


    public function DetalharCentroCustosCategoriaDespesaCTRL()
    {
        /* if (
            empty($vo->getCentroCustosIdCategoriaDespesa())
        ) {
            return -1;
        }*/
        return $this->model->DetalharCentroCustosCategoriaDespesaMODEL();
    }

    public function DetalharCorCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {
        if (
            empty($vo->getCorCategoriaIdCategoriaDespesa())
        ) {
            return -1;
        }
        return $this->model->DetalharCorCategoriaDespesaMODEL($vo);
    }

    public function DetalharTipoCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {
        if (
            empty($vo->getTipoCategoriaIdCategoriaDespesa())
        ) {
            return -1;
        }
        return $this->model->DetalharTipoCategoriaDespesaMODEL($vo);
    }

    public function DetalharStatusCategoriaDespesaCTRL(CategoriaDespesaVO $vo)
    {
        if (
            empty($vo->getStatusCategoriaIdCategoriaDespesa())
        ) {
            return -1;
        }
        return $this->model->DetalharStatusCategoriaDespesaMODEL($vo);
    }

    public function DetalharSuperiorCategoriaDespesaCTRL(LogErroVO $vo)
    {

        return $this->model->DetalharSuperiorCategoriaDespesaMODEL($vo);
    }

    //#endregion


    //#region CATEGORIA_RECEITA

    public function CadastrarCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {
        if (
            empty($vo->getNomeCategoriaReceita())
            //empty($vo->getDescricaoCategoriaReceita()) ||
            //empty($vo->getStatusCategoriaIdCategoriaReceita()) ||
            //empty($vo->getTipoCategoriaIdCategoriaReceita())
        ) {
            return -1;
        }

        return $this->model->CadastrarCategoriaReceitaMODEL($vo);
    }

    public function ConsultarCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {

        if (
            empty($vo->getStatusCategoriaIdCategoriaReceita()) ||
            empty($vo->getTipoCategoriaIdCategoriaReceita()) ||
            empty($vo->getCorCategoriaIdCategoriaReceita())
        ) {
            return -1;
        }

        return $this->model->ConsultarCategoriaReceitaMODEL($vo);
    }

    public function AlterarCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {
        if (
            empty($vo->getNomeCategoriaReceita()) ||
            //empty($vo->getDescricaoCategoriaReceita()) ||
            //empty($vo->getStatusCategoriaIdCategoriaReceita()) ||
            //empty($vo->getTipoCategoriaIdCategoriaReceita()) ||

            empty($vo->getId())
        ) {
            return -1;
        }

        return $this->model->AlterarCategoriaReceitaMODEL($vo);
    }

    public function ExcluirCategoriaReceitaCTRL(CategoriaReceitaVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirCategoriaReceitaMODEL($vo);
    }

    public function FiltrarCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {

        if (
            empty($vo->getNomeCategoriaReceita())
        ) {
            return -1;
        }

        return $this->model->FitrarCategoriaReceitaMODEL($vo);
    }

    ///-------- APOIO AO CADASTRO CATEGORIA_DESPESA

    public function VerificarNomeCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {
        if (
            empty($vo->getNomeCategoriaReceita())
        ) {
            return -1;
        }
        return $this->model->VerificarNomeCategoriaReceitaMODEL($vo);
    }

    public function VerificarExcluirNomeCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {
        if (
            empty($vo->getCategoriaReceitaIdCategoriaReceita())
        ) {
            return -1;
        }
        return $this->model->VerificarExcluirNomeCategoriaReceitaMODEL($vo);
    }

    public function DetalharCorCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {
        if (
            empty($vo->getCorCategoriaIdCategoriaReceita())
        ) {
            return -1;
        }
        return $this->model->DetalharCorCategoriaReceitaMODEL($vo);
    }

    public function DetalharTipoCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {
        if (
            empty($vo->getTipoCategoriaIdCategoriaReceita())
        ) {
            return -1;
        }
        return $this->model->DetalharTipoCategoriaReceitaMODEL($vo);
    }

    public function DetalharStatusCategoriaReceitaCTRL(CategoriaReceitaVO $vo)
    {
        if (
            empty($vo->getStatusCategoriaIdCategoriaReceita())
        ) {
            return -1;
        }
        return $this->model->DetalharStatusCategoriaReceitaMODEL($vo);
    }

    public function DetalharSuperiorCategoriaReceitaCTRL(LogErroVO $vo)
    {

        return $this->model->DetalharSuperiorCategoriaReceitaMODEL($vo);
    }

    //#endregion


    //#region MOVIMENTACAO_FINANCEIRA


    public function CadastrarEmAbertoMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        if (
            empty($vo->getUsuarioIdMovFinanceira()) ||
            empty($vo->getContaIdMovFinanceira()) ||
            empty($vo->getTipoMovimentacaoIdMovFinanceira()) ||
            empty($vo->getValorMovFinanceira()) ||
            //empty($vo->getValorDescontoMovFinanceira()) ||
            empty($vo->getDataVencimentoMovFinanceira())
        ) {
            return -1;
        }

        $valorBruto = $vo->getValorMovFinanceira() ?? 0;
        $valorDesconto = $vo->getValorDescontoMovFinanceira() ?? 0;

        $valorLiquido = $valorBruto - $valorDesconto;

        $vo->setValorLiquidoMovFinanceira($valorLiquido);

        $vo->setDataEmissaoMovFinanceira(Util::DataAtual());

        // Normaliza para comparar apenas YYYY-MM-DD
        $dataVencimento = date('Y-m-d', strtotime($vo->getDataVencimentoMovFinanceira()));
        $dataAtual = date('Y-m-d'); // Pega apenas a data atual (sem horas)

        $status = ($dataVencimento < $dataAtual)
            ? MOV_FINANCEIRA_VENCIDO
            : MOV_FINANCEIRA_EM_ABERTO;

        // Seta o status no próprio VO
        $vo->setStatusPagIdMovFinanceira($status);

        return $this->model->CadastrarEmAbertoMovFinanceiraMODEL($vo);
    }


    public function AlterarMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        if (
            ///empty($vo->getUsuarioIdMovFinanceira()) ||
            empty($vo->getContaIdMovFinanceira()) ||
            //empty($vo->getTipoMovimentacaoIdMovFinanceira()) ||
            //empty($vo->getValorMovFinanceira()) ||
            empty($vo->getDataVencimentoMovFinanceira())
        ) {
            return -1;
        }


        return $this->model->AlterarMovFinanceiraMODEL($vo);
    }

    public function ConsultarMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getStatusContaIdConta()) || empty($vo->getTipoContaIdConta())
        ) {
            return -1;
        }
        */

        return $this->model->ConsultarMovFinanceiraMODEL($vo);
    }

    public function ExcluirMovFinanceiraCTRL(MovFinanceiraVO $vo): int
    {
        if (
            empty($vo->getIdMovFinanceira())
        )
            return -1;

        return $this->model->ExcluirMovFinanceiraMODEL($vo);
    }

    //--- cancelamento

    public function CancelamentoMovFinanceiraCTRL(MovFinanceiraVO $vo): int
    {
        if (
            empty($vo->getDataCancelamentoMovFinanceira()) ||
            empty($vo->getMotivoCancelamentoMovFinanceira()) ||
            empty($vo->getUsuarioCancelamentoIdMovFinanceira()) ||
            empty($vo->getIdMovFinanceira())
        ) {
            return -1;
        }

        // --- TRAVA DE EDIÇÃO / PERÍODO / PLANO RENEGOCIADO ---
        $podeEditar = $this->model->VerificarEdicaoMovFinanceira($vo);
        if ($podeEditar === -1 || empty($podeEditar) || $podeEditar['pode_editar'] == 0) {
            return -1; // Bloqueado por regra do sistema
        }

        // --- TRAVA DO PLANO FINANCEIRO ---
        $isUltimaDoPlano = $this->model->VerificarUltimaMovPendentePlanoFinanceiroMODEL($vo);

        if ($isUltimaDoPlano) {
            return -1;
        }

        return $this->model->CancelamentoMovFinanceiraMODEL($vo);
    }

    //--- restaurar mov fin

    public function RestaurarMovFinanceiraCTRL(MovFinanceiraVO $vo): int
    {
        if (empty($vo->getIdMovFinanceira())) {
            return -1;
        }

        // 1. Busca os status da movimentação no banco
        $verificacao = $this->model->VerificarEdicaoMovFinanceira($vo);

        if ($verificacao === -1 || empty($verificacao)) {
            return -1;
        }

        // 2. Se a movimentação NÃO estiver cancelada, não há o que restaurar
        if (!isset($verificacao['is_cancelado']) || $verificacao['is_cancelado'] == 0) {
            return -1;
        }

        // 3. Bloqueia APENAS se pertencer a um plano renegociado ou período fechado
        if (($verificacao['plano_renegociado'] ?? 0) == 1 || ($verificacao['periodo_fechado'] ?? 0) == 1) {
            return -10;
        }

        // 4. Executa a restauração no banco
        return $this->model->RestaurarMovFinanceiraMODEL($vo);
    }

    //--- baixa

    public function BaixaMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        if (
            empty($vo->getUsuarioPagamentoIdMovFinanceira()) ||
            empty($vo->getFormaPagamentoIdMovFinanceira()) ||
            empty($vo->getDataPagamentoMovFinanceira()) ||
            empty($vo->getIdMovFinanceira())
        ) {
            return -1;
        }

        // --- TRAVA DE EDIÇÃO / PERÍODO / PLANO RENEGOCIADO ---
        $podeEditar = $this->model->VerificarEdicaoMovFinanceira($vo);
        if ($podeEditar === -1 || empty($podeEditar) || $podeEditar['pode_editar'] == 0) {
            return -10;
        }

        return $this->model->BaixaMovFinanceiraMODEL($vo);
    }

    //--- conciliação e fechamento periodo 

    public function AlterarStatusConciliacaoMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        if (
            empty($vo->getIdMovFinanceira()) ||
            empty($vo->getConciliacaoMovFinanceira()) ||
            empty($vo->getUsuarioConciliacaoIdMovFinanceira())
        ) {
            return -1;
        }

        // --- TRAVA DE EDIÇÃO / PERÍODO / PLANO RENEGOCIADO ---
        $podeEditar = $this->model->VerificarEdicaoMovFinanceira($vo);
        if ($podeEditar === -1 || empty($podeEditar) || $podeEditar['pode_editar'] == 0) {
            return -10;
        }

        $vo->setConciliacaoMovFinanceira($vo->getConciliacaoMovFinanceira() == MOV_FINANCEIRA_CONCILIADA ? MOV_FINANCEIRA_NAO_CONCILIADA : MOV_FINANCEIRA_CONCILIADA);

        return $this->model->AlterarStatusConciliacaoMovFinanceiraMODEL($vo);
    }

    //--- estorno

    public function EstornoMovFinanceiraCTRL(MovFinanceiraVO $vo): int
    {
        if (
            empty($vo->getIdMovFinanceira()) ||
            empty($vo->getMotivoEstornoMovFinanceira())
        ) {
            return -1;
        }

        // --- TRAVA DE EDIÇÃO / PERÍODO / PLANO RENEGOCIADO ---
        //Para estornar, a movimentação deve estar paga, mas não pode pertencer a um período fechado.
        $verificacao = $this->model->VerificarEdicaoMovFinanceira($vo);

        if (isset($verificacao['periodo_fechado']) && $verificacao['periodo_fechado'] == 1) {
            return -1; // Bloqueado: período fechado não aceita estorno
        }

        return $this->model->EstornoMovFinanceiraMODEL($vo);
    }


    //---filtro

    public function FiltrarMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getDataEmissaoInicialMovFinanceira()) ||
            empty($vo->getDataEmissaoFinalMovFinanceira()) ||
            empty($vo->getStatusPagIdMovFinanceira())
        ) {
            return -1;
        }
        */

        $rangeEmissao = ($vo->getDataEmissaoInicialMovFinanceira() && $vo->getDataEmissaoFinalMovFinanceira());

        $statusMovFinanceira = $vo->getStatusPagIdMovFinanceira();

        return $this->model->FitrarMovFinanceiraMODEL($vo, $rangeEmissao, $statusMovFinanceira);
    }

    ///-------- APOIO AO CADASTRO MOV_FIN

    /*
    public function DetalharCentroCustosMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        
        if (
            empty($vo->getCentroCustosIdMovFinanceira()) 
        ) {
            return -1;
        }
        return $this->model->DetalharCentroCustosMovFinanceiraMODEL($vo);
    }
    */

    public function DetalharContaBancariaMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getContaIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharContaBancariaMovFinanceiraMODEL($vo);
    }

    public function DetalharDespesaMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getContaIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharDespesaMovFinanceiraMODEL($vo);
    }

    public function DetalharTipoMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getContaIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharTipoMovFinanceiraMODEL($vo);
    }

    public function DetalharReceitaMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getContaIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharReceitaMovFinanceiraMODEL($vo);
    }

    public function DetalharFormaPgMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getFormaPagamentoIdMovFinanceira())
        ) {
            return -1;
        }
        */
        return $this->model->DetalharFormaPgMovFinanceiraMODEL($vo);
    }

    public function DetalharPacienteMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getPacienteIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharPacienteMovFinanceiraMODEL($vo);
    }

    public function DetalharFornecedorMovFinanceiraCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getPessoaIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharFornecedorMovFinanceiraMODEL($vo);
    }

    //#endregion MOVIMENTACAO_FINANCEIRA


    //#region FECHAMENTO_FINANCEIRO

    public function CadastrarOuAlterarFechamentoFinanceiroCTRL(FechamentoFinanceiroVO $vo)
    {
        if (
            empty($vo->getUsuarioIdFechamentoFinanceiro()) ||
            empty($vo->getDataFechamentoFinanceiro()) ||
            empty($vo->getAnoFechamentoFinanceiro()) ||
            empty($vo->getMesFechamentoFinanceiro())
        ) {
            return -1;
        }

        return $this->model->CadastrarOuAlterarFechamentoFinanceiroMODEL($vo);
    }

    public function ReabrirFechamentoFinanceiroCTRL(FechamentoFinanceiroVO $vo)
    {
        if (
            empty($vo->getId()) ||
            empty($vo->getUsuarioReaberturaIdFechamentoFinanceiro()) ||
            empty($vo->getMotivoReaberturaFechamentoFinanceiro())
        ) {
            return -1;
        }

        // Data gerada no servidor, não confia no relógio do front
        $vo->setDataReaberturaFechamentoFinanceiro(Util::DataHoraAtual());
        

        return $this->model->ReabrirFechamentoFinanceiroMODEL($vo);
    }

    public function FiltrarFechamentoFinanceiroCTRL(FechamentoFinanceiroVO $vo)
    {
        if (
            empty($vo->getMesFechamentoFinanceiro()) ||
            empty($vo->getAnoFechamentoFinanceiro())
        ) {
            return -1;
        }

        return $this->model->FiltrarFechamentoFinanceiroMODEL($vo);
    }

    public function ConsultarResumoFechamentoFinanceiroCTRL(FechamentoFinanceiroVO $vo)
    {
        if (
            empty($vo->getMesFechamentoFinanceiro()) ||
            empty($vo->getAnoFechamentoFinanceiro())
        ) {
            return -1;
        }

        return $this->model->ConsultarResumoFechamentoFinanceiroMODEL($vo);
    }


    //------ apoio ao cadastro fechamento financeiro

    public function DetalharMesFechamentoFinanceiroCTRL(FechamentoFinanceiroVO $vo)
    {

        return $this->model->DetalharMesFechamentoFinanceiroMODEL($vo);
    }


    public function DetalharAnoFechamentoFinanceiroCTRL(FechamentoFinanceiroVO $vo)
    {

        return $this->model->DetalharAnoFechamentoFinanceiroMODEL($vo);
    }

    public function ListarLancamentosPagosNaoConciliadosCTRL(FechamentoFinanceiroVO $vo)
    {

        return $this->model->ListarLancamentosPagosNaoConciliadosMODEL($vo);
    }

    public function CarregarFechamentoFinanceiroCTRL()
    {

        return $this->model->CarregarFechamentoFinanceiroMODEL();
    }


    public function ListarTitulosEmAbertoVencidosCTRL(FechamentoFinanceiroVO $vo)
    {

        return $this->model->ListarTitulosEmAbertoVencidosMODEL($vo);
    }


    //#endregion FECHAMENTO_FINANCEIRO


    //#region PLANO_FINANCEIRO

    public function InserirPlanoFinanceiroCTRL(PlanoFinanceiroVO $voPlano, CobrancaPacienteVO $voCobranca, MovFinanceiraVO $voMov)
    {
        if (
            empty($voPlano->getPacienteIdPlanoFinanceiro()) ||
            empty($voPlano->getValorTotalPlanoFinanceiro()) ||
            empty($voPlano->getQtdParcelasPlanoFinanceiro()) ||
            empty($voPlano->getDataInicioPlanoFinanceiro()) ||
            empty($voMov->getContaIdMovFinanceira()) ||
            empty($voMov->getTipoMovimentacaoIdMovFinanceira())
        ) {
            return -1; // Código de aviso para campos não preenchidos
        }

        $tipoMovimentacao = $voMov->getTipoMovimentacaoIdMovFinanceira();

        // Plano Financeiro só aceita ENTRADA (RECEITA) ou SAÍDA (AB)
        if (!in_array($tipoMovimentacao, [TIPO_ENTRADA_RECEITA, TIPO_SAIDA_ACOLHIMENTO_BENEFICIENTE])) {
            return -1;
        }

        $valorBruto = $voPlano->getValorTotalPlanoFinanceiro() ?? 0;

        if ($tipoMovimentacao == TIPO_SAIDA_ACOLHIMENTO_BENEFICIENTE) {
            // "Valor de Custo" — sem desconto, líquido = bruto
            $valorDesconto = 0;
            $valorLiquido = $valorBruto;

            // categoria de despesa fixa, ignorando o que vier do front
            $voMov->setCategoriaDespesaIdMovFinanceira(ITEM_DESPESA_ACOLHIMENTO_BENEFICENTE);
            $voMov->setFonteReceitaIdMovFinanceira(null);
        } else {
            // ENTRADA (RECEITA) — comportamento atual, inalterado
            $valorDesconto = $voPlano->getValorDescontoPlanoFinanceiro() ?? 0;
            $valorLiquido = $valorBruto - $valorDesconto;
        }

        $voPlano->setValorDescontoPlanoFinanceiro($valorDesconto);
        $voPlano->setValorLiquidoPlanoFinanceiro($valorLiquido);

        // Calcula a data final com base na última parcela (data_inicio + (qtd-1) meses)
        $dataFimCalculada = date(
            'Y-m-d',
            strtotime('+' . ($voPlano->getQtdParcelasPlanoFinanceiro() - 1) . ' month', strtotime($voPlano->getDataInicioPlanoFinanceiro()))
        );
        $voPlano->setDataFimPlanoFinanceiro($dataFimCalculada);

        return $this->model->CadastrarPlanoFinanceiroCompletoMODEL($voPlano, $voCobranca, $voMov); // Retorna o ID do Plano recém-inserido
    }

    //-----camada de resposta (agrupar plano e cascatear mov)

    function AgruparPlanosComParcelas(array $rows): array
    {
        $planos = [];

        foreach ($rows as $row) {
            $id = $row['id_plano_financeiro'];

            if (!isset($planos[$id])) {
                $planos[$id] = [
                    'id_plano_financeiro'      => $row['id_plano_financeiro'],
                    'descricao_plano_financeiro' => $row['descricao_plano_financeiro'],
                    'nome_paciente'             => $row['nome_paciente'],
                    'id_paciente'               => $row['id_paciente'],
                    'valor_total_plano_financeiro' => $row['valor_total_plano_financeiro'],
                    'data_inicio_plano_financeiro' => $row['data_inicio_plano_financeiro'],
                    'plano_origem_id'           => $row['plano_origem_id'],
                    'plano_renegociado_para'    => $row['plano_renegociado_para'],
                    'saldo_em_aberto'           => 0,
                    'status_plano'              => null,
                    'parcelas'                  => [],
                ];
            }

            // acumula saldo em aberto (visão de cima)
            if (in_array($row['status_parcela'], ['Em Aberto', 'Vencido'])) {
                $planos[$id]['saldo_em_aberto'] += (float) $row['valor_liquido_mov_financeira'];
            }

            // guarda a parcela crua (visão de baixo / cascata)
            $planos[$id]['parcelas'][] = $row;
        }

        foreach ($planos as $id => $plano) {
            $planos[$id]['status_plano'] = $this->CalcularStatusPlano($plano['parcelas'], $plano['plano_renegociado_para']);
        }

        return array_values($planos);
    }


    function CalcularStatusPlano(array $parcelas, $planoRenegociadoPara): string
    {
        if ($planoRenegociadoPara !== null) {
            return 'Renegociado';
        }

        $temEmAberto = false;
        $totalPagas  = 0;

        foreach ($parcelas as $p) {
            if (in_array($p['status_parcela'], ['Em Aberto', 'Vencido'])) {
                $temEmAberto = true;
            }
            if ($p['status_parcela'] === 'Pago') {
                $totalPagas++;
            }
        }

        if ($temEmAberto) {
            return 'Ativo';
        }

        if ($totalPagas === count($parcelas)) {
            return 'Quitado';
        }

        return 'Cancelado';
    }

    public function CarregarDetalhadoMovPlanoFinanceiroCTRL(PlanoFinanceiroVO $vo)
    {
        $rows = $this->model->CarregarDetalhadoMovPlanoFinanceiroMODEL($vo);

        if ($rows === -1) {
            return -1;
        }

        return $this->AgruparPlanosComParcelas($rows);
    }




    public function CarregarAgrupadoPlanoFinanceiroCTRL(PlanoFinanceiroVO $vo)
    {
        /*if (empty($vo->getPacienteIdPlanoFinanceiro())) {
            return -1;
        }*/

        return $this->model->CarregarAgrupadoPlanoFinanceiroMODEL($vo);
    }




    public function ConsultarParcelasPlanoCTRL(PlanoFinanceiroVO $vo)
    {
        if (empty($vo->getIdPlanoFinanceiro())) {
            return -1;
        }

        return $this->model->ListaParcelaPlanoFinanceiroMODEL($vo);
    }

    function CancelamentoPlanoFinanceiroCTRL(MovFinanceiraVO $voMov)
    {
        if (
            empty($voMov->getIdPlanoFinanceiro()) ||
            empty($voMov->getDataCancelamentoMovFinanceira()) ||
            empty($voMov->getMotivoCancelamentoMovFinanceira()) ||
            empty($voMov->getUsuarioCancelamentoIdMovFinanceira())
        ) {
            return -1; // Validação de campos obrigatórios
        }

        return $this->model->CancelamentoPlanoFinanceiroMODEL($voMov);
    }

    public function RestaurarPlanoFinanceiroCTRL(PlanoFinanceiroVO $vo)
    {
        if (empty($vo->getIdPlanoFinanceiro())) {
            return -1; // ID do plano obrigatório
        }

        return $this->model->RestaurarPlanoFinanceiroMODEL($vo);
    }

    public function ObterStatusEResumoPlanoFinanceiroCTRL(PlanoFinanceiroVO $voPlano)
    {
        if (empty($voPlano->getIdPlanoFinanceiro())) {
            return -1;
        }

        return $this->model->ObterStatusEResumoPlanoFinanceiroMODEL($voPlano);
    }

    //--- alterar plano financeiro ctrl

    public function AlterarPlanoFinanceiroRestritoCTRL(PlanoFinanceiroVO $voPlano)
    {
        if (
            empty($voPlano->getIdPlanoFinanceiro()) ||
            empty($voPlano->getDataInicioPlanoFinanceiro())
        ) {
            return -1; // ID do plano e a nova data de vencimento são obrigatórios
        }

        return $this->model->AlterarPlanoFinanceiroRestritoMODEL($voPlano);
    }

    public function AlterarVencimentoCascataPlanoFinanceiroCTRL(PlanoFinanceiroVO $voPlano)
    {
        if (
            empty($voPlano->getIdPlanoFinanceiro()) ||
            empty($voPlano->getDataInicioPlanoFinanceiro())
        ) {
            return -1; // ID do plano e a nova data inicial são obrigatórios
        }

        return $this->model->AlterarVencimentoCascataPlanoFinanceiroMODEL($voPlano);
    }

    public function AlterarPlanoFinanceiroCompletoCTRL(MovFinanceiraVO $voPlano)
    {
        if (
            empty($voPlano->getIdPlanoFinanceiro()) ||
            empty($voPlano->getDataInicioPlanoFinanceiro()) ||
            empty($voPlano->getQtdParcelasPlanoFinanceiro()) ||
            !is_numeric($voPlano->getValorTotalPlanoFinanceiro())
        ) {
            return -1; // campos obrigatórios da modal completa
        }

        return $this->model->AlterarPlanoFinanceiroCompletoMODEL($voPlano);
    }

    //----- renegociacao
    public function RenegociarPlanoFinanceiroCTRL(PlanoFinanceiroVO $voPlanoNovo, MovFinanceiraVO $voMovCancelamento, $idPlanoAntigo)
    {
        if (
            empty($idPlanoAntigo) ||
            empty($voPlanoNovo->getPacienteIdPlanoFinanceiro()) ||
            empty($voPlanoNovo->getValorTotalPlanoFinanceiro()) ||
            //empty($voPlanoNovo->getValorDescontoPlanoFinanceiro()) ||
            $voPlanoNovo->getValorDescontoPlanoFinanceiro() === null ||
            empty($voPlanoNovo->getQtdParcelasPlanoFinanceiro()) ||
            empty($voPlanoNovo->getDataInicioPlanoFinanceiro()) ||
            empty($voMovCancelamento->getUsuarioCancelamentoIdMovFinanceira())
        ) {
            return -1; // Dados obrigatórios ausentes
        }

        $tipoMovimentacao = $voMovCancelamento->getTipoMovimentacaoIdMovFinanceira();

        if (!in_array($tipoMovimentacao, [TIPO_ENTRADA_RECEITA, TIPO_SAIDA_ACOLHIMENTO_BENEFICIENTE])) {
            return -1;
        }

        $valorBruto = $voPlanoNovo->getValorTotalPlanoFinanceiro() ?? 0;

        //$valorDesconto = $voPlanoNovo->getValorDescontoPlanoFinanceiro() ?? 0;
        //$valorLiquido = $valorBruto - $valorDesconto;
        //$voPlanoNovo->setValorLiquidoPlanoFinanceiro($valorLiquido);

        // Crie o cálculo da data final com base na quantidade de parcelas
        $dataInicio = $voPlanoNovo->getDataInicioPlanoFinanceiro();
        $qtdParcelas = $voPlanoNovo->getQtdParcelasPlanoFinanceiro();

        // Subtraímos 1 mês, pois a parcela 1 já cai na data de início
        $mesesParaSomar = $qtdParcelas > 0 ? $qtdParcelas - 1 : 0;
        $dataFimCalculada = date('Y-m-d', strtotime("+$mesesParaSomar months", strtotime($dataInicio)));

        // Configure os setters
        $voPlanoNovo->setDataInicioPlanoFinanceiro($dataInicio);
        $voPlanoNovo->setDataFimPlanoFinanceiro($dataFimCalculada); // Agora gravando o valor calculado

        if ($tipoMovimentacao == TIPO_SAIDA_ACOLHIMENTO_BENEFICIENTE) {
            $valorDesconto = 0;
            $valorLiquido = $valorBruto;
            $voMovCancelamento->setCategoriaDespesaIdMovFinanceira(ITEM_DESPESA_ACOLHIMENTO_BENEFICENTE);
        } else {
            $valorDesconto = $voPlanoNovo->getValorDescontoPlanoFinanceiro() ?? 0;
            $valorLiquido = $valorBruto - $valorDesconto;
            $voMovCancelamento->setCategoriaDespesaIdMovFinanceira(null);
        }

        $voPlanoNovo->setValorDescontoPlanoFinanceiro($valorDesconto);
        $voPlanoNovo->setValorLiquidoPlanoFinanceiro($valorLiquido);

        return $this->model->RenegociarPlanoFinanceiroMODEL($voPlanoNovo, $voMovCancelamento, $idPlanoAntigo);
    }


    ///-------- APOIO AO CADASTRO PLANO_FINANCEIRO



    public function DetalharContaBancariaPlanoFinanceiroCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getContaIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharContaBancariaPlanoFinanceiroMODEL($vo);
    }



    public function DetalharTipoPlanoFinanceiroCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getContaIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharTipoPlanoFinanceiroMODEL($vo);
    }





    public function DetalharPacientePlanoFinanceiroCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getPacienteIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharPacientePlanoFinanceiroMODEL($vo);
    }

    public function DetalharFornecedorPlanoFinanceiroCTRL(MovFinanceiraVO $vo)
    {
        /*
        if (
            empty($vo->getPessoaIdMovFinanceira())
        ) {
            return -1;
        }
            */
        return $this->model->DetalharFornecedorPlanoFinanceiroMODEL($vo);
    }

    //#endregion


}
