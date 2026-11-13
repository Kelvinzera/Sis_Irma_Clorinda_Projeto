<?php

namespace Src\VO;

use Src\_Public\Util;

class CentroCustosVO extends LogErroVO
{
    private int $id;
    private int $pessoa_id_centro_custos;
    private string $nome_centro_custos;
    private int $tipo_centro_custos_id_dominio_financeiro;
    private int $status_centro_custos_id_centro_custos;



    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setPessoaIdCentroCustos(int $p_pessoa_id_centro_custos): void
    {
        $this->pessoa_id_centro_custos = $p_pessoa_id_centro_custos;
    }
    public function getPessoaIdCentroCustos(): int
    {
        return $this->pessoa_id_centro_custos;
    }

    public function setNomeCentroCustos(string $p_nome_centro_custos): void
    {
        $this->nome_centro_custos = $p_nome_centro_custos;
    }
    public function getNomeCentroCustos(): string
    {
        return $this->nome_centro_custos;
    }

    public function setTipoCentroCustosIdCentroCustos(int $p_tipo_centro_custos_id_dominio_financeiro): void
    {
        $this->tipo_centro_custos_id_dominio_financeiro = $p_tipo_centro_custos_id_dominio_financeiro;
    }
    public function getTipoCentroCustosIdCentroCustos(): int
    {
        return $this->tipo_centro_custos_id_dominio_financeiro;
    }

    public function setStatusCentroCustosIdCentroCustos(int $p_status_centro_custos_id_centro_custos): void
    {
        $this->status_centro_custos_id_centro_custos = $p_status_centro_custos_id_centro_custos;
    }
    public function getStatusCentroCustosIdCentroCustos(): int
    {
        return $this->status_centro_custos_id_centro_custos;
    }


}