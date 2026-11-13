<?php

namespace Src\VO;

use Src\_Public\Util;

class ContaBancariaVO extends LogErroVO
{
    private int $id;
    private int $tipo_conta_id_conta;
    private string $nome_conta;
    private int $saldo_inicial_conta;
    private int $status_conta_id_conta;



    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    
    public function setTipoContaIdConta(int $p_tipo_conta_id_conta): void
    {
        $this->tipo_conta_id_conta = $p_tipo_conta_id_conta;
    }
    public function getTipoContaIdConta(): int
    {
        return $this->tipo_conta_id_conta;
    }
   

    public function setNomeConta(string $p_nome_conta): void
    {
        $this->nome_conta = $p_nome_conta;
    }
    public function getNomeConta(): string
    {
        return $this->nome_conta;
    }
   

    public function setSaldoInicialConta(int $p_saldo_inicial_conta): void
    {
        $this->saldo_inicial_conta = $p_saldo_inicial_conta;
    }
    public function getSaldoInicialConta(): int
    {
        return $this->saldo_inicial_conta;
    }
   

    public function setStatusContaIdConta(int $p_status_conta_id_conta): void
    {
        $this->status_conta_id_conta = $p_status_conta_id_conta;
    }
    public function getStatusContaIdConta(): int
    {
        return $this->status_conta_id_conta;
    }
   

}