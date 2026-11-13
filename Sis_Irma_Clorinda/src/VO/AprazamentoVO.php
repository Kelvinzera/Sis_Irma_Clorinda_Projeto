<?php

namespace Src\VO;

use Src\_Public\Util;

class AprazamentoVO extends ReceitaItemVO
{
    private int | null $id;

    private int $criado_por_usuario_id_aprazamento;
    private int $atualizado_por_usuario_id_aprazamento;

    private int $receita_item_id_aprazamento;

    private string $data_administracao_calc_aprazamento;
    private array $data_administracao_irregular_aprazamento;

    private int $tipo_aprazamento_id_aprazamento;

    private int | null $dose_ataque_aprazamento;
    
    private string | null $motivo_medico_aprazamento;
    private string | null $hora_prevista_aprazamento;

    private string | null $administracao_usuario_id_aprazamento;
    private string | null $data_administracao_real_aprazamento;

    private int | null $justificativa_baixa_fora_horario_id_aprazamento;

    private string | null $data_recusa_real_aprazamento;
    private int | null $motivo_nao_administracao_id_aprazamento;

    private string | null $dose_real_administrada_aprazamento;
    private string | null $obs_geral_aprazamento;

    private bool $cascatear_dif_min_prx_doses_aprazamento;

    private int | null $motivo_estorno_id_aprazamento;
    private string | null $data_estorno_aprazamento;
    private int | null $usuario_estorno_aprazamento;



