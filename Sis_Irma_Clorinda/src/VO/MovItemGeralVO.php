<?php

namespace Src\VO;

use Src\_Public\Util;

class MovItemGeralVO
{
    private int $id;
    private int $tipo_movimentacao_id_mov_item_geral;
    private int $item_geral_id_mov_item_geral;
    private int $categoria_item_geral_id_mov_item_geral;
    private int $usuario_id_mov_item_geral;
    private int $centro_custos_id_mov_item_geral;
    private int $mov_financeira_id_mov_item_geral;
    private string $qtd_mov_item_geral;
    private string $data_mov_item_geral;

  
    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setTipoMovimentacaoIdMovItemGeral(int $p_tipo_movimentacao_id_mov_item_geral): void
    {
        $this->tipo_movimentacao_id_mov_item_geral = $p_tipo_movimentacao_id_mov_item_geral;
    }
    public function getTipoMovimentacaoIdMovItemGeral(): int
    {
        return $this->tipo_movimentacao_id_mov_item_geral;
    }

    public function setItemGeralIdMovItemGeral(int $p_item_geral_id_mov_item_geral): void
    {
        $this->item_geral_id_mov_item_geral = $p_item_geral_id_mov_item_geral;
    }
    public function getItemGeralIdMovItemGeral(): int
    {
        return $this->item_geral_id_mov_item_geral;
    }

    public function setCategoriaItemGeralIdMovItemGeral(int $p_categoria_item_geral_id_mov_item_geral): void
    {
        $this->categoria_item_geral_id_mov_item_geral = $p_categoria_item_geral_id_mov_item_geral;
    }
    public function getCategoriaItemGeralIdMovItemGeral(): int
    {
        return $this->categoria_item_geral_id_mov_item_geral;
    }

    public function setUsuarioIdMovItemGeral(int $p_usuario_id_mov_item_geral): void
    {
        $this->usuario_id_mov_item_geral = $p_usuario_id_mov_item_geral;
    }
    public function getUsuarioIdMovItemGeral(): int
    {
        return $this->usuario_id_mov_item_geral;
    }

    public function setCentroCustosIdMovItemGeral(int $p_centro_custos_id_mov_item_geral): void
    {
        $this->centro_custos_id_mov_item_geral = $p_centro_custos_id_mov_item_geral;
    }
    public function getCentroCustosIdMovItemGeral(): int
    {
        return $this->centro_custos_id_mov_item_geral;
    }

    public function setMovFinananceiraIdMovItemGeral(int $p_mov_financeira_id_mov_item_geral): void
    {
        $this->mov_financeira_id_mov_item_geral = $p_mov_financeira_id_mov_item_geral;
    }
    public function getMovFinananceiraIdMovItemGeral(): int
    {
        return $this->mov_financeira_id_mov_item_geral;
    }

    public function setQtdMovItemGeral(int $p_qtd_mov_item_geral): void
    {
        $this->qtd_mov_item_geral = $p_qtd_mov_item_geral;
    }
    public function getQtdMovItemGeral(): int
    {
        return $this->qtd_mov_item_geral;
    }

    public function setDataMovItemGeral(int $p_data_mov_item_geral): void
    {
        $this->data_mov_item_geral = $p_data_mov_item_geral;
    }
    public function getDataMovItemGeral(): int
    {
        return $this->data_mov_item_geral;
    }

}