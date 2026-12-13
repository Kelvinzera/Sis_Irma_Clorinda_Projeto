<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemAlergiaVO extends TriagemCondicaoSaudeVO
{
    private int $id;
    private int $triagem_id_alergia;
    private int $tipo_alergia_id_alergia;
    private string $agente_alergia;
    private string $reacao_alergia;
    private int $gravidade_id_alergia;

    
     //GET E SET ID  
    public function setIdTriagemAlergia(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdTriagemAlergia(): int
    {
        return $this->id;
    }

    public function setTriagemIdAlergia(int $p_triagem_id_alergia): void
    {
        $this->triagem_id_alergia = $p_triagem_id_alergia;
    }
    public function getTriagemIdAlergia(): int
    {
        return $this->triagem_id_alergia;
    }

    public function setTipoAlergiaIdAlergia(int $p_tipo_alergia_id_alergia): void
    {
        $this->tipo_alergia_id_alergia = $p_tipo_alergia_id_alergia;
    }
    public function getTipoAlergiaIdAlergia(): int
    {
        return $this->tipo_alergia_id_alergia;
    }

    public function setAgenteAlergiaAlergia(string $p_agente_alergia): void
    {
        $this->agente_alergia = $p_agente_alergia;
    }
    public function getAgenteAlergiaAlergia(): string
    {
        return $this->agente_alergia;
    }

    public function setReacaoAlergiaAlergia(string $p_reacao_alergia): void
    {
        $this->reacao_alergia = $p_reacao_alergia;
    }
    public function getReacaoAlergiaAlergia(): string
    {
        return $this->reacao_alergia;
    }

    public function setGravidadeAlergiaIdAlergia(int $p_gravidade_id_alergia): void
    {
        $this->gravidade_id_alergia = $p_gravidade_id_alergia;
    }
    public function getGravidadeAlergiaIdAlergia(): int
    {
        return $this->gravidade_id_alergia;
    }


}