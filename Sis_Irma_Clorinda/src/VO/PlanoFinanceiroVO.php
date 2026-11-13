<?php

namespace Src\VO;

use Src\_Public\Util;

class PlanoFinanceiroVO extends LogErroVO
{
    private int $id_plano_financeiro;
    private int | null $paciente_id_plano_financeiro;
    private int $usuario_id_plano_financeiro;
    private int | null $plano_financeiro_id_plano_financeiro;
    private string | null $descricao_plano_financeiro;

    private int $valor_total_plano_financeiro;
    private int | null $valor_desconto_plano_financeiro;
    private int $valor_liquido_plano_financeiro;

    private int $qtd_parcelas_plano;
    private string $data_criacao_plano_financeiro;
    private string $data_inicio_plano_financeiro;
    private string | null $data_fim_plano_financeiro;

    
    // Alias genérico (caso utilize getId / setId em algum Dao/Controller)
    public function setIdPlanoFinanceiro(int $p_id): void
    {
        $this->id_plano_financeiro = $p_id;
    }

    public function getIdPlanoFinanceiro(): int
    {
        return $this->id_plano_financeiro;
    }

    // PACIENTE ID
    public function setPacienteIdPlanoFinanceiro(int | null $p_paciente_id_plano_financeiro): void
    {
        $this->paciente_id_plano_financeiro = $p_paciente_id_plano_financeiro;
    }

    public function getPacienteIdPlanoFinanceiro(): int | null
    {
        return $this->paciente_id_plano_financeiro;
    }

    // USUARIO ID
    public function setUsuarioIdPlanoFinanceiro(int $p_usuario_id_plano_financeiro): void
    {
        $this->usuario_id_plano_financeiro = $p_usuario_id_plano_financeiro;
    }

    public function getUsuarioIdPlanoFinanceiro(): int
    {
        return $this->usuario_id_plano_financeiro;
    }

    // PLANO FINANCEIRO ID (PAI/CATEGORIA)
    public function setPlanoFinanceiroIdPlanoFinanceiro(int | null $p_plano_financeiro_id_plano_financeiro): void
    {
        $this->plano_financeiro_id_plano_financeiro = $p_plano_financeiro_id_plano_financeiro;
    }

    public function getPlanoFinanceiroIdPlanoFinanceiro(): int | null
    {
        return $this->plano_financeiro_id_plano_financeiro;
    }

    // DESCRICAO
    public function setDescricaoPlanoFinanceiro(string | null $p_descricao_plano_financeiro): void
    {
        $this->descricao_plano_financeiro = $p_descricao_plano_financeiro;
    }

    public function getDescricaoPlanoFinanceiro(): string | null
    {
        return $this->descricao_plano_financeiro;
    }


    
    public function setValorTotalPlanoFinanceiro(int $p_valor_total_plano_financeiro): void
    {
        $this->valor_total_plano_financeiro = $p_valor_total_plano_financeiro;
    }

    public function getValorTotalPlanoFinanceiro(): int
    {
        return $this->valor_total_plano_financeiro;
    }

    
    public function setValorDescontoPlanoFinanceiro(int | null $p_valor_desconto_plano_financeiro): void
    {
        $this->valor_desconto_plano_financeiro = $p_valor_desconto_plano_financeiro;
    }

    public function getValorDescontoPlanoFinanceiro(): int | null
    {
        return $this->valor_desconto_plano_financeiro;
    }

    
    public function setValorLiquidoPlanoFinanceiro(int $p_valor_liquido_plano_financeiro): void
    {
        $this->valor_liquido_plano_financeiro = $p_valor_liquido_plano_financeiro;
    }

    public function getValorLiquidoPlanoFinanceiro(): int
    {
        return $this->valor_liquido_plano_financeiro;
    }



    // QTD PARCELAS
    public function setQtdParcelasPlanoFinanceiro(int $p_qtd_parcelas_plano): void
    {
        $this->qtd_parcelas_plano = $p_qtd_parcelas_plano;
    }

    public function getQtdParcelasPlanoFinanceiro(): int
    {
        return $this->qtd_parcelas_plano;
    }

    // DATA CRIACAO
    public function setDataCriacaoPlanoFinanceiro(string $p_data_criacao_plano_financeiro): void
    {
        $this->data_criacao_plano_financeiro = $p_data_criacao_plano_financeiro;
    }

    public function getDataCriacaoPlanoFinanceiro(): string
    {
        return $this->data_criacao_plano_financeiro;
    }

    // DATA INICIO
    public function setDataInicioPlanoFinanceiro(string $p_data_inicio_plano_financeiro): void
    {
        $this->data_inicio_plano_financeiro = $p_data_inicio_plano_financeiro;
    }

    public function getDataInicioPlanoFinanceiro(): string
    {
        return $this->data_inicio_plano_financeiro;
    }

    // DATA FIM
    public function setDataFimPlanoFinanceiro(string | null $p_data_fim_plano_financeiro): void
    {
        $this->data_fim_plano_financeiro = $p_data_fim_plano_financeiro;
    }

    public function getDataFimPlanoFinanceiro(): string | null
    {
        return $this->data_fim_plano_financeiro;
    }

}