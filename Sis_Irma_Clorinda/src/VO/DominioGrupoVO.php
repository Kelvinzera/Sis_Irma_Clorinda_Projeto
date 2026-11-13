<?php

namespace Src\VO;

use Src\_Public\Util;


class DominioGrupoVO extends DominioItemVO
{

    private int $id;
    private int $dominio_id_dominio_grupo;
    private string $nome_dominio_grupo;
    private string $descricao_dominio_grupo;


    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setDominioIdDominioGrupo(string $p_dominio_id_dominio_grupo): void
    {
        $this->dominio_id_dominio_grupo = $p_dominio_id_dominio_grupo;
    }
    public function getDominioIdDominioGrupo()
    {
        return $this->dominio_id_dominio_grupo;
    }

    public function setNomeDominioGrupo(string $p_nome_dominio_grupo): void
    {
        $this->nome_dominio_grupo = $p_nome_dominio_grupo;
    }
    public function getNomeDominioGrupo()
    {
        return $this->nome_dominio_grupo;
    }

    public function setDescricaoDominioGrupo(string $p_descricao_dominio_grupo): void
    {
        $this->descricao_dominio_grupo = $p_descricao_dominio_grupo;
    }
    public function getDescricaoDominioGrupo()
    {
        return $this->descricao_dominio_grupo;
    }

}
