<?php

namespace Src\VO;

use Src\_Public\Util;

class PacienteVO extends PessoaVO
{
    private int $pessoa_id_paciente;
    private string $data_entrada_paciente;
    private string | null $data_saida_paciente;
    private int $status_id_paciente;
    private string $obs_paciente;
    private int $pessoa_responsavel_id_paciente;
    private int $tipo_pessoa_responsavel_id_paciente;
    private string $nome_paciente;
  

    //GET E SET ID  
     public function setPessoaIdPaciente(int $p_pessoa_id_paciente): void
    {
        $this->pessoa_id_paciente = $p_pessoa_id_paciente;
    }
    public function getPessoaIdPaciente(): int
    {
        return $this->pessoa_id_paciente;
    }

    public function setDataEntradaPaciente(string $p_data_entrada_paciente): void
    {
        $this->data_entrada_paciente = $p_data_entrada_paciente;
    }
    public function getDataEntradaPaciente(): string
    {
        return $this->data_entrada_paciente;
    }

    public function setDataSaidaPaciente(string | null $p_data_saida_paciente): void
    {
        $this->data_saida_paciente = $p_data_saida_paciente;
    }
    public function getDataSaidaPaciente(): string | null
    {
        return $this->data_saida_paciente;
    }
    
    public function setStatusIdPaciente(int $p_status_id_paciente): void
    {
        $this->status_id_paciente = $p_status_id_paciente;
    }
    public function getStatusIdPaciente(): int
    {
        return $this->status_id_paciente;
    }
    
    public function setObsPaciente(string $p_obs_paciente): void
    {
        $this->obs_paciente = $p_obs_paciente;
    }
    public function getObsPaciente(): string
    {
        return $this->obs_paciente;
    }
    
    public function setPessoaResponsavelIdPaciente(int $p_pessoa_responsavel_id_paciente): void
    {
        $this->pessoa_responsavel_id_paciente = $p_pessoa_responsavel_id_paciente;
    }
    public function getPessoaResponsavelIdPaciente(): int
    {
        return $this->pessoa_responsavel_id_paciente;
    }
    
    public function setTipoPessoaResponsavelIdPaciente(int $p_tipo_pessoa_responsavel_id_paciente): void
    {
        $this->tipo_pessoa_responsavel_id_paciente = $p_tipo_pessoa_responsavel_id_paciente;
    }
    public function getTipoPessoaResponsavelIdPaciente(): int
    {
        return $this->tipo_pessoa_responsavel_id_paciente;
    }
    
    public function setNomePaciente(string $p_nome_paciente): void
    {
        $this->nome_paciente = $p_nome_paciente;
    }
    public function getNomePaciente(): string
    {
        return $this->nome_paciente;
    }




}