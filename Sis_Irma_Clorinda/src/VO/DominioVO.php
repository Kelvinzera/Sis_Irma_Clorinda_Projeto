<?php

namespace Src\VO;

use Src\_Public\Util;


class DominioVO extends DominioGrupoVO
{

    private int $id;
    private string $modulo_dominio;
    private string $descricao_dominio;


    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setModuloDominio(string $p_modulo_dominio): void
    {
        $this->modulo_dominio = $p_modulo_dominio;
    }
    public function getModuloDominio()
    {
        return $this->modulo_dominio;
    }

    public function setDescricaoDominio(string $p_descricao_dominio): void
    {
        $this->descricao_dominio = $p_descricao_dominio;
    }
    public function getDescricaoDominio()
    {
        return $this->descricao_dominio;
    }
}
