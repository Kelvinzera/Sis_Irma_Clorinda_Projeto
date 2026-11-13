<?php

namespace Src\VO;

use Src\_Public\Util;

class EventoPessoaVO extends EventoPacienteVO
{
    private int $evento_id_evento_pessoa;
    private array | int $pessoa_id_evento_pessoa;
    private array | int $papel_designado_id_evento_pessoa;
  
    //GET E SET ID  
    public function setEventoIdEventoPessoa(int $p_evento_id_evento_pessoa): void
    {
        $this->evento_id_evento_pessoa = $p_evento_id_evento_pessoa;
    }
    public function getEventoIdEventoPessoa(): int
    {
        return $this->evento_id_evento_pessoa;
    }

    public function setPessoaIdEventoPessoa(array | int $p_pessoa_id_evento_pessoa): void
    {
        $this->pessoa_id_evento_pessoa = $p_pessoa_id_evento_pessoa;
    }
    public function getPessoaIdEventoPessoa(): array | int
    {
        return $this->pessoa_id_evento_pessoa;
    }

    public function setPapelDesignadoIdEventoPessoa(array | int $p_papel_designado_id_evento_pessoa): void
    {
        $this->papel_designado_id_evento_pessoa = $p_papel_designado_id_evento_pessoa;
    }
    public function getPapelDesignadoIdEventoPessoa(): array | int
    {
        return $this->papel_designado_id_evento_pessoa;
    }

}