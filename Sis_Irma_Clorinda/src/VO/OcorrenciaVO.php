<?php

namespace Src\VO;

use Src\_Public\Util;

class OcorrenciaVO extends TriagemRiscoVO
{
    private int $id;
    private int $usuario_id_ocorrencia;
    private int $internacao_id_ocorrencia;
    private int $tipo_ocorrencia_id_ocorrencia;
    private int $gravidade_id_ocorrencia;

    private string $data_input_ocorrencia;
    private string $data_hora_fato_ocorrencia;
    private string $descricao_fato_ocorrencia;
    private string $providencia_tomada_ocorrencia;


    //GET E SET ID  
    public function setIdOcorrencia(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdOcorrencia(): int
    {
        return $this->id;
    }

    public function setUsuarioIdOcorrencia(int $p_usuario_id_ocorrencia): void
    {
        $this->usuario_id_ocorrencia = $p_usuario_id_ocorrencia;
    }
    public function getUsuarioIdOcorrencia(): int
    {
        return $this->usuario_id_ocorrencia;
    }

    public function setInternacaoIdOcorrencia(int $p_internacao_id_ocorrencia): void
    {
        $this->internacao_id_ocorrencia = $p_internacao_id_ocorrencia;
    }
    public function getInternacaoIdOcorrencia(): int
    {
        return $this->internacao_id_ocorrencia;
    }

    public function setTipoOcorrenciaIdOcorrencia(int $p_tipo_ocorrencia_id_ocorrencia): void
    {
        $this->tipo_ocorrencia_id_ocorrencia = $p_tipo_ocorrencia_id_ocorrencia;
    }
    public function getTipoOcorrenciaIdOcorrencia(): int
    {
        return $this->tipo_ocorrencia_id_ocorrencia;
    }

    public function setGravidadeIdOcorrencia(int $p_gravidade_id_ocorrencia): void
    {
        $this->gravidade_id_ocorrencia = $p_gravidade_id_ocorrencia;
    }
    public function getGravidadeIdOcorrencia(): int
    {
        return $this->gravidade_id_ocorrencia;
    }



    public function setDataInputOcorrencia(string $p_data_input_ocorrencia): void
    {
        $this->data_input_ocorrencia = $p_data_input_ocorrencia;
    }
    public function getDataInputOcorrencia(): string
    {
        return $this->data_input_ocorrencia;
    }

    public function setDataHoraFatoOcorrencia(string $p_data_hora_fato_ocorrencia): void
    {
        $this->data_hora_fato_ocorrencia = $p_data_hora_fato_ocorrencia;
    }
    public function getDataHoraFatoOcorrencia(): string
    {
        return $this->data_hora_fato_ocorrencia;
    }

    public function setDescricaoFatoOcorrencia(string $p_descricao_fato_ocorrencia): void
    {
        $this->descricao_fato_ocorrencia = $p_descricao_fato_ocorrencia;
    }
    public function getDescricaoFatoOcorrencia(): string
    {
        return $this->descricao_fato_ocorrencia;
    }

    public function setProvidenciaTomadaOcorrencia(string $p_providencia_tomada_ocorrencia): void
    {
        $this->providencia_tomada_ocorrencia = $p_providencia_tomada_ocorrencia;
    }
    public function getProvidenciaTomadaOcorrencia(): string
    {
        return $this->providencia_tomada_ocorrencia;
    }


}
