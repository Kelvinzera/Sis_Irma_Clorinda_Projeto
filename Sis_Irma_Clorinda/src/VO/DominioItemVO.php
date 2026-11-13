<?php

namespace Src\VO;

use Src\_Public\Util;


class DominioItemVO extends EnderecoVO
{

    private int $id;
    private int $dominio_grupo_id_dominio_item;
    private string $valor_dominio_item;
    private string $descricao_dominio_item;


    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setDominioGrupoIdDominioItem(string $p_dominio_grupo_id_dominio_item): void
    {
        $this->dominio_grupo_id_dominio_item = $p_dominio_grupo_id_dominio_item;
    }
    public function getDominioGrupoIdDominioItem()
    {
        return $this->dominio_grupo_id_dominio_item;
    }

    public function setValorDominioItem(string $p_valor_dominio_item): void
    {
        $this->valor_dominio_item = $p_valor_dominio_item;
    }
    public function getValorDominioItem()
    {
        return $this->valor_dominio_item;
    }

    public function setDescricaoDominioItem(string $p_descricao_dominio_item): void
    {
        $this->descricao_dominio_item = $p_descricao_dominio_item;
    }
    public function getDescricaoDominioItem()
    {
        return $this->descricao_dominio_item;
    }


}
