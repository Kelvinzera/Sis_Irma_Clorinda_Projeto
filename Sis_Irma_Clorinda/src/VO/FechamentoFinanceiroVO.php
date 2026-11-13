<?php

namespace Src\VO;

use Src\_Public\Util;

class FechamentoFinanceiroVO extends LogErroVO
{
    private int $id;
    private int $usuario_fechamento_id_fechamento_financeiro;
    private string $data_fechamento_financeiro;

    private int $ano_fechamento_financeiro;
    private int $mes_fechamento_financeiro;
    
    private int $receita_consolidado_fechamento_financeiro;
    private int $despesa_consolidado_fechamento_financeiro;
    private int $saldo_consolidado_fechamento_financeiro;

    private int $status_fechamento_financeiro;
    
    private string $data_reabertura_fechamento_financeiro;
    private int $usuario_reabertura_id_fechamento_financeiro;
    private string $motivo_reabertura_fechamento_financeiro;



    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    
    public function setUsuarioIdFechamentoFinanceiro(string $p_usuario_fechamento_id_fechamento_financeiro): void
    {
        $this->usuario_fechamento_id_fechamento_financeiro = $p_usuario_fechamento_id_fechamento_financeiro;
    }
    public function getUsuarioIdFechamentoFinanceiro(): string
    {
        return $this->usuario_fechamento_id_fechamento_financeiro;
    }
    

    
    public function setDataFechamentoFinanceiro(string $p_data_fechamento_financeiro): void
    {
        $this->data_fechamento_financeiro = $p_data_fechamento_financeiro;
    }
    public function getDataFechamentoFinanceiro(): string
    {
        return $this->data_fechamento_financeiro;
    }
    

    
    public function setAnoFechamentoFinanceiro(int $p_ano_fechamento_financeiro): void
    {
        $this->ano_fechamento_financeiro = $p_ano_fechamento_financeiro;
    }
    public function getAnoFechamentoFinanceiro(): int
    {
        return $this->ano_fechamento_financeiro;
    }
    

    
    public function setMesFechamentoFinanceiro(int $p_mes_fechamento_financeiro): void
    {
        $this->mes_fechamento_financeiro = $p_mes_fechamento_financeiro;
    }
    public function getMesFechamentoFinanceiro(): int
    {
        return $this->mes_fechamento_financeiro;
    }
    

    
    public function setReceitaConsolidadoFechamentoFinanceiro(int $p_receita_consolidado_fechamento_financeiro): void
    {
        $this->receita_consolidado_fechamento_financeiro = $p_receita_consolidado_fechamento_financeiro;
    }
    public function getReceitaConsolidadoFechamentoFinanceiro(): int
    {
        return $this->receita_consolidado_fechamento_financeiro;
    }
    

    
    public function setDespesaConsolidadoFechamentoFinanceiro(int $p_despesa_consolidado_fechamento_financeiro): void
    {
        $this->despesa_consolidado_fechamento_financeiro = $p_despesa_consolidado_fechamento_financeiro;
    }
    public function getDespesaConsolidadoFechamentoFinanceiro(): int
    {
        return $this->despesa_consolidado_fechamento_financeiro;
    }
    


    public function setSaldoConsolidadoFechamentoFinanceiro(int $p_saldo_consolidado_fechamento_financeiro): void
    {
        $this->saldo_consolidado_fechamento_financeiro = $p_saldo_consolidado_fechamento_financeiro;
    }
    public function getSaldoConsolidadoFechamentoFinanceiro(): int
    {
        return $this->saldo_consolidado_fechamento_financeiro;
    }





    public function setStatusFechamentoFinanceiro(int $p_status_fechamento_financeiro): void
    {
        $this->status_fechamento_financeiro = $p_status_fechamento_financeiro;
    }
    public function getStatusFechamentoFinanceiro(): int
    {
        return $this->status_fechamento_financeiro;
    }
    

    public function setDataReaberturaFechamentoFinanceiro(string $p_data_reabertura_fechamento_financeiro): void
    {
        $this->data_reabertura_fechamento_financeiro = $p_data_reabertura_fechamento_financeiro;
    }
    public function getDataReaberturaFechamentoFinanceiro(): string
    {
        return $this->data_reabertura_fechamento_financeiro;
    }
    

    public function setUsuarioReaberturaIdFechamentoFinanceiro(int $p_usuario_reabertura_id_fechamento_financeiro): void
    {
        $this->usuario_reabertura_id_fechamento_financeiro = $p_usuario_reabertura_id_fechamento_financeiro;
    }
    public function getUsuarioReaberturaIdFechamentoFinanceiro(): int
    {
        return $this->usuario_reabertura_id_fechamento_financeiro;
    }
    

    public function setMotivoReaberturaFechamentoFinanceiro(string $p_motivo_reabertura_fechamento_financeiro): void
    {
        $this->motivo_reabertura_fechamento_financeiro = $p_motivo_reabertura_fechamento_financeiro;
    }
    public function getMotivoReaberturaFechamentoFinanceiro(): string
    {
        return $this->motivo_reabertura_fechamento_financeiro;
    }
    

}