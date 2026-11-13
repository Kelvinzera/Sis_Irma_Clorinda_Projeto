<?php

namespace Src\VO;

use Src\_Public\Util;

class EventoVO extends EventoSerieVO
{
    private int $id;
    private int $usuario_id_evento;
    private int $atualizado_por_usuario_id_evento;
    private int | null $evento_serie_id_evento;
    private string $titulo_evento;
    private string $data_criacao_evento;
    private string $data_inicio_evento;
    private string $data_fim_evento;
    private int $tipo_evento_id_evento;
    private string | null $local_evento;
    private int | null $dia_inteiro_evento;
    private string | null $data_cancelamento_evento;
    private int $usuario_cancelamento_id_evento;
    private int $motivo_cancelamento_id_evento;
    private string | null $obs_evento;

    private int $escopo_alteracao_evento;
    private string $data_atualizacao_evento;


    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setUsuarioIdEvento(int $p_usuario_id_evento): void
    {
        $this->usuario_id_evento = $p_usuario_id_evento;
    }
    public function getUsuarioIdEvento(): int
    {
        return $this->usuario_id_evento;
    }

    public function setAtualizadoPorUsuarioIdEvento(int $p_atualizado_por_usuario_id_evento): void
    {
        $this->atualizado_por_usuario_id_evento = $p_atualizado_por_usuario_id_evento;
    }
    public function getAtualizadoPorUsuarioIdEvento(): int
    {
        return $this->atualizado_por_usuario_id_evento;
    }

    public function setEventoSerieIdEvento(int | null $p_evento_serie_id_evento): void
    {
        $this->evento_serie_id_evento = $p_evento_serie_id_evento;
    }
    public function getEventoSerieIdEvento(): int | null
    {
        return $this->evento_serie_id_evento;
    }

    public function setTituloEvento(string $p_titulo_evento): void
    {
        $this->titulo_evento = $p_titulo_evento;
    }
    public function getTituloEvento(): string
    {
        return $this->titulo_evento;
    }



    public function setDataCriacaoEvento(string $p_data_criacao_evento): void
    {
        $this->data_criacao_evento = $p_data_criacao_evento;
    }
    public function getDataCriacaoEvento(): string
    {
        return $this->data_criacao_evento;
    }



    public function setDataInicioEvento(string $p_data_inicio_evento): void
    {
        $this->data_inicio_evento = $p_data_inicio_evento;
    }
    public function getDataInicioEvento(): string
    {
        return $this->data_inicio_evento;
    }

    public function setDataFimEvento(string $p_data_fim_evento): void
    {
        $this->data_fim_evento = $p_data_fim_evento;
    }
    public function getDatafimEvento(): string
    {
        return $this->data_fim_evento;
    }


    public function setTipoEventoIdEvento(int $p_tipo_evento_id_evento): void
    {
        $this->tipo_evento_id_evento = $p_tipo_evento_id_evento;
    }
    public function getTipoEventoIdEvento(): int
    {
        return $this->tipo_evento_id_evento;
    }

    public function setLocalEvento(string | null $p_local_evento): void
    {
        $this->local_evento = $p_local_evento;
    }
    public function getLocalEvento(): string | null
    {
        return $this->local_evento;
    }

    public function setDiaInteiroEvento(int | null $p_dia_inteiro_evento): void
    {
        $this->dia_inteiro_evento = $p_dia_inteiro_evento;
    }
    public function getDiaInteiroEvento(): int | null
    {
        return $this->dia_inteiro_evento;
    }


    public function setDataCancelamentoEvento(string | null $p_data_cancelamento_evento): void
    {
        $this->data_cancelamento_evento = $p_data_cancelamento_evento;
    }
    public function getDataCancelamentoEvento(): string | null
    {
        return $this->data_cancelamento_evento;
    }

    public function setUsuarioCancelamentoIdEvento(int $p_usuario_cancelamento_id_evento): void
    {
        $this->usuario_cancelamento_id_evento = $p_usuario_cancelamento_id_evento;
    }
    public function getUsuarioCancelamentoIdEvento(): int
    {
        return $this->usuario_cancelamento_id_evento;
    }

    public function setMotivoCancelamentoIdEvento(int $p_motivo_cancelamento_id_evento): void
    {
        $this->motivo_cancelamento_id_evento = $p_motivo_cancelamento_id_evento;
    }
    public function getMotivoCancelamentoIdEvento(): int
    {
        return $this->motivo_cancelamento_id_evento;
    }


    public function setObsEvento(string | null $p_obs_evento): void
    {
        $this->obs_evento = $p_obs_evento;
    }
    public function getObsEvento(): string | null
    {
        return $this->obs_evento;
    }



    public function setEscopoAlteracaoEvento(int $p_escopo_alteracao_evento): void
    {
        $this->escopo_alteracao_evento = $p_escopo_alteracao_evento;
    }
    public function getEscopoAlteracaoEvento(): int
    {
        return $this->escopo_alteracao_evento;
    }

    public function setDataAtualizacaoEvento(string $p_data_atualizacao_evento): void
    {
        $this->data_atualizacao_evento = $p_data_atualizacao_evento;
    }
    public function getDataAtualizacaoEvento(): string
    {
        return $this->data_atualizacao_evento;
    }
}
