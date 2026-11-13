<?php

namespace Src\VO;


use Src\_Public\Util;

class ReceitaMedicaVO extends PacienteVO
{
    private int $id;

    private int $criado_por_usuario_id_receita;
    private int $atualizado_por_usuario_id_receita;

    private int $tipo_receita_id_receita;
    private int $paciente_id_receita;
    private int $pessoa_medico_id_receita;
    private string $data_emissao_receita;
    private string $data_vencimento_receita;
    private int $num_notificacao_receita;
    private string $status_id_receita;


    //GET E SET ID  
    public function setIdReceita(int $p_id): void
    { 
        $this->id = $p_id;
    }
    public function getIdReceita(): int
    {
        return $this->id;
    }



    public function setCriadoPorUsuarioIdReceita(int $p_criado_por_usuario_id_receita): void
    {
        $this->criado_por_usuario_id_receita = $p_criado_por_usuario_id_receita;
    }
    public function getCriadoPorUsuarioIdReceita(): int
    {
        return $this->criado_por_usuario_id_receita;
    }

    public function setAtualizadoPorUsuarioIdReceita(int $p_atualizado_por_usuario_id_receita): void
    {
        $this->atualizado_por_usuario_id_receita = $p_atualizado_por_usuario_id_receita;
    }
    public function getAtualizadoPorUsuarioIdReceita(): int
    {
        return $this->atualizado_por_usuario_id_receita;
    }





    public function setTipoReceitaIdReceita(int $p_tipo_receita_id_receita): void
    {
        $this->tipo_receita_id_receita = $p_tipo_receita_id_receita;
    }
    public function getTipoReceitaIdReceita(): int
    {
        return $this->tipo_receita_id_receita;
    }

    public function setPacienteIdReceita(int $p_paciente_id_receita): void
    {
        $this->paciente_id_receita = $p_paciente_id_receita;
    }
    public function getPacienteIdReceita(): int
    {
        return $this->paciente_id_receita;
    }

    public function setPessoaMedicoIdReceita(int $p_pessoa_medico_id_receita): void
    {
        $this->pessoa_medico_id_receita = $p_pessoa_medico_id_receita;
    }
    public function getPessoaMedicoIdReceita(): int
    {
        return $this->pessoa_medico_id_receita;
    }

    public function setDataEmissaoReceita(string $p_data_emissao_receita): void
    {
        $this->data_emissao_receita = $p_data_emissao_receita;
    }
    public function getDataEmissaoReceita(): string
    {
        return $this->data_emissao_receita;
    }

    public function setDataVencimentoReceita(string $p_data_vencimento_receita): void
    {
        $this->data_vencimento_receita = $p_data_vencimento_receita;
    }
    public function getDataVencimentoReceita(): string
    {
        return $this->data_vencimento_receita;
    }


    public function setNumNotificacaoReceita(string $p_num_notificacao_receita): void
    {
        $this->num_notificacao_receita = $p_num_notificacao_receita;
    }
    public function getNumNotificacaoReceita(): string
    {
        return $this->num_notificacao_receita;
    }

    public function setStatusIdReceita(string $p_status_id_receita): void
    {
        $this->status_id_receita = $p_status_id_receita;
    }
    public function getStatusIdReceita(): string
    {
        return $this->status_id_receita;
    }

}
