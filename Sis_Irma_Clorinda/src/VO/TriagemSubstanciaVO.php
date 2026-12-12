<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemSubstanciaVO extends TriagemMedicamentoVO
{
    private int $id;
    private int $triagem_id_substancia;
    private int $substancia_id_triagem_substancia;
    private int $via_administracao_id_triagem_substancia;
    private int $frequencia_id_triagem_substancia;

    private string $ultimo_uso_triagem_substancia;
    private string $obs_triagem_substancia;
    

    
     //GET E SET ID  
    public function setIdUsoSubstancia(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdUsoSubstancia(): int
    {
        return $this->id;
    }

    public function setTriagemIdSubstancia(int $p_triagem_id_substancia): void
    {
        $this->triagem_id_substancia = $p_triagem_id_substancia;
    }
    public function getTriagemIdSubstancia(): int
    {
        return $this->triagem_id_substancia;
    }

    public function setSubstanciaIdSubstancia(int $p_substancia_id_triagem_substancia): void
    {
        $this->substancia_id_triagem_substancia = $p_substancia_id_triagem_substancia;
    }
    public function getSubstanciaIdSubstancia(): int
    {
        return $this->substancia_id_triagem_substancia;
    }

    public function setViaAdministracaoIdSubstancia(int $p_via_administracao_id_triagem_substancia): void
    {
        $this->via_administracao_id_triagem_substancia = $p_via_administracao_id_triagem_substancia;
    }
    public function getViaAdministracaoIdSubstancia(): int
    {
        return $this->via_administracao_id_triagem_substancia;
    }

    public function setFrequenciaIdSubstancia(int $p_frequencia_id_triagem_substancia): void
    {
        $this->frequencia_id_triagem_substancia = $p_frequencia_id_triagem_substancia;
    }
    public function getFrequenciaIdSubstancia(): int
    {
        return $this->frequencia_id_triagem_substancia;
    }

    public function setUltimoUsoIdSubstancia(string $p_ultimo_uso_triagem_substancia): void
    {
        $this->ultimo_uso_triagem_substancia = $p_ultimo_uso_triagem_substancia;
    }
    public function getUltimoUsoIdSubstancia(): string
    {
        return $this->ultimo_uso_triagem_substancia;
    }

    public function setObsTriagemIdSubstancia(string $p_obs_triagem_substancia): void
    {
        $this->obs_triagem_substancia = $p_obs_triagem_substancia;
    }
    public function getObsTriagemIdSubstancia(): string
    {
        return $this->obs_triagem_substancia;
    }


}