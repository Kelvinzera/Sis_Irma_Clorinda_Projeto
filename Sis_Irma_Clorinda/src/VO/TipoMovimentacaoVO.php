<?php

namespace Src\VO;

use Src\_Public\Util;

class TipoMovimentacaoVO
{
    private int $id;
    private string $nome_tipo_movimentacao;
    private string $descricao_tipo_movimentacao;

   
    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setNomeTipoMovimentacao(string $p_nome_tipo_movimentacao): void
    {
        $this->nome_tipo_movimentacao = $p_nome_tipo_movimentacao;
    }
    public function getNomeTipoMovimentacao(): string
    {
        return $this->nome_tipo_movimentacao;
    }

    public function setDescricaoTipoMovimentacao(string $p_descricao_tipo_movimentacao): void
    {
        $this->descricao_tipo_movimentacao = $p_descricao_tipo_movimentacao;
    }
    public function getDescricaoTipoMovimentacao(): string
    {
        return $this->descricao_tipo_movimentacao;
    }

}