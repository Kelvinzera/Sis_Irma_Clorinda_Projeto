<?php

namespace Src\VO;

use Src\_Public\Util;

class CategoriaReceitaVO extends LogErroVO
{
    private int | null $id;
    private int | null $categoria_receita_id_categoria_receita;
    private string $nome_categoria_receita;
    private string | null $descricao_categoria_receita;
    private int | null $cor_categoria_id_categoria_receita;
    private int | null $status_categoria_id_categoria_receita;
    private int | null $tipo_categoria_id_categoria_receita;

  
    
    //GET E SET ID  
    public function setId(int | null $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int | null 
    {
        return $this->id;
    }

    public function setCategoriaReceitaIdCategoriaReceita(int | null $p_categoria_receita_id_categoria_receita): void
    {
        $this->categoria_receita_id_categoria_receita = $p_categoria_receita_id_categoria_receita;
    }
    public function getCategoriaReceitaIdCategoriaReceita(): int |  null
    {
        return $this->categoria_receita_id_categoria_receita;
    }

    public function setNomeCategoriaReceita(string $p_nome_categoria_receita): void
    {
        $this->nome_categoria_receita = $p_nome_categoria_receita;
    }
    public function getNomeCategoriaReceita(): string
    {
        return $this->nome_categoria_receita;
    }

    public function setDescricaoCategoriaReceita(string | null $p_descricao_categoria_receita): void
    {
        $this->descricao_categoria_receita = $p_descricao_categoria_receita;
    }
    public function getDescricaoCategoriaReceita(): string | null
    {
        return $this->descricao_categoria_receita;
    }

    public function setCorCategoriaIdCategoriaReceita(int | null $p_cor_categoria_receita_id_categoria_receita): void
    {
        $this->cor_categoria_id_categoria_receita = $p_cor_categoria_receita_id_categoria_receita;
    }
    public function getCorCategoriaIdCategoriaReceita(): int | null 
    {
        return $this->cor_categoria_id_categoria_receita;
    }

    public function setStatusCategoriaIdCategoriaReceita(int | null  $p_status_categoria_id_categoria_receita): void
    {
        $this->status_categoria_id_categoria_receita = $p_status_categoria_id_categoria_receita;
    }
    public function getStatusCategoriaIdCategoriaReceita(): int | null
    {
        return $this->status_categoria_id_categoria_receita;
    }

    public function setTipoCategoriaIdCategoriaReceita(int | null $p_tipo_categoria_id_categoria_receita): void
    {
        $this->tipo_categoria_id_categoria_receita = $p_tipo_categoria_id_categoria_receita;
    }
    public function getTipoCategoriaIdCategoriaReceita(): int | null
    {
        return $this->tipo_categoria_id_categoria_receita;
    }




}