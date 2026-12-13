<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemCondicaoSaudeVO extends TriagemDiariaVO
{
    private int $id;
    private int $triagem_id_condicao_saude;
    private int $tipo_condicao_id_condicao_saude;
    private int $em_tratamento_condicao_saude;
    private int $alerta_condicao_saude;
    private string $obs_condicao_saude;


    
     //GET E SET ID  
    public function setIdCondicaoSaude(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdCondicaoSaude(): int
    {
        return $this->id;
    }

    public function setTriagemIdCondicaoSaude(int $p_triagem_id_condicao_saude): void
    {
        $this->triagem_id_condicao_saude = $p_triagem_id_condicao_saude;
    }
    public function getTriagemIdCondicaoSaude(): int
    {
        return $this->triagem_id_condicao_saude;
    }

    public function setTipoCondicaoIdCondicaoSaude(int $p_tipo_condicao_id_condicao_saude): void
    {
        $this->tipo_condicao_id_condicao_saude = $p_tipo_condicao_id_condicao_saude;
    }
    public function getTipoCondicaoIdCondicaoSaude(): int
    {
        return $this->tipo_condicao_id_condicao_saude;
    }

    public function setEmTratamentoCondicaoSaude(int $p_em_tratamento_condicao_saude): void
    {
        $this->em_tratamento_condicao_saude = $p_em_tratamento_condicao_saude;
    }
    public function getEmTratmentoCondicaoSaude(): int
    {
        return $this->em_tratamento_condicao_saude;
    }

    public function setAlertaCondicaoSaude(int $p_alerta_condicao_saude): void
    {
        $this->alerta_condicao_saude = $p_alerta_condicao_saude;
    }
    public function getAlertaCondicaoSaude(): int
    {
        return $this->alerta_condicao_saude;
    }

    public function setObsCondicaoSaude(string $p_obs_condicao_saude): void
    {
        $this->obs_condicao_saude = $p_obs_condicao_saude;
    }
    public function getObsCondicaoSaude(): string
    {
        return $this->obs_condicao_saude;
    }


}