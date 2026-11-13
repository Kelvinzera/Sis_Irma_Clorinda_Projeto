<?php

namespace Src\VO;

use Src\_Public\Util;

class MovAlimentoVO
{
    private int $id;
    private int $alimento_id_mov_alimento;
    private int $tipo_movimentacao_id_mov_alimento;
    private int $usuario_id_mov_alimento;
    private int $centro_custos_id_mov_alimento;
    private int $mov_financeira_id_mov_alimento;
    private int $qtd_mov_alimento;
    private string $data_mov_alimento;
   


    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setAlimentoIdMovAlimento(int $p_alimento_id_mov_alimento): void
    {
        $this->alimento_id_mov_alimento = $p_alimento_id_mov_alimento;
    }
    public function getAlimentoIdMovAlimento(): int
    {
        return $this->alimento_id_mov_alimento;
    }

    public function setTipoMovimentacaoIdMovAlimento(int $p_tipo_movimentacao_id_mov_alimento): void
    {
        $this->tipo_movimentacao_id_mov_alimento = $p_tipo_movimentacao_id_mov_alimento;
    }
    public function getTipoMovimentacaoIdMovAlimento(): int
    {
        return $this->tipo_movimentacao_id_mov_alimento;
    }

    public function setUsuarioIdMovAlimento(int $p_usuario_id_mov_alimento): void
    {
        $this->usuario_id_mov_alimento = $p_usuario_id_mov_alimento;
    }
    public function getUsuarioIdMovAlimento(): int
    {
        return $this->usuario_id_mov_alimento;
    }

    public function setCentroCustosIdMovAlimento(int $p_centro_custos_id_mov_alimento): void
    {
        $this->centro_custos_id_mov_alimento = $p_centro_custos_id_mov_alimento;
    }
    public function getCentroCustosIdMovAlimento(): int
    {
        return $this->centro_custos_id_mov_alimento;
    }

    public function setMovFinanceiraIdMovAlimento(int $p_mov_financeira_id_mov_alimento): void
    {
        $this->mov_financeira_id_mov_alimento = $p_mov_financeira_id_mov_alimento;
    }
    public function getMovFinanceiraIdMovAlimento(): int
    {
        return $this->mov_financeira_id_mov_alimento;
    }

    public function setQtdMovAlimento(int $p_qtd_mov_alimento): void
    {
        $this->qtd_mov_alimento = $p_qtd_mov_alimento;
    }
    public function getQtdMovAlimento(): int
    {
        return $this->qtd_mov_alimento;
    }

    public function setDataMovAlimento(string $p_data_mov_alimento): void
    {
        $this->data_mov_alimento = $p_data_mov_alimento;
    }
    public function getDataMovAlimento(): string
    {
        return $this->data_mov_alimento;
    }

}