<?php

namespace Src\VO;

use Src\_Public\Util;

class OutrosMovMedicamentoVO extends LogErroVO
{
    private int $id;
    private int $medicamento_id_outros_mov_medicamento;
    private int $usuario_id_outros_mov_medicamento;
   
    private int $tipo_movimentacao_id_outros_mov_medicamento;
    private float $qtd_outros_mov_medicamento;
    private string $data_outros_mov_medicamento;

    private int $estoque_medicamento_id_outros_mov_medicamento;
    private int $motivo_id_outros_mov_medicamento;
    private string $obs_outros_mov_medicamento;
    
 

    //GET E SET ID  
    public function setIdOutrosMovMedicamento(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdOutrosMovMedicamento(): int
    {
        return $this->id;
    }


    public function setMedicamentoIdOutrosMovMedicamento(int $p_medicamento_id_outros_mov_medicamento): void
    {
        $this->medicamento_id_outros_mov_medicamento = $p_medicamento_id_outros_mov_medicamento;
    }
    public function getMedicamentoIdOutrosMovMedicamento(): int
    {
        return $this->medicamento_id_outros_mov_medicamento;
    }


    public function setUsuarioIdOutrosMovMedicamento(int $p_usuario_id_outros_mov_medicamento): void
    {
        $this->usuario_id_outros_mov_medicamento = $p_usuario_id_outros_mov_medicamento;
    }
    public function getUsuarioIdOutrosMovMedicamento(): int
    {
        return $this->usuario_id_outros_mov_medicamento;
    }


    public function setTipoMovimentacaoIdOutrosMovMedicamento(int $p_tipo_movimentacao_id_outros_mov_medicamento): void
    {
        $this->tipo_movimentacao_id_outros_mov_medicamento = $p_tipo_movimentacao_id_outros_mov_medicamento;
    }
    public function getTipoMovimentacaoIdOutrosMovMedicamento(): int
    {
        return $this->tipo_movimentacao_id_outros_mov_medicamento;
    }


    public function setQtdOutrosMovMedicamento(float $p_qtd_outros_mov_medicamento): void
    {
        $this->qtd_outros_mov_medicamento = $p_qtd_outros_mov_medicamento;
    }
    public function getQtdOutrosMovMedicamento(): float
    {
        return $this->qtd_outros_mov_medicamento;
    }


    public function setDataOutrosMovMedicamento(string $p_data_outros_mov_medicamento): void
    {
        $this->data_outros_mov_medicamento = $p_data_outros_mov_medicamento;
    }
    public function getDataOutrosMovMedicamento(): string
    {
        return $this->data_outros_mov_medicamento;
    }


    public function setEstoqueMedicamentoIdOutrosMovMedicamento(int $p_estoque_medicamento_id_outros_mov_medicamento): void
    {
        $this->estoque_medicamento_id_outros_mov_medicamento = $p_estoque_medicamento_id_outros_mov_medicamento;
    }
    public function getEstoqueMedicamentoIdOutrosMovMedicamento(): int
    {
        return $this->estoque_medicamento_id_outros_mov_medicamento;
    }

    public function setMotivoIdOutrosMovMedicamento(int $p_motivo_id_outros_mov_medicamento): void
    {
        $this->motivo_id_outros_mov_medicamento = $p_motivo_id_outros_mov_medicamento;
    }
    public function getMotivoIdOutrosMovMedicamento(): int
    {
        return $this->motivo_id_outros_mov_medicamento;
    }

    public function setObsOutrosMovMedicamento(string $p_obs_outros_mov_medicamento): void
    {
        $this->obs_outros_mov_medicamento = $p_obs_outros_mov_medicamento;
    }
    public function getObsOutrosMovMedicamento(): string
    {
        return $this->obs_outros_mov_medicamento;
    }


}