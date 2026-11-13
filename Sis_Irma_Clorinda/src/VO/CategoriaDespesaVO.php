<?php

namespace Src\VO;

use Src\_Public\Util;

class CategoriaDespesaVO extends LogErroVO
{
    private int | null $id;
    private int | null $categoria_despesa_id_categoria_despesa;
    private string $nome_categoria_despesa;
    private string | null $descricao_categoria_despesa;
    private int | null $cor_categoria_id_categoria_despesa;
    private int | null $status_categoria_id_categoria_despesa;
    private int | null $tipo_categoria_id_categoria_despesa;
    private int | null $centro_custos_id_categoria_despesa;

  
    
    //GET E SET ID  
    public function setId(int | null $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int | null 
    {
        return $this->id;
    }

    public function setCategoriaDespesaIdCategoriaDespesa(int | null $p_categoria_despesa_id_categoria_despesa): void
    {
        $this->categoria_despesa_id_categoria_despesa = $p_categoria_despesa_id_categoria_despesa;
    }
    public function getCategoriaDespesaIdCategoriaDespesa(): int |  null
    {
        return $this->categoria_despesa_id_categoria_despesa;
    }

    public function setNomeCategoriaDespesa(string $p_nome_categoria_despesa): void
    {
        $this->nome_categoria_despesa = $p_nome_categoria_despesa;
    }
    public function getNomeCategoriaDespesa(): string
    {
        return $this->nome_categoria_despesa;
    }

    public function setDescricaoCategoriaDespesa(string | null $p_descricao_categoria_despesa): void
    {
        $this->descricao_categoria_despesa = $p_descricao_categoria_despesa;
    }
    public function getDescricaoCategoriaDespesa(): string | null
    {
        return $this->descricao_categoria_despesa;
    }

    public function setCorCategoriaIdCategoriaDespesa(int | null $p_cor_categoria_despesa_id_categoria_despesa): void
    {
        $this->cor_categoria_id_categoria_despesa = $p_cor_categoria_despesa_id_categoria_despesa;
    }
    public function getCorCategoriaIdCategoriaDespesa(): int | null 
    {
        return $this->cor_categoria_id_categoria_despesa;
    }

    public function setStatusCategoriaIdCategoriaDespesa(int | null  $p_status_categoria_id_categoria_despesa): void
    {
        $this->status_categoria_id_categoria_despesa = $p_status_categoria_id_categoria_despesa;
    }
    public function getStatusCategoriaIdCategoriaDespesa(): int | null
    {
        return $this->status_categoria_id_categoria_despesa;
    }

    public function setTipoCategoriaIdCategoriaDespesa(int | null $p_tipo_categoria_id_categoria_despesa): void
    {
        $this->tipo_categoria_id_categoria_despesa = $p_tipo_categoria_id_categoria_despesa;
    }
    public function getTipoCategoriaIdCategoriaDespesa(): int | null
    {
        return $this->tipo_categoria_id_categoria_despesa;
    }

    public function setCentroCustosIdCategoriaDespesa(int | null $p_centro_custos_id_categoria_despesa): void
    {
        $this->centro_custos_id_categoria_despesa = $p_centro_custos_id_categoria_despesa;
    }
    public function getCentroCustosIdCategoriaDespesa(): int | null
    {
        return $this->centro_custos_id_categoria_despesa;
    }




}