<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemVO
{
    private int $id;
    private int $usuario_id_triagem;
    private int $paciente_id_triagem;
    private int $tipo_triagem_id_triagem;
    private int $motivo_entrada_id_triagem;
    private int $rotina_diaria_id_triagem;
    private string $data_triagem;
    private string $estado_geral_triagem;
    private string $condicao_fisica_triagem;
    private string $condicao_psicologica_triagem;
    private string $uso_medicamento_entrada_triagem;
    private int $comportamento_id_triagem;
    private string $obs_comportamento_triagem;
    private int $emocional_id_triagem;
    private string $obs_emocional_triagem;
    private int $espiritual_id_triagem;
    private string $obs_espiritual_triagem;
    private int $alimentacao_id_triagem;
    private int $sono_id_triagem;
    private string $ocorrencia_dia_triagem;
    private string $avaliacao_geral_dia_triagem;
    private int $motivo_saida_id_triagem;
    private string $descricao_motivo_saida_triagem;
   

    
     //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setUsuarioIdTriagem(int $p_usuario_id_triagem): void
    {
        $this->usuario_id_triagem = $p_usuario_id_triagem;
    }
    public function getUsuarioIdTriagem(): int
    {
        return $this->usuario_id_triagem;
    }

    public function setPacienteIdTriagem(int $p_paciente_id_triagem): void
    {
        $this->paciente_id_triagem = $p_paciente_id_triagem;
    }
    public function getPacienteIdTriagem(): int
    {
        return $this->paciente_id_triagem;
    }

    public function setTipoTriagemIdTriagem(int $p_tipo_triagem_id_triagem): void
    {
        $this->tipo_triagem_id_triagem = $p_tipo_triagem_id_triagem;
    }
    public function getTipoTriagemIdTriagem(): int
    {
        return $this->tipo_triagem_id_triagem;
    }

    public function setMotivoEntradaIdTriagem(int $p_motivo_entrada_id_triagem): void
    {
        $this->motivo_entrada_id_triagem = $p_motivo_entrada_id_triagem;
    }
    public function getMotivoEntradaIdTriagem(): int
    {
        return $this->motivo_entrada_id_triagem;
    }

    public function setRotinaDiariaIdTriagem(int $p_rotina_diaria_id_triagem): void
    {
        $this->rotina_diaria_id_triagem = $p_rotina_diaria_id_triagem;
    }
    public function getRotinaDiariaIdTriagem(): int
    {
        return $this->rotina_diaria_id_triagem;
    }

    public function setDataTriagem(string $p_data_triagem): void
    {
        $this->data_triagem = $p_data_triagem;
    }
    public function getDataTriagem(): string
    {
        return $this->data_triagem;
    }

    public function setEstadoGeralTriagem(string $p_estado_geral_triagem): void
    {
        $this->estado_geral_triagem = $p_estado_geral_triagem;
    }
    public function getEstadoGeralTriagem(): string
    {
        return $this->estado_geral_triagem;
    }

    public function setCondicaoFisicaTriagem(string $p_condicao_fisica_triagem): void
    {
        $this->condicao_fisica_triagem = $p_condicao_fisica_triagem;
    }
    public function getCondicaoFisicaTriagem(): string
    {
        return $this->condicao_fisica_triagem;
    }

    public function setCondicaoPsicologicaTriagem(string $p_condicao_psicologica_triagem): void
    {
        $this->condicao_psicologica_triagem = $p_condicao_psicologica_triagem;
    }
    public function getCondicaoPsicologicaTriagem(): string
    {
        return $this->condicao_psicologica_triagem;
    }

    public function setUsoMedicamentoEntradaTriagem(string $p_uso_medicamento_entrada_triagem): void
    {
        $this->uso_medicamento_entrada_triagem = $p_uso_medicamento_entrada_triagem;
    }
    public function getUsoMedicamentoEntradaTriagem(): string
    {
        return $this->uso_medicamento_entrada_triagem;
    }


    public function setComportamentoIdTriagem(int $p_comportamento_id_triagem): void
    {
        $this->comportamento_id_triagem = $p_comportamento_id_triagem;
    }
    public function getComportamentoIdTriagem(): int
    {
        return $this->comportamento_id_triagem;
    }

    public function setObsComportamentoTriagem(string $p_obs_comportamento_triagem): void
    {
        $this->obs_comportamento_triagem = $p_obs_comportamento_triagem;
    }
    public function getObsComportamentoTriagem(): string
    {
        return $this->obs_comportamento_triagem;
    }

    public function setEmocionalIdTriagem(int $p_emocional_id_triagem): void
    {
        $this->emocional_id_triagem = $p_emocional_id_triagem;
    }
    public function getEmocionalIdTriagem(): int
    {
        return $this->emocional_id_triagem;
    }

    public function setObsEmocionalTriagem(string $p_obs_emocional_triagem): void
    {
        $this->obs_emocional_triagem = $p_obs_emocional_triagem;
    }
    public function getObsEmocionalTriagem(): string
    {
        return $this->obs_emocional_triagem;
    }

    public function setEspiritualIdTriagem(int $p_espiritual_id_triagem): void
    {
        $this->espiritual_id_triagem = $p_espiritual_id_triagem;
    }
    public function getEspiritualIdTriagem(): int
    {
        return $this->espiritual_id_triagem;
    }

    public function setObsEspiritualTriagem(string $p_obs_espiritual_triagem): void
    {
        $this->obs_espiritual_triagem = $p_obs_espiritual_triagem;
    }
    public function getObsEspiritualTriagem(): string
    {
        return $this->obs_espiritual_triagem;
    }

    public function setAlimentacaoIdTriagem(int $p_alimentacao_id_triagem): void
    {
        $this->alimentacao_id_triagem = $p_alimentacao_id_triagem;
    }
    public function getAlimentacaoIdTriagem(): int
    {
        return $this->alimentacao_id_triagem;
    }


    public function setSonoIdTriagem(string $p_sono_id_triagem): void
    {
        $this->sono_id_triagem = $p_sono_id_triagem;
    }
    public function getSonoIdTriagem(): string
    {
        return $this->sono_id_triagem;
    }

    public function setOcorrenciaDiaTriagem(string $p_ocorrencia_dia_triagem): void
    {
        $this->ocorrencia_dia_triagem = $p_ocorrencia_dia_triagem;
    }
    public function getOcorrenciaDiaTriagem(): string
    {
        return $this->ocorrencia_dia_triagem;
    }

    public function setAvaliacaoGeralDiaTriagem(string $p_avaliacao_geral_dia_triagem): void
    {
        $this->avaliacao_geral_dia_triagem = $p_avaliacao_geral_dia_triagem;
    }
    public function getAvaliacaoGeralDiaTriagem(): string
    {
        return $this->avaliacao_geral_dia_triagem;
    }

    public function setMotivoSaidaIdTriagem(int $p_motivo_saida_id_triagem): void
    {
        $this->motivo_saida_id_triagem = $p_motivo_saida_id_triagem;
    }
    public function getMotivoSaidaIdTriagem(): int
    {
        return $this->motivo_saida_id_triagem;
    }

    public function setDescricaoMotivoSaidaTriagem(string $p_descricao_motivo_saida_triagem): void
    {
        $this->descricao_motivo_saida_triagem = $p_descricao_motivo_saida_triagem;
    }
    public function getDescricaoMotivoSaidaTriagem(): string
    {
        return $this->descricao_motivo_saida_triagem;
    }


}