<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemRiscoVO extends InternacaoVO
{
    private int $id;
    private int $triagem_id_triagem_risco;
    private int $tipo_risco_id_triagem_risco;
    private int $gravidade_id_triagem_risco;
    private string $obs_triagem_risco;

    
     //GET E SET ID  
    public function setIdTriagemRisco(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdTriagemRisco(): int
    {
        return $this->id;
    }

    public function setTriagemIdTriagemRisco(int $p_triagem_id_triagem_risco): void
    {
        $this->triagem_id_triagem_risco = $p_triagem_id_triagem_risco;
    }
    public function getTriagemIdTriagemRisco(): int
    {
        return $this->triagem_id_triagem_risco;
    }

    public function setTipoRiscoIdTriagemRisco(int $p_tipo_risco_id_triagem_risco): void
    {
        $this->tipo_risco_id_triagem_risco = $p_tipo_risco_id_triagem_risco;
    }
    public function getTipoRiscoIdTriagemRisco(): int
    {
        return $this->tipo_risco_id_triagem_risco;
    }

    public function setGravidadeIdTriagemRisco(int $p_gravidade_id_triagem_risco): void
    {
        $this->gravidade_id_triagem_risco = $p_gravidade_id_triagem_risco;
    }
    public function getGravidadeIdTriagemRisco(): int
    {
        return $this->gravidade_id_triagem_risco;
    }

    public function setObsIdTriagemRisco(string $p_obs_triagem_risco): void
    {
        $this->obs_triagem_risco = $p_obs_triagem_risco;
    }
    public function getObsIdTriagemRisco(): string
    {
        return $this->obs_triagem_risco;
    }



}