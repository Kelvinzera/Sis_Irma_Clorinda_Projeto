<?php

namespace Src\VO;

use Src\_Public\Util;

class UndMedidaVO
{
    private int $id;
    private int $dominio_id_und_medida;
    private string $nome_und_medida;
    private string $descricao_und_medida;

   
    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setDominioIdUndMedida(int $p_dominio_id_und_medida): void
    {
        $this->dominio_id_und_medida = $p_dominio_id_und_medida;
    }
    public function getDominioIdUndMedida(): int
    {
        return $this->dominio_id_und_medida;
    }

    public function setNomeUndMedida(string $p_nome_und_medida): void
    {
        $this->nome_und_medida = $p_nome_und_medida;
    }
    public function getNomeUndMedida(): string
    {
        return $this->nome_und_medida;
    }

    public function setDescricaoTipoMovimentacao(string $p_descricao_und_medida): void
    {
        $this->descricao_und_medida = $p_descricao_und_medida;
    }
    public function getDescricaoTipoMovimentacao(): string
    {
        return $this->descricao_und_medida;
    }

}