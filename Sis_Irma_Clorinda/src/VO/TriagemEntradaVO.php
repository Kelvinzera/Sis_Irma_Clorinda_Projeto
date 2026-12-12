<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemEntradaVO extends TriagemSubstanciaVO
{
    private int $triagem_id_triagem_entrada;
    private int $sinal_alerta_abstinencia_triagem_entrada = 0;
    private int $sinal_alerta_psiquiatrico_triagem_entrada = 0;
    private int $sinal_alerta_infeccioso_triagem_entrada = 0;
    private ?string $conduta_alerta_triagem_entrada = null;
    private int $status_triagem_entrada = 0;

    public function setTriagemIdTriagemEntrada(int $p_triagem_id_triagem_entrada): void
    {
        $this->triagem_id_triagem_entrada = $p_triagem_id_triagem_entrada;
    }
    public function getTriagemIdTriagemEntrada(): int
    {
        return $this->triagem_id_triagem_entrada;
    }

    public function setSinalAlertaAbstinenciaTriagemEntrada(int $p_sinal_alerta_abstinencia_triagem_entrada): void
    {
        $this->sinal_alerta_abstinencia_triagem_entrada = $p_sinal_alerta_abstinencia_triagem_entrada;
    }
    public function getSinalAlertaAbstinenciaTriagemEntrada(): int
    {
        return $this->sinal_alerta_abstinencia_triagem_entrada;
    }

    public function setSinalAlertaPsiquiatricoTriagemEntrada(int $p_sinal_alerta_psiquiatrico_triagem_entrada): void
    {
        $this->sinal_alerta_psiquiatrico_triagem_entrada = $p_sinal_alerta_psiquiatrico_triagem_entrada;
    }
    public function getSinalAlertaPsiquiatricoTriagemEntrada(): int
    {
        return $this->sinal_alerta_psiquiatrico_triagem_entrada;
    }

    public function setSinalAlertaInfecciosoTriagemEntrada(int $p_sinal_alerta_infeccioso_triagem_entrada): void
    {
        $this->sinal_alerta_infeccioso_triagem_entrada = $p_sinal_alerta_infeccioso_triagem_entrada;
    }
    public function getSinalAlertaInfecciosoTriagemEntrada(): int
    {
        return $this->sinal_alerta_infeccioso_triagem_entrada;
    }

    public function setCondutaAlertaTriagemEntrada(?string $p_conduta_alerta_triagem_entrada): void
    {
        $this->conduta_alerta_triagem_entrada = $p_conduta_alerta_triagem_entrada;
    }
    public function getCondutaAlertaTriagemEntrada(): ?string
    {
        return $this->conduta_alerta_triagem_entrada;
    }

    public function setStatusTriagemEntrada(int $p_status_triagem_entrada): void
    {
        $this->status_triagem_entrada = $p_status_triagem_entrada;
    }
    public function getStatusTriagemEntrada(): int
    {
        return $this->status_triagem_entrada;
    }
}
