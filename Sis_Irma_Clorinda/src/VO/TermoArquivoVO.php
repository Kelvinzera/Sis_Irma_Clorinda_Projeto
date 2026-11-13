<?php

namespace Src\VO;

use Src\_Public\Util;

class TermoArquivoVO
{
    private int $id;
    private int $tipo_termo_id_termo_aquivo;
    private string $caminho_termo_arquivo;
    private string $data_upload_termo_arquivo;
   

    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setCaminhoTermoArquivo(string $p_caminho_termo_arquivo): void
    {
        $this->caminho_termo_arquivo = $p_caminho_termo_arquivo;
    }
    public function getCaminhoTermoArquivo(): string
    {
        return $this->caminho_termo_arquivo;
    }

    public function setTipoTermoIdTermoArquivo(string $p_tipo_termo_id_termo_aquivo): void
    {
        $this->tipo_termo_id_termo_aquivo = $p_tipo_termo_id_termo_aquivo;
    }
    public function getTipoTermoIdTermoArquivo(): string
    {
        return $this->tipo_termo_id_termo_aquivo;
    }

    public function setDataUploadTermoArquivo(string $p_data_upload_termo_arquivo): void
    {
        $this->data_upload_termo_arquivo = $p_data_upload_termo_arquivo;
    }
    public function getDataUploadTermoArquivo(): string
    {
        return $this->data_upload_termo_arquivo;
    }

}