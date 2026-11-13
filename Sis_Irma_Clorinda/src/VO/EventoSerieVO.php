<?php

namespace Src\VO;

use Src\_Public\Util;

class EventoSerieVO extends EventoPessoaVO
{
    private int $id_evento_serie;
    private int $usuario_id_evento_serie;
    private string $data_criacao_evento_serie;
    private int | null $frequencia_id_evento_serie;
    private int | null $intervalo_evento_serie;
    private array | int | null $dias_semana_evento_serie;
    private string | null $data_inicio_evento_serie;
    private string | null $data_fim_evento_serie;


    //GET E SET ID  
    public function setIdEventoSerie(int $p_id_evento_serie): void
    {
        $this->id_evento_serie = $p_id_evento_serie;
    }
    public function getIdEventoSerie(): int
    {
        return $this->id_evento_serie;
    }


    public function setUsuarioIdEventoSerie(string $p_usuario_id_evento_serie): void
    {
        $this->usuario_id_evento_serie = $p_usuario_id_evento_serie;
    }
    public function getUsuarioIdEventoSerie(): string
    {
        return $this->usuario_id_evento_serie;
    }

    public function setDataCriacaoEventoSerie(string $p_data_criacao_evento_serie): void
    {
        $this->data_criacao_evento_serie = $p_data_criacao_evento_serie;
    }
    public function getDataCriacaoEventoSerie(): string
    {
        return $this->data_criacao_evento_serie;
    }

    public function setFrequenciaIdEventoSerie(int | null $p_frequencia_id_evento_serie): void
    {
        $this->frequencia_id_evento_serie = $p_frequencia_id_evento_serie;
    }
    public function getFrequenciaIdEventoSerie(): int | null
    {
        return $this->frequencia_id_evento_serie;
    }

    public function setIntervaloEventoSerie(int | null $p_intervalo_evento_serie): void
    {
        $this->intervalo_evento_serie = $p_intervalo_evento_serie;
    }
    public function getIntervaloEventoSerie(): int | null
    {
        return $this->intervalo_evento_serie;
    }

    public function setDiasSemanaEventoSerie(array | int | null $p_dias_semana_evento_serie): void
    {
        $this->dias_semana_evento_serie = $p_dias_semana_evento_serie;
    }
    public function getDiasSemanaEventoSerie(): array | int | null
    {
        return $this->dias_semana_evento_serie;
    }

    public function setDataInicioEventoSerie(string | null $p_data_inicio_evento_serie): void
    {
        $this->data_inicio_evento_serie = $p_data_inicio_evento_serie;
    }
    public function getDataInicioEventoSerie(): string | null
    {
        return $this->data_inicio_evento_serie;
    }

    public function setDataFimEventoSerie(string | null $p_data_fim_evento_serie): void
    {
        $this->data_fim_evento_serie = $p_data_fim_evento_serie;
    }
    public function getDataFimEventoSerie(): string | null
    {
        return $this->data_fim_evento_serie;
    }
}
