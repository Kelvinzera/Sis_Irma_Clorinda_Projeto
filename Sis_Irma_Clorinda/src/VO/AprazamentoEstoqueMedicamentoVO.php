<?php

namespace Src\VO;

use Src\_Public\Util;

class AprazamentoEstoqueMedicamentoVO extends AprazamentoVO
{
    private int $id_aprazamento_estoque_medicamento;
    
    private int $criado_por_usuario_id_aprazamento_estoque_mediamento;
    private int $atualizado_por_usuario_id_aprazamento_estoque_medicamento;

    private int $aprazamento_id_aprazamento_estoque_medicamento;
    private int $estoque_medicamento_id_estoque_medicamento;
    private int $qtd_consumida_aprazamento_estoque_medicamento;


    //GET E SET ID  
    public function setIdAprazamentoEstoqueMedicamento(int $p_id_aprazamento_estoque_medicamento): void
    {
        $this->id_aprazamento_estoque_medicamento = $p_id_aprazamento_estoque_medicamento;
    }
    public function getIdAprazamentoEstoqueMedicamento(): int
    {
        return $this->id_aprazamento_estoque_medicamento;
    }


    public function setCriadoPorUsuarioIdAprazamentoEstoqueMedicamento(int $p_criado_por_usuario_id_aprazamento_estoque_mediamento): void
    {
        $this->criado_por_usuario_id_aprazamento_estoque_mediamento = $p_criado_por_usuario_id_aprazamento_estoque_mediamento;
    }
    public function getCriadoPorUsuarioIdAprazamentoEstoqueMedicamento(): int
    {
        return $this->criado_por_usuario_id_aprazamento_estoque_mediamento;
    }

    public function setAtualizadoPorUsuarioIdAprazamentoEstoqueMedicamento(int $p_atualizado_por_usuario_id_aprazamento_estoque_medicamento): void
    {
        $this->atualizado_por_usuario_id_aprazamento_estoque_medicamento = $p_atualizado_por_usuario_id_aprazamento_estoque_medicamento;
    }
    public function getAtualizadoPorUsuarioIdAprazamentoEstoqueMedicamento(): int
    {
        return $this->atualizado_por_usuario_id_aprazamento_estoque_medicamento;
    }



    public function setAprazamentoIdAprazamentoEstoqueMedicamento(int $p_aprazamento_id_aprazamento_estoque_medicamento): void
    {
        $this->aprazamento_id_aprazamento_estoque_medicamento = $p_aprazamento_id_aprazamento_estoque_medicamento;
    }
    public function getAprazamentoIdAprazamentoEstoqueMedicamento(): int
    {
        return $this->aprazamento_id_aprazamento_estoque_medicamento;
    }
    

    public function setEstoqueMedicamentoIdAprazamentoEstoqueMedicamento(int $p_estoque_medicamento_id_estoque_medicamento): void
    {
        $this->estoque_medicamento_id_estoque_medicamento = $p_estoque_medicamento_id_estoque_medicamento;
    }
    public function getEstoqueMedicamentoIdAprazamentoEstoqueMedicamento(): int
    {
        return $this->estoque_medicamento_id_estoque_medicamento;
    }
    

    public function setQtdConsumidaAprazamentoEstoqueMedicamento(int $p_qtd_consumida_aprazamento_estoque_medicamento): void
    {
        $this->qtd_consumida_aprazamento_estoque_medicamento = $p_qtd_consumida_aprazamento_estoque_medicamento;
    }
    public function getQtdConsumidaAprazamentoEstoqueMedicamento(): int
    {
        return $this->qtd_consumida_aprazamento_estoque_medicamento;
    }
    
}