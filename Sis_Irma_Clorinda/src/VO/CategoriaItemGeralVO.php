<?php

namespace Src\VO;

use Src\_Public\Util;

class CategoriaItemGeralVO
{
    private int $id;
    private int $und_medida_id_item_geral;
    private string $nome_categoria_item_geral;
    private string $descricao_categoria_item_geral;
    private int $valor_referencia_item_geral;

    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setUndMedidaIdItemGeral(string $p_und_medida_id_item_geral): void
    {
        $this->und_medida_id_item_geral = $p_und_medida_id_item_geral;
    }
    public function getUndMedidaIdItemGeral(): string
    {
        return $this->und_medida_id_item_geral;
    }

    public function setNomeCategoriaItemGeral(string $p_nome_categoria_item_geral): void
    {
        $this->nome_categoria_item_geral = $p_nome_categoria_item_geral;
    }
    public function getNomeCategoriaItemGeral(): string
    {
        return $this->nome_categoria_item_geral;
    }
   
    public function setDescricaoCategoriaItemGeral(string $p_descricao_categoria_item_geral): void
    {
        $this->descricao_categoria_item_geral = $p_descricao_categoria_item_geral;
    }
    public function getDescricaoCategoriaItemGeral(): string
    {
        return $this->descricao_categoria_item_geral;
    }
   
    public function setValorReferenciaItemGeral(string $p_valor_referencia_item_geral): void
    {
        $this->valor_referencia_item_geral = $p_valor_referencia_item_geral;
    }
    public function getValorReferenciaItemGeral(): string
    {
        return $this->valor_referencia_item_geral;
    }
   
}