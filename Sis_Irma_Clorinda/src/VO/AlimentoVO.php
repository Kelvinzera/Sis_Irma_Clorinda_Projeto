<?php

namespace Src\VO;

use Src\_Public\Util;

class AlimentoVO extends LogErroVO
{
    private int $id;
    private int $categoria_alimento_id_alimento;
    private string $und_medida_id_alimento;
    private string $nome_alimento;
    private int $valor_referencia_alimento;


    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setCategoriaAlimentoIdAlimento(int $p_categoria_alimento_id_alimento): void
    {
        $this->categoria_alimento_id_alimento = $p_categoria_alimento_id_alimento;
    }
    public function getCategoriaAlimentoIdAlimento(): int
    {
        return $this->categoria_alimento_id_alimento;
    }
    
    public function setUndMedidaIdAlimento(int $p_und_medida_id_alimento): void
    {
        $this->und_medida_id_alimento = $p_und_medida_id_alimento;
    }
    public function getUndMedidaIdAlimento(): int
    {
        return $this->und_medida_id_alimento;
    }

    public function setNomeAlimento(string $p_nome_alimento): void
    {
        $this->nome_alimento = $p_nome_alimento;
    }
    public function getNomeAlimento(): string
    {
        return $this->nome_alimento;
    }

    public function setValorReferenciaAlimento(int $p_valor_referencia_alimento): void
    {
        $this->valor_referencia_alimento = $p_valor_referencia_alimento;
    }
    public function getValorReferenciaAlimento(): int
    {
        return $this->valor_referencia_alimento;
    }


}