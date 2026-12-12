<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemDiariaVO extends TriagemEntradaVO
{
    private int $triagem_id_triagem_diaria;
    private ?int $rotina_diaria_id_triagem_diaria = null;
    private ?int $intensidade_fissura_id_triagem_diaria = null;
    private ?int $adesao_medicamentosa_id_triagem_diaria = null;
    private ?int $participacao_rotina_id_triagem_diaria = null;
    private int $intercorrencia_triagem_diaria = 0;
    private ?string $descricao_intercorrencia_triagem_diaria = null;

    public function setTriagemIdTriagemDiaria(int $p_triagem_id_triagem_diaria): void
    {
        $this->triagem_id_triagem_diaria = $p_triagem_id_triagem_diaria;
    }
    public function getTriagemIdTriagemDiaria(): int
    {
        return $this->triagem_id_triagem_diaria;
    }

    public function setRotinaDiariaIdTriagemDiaria(?int $p_rotina_diaria_id_triagem_diaria): void
    {
        $this->rotina_diaria_id_triagem_diaria = $p_rotina_diaria_id_triagem_diaria;
    }
    public function getRotinaDiariaIdTriagemDiaria(): ?int
    {
        return $this->rotina_diaria_id_triagem_diaria;
    }

    public function setIntensidadeFissuraIdTriagemDiaria(?int $p_intensidade_fissura_id_triagem_diaria): void
    {
        $this->intensidade_fissura_id_triagem_diaria = $p_intensidade_fissura_id_triagem_diaria;
    }
    public function getIntensidadeFissuraIdTriagemDiaria(): ?int
    {
        return $this->intensidade_fissura_id_triagem_diaria;
    }

    public function setAdesaoMedicamentosaIdTriagemDiaria(?int $p_adesao_medicamentosa_id_triagem_diaria): void
    {
        $this->adesao_medicamentosa_id_triagem_diaria = $p_adesao_medicamentosa_id_triagem_diaria;
    }
    public function getAdesaoMedicamentosaIdTriagemDiaria(): ?int
    {
        return $this->adesao_medicamentosa_id_triagem_diaria;
    }

    public function setParticipacaoRotinaIdTriagemDiaria(?int $p_participacao_rotina_id_triagem_diaria): void
    {
        $this->participacao_rotina_id_triagem_diaria = $p_participacao_rotina_id_triagem_diaria;
    }
    public function getParticipacaoRotinaIdTriagemDiaria(): ?int
    {
        return $this->participacao_rotina_id_triagem_diaria;
    }

    public function setIntercorrenciaTriagemDiaria(int $p_intercorrencia_triagem_diaria): void
    {
        $this->intercorrencia_triagem_diaria = $p_intercorrencia_triagem_diaria;
    }
    public function getIntercorrenciaTriagemDiaria(): int
    {
        return $this->intercorrencia_triagem_diaria;
    }

    public function setDescricaoIntercorrenciaTriagemDiaria(?string $p_descricao_intercorrencia_triagem_diaria): void
    {
        $this->descricao_intercorrencia_triagem_diaria = $p_descricao_intercorrencia_triagem_diaria;
    }
    public function getDescricaoIntercorrenciaTriagemDiaria(): ?string
    {
        return $this->descricao_intercorrencia_triagem_diaria;
    }
}
