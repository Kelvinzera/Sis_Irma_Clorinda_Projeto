<?php

namespace Src\VO;

use Src\_Public\Util;

class CadastroPertenceVO
{
    private int $id;
    private string $nome_item_cadastro_pertence;
    private string $descricao_cadastro_pertencece;
  
    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setNomeItemCadastroPertence(string $p_nome_item_cadastro_pertence): void
    {
        $this->nome_item_cadastro_pertence = $p_nome_item_cadastro_pertence;
    }
    public function getNomeItemCadastroPertence(): string
    {
        return $this->nome_item_cadastro_pertence;
    }

    public function setDescricaoCadastroPertence(string $p_descricao_cadastro_pertencece): void
    {
        $this->descricao_cadastro_pertencece = $p_descricao_cadastro_pertencece;
    }
    public function getDescricaoCadastroPertence(): string
    {
        return $this->descricao_cadastro_pertencece;
    }

}