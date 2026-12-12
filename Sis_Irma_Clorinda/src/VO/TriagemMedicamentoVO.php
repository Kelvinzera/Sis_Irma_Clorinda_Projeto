<?php

namespace Src\VO;

use Src\_Public\Util;

class TriagemMedicamentoVO extends TriagemRiscoVO
{
    private int $id;
    private int $triagem_id_triagem_medicamento;
    private int $medicamento_id_triagem_medicamento;
    private string $dosagem_triagem_medicamento;
    private int $frequencia_id_triagem_medicamento;
    private int $uso_continuo_triagem_medicamento;
    private string $observacao_triagem_medicamento;
    
    
     //GET E SET ID  
    public function setIdTriagemMedicamento(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdTriagemMedicamento(): int
    {
        return $this->id;
    }

    public function setTriagemIdTriagemMedicamento(int $p_triagem_id_triagem_medicamento): void
    {
        $this->triagem_id_triagem_medicamento = $p_triagem_id_triagem_medicamento;
    }
    public function getTriagemIdTriagemMedicamento(): int
    {
        return $this->triagem_id_triagem_medicamento;
    }

    public function setMedicamentoIdTriagemMedicamento(int $p_medicamento_id_triagem_medicamento): void
    {
        $this->medicamento_id_triagem_medicamento = $p_medicamento_id_triagem_medicamento;
    }
    public function getMedicamentoIdTriagemMedicamento(): int
    {
        return $this->medicamento_id_triagem_medicamento;
    }

    public function setDosagemTriagemMedicamento(string $p_dosagem_triagem_medicamento): void
    {
        $this->dosagem_triagem_medicamento = $p_dosagem_triagem_medicamento;
    }
    public function getDosagemTriagemMedicamento(): string
    {
        return $this->dosagem_triagem_medicamento;
    }

    public function setFrequenciaIdTriagemMedicamento(int $p_frequencia_id_triagem_medicamento): void
    {
        $this->frequencia_id_triagem_medicamento = $p_frequencia_id_triagem_medicamento;
    }
    public function getFrequenciaIdTriagemMedicamento(): int
    {
        return $this->frequencia_id_triagem_medicamento;
    }

    public function setUsoContinuoTriagemMedicamento(int $p_uso_continuo_triagem_medicamento): void
    {
        $this->uso_continuo_triagem_medicamento = $p_uso_continuo_triagem_medicamento;
    }
    public function getUsoContinuoTriagemMedicamento(): int
    {
        return $this->uso_continuo_triagem_medicamento;
    }

    public function setObservacaoTriagemMedicamento(string $p_observacao_triagem_medicamento): void
    {
        $this->observacao_triagem_medicamento = $p_observacao_triagem_medicamento;
    }
    public function getObservacaoTriagemMedicamento(): string
    {
        return $this->observacao_triagem_medicamento;
    }

}