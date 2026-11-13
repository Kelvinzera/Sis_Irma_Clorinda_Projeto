<?php

namespace Src\VO;

use Src\_Public\Util;

class MedicamentoVO extends MedicamentoComposicaoVO
{
    private int $id;

    private int $criado_por_usuario_id_medicamento;
    private int $atualizado_por_usuario_id_medicamento;

    private string $tipo_medicamento_id_medicamento;
    private int|string|null $nivel_controle_medicamento_id_medicamento;
    private string $nome_medicamento;
    private int $valor_referencia_medicamento;
    private int $medicamento_controlado;

    private int $qtd_concentracao_medicamento;
    private int $und_medida_concentracao_id_medicamento;

    private int $und_base_estoque_id_medicamento;

    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }



    public function setCriadoPorUsuarioIdMedicamento(string $p_criado_por_usuario_id_medicamento): void
    {
        $this->criado_por_usuario_id_medicamento = $p_criado_por_usuario_id_medicamento;
    }
    public function getCriadoPorUsuarioIdMedicamento()
    {
        return $this->criado_por_usuario_id_medicamento;
    }

    public function setAtualizadoPorUsuarioIdMedicamento(string $p_atualizado_por_usuario_id_medicamento): void
    {
        $this->atualizado_por_usuario_id_medicamento = $p_atualizado_por_usuario_id_medicamento;
    }
    public function getAtualizadoPorUsuarioIdMedicamento()
    {
        return $this->atualizado_por_usuario_id_medicamento;
    }



    public function setTipoMedicamentoIdMedicamento(string $p_tipo_medicamento_id_medicamento): void
    {
        $this->tipo_medicamento_id_medicamento = $p_tipo_medicamento_id_medicamento;
    }
    public function getTipoMedicamentoIdMedicamento()
    {
        return $this->tipo_medicamento_id_medicamento;
    }

    public function setMedicamentoControlado(int $p_medicamento_controlado): void
    {
        $this->medicamento_controlado = $p_medicamento_controlado;
    }
    public function getMedicamentoControlado()
    {
        return $this->medicamento_controlado;
    }

    public function setNomeMedicamento(string $p_nome_medicamento): void
    {
        $this->nome_medicamento = Util::RemoverTags($p_nome_medicamento);
    }
    public function getNomeMedicamento()
    {
        return $this->nome_medicamento;
    }

    public function setValorReferenciaMedicamento(int $p_valor_referencia_medicamento): void
    {
        $this->valor_referencia_medicamento = $p_valor_referencia_medicamento;
    }
    public function getValorReferenciaMedicamento()
    {
        return $this->valor_referencia_medicamento;
    }

    public function setNivelControleMedicamentoIdMedicamento(int|string|null $p_nivel_controle_medicamento_id_medicamento): void
    {
        $this->nivel_controle_medicamento_id_medicamento = $p_nivel_controle_medicamento_id_medicamento;
    }
    public function getNivelControleMedicamentoIdMedicamento()
    {
        return $this->nivel_controle_medicamento_id_medicamento;
    }



    public function setQtdConcentracaoMedicamento(int|string|null $p_qtd_concentracao_medicamento): void
    {
        $this->qtd_concentracao_medicamento = $p_qtd_concentracao_medicamento;
    }
    public function getQtdConcentracaoMedicamento()
    {
        return $this->qtd_concentracao_medicamento;
    }

    public function setUndMedidaConcentracaoIdMedicamento(int|string|null $p_und_medida_concentracao_id_medicamento): void
    {
        $this->und_medida_concentracao_id_medicamento = $p_und_medida_concentracao_id_medicamento;
    }
    public function getUndMedidaConcentracaoIdMedicamento()
    {
        return $this->und_medida_concentracao_id_medicamento;
    }

    public function setUndBaseEstoqueIdMedicamento(int $p_und_base_estoque_id_medicamento): void
    {
        $this->und_base_estoque_id_medicamento = $p_und_base_estoque_id_medicamento;
    }
    public function getUndBaseEstoqueIdMedicamento()
    {
        return $this->und_base_estoque_id_medicamento;
    }

}
