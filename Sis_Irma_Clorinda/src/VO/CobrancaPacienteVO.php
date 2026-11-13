<?php

namespace Src\VO;

use Src\_Public\Util;

class CobrancaPacienteVO extends LogErroVO
{
    private int $id;
    private int $plano_id_cobranca_paciente;
    private int $usuario_id_cobranca_paciente;
    private int $mov_financeira_id_cobranca_paciente;
    private int $valor_cobranca_paciente;
    private string $data_vencimento_cobranca_paciente;
    private string $data_pg_cobranca_paciente;
    private int $num_nota_fiscal_cobranca_paciente;
    private string $obs_cobranca_paciente;

    // GET E SET ID  
    public function setIdCobrancaPaciente(int $p_id): void
    {
        $this->id = $p_id;
    }

    public function getIdCobrancaPaciente(): int
    {
        return $this->id;
    }

    public function setPlanoIdCobrancaPaciente(int $p_plano_id_cobranca_paciente): void
    {
        $this->plano_id_cobranca_paciente = $p_plano_id_cobranca_paciente;
    }
    public function getPlanoIdCobrancaPaciente(): int
    {
        return $this->plano_id_cobranca_paciente;
    }


    public function setUsuarioIdCobrancaPaciente(int $p_usuario_id_cobranca_paciente): void
    {
        $this->usuario_id_cobranca_paciente = $p_usuario_id_cobranca_paciente;
    }
    public function getUsuarioIdCobrancaPaciente(): int
    {
        return $this->usuario_id_cobranca_paciente;
    }


    public function setMovFinanceiraIdCobrancaPaciente(int $p_mov_financeira_id_cobranca_paciente): void
    {
        $this->mov_financeira_id_cobranca_paciente = $p_mov_financeira_id_cobranca_paciente;
    }
    public function getMovFinanceiraIdCobrancaPaciente(): int
    {
        return $this->mov_financeira_id_cobranca_paciente;
    }


    public function setValorCobrancaPaciente(int $p_valor_cobranca_paciente): void
    {
        $this->valor_cobranca_paciente = $p_valor_cobranca_paciente;
    }
    public function getValorCobrancaPaciente(): int
    {
        return $this->valor_cobranca_paciente;
    }


    public function setDataVencimentoCobrancaPaciente(string $p_data_vencimento_cobranca_paciente): void
    {
        $this->data_vencimento_cobranca_paciente = $p_data_vencimento_cobranca_paciente;
    }
    public function getDataVencimentoCobrancaPaciente(): string
    {
        return $this->data_vencimento_cobranca_paciente;
    }


    public function setDataPgCobrancaPaciente(string $p_data_pg_cobranca_paciente): void
    {
        $this->data_pg_cobranca_paciente = $p_data_pg_cobranca_paciente;
    }
    public function getDataPgCobrancaPaciente(): string
    {
        return $this->data_pg_cobranca_paciente;
    }


    public function setNumNotaFiscalCobrancaPaciente(int $p_num_nota_fiscal_cobranca_paciente): void
    {
        $this->num_nota_fiscal_cobranca_paciente = $p_num_nota_fiscal_cobranca_paciente;
    }
    public function getNumNotaFiscalCobrancaPaciente(): int
    {
        return $this->num_nota_fiscal_cobranca_paciente;
    }
    

    public function setObsCobrancaPaciente(string $p_obs_cobranca_paciente): void
    {
        $this->obs_cobranca_paciente = $p_obs_cobranca_paciente;
    }
    public function getObsCobrancaPaciente(): string
    {
        return $this->obs_cobranca_paciente;
    }
}