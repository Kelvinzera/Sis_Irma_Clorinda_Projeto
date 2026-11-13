<?php

namespace Src\VO;

use Src\_Public\Util;

class InventarioVO extends LogErroVO
{
    private int $id;
    private int $und_medida_id_item_geral;
    private string $nome_item_geral;
    private string $descricao_item_geral;
    private int $valor_refererencia_item_geral;
    private int $qtd_item_geral;
   
   
    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setUndMedidaIdInventario(int $p_und_medida_id_item_geral): void
    {
        $this->und_medida_id_item_geral = $p_und_medida_id_item_geral;
    }
    public function getUndMedidaIdInventario(): int
    {
        return $this->und_medida_id_item_geral;
    }

    public function setNomeInventario(string $p_nome_item_geral): void
    {
        $this->nome_item_geral = $p_nome_item_geral;
    }
    public function getNomeInventario(): string
    {
        return $this->nome_item_geral;
    }

    public function setDescricaoInventario(string $p_descricao_item_geral): void
    {
        $this->descricao_item_geral = $p_descricao_item_geral;
    }
    public function getDescricaoInventario(): string
    {
        return $this->descricao_item_geral;
    }

    public function setValorReferenciaInventario(int $p_valor_refererencia_item_geral): void
    {
        $this->valor_refererencia_item_geral = $p_valor_refererencia_item_geral;
    }
    public function getValorReferenciaInventario(): int
    {
        return $this->valor_refererencia_item_geral;
    }

    public function setQtdInventario(int $p_qtd_item_geral): void
    {
        $this->qtd_item_geral = $p_qtd_item_geral;
    }
    public function getQtdInventario(): int
    {
        return $this->qtd_item_geral;
    }

}