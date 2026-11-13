<?php

namespace Src\VO;

use DateTime;
use DateTimeImmutable;
use Src\_Public\Util;

class EstoqueMedicamentoVO extends AprazamentoEstoqueMedicamentoVO
{
    private int $id;

    private int $criado_por_usuario_id_estoque_medicamento;
    private int $atualizado_por_usuario_id_estoque_medicamento;

    private int $medicamento_id_estoque_medicamento;
    private string $lote_estoque_medicamento;

    private int $origem_mov_medicamento_id_estoque_medicamento;
    
    private int $qtd_embalagem_estoqe_medicamento;
    private float $qtd_inicial_estoque_medicamento;
    private float $qtd_atual_estoque_medicamento;
    
    private string $data_fabricacao_estoque_medicamento;
    private string $data_entrada_estoque_medicamento;
    private string $data_vencimento_estoque_medicamento;
    
    private int | null $mov_financeira_id_estoque_medicamento;

    private int | null $paciente_id_estoque_medicamento;

    private int | null $valor_financeiro_total_entrada_estoque_medicamento;


    //GET E SET ID  
    public function setIdEstoqueMedicamento(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdEstoqueMedicamento(): int
    {
        return $this->id;
    }



    public function setCriadoPorUsuarioIdEstoqueMedicamento(int $p_criado_por_usuario_id_estoque_medicamento): void
    {
        $this->criado_por_usuario_id_estoque_medicamento = $p_criado_por_usuario_id_estoque_medicamento;
    }
    public function getCriadoPorUsuarioIdEstoqueMedicamento(): int
    {
        return $this->criado_por_usuario_id_estoque_medicamento;
    }

    public function setAtualizadoPorUsuarioIdEstoqueMedicamento(int $p_atualizado_por_usuario_id_estoque_medicamento): void
    {
        $this->atualizado_por_usuario_id_estoque_medicamento = $p_atualizado_por_usuario_id_estoque_medicamento;
    }
    public function getAtualizadoPorUsuarioIdEstoqueMedicamento(): int
    {
        return $this->atualizado_por_usuario_id_estoque_medicamento;
    }




    public function setMedicamentoIdEstoqueMedicamento(int $p_medicamento_id_estoque_medicamento): void
    {
        $this->medicamento_id_estoque_medicamento = $p_medicamento_id_estoque_medicamento;
    }
    public function getMedicamentoIdEstoqueMedicamento(): int
    {
        return $this->medicamento_id_estoque_medicamento;
    }

    
    public function setLoteEstoqueMedicamento(string $p_lote_estoque_medicamento): void
    {
        $this->lote_estoque_medicamento = $p_lote_estoque_medicamento;
    }
    public function getLoteEstoqueMedicamento(): string
    {
        return $this->lote_estoque_medicamento;
    }

    public function setOrigemMovMedicamentoIdEstoqueMedicamento(int $p_origem_mov_medicamento_id_estoque_medicamento): void
    {
        $this->origem_mov_medicamento_id_estoque_medicamento = $p_origem_mov_medicamento_id_estoque_medicamento;
    }
    public function getOrigemMovMedicamentoIdEstoqueMedicamento(): int
    {
        return $this->origem_mov_medicamento_id_estoque_medicamento;
    }


    public function setQtdEmbalagemEstoqueMedicamento(int $p_qtd_embalagem_estoqe_medicamento): void
    {
        $this->qtd_embalagem_estoqe_medicamento = $p_qtd_embalagem_estoqe_medicamento;
    }
    public function getQtdEmbalagemEstoqueMedicamento(): int
    {
        return $this->qtd_embalagem_estoqe_medicamento;
    }

    public function setQtdInicialEstoqueMedicamento(float $p_qtd_inicial_estoque_medicamento): void
    {
        $this->qtd_inicial_estoque_medicamento = $p_qtd_inicial_estoque_medicamento;
    }
    public function getQtdInicialEstoqueMedicamento(): float
    {
        return $this->qtd_inicial_estoque_medicamento;
    }


    public function setQtdFinalEstoqueMedicamento(float $p_qtd_atual_estoque_medicamento): void
    {
        $this->qtd_atual_estoque_medicamento = $p_qtd_atual_estoque_medicamento;
    }
    public function getQtdFinalEstoqueMedicamento(): float
    {
        return $this->qtd_atual_estoque_medicamento;
    }


    public function setMovFinanceiraIdEstoqueMedicamento(int | null $p_mov_financeira_id_estoque_medicamento): void
    {
        $this->mov_financeira_id_estoque_medicamento = $p_mov_financeira_id_estoque_medicamento;
    }
    public function getMovFinanceiraIdEstoqueMedicamento(): int | null
    {
        return $this->mov_financeira_id_estoque_medicamento;
    }

    



    public function setDataFabricacaoEstoqueMedicamento(string $p_data_fabricacao_estoque_medicamento): void
    {
        $this->data_fabricacao_estoque_medicamento = $p_data_fabricacao_estoque_medicamento;
    }
    public function getDataFabricacaoEstoqueMedicamento(): string
    {
        return $this->data_fabricacao_estoque_medicamento;
    }


    public function setDataEntradaEstoqueMedicamento(string $p_data_entrada_estoque_medicamento): void
    {
        $this->data_entrada_estoque_medicamento = $p_data_entrada_estoque_medicamento;
    }
    public function getDataEntradaEstoqueMedicamento(): string
    {
        return $this->data_entrada_estoque_medicamento;
    }


    public function setDataVencimentoEstoqueMedicamento(string $p_data_vencimento_estoque_medicamento): void
    {
        $this->data_vencimento_estoque_medicamento = $p_data_vencimento_estoque_medicamento;
    }
    public function getDataVencimentoEstoqueMedicamento(): string
    {
        return $this->data_vencimento_estoque_medicamento;
    }


    public function setValorFinanceiroTotalEntradaEstoqueMedicamento(int | null $p_valor_financeiro_total_entrada_estoque_medicamento): void
    {
        $this->valor_financeiro_total_entrada_estoque_medicamento = $p_valor_financeiro_total_entrada_estoque_medicamento;
    }
    public function getValorFinanceiroTotalEntradaEstoqueMedicamento(): int | null
    {
        return $this->valor_financeiro_total_entrada_estoque_medicamento;
    }

    public function setPacienteIdEstoqueMedicamento(int | null $p_paciente_id_estoque_medicamento): void
    {
        $this->paciente_id_estoque_medicamento = $p_paciente_id_estoque_medicamento;
    }
    public function getPacienteIdEstoqueMedicamento(): int | null
    {
        return $this->paciente_id_estoque_medicamento;
    }






}
