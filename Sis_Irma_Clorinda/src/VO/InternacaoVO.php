<?php

namespace Src\VO;

use Src\_Public\Util;

class InternacaoVO extends PacienteVO
{
    private int $id;
    private int $paciente_id_internacao;
    private int $pessoa_responsavel_id_internacao;
    private int $modalidade_internacao_id_internacao;
    private int $motivo_entrada_id_internacao;
    private int $origem_encaminhamento_id_internacao;
    private string $data_entrada_paciente_internacao;
    private string $data_saida_paciente_internacao;
    private int $status_internacao;
    private int $motivo_saida_id_internacao;
   


    //GET E SET ID  
    public function setIdInternacao(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdInternacao(): int
    {
        return $this->id;
    }

    public function setPacienteIdInternacao(int $p_paciente_id_internacao): void
    {
        $this->paciente_id_internacao = $p_paciente_id_internacao;
    }
    public function getPacienteIdInternacao(): int
    {
        return $this->paciente_id_internacao;
    }

    public function setDataEntradaPacienteInternacao(string $p_data_entrada_paciente_internacao): void
    {
        $this->data_entrada_paciente_internacao = $p_data_entrada_paciente_internacao;
    }
    public function getDataEntradaPacienteInternacao(): string
    {
        return $this->data_entrada_paciente_internacao;
    }

    public function setDataSaidaPacienteInternacao(string $p_data_saida_paciente_internacao): void
    {
        $this->data_saida_paciente_internacao = $p_data_saida_paciente_internacao;
    }
    public function getDataSaidaPacienteInternacao(): string
    {
        return $this->data_saida_paciente_internacao;
    }

    public function setStatusInternacao(int $p_status_internacao): void
    {
        $this->status_internacao = $p_status_internacao;
    }
    public function getStatusInternacao(): int
    {
        return $this->status_internacao;
    }

    public function setPessoaResponsavelIdInternacao(int $p_pessoa_responsavel_id_internacao): void
    {
        $this->pessoa_responsavel_id_internacao = $p_pessoa_responsavel_id_internacao;
    }
    public function getPessoaResponsavelIdInternacao(): int
    {
        return $this->pessoa_responsavel_id_internacao;
    }

    public function setModalidadeInternacaoIdInternacao(int $p_modalidade_internacao_id_internacao): void
    {
        $this->modalidade_internacao_id_internacao = $p_modalidade_internacao_id_internacao;
    }
    public function getModalidadeInternacaoIdInternacao(): int
    {
        return $this->modalidade_internacao_id_internacao;
    }

    public function setMotivoEntradaIdInternacao(int $p_motivo_entrada_id_internacao): void
    {
        $this->motivo_entrada_id_internacao = $p_motivo_entrada_id_internacao;
    }
    public function getMotivoEntradaIdInternacao(): int
    {
        return $this->motivo_entrada_id_internacao;
    }

    public function setOrigemEncaminhamentoIdInternacao(int $p_origem_encaminhamento_id_internacao): void
    {
        $this->origem_encaminhamento_id_internacao = $p_origem_encaminhamento_id_internacao;
    }
    public function getOrigemEncaminhamentoIdInternacao(): int
    {
        return $this->origem_encaminhamento_id_internacao;
    }

    public function setMotivoSaidaIdInternacao(int $p_motivo_saida_id_internacao): void
    {
        $this->motivo_saida_id_internacao = $p_motivo_saida_id_internacao;
    }
    public function getMotivoSaidaIdInternacao(): int
    {
        return $this->motivo_saida_id_internacao;
    }

}