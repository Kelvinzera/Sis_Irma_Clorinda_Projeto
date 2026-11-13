<?php
//esse recurso faz para o API, o papel que o dataview faz para o MVC
namespace Src\Resource\api\Classe;

use Src\Resource\api\Classe\ApiRequest;
use Src\VO\ContaBancariaVO;
use Src\VO\CategoriaDespesaVO;
use Src\VO\CategoriaReceitaVO;
use Src\VO\CentroCustosVO;
use Src\VO\MovFinanceiraVO;
use Src\VO\PlanoFinanceiroVO;
use Src\VO\CobrancaPacienteVO;
use Src\VO\FechamentoFinanceiroVO;
use Src\VO\LogErroVO;
use Src\Controller\FinanceiroCTRL;
use Src\_Public\Util;

//---------------------CONFIGURANDO A CLASSE------------------------//
//herdar a classe criada com a ApiRequest e criar os recursos.
class FinanceiroEndPoint extends ApiRequest
{
    private $ctrl_user;

    public function __construct()
    {
        $this->ctrl_user = new FinanceiroCTRL;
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


    //#region CONTA BANCÁRIA

    public function CadastrarContaBancariaAPI()
    {
        $vo = new ContaBancariaVO();

        $vo->setNomeConta($this->params['nome_conta']);
        $vo->setStatusContaIdConta($this->params['id_status_conta']);
        $vo->setTipoContaIdConta($this->params['id_tipo_conta']);
        $vo->setSaldoInicialConta($this->params['saldo_inicial_conta']);

        return $this->ctrl_user->CadastrarContaBancariaCTRL($vo);
    }

    public function ConsultarContaBancariaAPI()
    {

        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new ContaBancariaVO();

        $vo->setTipoContaIdConta($this->params['tipo_conta']);
        $vo->setStatusContaIdConta($this->params['status_conta']);

        return $this->ctrl_user->ConsultarContaBancariaCTRL($vo);
    }

    public function AlterarContaBancariaAPI()
    {
        $vo = new ContaBancariaVO();

        $vo->setNomeConta($this->params['nome_conta']);
        $vo->setStatusContaIdConta($this->params['id_status_conta']);
        $vo->setTipoContaIdConta($this->params['id_tipo_conta']);
        $vo->setSaldoInicialConta($this->params['saldo_inicial_conta']);
        $vo->setId($this->params['id_conta']);

        return $this->ctrl_user->AlterarContaBancariaCTRL($vo);
    }

    public function ExcluirContaBancariaAPI()
    {
        $vo = new ContaBancariaVO();

        $vo->setId($this->params['id_conta']);

        return $this->ctrl_user->ExcluirContaBancariaCTRL($vo);
    }

    //--------- APOIO AO CADASTRO CONTA_BANCÁRIA


    public function VerificarNomeContaBancariaAPI()
    {
        $vo = new ContaBancariaVO();

        $vo->setNomeConta($this->params['nome_conta_bancaria']);
        $vo->setTipoContaIdConta($this->params['tipo_conta_bancaria']);

        return $this->ctrl_user->VerificarNomeContaBancariaCTRL($vo);
    }

    public function DetalharTipoContaBancariaAPI()
    {
        $vo = new ContaBancariaVO();

        $vo->setTipoContaIdConta($this->params['id_tipo_conta']);

        return $this->ctrl_user->DetalharTipoContaBancariaCTRL($vo);
    }

    public function DetalharStatusContaBancariaAPI()
    {
        $vo = new ContaBancariaVO();

        $vo->setStatusContaIdConta($this->params['id_status_conta']);

        return $this->ctrl_user->DetalharStatusContaBancariaCTRL($vo);
    }

    public function FiltrarContaBancariaAPI()
    {
        $vo = new ContaBancariaVO();

        $vo->setNomeConta($this->params['nome_conta']);

        return $this->ctrl_user->FiltrarContaBancariaCTRL($vo);
    }

    //#endegion 


    //#region CENTRO_CUSTOS
    public function CadastrarCentroCustosAPI()
    {
        $vo = new CentroCustosVO();

        $vo->setPessoaIdCentroCustos($this->params['pessoa_id_centro_custos']);
        $vo->setTipoCentroCustosIdCentroCustos($this->params['tipo_id_centro_custos']);
        $vo->setNomeCentroCustos($this->params['nome_centro_custos']);
        $vo->setStatusCentroCustosIdCentroCustos($this->params['status_id_centro_custos']);

        return $this->ctrl_user->CadastrarCentroCustosCTRL($vo);
    }

    public function ConsultarCentroCustosAPI()
    {
        //Nesse caso, vou usar as VO de centro_custos bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new CentroCustosVO();

        //$vo->setPessoaIdCentroCustos($this->params['pessoa_centro_custos']);
        $vo->setTipoCentroCustosIdCentroCustos($this->params['tipo_id_centro_custos']);
        $vo->setStatusCentroCustosIdCentroCustos($this->params['status_id_centro_custos']);

        return $this->ctrl_user->ConsultarCentroCustosCTRL($vo);
    }

    public function AlterarCentroCustosAPI()
    {
        $vo = new CentroCustosVO();

        $vo->setPessoaIdCentroCustos($this->params['pessoa_id_centro_custos']);
        $vo->setTipoCentroCustosIdCentroCustos($this->params['tipo_id_centro_custos']);
        $vo->setNomeCentroCustos($this->params['nome_centro_custos']);
        $vo->setStatusCentroCustosIdCentroCustos($this->params['status_id_centro_custos']);

        $vo->setId($this->params['id_centro_custos']);

        return $this->ctrl_user->AlterarCentroCustosCTRL($vo);
    }

    public function ExcluirCentroCustosAPI()
    {
        $vo = new CentroCustosVO();

        $vo->setId($this->params['id_centro_custos']);

        return $this->ctrl_user->ExcluirCentroCustosCTRL($vo);
    }

    public function FiltrarCentroCustosAPI()
    {
        $vo = new CentroCustosVO();

        $vo->setNomeCentroCustos($this->params['nome_centro_custos']);

        return $this->ctrl_user->FiltrarCentroCustosCTRL($vo);
    }

    //--------- APOIO AO CADASTRO CENTRO-CUSTOS

    public function VerificarNomeCentroCustosAPI()
    {
        $vo = new CentroCustosVO();

        $vo->setNomeCentroCustos($this->params['nome_centro_custos']);

        return $this->ctrl_user->VerificarNomeCentroCustosCTRL($vo);
    }

    public function DetalharPessoaCentroCustosAPI()
    {
        $vo = new CentroCustosVO();

        $vo->setPessoaIdCentroCustos($this->params['id_pessoa_centro_custos']);

        return $this->ctrl_user->DetalharPessoaCentroCustosCTRL($vo);
    }

    public function DetalharTipoCentroCustosAPI()
    {
        $vo = new CentroCustosVO();

        $vo->setTipoCentroCustosIdCentroCustos($this->params['tipo_id_centro_custos']);

        return $this->ctrl_user->DetalharTipoCentroCustosCTRL($vo);
    }

    public function DetalharStatusCentroCustosAPI()
    {
        $vo = new CentroCustosVO();

        $vo->setStatusCentroCustosIdCentroCustos($this->params['status_id_centro_custos']);

        return $this->ctrl_user->DetalharStatusCentroCustosCTRL($vo);
    }

    //#endegion 


    //#region CATEGORIA_DESPESA

    public function CadastrarCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setCategoriaDespesaIdCategoriaDespesa($this->params['categoria_despesa_id_categoria_despesa']);
        $vo->setNomeCategoriaDespesa($this->params['nome_categoria_despesa']);
        $vo->setDescricaoCategoriaDespesa($this->params['descricao_categoria_despesa']);
        $vo->setCorCategoriaIdCategoriaDespesa($this->params['cor_categoria_despesa']);
        $vo->setTipoCategoriaIdCategoriaDespesa($this->params['tipo_categoria_despesa']);
        $vo->setStatusCategoriaIdCategoriaDespesa($this->params['status_categoria_despesa']);
        $vo->setCentroCustosIdCategoriaDespesa($this->params['centro_custos_id_categoria_despesa']);

        return $this->ctrl_user->CadastrarCategoriaDespesaCTRL($vo);
    }

    public function ConsultarCategoriaDespesaAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new CategoriaDespesaVO();

        $vo->setTipoCategoriaIdCategoriaDespesa(ID_GRUPO_TIPO_CATEGORIA_DESPESA);
        $vo->setStatusCategoriaIdCategoriaDespesa(ITEM_STATUS_CATEGORIA_DESPESA);
        $vo->setCorCategoriaIdCategoriaDespesa(ITEM_COR_CATEGORIA_DESPESA);

        return $this->ctrl_user->ConsultarCategoriaDespesaCTRL($vo);
    }

    public function AlterarCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setCategoriaDespesaIdCategoriaDespesa($this->params['alterar_categoria_despesa_id_categoria_despesa']);
        $vo->setNomeCategoriaDespesa($this->params['alterar_nome_categoria_despesa']);
        $vo->setDescricaoCategoriaDespesa($this->params['alterar_descricao_categoria_despesa']);
        $vo->setCorCategoriaIdCategoriaDespesa($this->params['alterar_cor_categoria_despesa']);
        $vo->setTipoCategoriaIdCategoriaDespesa($this->params['alterar_tipo_categoria_despesa']);
        $vo->setStatusCategoriaIdCategoriaDespesa($this->params['alterar_status_categoria_despesa']);
        $vo->setCentroCustosIdCategoriaDespesa($this->params['alterar_centro_custos_id_categoria_despesa']);

        $vo->setId($this->params['id_categoria_despesa']);

        return $this->ctrl_user->AlterarCategoriaDespesaCTRL($vo);
    }

    public function ExcluirCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setId($this->params['id_categoria_despesa']);

        return $this->ctrl_user->ExcluirCategoriaDespesaCTRL($vo);
    }

    public function FiltrarCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setNomeCategoriaDespesa($this->params['nome_categoria_despesa']);

        return $this->ctrl_user->FiltrarCategoriaDespesaCTRL($vo);
    }

    //--------- APOIO AO CADASTRO CATEGORIA_DESPESA

    public function VerificarNomeCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setNomeCategoriaDespesa($this->params['nome_categoria_despesa']);
        $vo->setCategoriaDespesaIdCategoriaDespesa($this->params['categoria_despesa_id_categoria_despesa']);
        $vo->setId($this->params['id_categoria_despesa']);

        return $this->ctrl_user->VerificarNomeCategoriaDespesaCTRL($vo);
    }

    public function VerificarExcluirNomeCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setCategoriaDespesaIdCategoriaDespesa($this->params['id_categoria_despesa']);

        return $this->ctrl_user->VerificarExcluirNomeCategoriaDespesaCTRL($vo);
    }

    public function DetalharCentroCustosCategoriaDespesaAPI()
    {
        //$vo = new CategoriaDespesaVO();

        //$vo->setCategoriaDespesaIdCategoriaDespesa($this->params['id_categoria_despesa']);

        return $this->ctrl_user->DetalharCentroCustosCategoriaDespesaCTRL();
    }

    public function DetalharSuperiorCategoriaDespesaAPI()
    {
        $vo = new LogErroVO();

        return $this->ctrl_user->DetalharSuperiorCategoriaDespesaCTRL($vo);
    }

    public function DetalharCorCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setCorCategoriaIdCategoriaDespesa($this->params['id_cor_categoria_despesa']);

        return $this->ctrl_user->DetalharCorCategoriaDespesaCTRL($vo);
    }

    public function DetalharTipoCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setTipoCategoriaIdCategoriaDespesa($this->params['id_tipo_categoria_despesa']);

        return $this->ctrl_user->DetalharTipoCategoriaDespesaCTRL($vo);
    }

    public function DetalharStatusCategoriaDespesaAPI()
    {
        $vo = new CategoriaDespesaVO();

        $vo->setStatusCategoriaIdCategoriaDespesa($this->params['id_status_categoria_despesa']);

        return $this->ctrl_user->DetalharStatusCategoriaDespesaCTRL($vo);
    }

    //#endegion


    //#region CATEGORIA_RECEITA

    public function CadastrarCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setCategoriaReceitaIdCategoriaReceita($this->params['categoria_receita_id_categoria_receita']);
        $vo->setNomeCategoriaReceita($this->params['nome_categoria_receita']);
        $vo->setDescricaoCategoriaReceita($this->params['descricao_categoria_receita']);
        $vo->setCorCategoriaIdCategoriaReceita($this->params['cor_categoria_receita']);
        $vo->setTipoCategoriaIdCategoriaReceita($this->params['tipo_categoria_receita']);
        $vo->setStatusCategoriaIdCategoriaReceita($this->params['status_categoria_receita']);

        return $this->ctrl_user->CadastrarCategoriaReceitaCTRL($vo);
    }

    public function ConsultarCategoriaReceitaAPI()
    {
        //Nesse caso, vou usar as VO de conta bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new CategoriaReceitaVO();

        $vo->setTipoCategoriaIdCategoriaReceita($this->params['tipo_categoria_receita']);
        $vo->setStatusCategoriaIdCategoriaReceita($this->params['status_categoria_receita']);
        $vo->setCorCategoriaIdCategoriaReceita($this->params['cor_categoria_receita']);

        return $this->ctrl_user->ConsultarCategoriaReceitaCTRL($vo);
    }

    public function AlterarCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setCategoriaReceitaIdCategoriaReceita($this->params['alterar_categoria_receita_id_categoria_receita']);
        $vo->setNomeCategoriaReceita($this->params['alterar_nome_categoria_receita']);
        $vo->setDescricaoCategoriaReceita($this->params['alterar_descricao_categoria_receita']);
        $vo->setCorCategoriaIdCategoriaReceita($this->params['alterar_cor_categoria_receita']);
        $vo->setTipoCategoriaIdCategoriaReceita($this->params['alterar_tipo_categoria_receita']);
        $vo->setStatusCategoriaIdCategoriaReceita($this->params['alterar_status_categoria_receita']);

        $vo->setId($this->params['id_categoria_receita']);

        return $this->ctrl_user->AlterarCategoriaReceitaCTRL($vo);
    }

    public function ExcluirCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setId($this->params['id_categoria_receita']);

        return $this->ctrl_user->ExcluirCategoriaReceitaCTRL($vo);
    }

    public function FiltrarCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setNomeCategoriaReceita($this->params['nome_categoria_receita']);

        return $this->ctrl_user->FiltrarCategoriaReceitaCTRL($vo);
    }

    //--------- APOIO AO CADASTRO CATEGORIA_RECEITA

    public function VerificarNomeCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setNomeCategoriaReceita($this->params['nome_categoria_receita']);
        $vo->setCategoriaReceitaIdCategoriaReceita($this->params['categoria_receita_id_categoria_receita']);
        $vo->setId($this->params['id_categoria_receita']);

        return $this->ctrl_user->VerificarNomeCategoriaReceitaCTRL($vo);
    }

    public function VerificarExcluirNomeCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setCategoriaReceitaIdCategoriaReceita($this->params['id_categoria_receita']);

        return $this->ctrl_user->VerificarExcluirNomeCategoriaReceitaCTRL($vo);
    }

    public function DetalharSuperiorCategoriaReceitaAPI()
    {
        $vo = new LogErroVO();

        return $this->ctrl_user->DetalharSuperiorCategoriaReceitaCTRL($vo);
    }

    public function DetalharCorCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setCorCategoriaIdCategoriaReceita($this->params['id_cor_categoria_receita']);

        return $this->ctrl_user->DetalharCorCategoriaReceitaCTRL($vo);
    }

    public function DetalharTipoCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setTipoCategoriaIdCategoriaReceita($this->params['id_tipo_categoria_receita']);

        return $this->ctrl_user->DetalharTipoCategoriaReceitaCTRL($vo);
    }

    public function DetalharStatusCategoriaReceitaAPI()
    {
        $vo = new CategoriaReceitaVO();

        $vo->setStatusCategoriaIdCategoriaReceita($this->params['id_status_categoria_receita']);

        return $this->ctrl_user->DetalharStatusCategoriaReceitaCTRL($vo);
    }

    //#endegion


    //#region MOVIEMNTACAO_FINANCEIRA

    public function CadastrarEmAbertoMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setUsuarioIdMovFinanceira(Util::CodigoLogado());

        //$vo->setCentroCustosIdMovFinanceira($this->params['centro_custos_id_mov_financeira']);
        $vo->setContaIdMovFinanceira($this->params['conta_id_mov_financeira']);
        $vo->setTipoMovimentacaoIdMovFinanceira($this->params['tipo_mov_id_mov_financeira']);
        $vo->setCategoriaDespesaIdMovFinanceira($this->params['categoria_despesa_id_mov_financeira']);
        $vo->setFonteReceitaIdMovFinanceira($this->params['fonte_receita_id_mov_financeira']);
        $vo->setPacienteIdMovFinanceira($this->params['paciente_id_mov_financeira']);
        $vo->setPessoaIdMovFinanceira($this->params['pessoa_id_mov_financeira']);
        $vo->setDescricaoMovFinanceira($this->params['descricao_mov_financeira']);
        $vo->setValorMovFinanceira($this->params['valor_mov_financeira']);
        $vo->setValorDescontoMovFinanceira($this->params['valor_desconto_mov_financeira']);
        $vo->setDataVencimentoMovFinanceira($this->params['data_vencimento_mov_financeira']);

        $vo->setConciliacaoMovFinanceira(MOV_FINANCEIRA_NAO_CONCILIADA);

        return $this->ctrl_user->CadastrarEmAbertoMovFinanceiraCTRL($vo);
    }

    public function AlterarMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setUsuarioIdMovFinanceira(Util::CodigoLogado());

        //$vo->setCentroCustosIdMovFinanceira($this->params['alterar_centro_custos_id_mov_financeira']);
        $vo->setContaIdMovFinanceira($this->params['alterar_conta_id_mov_financeira']);
        $vo->setTipoMovimentacaoIdMovFinanceira($this->params['alterar_tipo_mov_id_mov_financeira']);
        $vo->setCategoriaDespesaIdMovFinanceira($this->params['alterar_categoria_despesa_id_mov_financeira']);
        $vo->setFonteReceitaIdMovFinanceira($this->params['alterar_fonte_receita_id_mov_financeira']);
        $vo->setPacienteIdMovFinanceira($this->params['alterar_paciente_id_mov_financeira']);
        $vo->setPessoaIdMovFinanceira($this->params['alterar_pessoa_id_mov_financeira']);
        $vo->setDescricaoMovFinanceira($this->params['alterar_descricao_mov_financeira']);
        //$vo->setValorMovFinanceira($this->params['alterar_valor_mov_financeira']);
        //$vo->setValorDescontoMovFinanceira($this->params['alterar_valor_desconto_mov_financeira']);
        $vo->setDataVencimentoMovFinanceira($this->params['alterar_data_vencimento_mov_financeira']);

        $vo->setIdMovFinanceira($this->params['id_mov_financeira']);

        return $this->ctrl_user->AlterarMovFinanceiraCTRL($vo);
    }


    public function ConsultarMovFinanceiraAPI()
    {
        //Nesse caso, vou usar as VO de centro_custos bancaria para pesquisar na tabela DOminiio Item, e vou manter esse padrão
        $vo = new MovFinanceiraVO();

        return $this->ctrl_user->ConsultarMovFinanceiraCTRL($vo);
    }


    public function ExcluirMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setIdMovFinanceira($this->params['id_centro_custos']);

        return $this->ctrl_user->ExcluirMovFinanceiraCTRL($vo);
    }

    //---cancelamento

    public function CancelamentoMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setMotivoCancelamentoMovFinanceira($this->params['motivo_cancelamento_mov_financeira']);
        $vo->setDataCancelamentoMovFinanceira(Util::DataHoraAtual());
        $vo->setUsuarioCancelamentoIdMovFinanceira(Util::CodigoLogado());

        $vo->setIdMovFinanceira($this->params['id_mov_financeira']);

        return $this->ctrl_user->CancelamentoMovFinanceiraCTRL($vo);
    }

    //---restaurar mov fin

    public function RestaurarMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setMotivoCancelamentoMovFinanceira(null);
        $vo->setDataCancelamentoMovFinanceira(null);
        $vo->setUsuarioCancelamentoIdMovFinanceira(null);

        $vo->setIdMovFinanceira($this->params['id_mov_financeira']);

        return $this->ctrl_user->RestaurarMovFinanceiraCTRL($vo);
    }

    //---baixa

    public function BaixaMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setUsuarioPagamentoIdMovFinanceira(Util::CodigoLogado());
        $vo->setFormaPagamentoIdMovFinanceira($this->params['forma_pagamento_id_mov_financeira']);
        $vo->setDataPagamentoMovFinanceira(Util::DataHoraAtual());

        $vo->setIdMovFinanceira($this->params['id_mov_financeira']);

        return $this->ctrl_user->BaixaMovFinanceiraCTRL($vo);
    }

    //---conciliação e fechamento periodo 

    public function AlterarStatusConciliacaoMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setConciliacaoMovFinanceira($this->params['conciliacao_mov_financeira']);
        $vo->setUsuarioConciliacaoIdMovFinanceira(Util::CodigoLogado());

        $vo->setIdMovFinanceira($this->params['id_mov_financeira']);

        return $this->ctrl_user->AlterarStatusConciliacaoMovFinanceiraCTRL($vo);
    }


    //---estorno

    public function EstornoMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setMotivoEstornoMovFinanceira($this->params['motivo_estorno_mov_financeira']);
        $vo->setDataEstornoMovFinanceira(Util::DataHoraAtual());
        $vo->setUsuarioEstornoIdMovFinanceira(Util::CodigoLogado());

        $vo->setIdMovFinanceira($this->params['id_mov_financeira']);

        return $this->ctrl_user->EstornoMovFinanceiraCTRL($vo);
    }


    //---filtro

    public function FiltrarMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setDataEmissaoInicialMovFinanceira($this->params['data_inicio_emissao_mov_financeira']);
        $vo->setDataEmissaoFinalMovFinanceira($this->params['data_fim_emissao_mov_financeira']);
        $vo->setStatusPagIdMovFinanceira($this->params['status_mov_financeira']);

        return $this->ctrl_user->FiltrarMovFinanceiraCTRL($vo);
    }

    //--------- APOIO AO CADASTRO MOVIEMNTACAO_FINANCEIRA//--------- APOIO AO CADASTRO MOVIEMNTACAO_FINANCEIRA//--------- APOIO AO CADASTRO MOVIEMNTACAO_FINANCEIRA

    /*
    public function DetalharCentroCustosMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setCentroCustosIdMovFinanceira($this->params['centro_custos_mov_financeira']);

        return $this->ctrl_user->DetalharCentroCustosMovFinanceiraCTRL($vo);
    }
    */

    public function DetalharContaBancariaMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setContaIdMovFinanceira($this->params['conta_bnacaria_mov_financeira']);

        return $this->ctrl_user->DetalharContaBancariaMovFinanceiraCTRL($vo);
    }

    public function DetalharTipoMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setContaIdMovFinanceira($this->params['conta_bnacaria_mov_financeira']);

        return $this->ctrl_user->DetalharTipoMovFinanceiraCTRL($vo);
    }

    public function DetalharDespesaMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setContaIdMovFinanceira($this->params['conta_bnacaria_mov_financeira']);

        return $this->ctrl_user->DetalharDespesaMovFinanceiraCTRL($vo);
    }

    public function DetalharReceitaMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setContaIdMovFinanceira($this->params['conta_bnacaria_mov_financeira']);

        return $this->ctrl_user->DetalharReceitaMovFinanceiraCTRL($vo);
    }

    public function DetalharFormaPgMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setFormaPagamentoIdMovFinanceira($this->params['forma_pg_mov_financeira']);

        return $this->ctrl_user->DetalharFormaPgMovFinanceiraCTRL($vo);
    }

    public function DetalharPacienteMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        /*
        $vo->setPacienteIdMovFinanceira($this->params['paciente_id_mov_financeira']);
        */
        return $this->ctrl_user->DetalharPacienteMovFinanceiraCTRL($vo);
    }

    public function DetalharFornecedorMovFinanceiraAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setPessoaIdMovFinanceira($this->params['pessoa_id_mov_financeira']);

        return $this->ctrl_user->DetalharFornecedorMovFinanceiraCTRL($vo);
    }

    //#endegion 




    //#region FECHAMENTO_FINANCEIRO

    public function CadastrarOuAlterarFechamentoFinanceiroAPI()
    {
        $vo = new FechamentoFinanceiroVO();

        $vo->setUsuarioIdFechamentoFinanceiro(Util::CodigoLogado());
        $vo->setDataFechamentoFinanceiro(Util::DataHoraAtual());
        $vo->setAnoFechamentoFinanceiro($this->params['ano_fechamento_financeiro']);
        $vo->setMesFechamentoFinanceiro($this->params['mes_fechamento_financeiro']);

        return $this->ctrl_user->CadastrarOuAlterarFechamentoFinanceiroCTRL($vo);
    }

    public function ConsultarResumoFechamentoFinanceiroAPI()
    {
        $vo = new FechamentoFinanceiroVO();

        $vo->setMesFechamentoFinanceiro($this->params['mes_fechamento_financeiro']);
        $vo->setAnoFechamentoFinanceiro($this->params['ano_fechamento_financeiro']);

        return $this->ctrl_user->ConsultarResumoFechamentoFinanceiroCTRL($vo);
    }

    public function CarregarFechamentoFinanceiroAPI()
    {
        return $this->ctrl_user->CarregarFechamentoFinanceiroCTRL();
    }

    public function ReabrirFechamentoFinanceiroAPI()
    {
        $vo = new FechamentoFinanceiroVO();

        $vo->setId($this->params['id_fechamento_financeiro']);
        $vo->setUsuarioReaberturaIdFechamentoFinanceiro(Util::CodigoLogado());
        $vo->setMotivoReaberturaFechamentoFinanceiro($this->params['motivo_reabertura_fechamento_financeiro']);

        return $this->ctrl_user->ReabrirFechamentoFinanceiroCTRL($vo);
    }

    public function FiltrarFechamentoFinanceiroAPI()
    {
        $vo = new FechamentoFinanceiroVO();

        $vo->setMesFechamentoFinanceiro($this->params['mes_fechamento_financeiro']);
        $vo->setAnoFechamentoFinanceiro($this->params['ano_fechamento_financeiro']);

        return $this->ctrl_user->FiltrarFechamentoFinanceiroCTRL($vo);
    }

    // ------ apoio ao cadastro fechamento financeiro

    public function DetalharMesFechamentoFinanceiroAPI()
    {
        $vo = new FechamentoFinanceiroVO();

        return $this->ctrl_user->DetalharMesFechamentoFinanceiroCTRL($vo);
    }



    public function DetalharAnoFechamentoFinanceiroAPI()
    {
        $vo = new FechamentoFinanceiroVO();

        return $this->ctrl_user->DetalharAnoFechamentoFinanceiroCTRL($vo);
    }


    public function ListarLancamentosPagosNaoConciliadosAPI()
    {
        $vo = new FechamentoFinanceiroVO();

        $vo->setMesFechamentoFinanceiro($this->params['mes_fechamento_financeiro']);
        $vo->setAnoFechamentoFinanceiro($this->params['ano_fechamento_financeiro']);

        return $this->ctrl_user->ListarLancamentosPagosNaoConciliadosCTRL($vo);
    }


    public function ListarTitulosEmAbertoVencidosAPI()
    {
        $vo = new FechamentoFinanceiroVO();

        $vo->setMesFechamentoFinanceiro($this->params['mes_fechamento_financeiro']);
        $vo->setAnoFechamentoFinanceiro($this->params['ano_fechamento_financeiro']);

        return $this->ctrl_user->ListarTitulosEmAbertoVencidosCTRL($vo);
    }




    //#endegion 



    //#region PLANEJAMENTO E COBRANCA FINANCEIRA

    public function CadastrarPlanoFinanceiroAPI()
    {
        // 1. Instância das VOs
        $voPlano = new PlanoFinanceiroVO();
        $voCobranca = new CobrancaPacienteVO();
        $voMov = new MovFinanceiraVO();

        // 2. Mapeamento - Plano Financeiro (Pai)
        $voPlano->setPacienteIdPlanoFinanceiro($this->params['paciente_id_plano_financeiro']); //1
        $voPlano->setUsuarioIdPlanoFinanceiro(Util::CodigoLogado());
        $voPlano->setPlanoFinanceiroIdPlanoFinanceiro($this->params['plano_origem_id_plano_financeiro'] ?? null);
        $voPlano->setDescricaoPlanoFinanceiro($this->params['descricao_plano_financeiro'] ?? null);
        $voPlano->setValorTotalPlanoFinanceiro($this->params['valor_total_plano_financeiro']); //7
        $voPlano->setValorDescontoPlanoFinanceiro($this->params['valor_desconto_plano_financeiro']) == null ? 0 : $voPlano->setValorDescontoPlanoFinanceiro($this->params['valor_desconto_plano_financeiro']);
        $voPlano->setQtdParcelasPlanoFinanceiro($this->params['qtd_parcelas_plano_financeiro']); //6
        $voPlano->setDataCriacaoPlanoFinanceiro(Util::DataHoraAtual());
        $voPlano->setDataInicioPlanoFinanceiro($this->params['data_inicio_plano_financeiro']); //5

        // 3. Mapeamento - Cobrança
        $voCobranca->setUsuarioIdCobrancaPaciente(Util::CodigoLogado());

        // 4. Mapeamento - Movimentação Financeira
        $voMov->setUsuarioIdMovFinanceira(Util::CodigoLogado());
        $voMov->setPessoaIdMovFinanceira($this->params['pessoa_id_mov_financeira']); //2
        $voMov->setContaIdMovFinanceira($this->params['conta_id_mov_financeira']); //3
        $voMov->setTipoMovimentacaoIdMovFinanceira($this->params['tipo_movimentacao_id_mov_financeira']); //4
        $voMov->setFonteReceitaIdMovFinanceira(ITEM_RECEITA_MENSALIDADE_GERAL);
        $voMov->setConciliacaoMovFinanceira(MOV_FINANCEIRA_NAO_CONCILIADA);

        // 5. Envia as VOs para a Controller
        return $this->ctrl_user->InserirPlanoFinanceiroCTRL($voPlano, $voCobranca, $voMov);
    }

    /*
    public function CarregarAgrupadoPlanoFinanceiroAPI()
    {
        $vo = new PlanoFinanceiroVO();

        //$vo->setPacienteIdPlanoFinanceiro($this->params['paciente_id_plano_financeiro']);

        return $this->ctrl_user->CarregarAgrupadoPlanoFinanceiroCTRL($vo);
    }
    */

    public function CarregarDetalhadoMovPlanoFinanceiroAPI()
    {
        $vo = new PlanoFinanceiroVO();

        // $vo->setPacienteIdPlanoFinanceiro($this->params['paciente_id_plano_financeiro']);

        return $this->ctrl_user->CarregarDetalhadoMovPlanoFinanceiroCTRL($vo);
    }


    public function CancelamentoPlanoFinanceiroAPI()
    {
        //o extend de Plano e cobranca estão todos em mov_financeira vo
        $vo = new MovFinanceiraVO();

        $vo->setIdPlanoFinanceiro($this->params['id_plano_financeiro']);
        $vo->setDataCancelamentoMovFinanceira(Util::DataHoraAtual());
        $vo->setMotivoCancelamentoMovFinanceira($this->params['motivo_cancelamento_mov_financeira']);
        $vo->setUsuarioCancelamentoIdMovFinanceira(Util::CodigoLogado());

        return $this->ctrl_user->CancelamentoPlanoFinanceiroCTRL($vo);
    }


    public function RestaurarPlanoFinanceiroAPI()
    {
        //o extend de Plano e cobranca estão todos em mov_financeira vo
        $vo = new MovFinanceiraVO();

        $vo->setIdPlanoFinanceiro($this->params['id_plano_financeiro']);

        return $this->ctrl_user->RestaurarPlanoFinanceiroCTRL($vo);
    }


    public function ObterStatusEResumoPlanoFinanceiroAPI()
    {
        //o extend de Plano e cobranca estão todos em mov_financeira vo
        $vo = new MovFinanceiraVO();

        $vo->setIdPlanoFinanceiro($this->params['id_plano_financeiro']);

        return $this->ctrl_user->ObterStatusEResumoPlanoFinanceiroCTRL($vo);
    }

    //-----alterar plano financeiro

    public function AlterarPlanoFinanceiroRestritoAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setIdPlanoFinanceiro($this->params['id_plano_financeiro']);
        $vo->setDataInicioPlanoFinanceiro($this->params['alterar_data_inicio_plano_financeiro_restrito']);
        $vo->setContaIdMovFinanceira($this->params['alterar_conta_id_plano_financeiro_restrito'] ?? null);
        $vo->setPessoaIdMovFinanceira($this->params['alterar_pessoa_id_plano_financeiro_restrito'] ?? null);

        return $this->ctrl_user->AlterarPlanoFinanceiroRestritoCTRL($vo);
    }

    public function AlterarPlanoFinanceiroCompletoAPI()
    {
        $vo = new MovFinanceiraVO();

        $vo->setIdPlanoFinanceiro($this->params['id_plano_financeiro']);
        $vo->setDataInicioPlanoFinanceiro($this->params['alterar_data_inicio_plano_financeiro']);
        $vo->setQtdParcelasPlanoFinanceiro($this->params['alterar_qtd_parcela_plano_financeiro']);
        $vo->setContaIdMovFinanceira($this->params['alterar_conta_id_plano_financeiro'] ?? null);
        $vo->setTipoMovimentacaoIdMovFinanceira($this->params['alterar_tipo_id_plano_financeiro'] ?? null);
        $vo->setPessoaIdMovFinanceira($this->params['alterar_pessoa_id_plano_financeiro'] ?? null);
        $vo->setValorTotalPlanoFinanceiro($this->params['alterar_valor_plano_financeiro']);
        $vo->setValorDescontoPlanoFinanceiro($this->params['alterar_desconto_plano_financeiro'] ?? 0);

        return $this->ctrl_user->AlterarPlanoFinanceiroCompletoCTRL($vo);
    }



    public function AlterarVencimentoCascataPlanoFinanceiroAPI()
    {
        //o extend de Plano e cobranca estão todos em mov_financeira vo
        $vo = new MovFinanceiraVO();

        $vo->setIdPlanoFinanceiro($this->params['id_plano_financeiro']);
        $vo->setDataInicioPlanoFinanceiro($this->params['data_inicio_plano_financeiro']);

        return $this->ctrl_user->AlterarVencimentoCascataPlanoFinanceiroCTRL($vo);
    }

    //----

    public function RenegociarPlanoFinanceiroAPI()
    {
        //o extend de Plano e cobranca estão todos em mov_financeira vo
        $voPlanoNovo = new PlanoFinanceiroVO();
        $voMovCancelamento = new MovFinanceiraVO();

        // Plano Novo
        $voPlanoNovo->setPacienteIdPlanoFinanceiro($this->params['paciente_id_plano_financeiro']);
        $voPlanoNovo->setUsuarioIdPlanoFinanceiro(Util::CodigoLogado());
        $voPlanoNovo->setValorTotalPlanoFinanceiro($this->params['valor_total_plano_financeiro']);
        $voPlanoNovo->setValorDescontoPlanoFinanceiro($this->params['valor_desconto_plano_financeiro']);
        $voPlanoNovo->setQtdParcelasPlanoFinanceiro($this->params['qtd_parcelas_plano_financeiro']);
        $voPlanoNovo->setDataCriacaoPlanoFinanceiro(Util::DataAtual());
        $voPlanoNovo->setDataInicioPlanoFinanceiro($this->params['data_inicio_plano_financeiro']);
        $voPlanoNovo->setDataFimPlanoFinanceiro($this->params['data_fim_plano_financeiro'] ?? null);

        // Movimentação de Cancelamento
        $voMovCancelamento->setContaIdMovFinanceira($this->params['conta_id_mov_financeira']);
        $voMovCancelamento->setUsuarioCancelamentoIdMovFinanceira(Util::CodigoLogado());
        $voMovCancelamento->setPessoaIdMovFinanceira($this->params['pessoa_id_mov_financeira'] ?? null);
        $voMovCancelamento->setDataCancelamentoMovFinanceira(Util::DataAtual());
        $voMovCancelamento->setTipoMovimentacaoIdMovFinanceira($this->params['tipo_movimentacao_id_mov_financeiro']);

        // não será usado no cancelamento, mas vou usar a mesma vo
        $voMovCancelamento->setConciliacaoMovFinanceira(MOV_FINANCEIRA_NAO_CONCILIADA);

        $idPlanoAntigo = $this->params['id_plano_financeiro_antigo'] ?? $this->params['id_plano_antigo'];

        return $this->ctrl_user->RenegociarPlanoFinanceiroCTRL($voPlanoNovo, $voMovCancelamento, $idPlanoAntigo);
    }


    //--------apoio ao cadastro

    public function DetalharContaBancariaPlanoFinanceiroAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setContaIdMovFinanceira($this->params['conta_bnacaria_mov_financeira']);

        return $this->ctrl_user->DetalharContaBancariaPlanoFinanceiroCTRL($vo);
    }

    public function DetalharTipoPlanoFinanceiroAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setContaIdMovFinanceira($this->params['conta_bnacaria_mov_financeira']);

        return $this->ctrl_user->DetalharTipoPlanoFinanceiroCTRL($vo);
    }


    public function DetalharPacientePlanoFinanceiroAPI()
    {
        $vo = new MovFinanceiraVO();

        /*
        $vo->setPacienteIdMovFinanceira($this->params['paciente_id_mov_financeira']);
        */
        return $this->ctrl_user->DetalharPacientePlanoFinanceiroCTRL($vo);
    }

    public function DetalharFornecedorPlanoFinanceiroAPI()
    {
        $vo = new MovFinanceiraVO();

        //$vo->setPessoaIdMovFinanceira($this->params['pessoa_id_mov_financeira']);

        return $this->ctrl_user->DetalharFornecedorPlanoFinanceiroCTRL($vo);
    }

    //#endregion
}
