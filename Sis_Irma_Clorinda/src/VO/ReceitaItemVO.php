<?php

namespace Src\VO;

use Src\_Public\Util;

class ReceitaItemVO extends ReceitaMedicaVO
{
    private int $id;

    private int $criado_por_usuario_id_receita_item;
    private int $atualizado_por_usuario_id_receita_item;

    private int $receita_id_receita_item;
    private int | null $medicamento_id_receita_item;
    private int $tipo_aprazamento_id_receita_item;

    private int $qtd_receita_item;
    private int $receita_item_id_und_medida;


    private string $data_inicio_tratamento_receita_item;
    private string | null $data_fim_tratamento_receita_item;
    private int | null $intervalo_minimo_minutos_receita_item;
    private int | null $intervalo_minutos_receita_item;

    private string | null $primeira_hora_receita_item;

    private string | null $data_suspensao_receita_item;
    private string | null $motivo_suspensao_id_receita_item;
    private string | null $motivo_suspensao_receita_item;
    private string | null $status_receita_item;

    private int | null $qtd_maxima_receita_item;
    private string | null $criterio_uso_receita_item;
    private string | null $hora_inicio_infusao_receita_item;

    private int | null $duracao_minuto_receita_item;



    //GET E SET ID  


    public function setIdReceitaItem(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdReceitaItem(): int
    {
        return $this->id;
    }

    

    public function setCriadoPorUsuarioIdReceitaItem(int $p_criado_por_usuario_id_receita_item): void
    {
        $this->criado_por_usuario_id_receita_item = $p_criado_por_usuario_id_receita_item;
    }
    public function getCriadoPorUsuarioIdReceitaItem(): int
    {
        return $this->criado_por_usuario_id_receita_item;
    }

    public function setAtualizadoPorUsuarioIdReceitaItem(int $p_atualizado_por_usuario_id_receita_item): void
    {
        $this->atualizado_por_usuario_id_receita_item = $p_atualizado_por_usuario_id_receita_item;
    }
    public function getAtualizadoPorUsuarioIdReceitaItem(): int
    {
        return $this->atualizado_por_usuario_id_receita_item;
    }



    public function setReceitaIdReceitaItem(int $p_receita_id_receita_item): void
    {
        $this->receita_id_receita_item = $p_receita_id_receita_item;
    }
    public function getReceitaIdReceitaItem(): int
    {
        return $this->receita_id_receita_item;
    }

    public function setMedicamentoIdReceitaItem(int | null $p_medicamento_id_receita_item): void
    {
        $this->medicamento_id_receita_item = $p_medicamento_id_receita_item;
    }
    public function getMedicamentoIdReceitaItem(): int | null
    {
        return $this->medicamento_id_receita_item;
    }

    public function setTipoAprazamentoIdReceitaItem(int $p_tipo_aprazamento_id_receita_item): void
    {
        $this->tipo_aprazamento_id_receita_item = $p_tipo_aprazamento_id_receita_item;
    }
    public function getTipoAprazamentoIdReceitaItem(): int
    {
        return $this->tipo_aprazamento_id_receita_item;
    }

    public function setQtdReceitaItem(int $p_qtd_receita_item): void
    {
        $this->qtd_receita_item = $p_qtd_receita_item;
    }
    public function getQtdReceitaItem(): int
    {
        return $this->qtd_receita_item;
    }


    public function setReceitaItemIdUndMedida(int $p_receita_item_id_und_medida): void
    {
        $this->receita_item_id_und_medida = $p_receita_item_id_und_medida;
    }
    public function getReceitaItemIdUndMedida(): int
    {
        return $this->receita_item_id_und_medida;
    }




    public function setDataInicioTratamentoReceitaItem(string $p_data_inicio_tratamento_receita_item): void
    {
        $this->data_inicio_tratamento_receita_item = $p_data_inicio_tratamento_receita_item;
    }
    public function getDataInicioTratamentoReceitaItem(): string
    {
        return $this->data_inicio_tratamento_receita_item;
    }

    public function setDataFimTratamentoReceitaItem(string | null $p_data_fim_tratamento_receita_item): void
    {
        $this->data_fim_tratamento_receita_item = $p_data_fim_tratamento_receita_item;
    }
    public function getDataFimTratamentoReceitaItem(): string | null
    {
        return $this->data_fim_tratamento_receita_item;
    }



    public function setIntervaloMinutoReceitaItem(int | null $p_intervalo_minutos_receita_item): void
    {
        $this->intervalo_minutos_receita_item = $p_intervalo_minutos_receita_item;
    }
    public function getIntervaloMinutoReceitaItem(): int | null
    {
        return $this->intervalo_minutos_receita_item;
    }


    public function setIntervaloMinimoMinutoReceitaItem(int | null $p_intervalo_minimo_minutos_receita_item): void
    {
        $this->intervalo_minimo_minutos_receita_item = $p_intervalo_minimo_minutos_receita_item;
    }
    public function getIntervaloMinimoMinutoReceitaItem(): int | null
    {
        return $this->intervalo_minimo_minutos_receita_item;
    }


    public function setPrimeiraHoraReceitaItem(string | null $p_primeira_hora_receita_item): void
    {
        $this->primeira_hora_receita_item = $p_primeira_hora_receita_item;
    }
    public function getPrimeiraHoraReceitaItem(): string | null
    {
        return $this->primeira_hora_receita_item;
    }


    
    public function setDataSuspensaoReceitaitem(string | null $p_data_suspensao_receita_item): void
    {
        $this->data_suspensao_receita_item = $p_data_suspensao_receita_item;
    }
    public function getDataSuspensaoReceitaitem(): string | null
    {
        return $this->data_suspensao_receita_item;
    }
    
    public function setMotivoSuspensaoIdReceitaitem(string | null $p_motivo_suspensao_id_receita_item): void
    {
        $this->motivo_suspensao_id_receita_item = $p_motivo_suspensao_id_receita_item;
    }
    public function getMotivoSuspensaoIdReceitaitem(): string | null
    {
        return $this->motivo_suspensao_id_receita_item;
    }
    
    public function setMotivoSuspensaoReceitaitem(string | null $p_motivo_suspensao_receita_item): void
    {
        $this->motivo_suspensao_receita_item = $p_motivo_suspensao_receita_item;
    }
    public function getMotivoSuspensaoReceitaitem(): string | null
    {
        return $this->motivo_suspensao_receita_item;
    }
    
    public function setStatusReceitaitem(string | null $p_status_receita_item): void
    {
        $this->status_receita_item = $p_status_receita_item;
    }
    public function getStatusReceitaitem(): string | null
    {
        return $this->status_receita_item;
    }



    
    public function setQtdMaximaReceitaItem(int | null $p_qtd_maxima_receita_item): void
    {
        $this->qtd_maxima_receita_item = $p_qtd_maxima_receita_item;
    }
    public function getQtdMaximaReceitaItem(): int | null
    {
        return $this->qtd_maxima_receita_item;
    }
    
    public function setCriterioUsoReceitaItem(string | null $p_criterio_uso_receita_item): void
    {
        $this->criterio_uso_receita_item = $p_criterio_uso_receita_item;
    }
    public function getCriterioUsoReceitaItem(): string | null
    {
        return $this->criterio_uso_receita_item;
    }
    
    public function setHoraInicioInfusaoReceitaItem(string | null $p_hora_inicio_infusao_receita_item): void
    {
        $this->hora_inicio_infusao_receita_item = $p_hora_inicio_infusao_receita_item;
    }
    public function getHoraInicioInfusaoReceitaItem(): string | null
    {
        return $this->hora_inicio_infusao_receita_item;
    }
    
    public function setDuracaoMinutoReceitaItem(int | null $p_duracao_minuto_receita_item): void
    {
        $this->duracao_minuto_receita_item = $p_duracao_minuto_receita_item;
    }
    public function getDuracaoMinutoReceitaItem(): int | null
    {
        return $this->duracao_minuto_receita_item;
    }

}
