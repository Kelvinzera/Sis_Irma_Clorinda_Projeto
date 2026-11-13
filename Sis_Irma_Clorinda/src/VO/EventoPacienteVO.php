<?php

namespace Src\VO;

use Src\_Public\Util;

class EventoPacienteVO extends EnderecoVO
{
    private int $evento_id_evento_paciente;
    private array | int $paciente_id_evento_paciente;
    private string $presenca_id_evento_paciente;
  

    //GET E SET ID  
    public function setEventoIdEventoPaciente(int $p_evento_id_evento_paciente): void
    {
        $this->evento_id_evento_paciente = $p_evento_id_evento_paciente;
    }
    public function getEventoIdEventoPaciente(): int
    {
        return $this->evento_id_evento_paciente;
    }

    public function setPacienteIdEventoPaciente(array | int $p_paciente_id_evento_paciente): void
    {
        $this->paciente_id_evento_paciente = $p_paciente_id_evento_paciente;
    }
    public function getPacienteIdEventoPaciente(): array | int
    {
        return $this->paciente_id_evento_paciente;
    }

    public function setPresencaIdEventoPaciente(string $p_presenca_id_evento_paciente): void
    {
        $this->presenca_id_evento_paciente = $p_presenca_id_evento_paciente;
    }
    public function getPresencaIdEventoPaciente(): string
    {
        return $this->presenca_id_evento_paciente;
    }

}