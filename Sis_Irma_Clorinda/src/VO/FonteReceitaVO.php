<?php

namespace Src\VO;

use Src\_Public\Util;

class FonteReceitaVO
{
    private int $id;
    private int $tipo_receita_id_fonte_receita;
    private int $fonte_receita_id_fonte_receita;
    private string $nome_fonte_receita;
    private string $descricao_fonte_receita;
    private string $cor_fonte_receita;
    private int $status_receita_id_fonte_receita;
    


    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setTipoReceitaIdFonteReceita(string $p_tipo_receita_id_fonte_receita): void
    {
        $this->tipo_receita_id_fonte_receita = $p_tipo_receita_id_fonte_receita;
    }
    public function getTipoReceitaIdFonteReceita(): string
    {
        return $this->tipo_receita_id_fonte_receita;
    }

    public function setFonteReceitaIdFonteReceita(string $p_fonte_receita_id_fonte_receita): void
    {
        $this->fonte_receita_id_fonte_receita = $p_fonte_receita_id_fonte_receita;
    }
    public function getFonteReceitaIdFonteReceita(): string
    {
        return $this->fonte_receita_id_fonte_receita;
    }

    public function setNomeFonteReceita(string $p_nome_fonte_receita): void
    {
        $this->nome_fonte_receita = $p_nome_fonte_receita;
    }
    public function getNomeFonteReceita(): string
    {
        return $this->nome_fonte_receita;
    }

    public function setDescricaoFonteReceita(string $p_descricao_fonte_receita): void
    {
        $this->descricao_fonte_receita = $p_descricao_fonte_receita;
    }
    public function getDescricaoFonteReceita(): string
    {
        return $this->descricao_fonte_receita;
    }

    public function setCorFonteReceita(string $p_cor_fonte_receita): void
    {
        $this->cor_fonte_receita = $p_cor_fonte_receita;
    }
    public function getCorFonteReceita(): string
    {
        return $this->cor_fonte_receita;
    }

    public function setStatusReceitaIdFonteReceita(int $p_status_receita_id_fonte_receita): void
    {
        $this->status_receita_id_fonte_receita = $p_status_receita_id_fonte_receita;
    }
    public function getStatusReceitaIdFonteReceita(): int
    {
        return $this->status_receita_id_fonte_receita;
    }

}