    //GET E SET ID  
    public function setIdAprazamento(int | null $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdAprazamento(): int | null
    {
        return $this->id;
    }


    public function setCriadoPorUsuarioIdAprazamento(int $p_criado_por_usuario_id_aprazamento): void
    {
        $this->criado_por_usuario_id_aprazamento = $p_criado_por_usuario_id_aprazamento;
    }
    public function getCriadoPorUsuarioIdAprazamento(): int
    {
        return $this->criado_por_usuario_id_aprazamento;
    }

    public function setAtualizadoPorUsuarioIdAprazamento(int $p_atualizado_por_usuario_id_aprazamento): void
    {
        $this->atualizado_por_usuario_id_aprazamento = $p_atualizado_por_usuario_id_aprazamento;
    }
    public function getAtualizadoPorUsuarioIdAprazamento(): int
    {
        return $this->atualizado_por_usuario_id_aprazamento;
    }



    public function setReceitaItemIdAprazamento(int $p_receita_item_id_aprazamento): void
    {
        $this->receita_item_id_aprazamento = $p_receita_item_id_aprazamento;
    }
    public function getReceitaItemIdAprazamento(): int
    {
        return $this->receita_item_id_aprazamento;
    }



    public function setDataAdministracaoCalcAprazamento(string $p_data_administracao_calc_aprazamento): void
    {
        $this->data_administracao_calc_aprazamento = $p_data_administracao_calc_aprazamento;
    }
    public function getDataAdministracaoCalcAprazamento(): string
    {
        return $this->data_administracao_calc_aprazamento;
    }

    public function setDataAdministracaoIrregularAprazamento(array $p_data_administracao_irregular_aprazamento): void
    {
        $this->data_administracao_irregular_aprazamento = $p_data_administracao_irregular_aprazamento;
    }
    public function getDataAdministracaoIrregularAprazamento(): array
    {
        return $this->data_administracao_irregular_aprazamento;
    }




    public function setTipoAprazamentoIdAprazamento(int $p_tipo_aprazamento_id_aprazamento): void
    {
        $this->tipo_aprazamento_id_aprazamento = $p_tipo_aprazamento_id_aprazamento;
    }
    public function getTipoAprazamentoIdAprazamento(): int
    {
        return $this->tipo_aprazamento_id_aprazamento;
    }

    


    public function setDoseAtaqueAprazamento(int | null $p_dose_ataque_aprazamento): void
    {
        $this->dose_ataque_aprazamento = $p_dose_ataque_aprazamento;
    }
    public function getDoseAtaqueAprazamento(): int | null
    {
        return $this->dose_ataque_aprazamento;
    }


    public function setMotivoMedicoAprazamento(string | null $p_motivo_medico_aprazamento): void
    {
        $this->motivo_medico_aprazamento = $p_motivo_medico_aprazamento;
    }
    public function getMotivoMedicoAprazamento(): string | null
    {
        return $this->motivo_medico_aprazamento;
    }

    public function setHoraPrevistaAprazamento(string | null $p_hora_prevista_aprazamento): void
    {
        $this->hora_prevista_aprazamento = $p_hora_prevista_aprazamento;
    }
    public function getHoraPrevistaAprazamento(): string | null
    {
        return $this->hora_prevista_aprazamento;
    }



    public function setAdministracaoUsuarioIdAprazamento(string | null $p_administracao_usuario_id_aprazamento): void
    {
        $this->administracao_usuario_id_aprazamento = $p_administracao_usuario_id_aprazamento;
    }
    public function getAdministracaoUsuarioIdAprazamento(): string | null
    {
        return $this->administracao_usuario_id_aprazamento;
    }

    public function setDataAdministracaoRealAprazamento(string | null $p_data_administracao_real_aprazamento): void
    {
        $this->data_administracao_real_aprazamento = $p_data_administracao_real_aprazamento;
    }
    public function getDataAdministracaoRealAprazamento(): string | null
    {
        return $this->data_administracao_real_aprazamento;
    }


    public function setJustificativaBaixaForaHorarioIdAprazamento(int | null $p_justificativa_baixa_fora_horario_id_aprazamento): void
    {
        $this->justificativa_baixa_fora_horario_id_aprazamento = $p_justificativa_baixa_fora_horario_id_aprazamento;
    }
    public function getJustificativaBaixaForaHorarioIdAprazamento(): int | null
    {
        return $this->justificativa_baixa_fora_horario_id_aprazamento;
    }


    public function setDataRecusaRealAprazamento(string | null $p_data_recusa_real_aprazamento): void
    {
        $this->data_recusa_real_aprazamento = $p_data_recusa_real_aprazamento;
    }
    public function getDataRecusaRealAprazamento(): string | null
    {
        return $this->data_recusa_real_aprazamento;
    }

    public function setMotivoNaoAdministracaoIdAprazamento(int | null $p_motivo_nao_administracao_id_aprazamento): void
    {
        $this->motivo_nao_administracao_id_aprazamento = $p_motivo_nao_administracao_id_aprazamento;
    }
    public function getMotivoNaoAdministracaoIdAprazamento(): int | null
    {
        return $this->motivo_nao_administracao_id_aprazamento;
    }

    public function setDoseRealAprazamento(string | null $p_dose_real_administrada_aprazamento): void
    {
        $this->dose_real_administrada_aprazamento = $p_dose_real_administrada_aprazamento;
    }
    public function getDoseRealAprazamento(): string | null
    {
        return $this->dose_real_administrada_aprazamento;
    }

    public function setObsGeralAprazamento(string | null $p_obs_geral_aprazamento): void
    {
        $this->obs_geral_aprazamento = $p_obs_geral_aprazamento;
    }
    public function getObsGeralAprazamento(): string | null
    {
        return $this->obs_geral_aprazamento;
    }



    public function setCascatearProximasDoses(bool $p_cascatear_dif_min_prx_doses_aprazamento): void
    {
        $this->cascatear_dif_min_prx_doses_aprazamento = $p_cascatear_dif_min_prx_doses_aprazamento;
    }
    public function getCascatearProximasDoses(): bool
    {
        return $this->cascatear_dif_min_prx_doses_aprazamento;
    }



    
    public function setMotivoEstornoIdAprazamento(int | null $p_motivo_estorno_id_aprazamento): void
    {
        $this->motivo_estorno_id_aprazamento = $p_motivo_estorno_id_aprazamento;
    }
    public function getMotivoEstornoIdAprazamento(): int | null
    {
        return $this->motivo_estorno_id_aprazamento;
    }

    public function setDataEstornoAprazamento(string | null $p_data_estorno_aprazamento): void
    {
        $this->data_estorno_aprazamento = $p_data_estorno_aprazamento;
    }
    public function getDataEstornoAprazamento(): string | null
    {
        return $this->data_estorno_aprazamento;
    }

    public function setUsuarioEstornoAprazamento(int | null $p_usuario_estorno_aprazamento): void
    {
        $this->usuario_estorno_aprazamento = $p_usuario_estorno_aprazamento;
    }
    public function getUsuarioEstornoAprazamento(): int | null
    {
        return $this->usuario_estorno_aprazamento;
    }


}
