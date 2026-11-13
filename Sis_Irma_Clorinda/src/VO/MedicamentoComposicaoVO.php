<?php

namespace Src\VO;

use Src\_Public\Util;

class MedicamentoComposicaoVO extends LogErroVO
{
    private int $id_medicamento_composicao;
    private int $medicamento_id_medicamento_composicao;
    private int $principo_ativo_id_medicamento_composicao;
    private int $qtd_medicamento_composicao;
    private int $und_medida_concentracao_id_medicamento_composicao;

    private array $composicoes = [];



    //GET E SET ID  
    public function setIdMedicamentoComposicao(int $p_id_medicamento_composicao): void
    {
        $this->id_medicamento_composicao = $p_id_medicamento_composicao;
    }
    public function getIdMedicamentoComposicao(): int
    {
        return $this->id_medicamento_composicao;
    }

    public function setMedicamentoIdMedicamentoComposicao(int $p_medicamento_id_medicamento_composicao): void
    {
        $this->medicamento_id_medicamento_composicao = $p_medicamento_id_medicamento_composicao;
    }
    public function getMedicamentoIdMedicamentoComposicao(): int
    {
        return $this->medicamento_id_medicamento_composicao;
    }

    public function setPrincipioAtivoIdMedicamentoComposicao(int $p_principo_ativo_id_medicamento_composicao): void
    {
        $this->principo_ativo_id_medicamento_composicao = $p_principo_ativo_id_medicamento_composicao;
    }
    public function getPrincipioAtivoIdMedicamentoComposicao(): int
    {
        return $this->principo_ativo_id_medicamento_composicao;
    }

    public function setQtdMedicamentoComposicao(int $p_qtd_medicamento_composicao): void
    {
        $this->qtd_medicamento_composicao = $p_qtd_medicamento_composicao;
    }
    public function getQtdMedicamentoComposicao(): int
    {
        return $this->qtd_medicamento_composicao;
    }

    public function setUndMedidaConcentracaoIdMedicamentoComposicao(int $p_und_medida_concentracao_id_medicamento_composicao): void
    {
        $this->und_medida_concentracao_id_medicamento_composicao = $p_und_medida_concentracao_id_medicamento_composicao;
    }
    public function getUndMedidaConcentracaoIdMedicamentoComposicao(): int
    {
        return $this->und_medida_concentracao_id_medicamento_composicao;
    }


    public function setComposicoes(array $p_composicoes): void
    {
        $this->composicoes = $p_composicoes;
    }
    public function getComposicoes(): array
    {
        return $this->composicoes;
    }
}
