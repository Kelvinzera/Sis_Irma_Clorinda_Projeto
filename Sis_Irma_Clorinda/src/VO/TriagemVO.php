<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemVO extends TriagemCondicaoSaudeVO
{
    private int $id;
    private int $usuario_id_triagem;
    private int $internacao_id_triagem;
    private int $tipo_triagem_id_triagem;
    private string $data_triagem;

    private ?int $pressao_arterial_sistolica_triagem = null;
    private ?int $pressao_arterial_diastolica_triagem = null;
    private ?int $frequencia_cardiaca_triagem = null;
    private ?float $temperatura_corporal_triagem = null;
    private ?int $saturacao_oxigenio_triagem = null;
    private ?int $glicemia_capilar_triagem = null;

    private int $nivel_consciencia_id_triagem;
    private int $condicao_fisica_id_triagem;
    private int $condicao_psicologica_id_triagem;
    private int $comportamento_id_triagem;
    private int $emocional_id_triagem;
    private int $alimentacao_id_triagem;
    private int $sono_id_triagem;
    private int $estado_geral_id_triagem;

    private ?string $obs_geral_triagem = null;

    // ID
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    // FKs principais e data
    public function setUsuarioIdTriagem(int $p_usuario_id_triagem): void
    {
        $this->usuario_id_triagem = $p_usuario_id_triagem;
    }
    public function getUsuarioIdTriagem(): int
    {
        return $this->usuario_id_triagem;
    }

    public function setInternacaoIdTriagem(int $p_internacao_id_triagem): void
    {
        $this->internacao_id_triagem = $p_internacao_id_triagem;
    }
    public function getInternacaoIdTriagem(): int
    {
        return $this->internacao_id_triagem;
    }

    public function setTipoTriagemIdTriagem(int $p_tipo_triagem_id_triagem): void
    {
        $this->tipo_triagem_id_triagem = $p_tipo_triagem_id_triagem;
    }
    public function getTipoTriagemIdTriagem(): int
    {
        return $this->tipo_triagem_id_triagem;
    }

    public function setDataTriagem(string $p_data_triagem): void
    {
        $this->data_triagem = $p_data_triagem;
    }
    public function getDataTriagem(): string
    {
        return $this->data_triagem;
    }

    // Sinais vitais
    public function setPressaoArterialSistolicaTriagem(?int $p_pressao_arterial_sistolica_triagem): void
    {
        $this->pressao_arterial_sistolica_triagem = $p_pressao_arterial_sistolica_triagem;
    }
    public function getPressaoArterialSistolicaTriagem(): ?int
    {
        return $this->pressao_arterial_sistolica_triagem;
    }

    public function setPressaoArterialDiastolicaTriagem(?int $p_pressao_arterial_diastolica_triagem): void
    {
        $this->pressao_arterial_diastolica_triagem = $p_pressao_arterial_diastolica_triagem;
    }
    public function getPressaoArterialDiastolicaTriagem(): ?int
    {
        return $this->pressao_arterial_diastolica_triagem;
    }

    public function setFrequenciaCardiacaTriagem(?int $p_frequencia_cardiaca_triagem): void
    {
        $this->frequencia_cardiaca_triagem = $p_frequencia_cardiaca_triagem;
    }
    public function getFrequenciaCardiacaTriagem(): ?int
    {
        return $this->frequencia_cardiaca_triagem;
    }

    public function setTemperaturaCorporalTriagem(?float $p_temperatura_corporal_triagem): void
    {
        $this->temperatura_corporal_triagem = $p_temperatura_corporal_triagem;
    }
    public function getTemperaturaCorporalTriagem(): ?float
    {
        return $this->temperatura_corporal_triagem;
    }

    public function setSaturacaoOxigenioTriagem(?int $p_saturacao_oxigenio_triagem): void
    {
        $this->saturacao_oxigenio_triagem = $p_saturacao_oxigenio_triagem;
    }
    public function getSaturacaoOxigenioTriagem(): ?int
    {
        return $this->saturacao_oxigenio_triagem;
    }

    public function setGlicemiaCapilarTriagem(?int $p_glicemia_capilar_triagem): void
    {
        $this->glicemia_capilar_triagem = $p_glicemia_capilar_triagem;
    }
    public function getGlicemiaCapilarTriagem(): ?int
    {
        return $this->glicemia_capilar_triagem;
    }

    // Domínios da avaliação geral
    public function setNivelConscienciaIdTriagem(int $p_nivel_consciencia_id_triagem): void
    {
        $this->nivel_consciencia_id_triagem = $p_nivel_consciencia_id_triagem;
    }
    public function getNivelConscienciaIdTriagem(): int
    {
        return $this->nivel_consciencia_id_triagem;
    }

    public function setCondicaoFisicaIdTriagem(int $p_condicao_fisica_id_triagem): void
    {
        $this->condicao_fisica_id_triagem = $p_condicao_fisica_id_triagem;
    }
    public function getCondicaoFisicaIdTriagem(): int
    {
        return $this->condicao_fisica_id_triagem;
    }

    public function setCondicaoPsicologicaIdTriagem(int $p_condicao_psicologica_id_triagem): void
    {
        $this->condicao_psicologica_id_triagem = $p_condicao_psicologica_id_triagem;
    }
    public function getCondicaoPsicologicaIdTriagem(): int
    {
        return $this->condicao_psicologica_id_triagem;
    }

    public function setComportamentoIdTriagem(int $p_comportamento_id_triagem): void
    {
        $this->comportamento_id_triagem = $p_comportamento_id_triagem;
    }
    public function getComportamentoIdTriagem(): int
    {
        return $this->comportamento_id_triagem;
    }

    public function setEmocionalIdTriagem(int $p_emocional_id_triagem): void
    {
        $this->emocional_id_triagem = $p_emocional_id_triagem;
    }
    public function getEmocionalIdTriagem(): int
    {
        return $this->emocional_id_triagem;
    }

    public function setAlimentacaoIdTriagem(int $p_alimentacao_id_triagem): void
    {
        $this->alimentacao_id_triagem = $p_alimentacao_id_triagem;
    }
    public function getAlimentacaoIdTriagem(): int
    {
        return $this->alimentacao_id_triagem;
    }

    public function setSonoIdTriagem(int $p_sono_id_triagem): void
    {
        $this->sono_id_triagem = $p_sono_id_triagem;
    }
    public function getSonoIdTriagem(): int
    {
        return $this->sono_id_triagem;
    }

    public function setEstadoGeralIdTriagem(int $p_estado_geral_id_triagem): void
    {
        $this->estado_geral_id_triagem = $p_estado_geral_id_triagem;
    }
    public function getEstadoGeralIdTriagem(): int
    {
        return $this->estado_geral_id_triagem;
    }

    // Observação geral
    public function setObsGeralTriagem(?string $p_obs_geral_triagem): void
    {
        $this->obs_geral_triagem = $p_obs_geral_triagem;
    }
    public function getObsGeralTriagem(): ?string
    {
        return $this->obs_geral_triagem;
    }
}
