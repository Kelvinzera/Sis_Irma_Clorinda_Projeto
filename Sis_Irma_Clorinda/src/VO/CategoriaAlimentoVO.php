<?php

namespace Src\VO;

use Src\_Public\Util;

class CategoriaAlimentoVO
{
    private int $id;
    private string $nome_categoria_alimento;
    private string $descricao_categoria_alimento;

    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setNomeCategoriaAlimento(string $p_nome_categoria_alimento): void
    {
        $this->nome_categoria_alimento = $p_nome_categoria_alimento;
    }
    public function getNomeCategoriaAlimento(): string
    {
        return $this->nome_categoria_alimento;
    }
   
    public function setDescricaoCategoriaAlimento(string $p_descricao_categoria_alimento): void
    {
        $this->descricao_categoria_alimento = $p_descricao_categoria_alimento;
    }
    public function geDescricaoCategoriaAlimento(): string
    {
        return $this->descricao_categoria_alimento;
    }
   

}