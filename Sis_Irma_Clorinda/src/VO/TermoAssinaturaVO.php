<?php

namespace Src\VO;

use Src\_Public\Util;

class TermoAssinaturaVO
{
    private int $id;
    private int $tipo_termo_id_termo_assinatura;
    private int $paciente_id_termo_assinatura;
    private int $termo_arquivo_id_termo_assinatura;
    private int $status_termo_ass_id_termo_assinatura;
    private string $data_geracao_termo_assinatura;
 
 

    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }


    public function setTipoTermoIdTermoAssinatura(int $p_tipo_termo_id_termo_assinatura): void
    {
        $this->tipo_termo_id_termo_assinatura = $p_tipo_termo_id_termo_assinatura;
    }
    public function getTipoTermoIdTermoAssinatura(): int
    {
        return $this->tipo_termo_id_termo_assinatura;
    }


    public function setPacienteIdTermoAssinatura(int $p_paciente_id_termo_assinatura): void
    {
        $this->paciente_id_termo_assinatura = $p_paciente_id_termo_assinatura;
    }
    public function getPacienteIdTermoAssinatura(): int
    {
        return $this->paciente_id_termo_assinatura;
    }


    public function setTermoArquivoidTermoAssinatura(int $p_termo_arquivo_id_termo_assinatura): void
    {
        $this->termo_arquivo_id_termo_assinatura = $p_termo_arquivo_id_termo_assinatura;
    }
    public function getTermoArquivoidTermoAssinatura(): int
    {
        return $this->termo_arquivo_id_termo_assinatura;
    }


    public function setStausTermoAssIdTermoAssinatura(int $p_status_termo_ass_id_termo_assinatura): void
    {
        $this->status_termo_ass_id_termo_assinatura = $p_status_termo_ass_id_termo_assinatura;
    }
    public function getStausTermoAssIdTermoAssinatura(): int
    {
        return $this->status_termo_ass_id_termo_assinatura;
    }


    public function setDataGeracaoTermoAssinatura(string $p_data_geracao_termo_assinatura): void
    {
        $this->data_geracao_termo_assinatura = $p_data_geracao_termo_assinatura;
    }
    public function getDataGeracaoTermoAssinatura(): string
    {
        return $this->data_geracao_termo_assinatura;
    }


}