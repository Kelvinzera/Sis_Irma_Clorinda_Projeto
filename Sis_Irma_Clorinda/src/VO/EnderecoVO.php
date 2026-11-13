<?php

namespace Src\VO;

use Src\_Public\Util;
use Src\VO\LogErroVO;

class EnderecoVO extends LogErroVO 
{
    private $id;
    private $rua;
    private $bairro;
    private $cep;
    private $cidade;
    private $estado;
    private $sigla_estado;
    private $id_usuario_endereco;
    private $id_pessoa_endereco;

    public function setIdEndereco(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdEndereco(): int
    {
        return $this->id;
    }


    public function setRua(string $rua): void
    {
        $this->rua = Util::RemoverTags($rua);
    }
    public function getRua(): string
    {
        return $this->rua;
    }


    public function setBairro(string $bairro): void
    {
        $this->bairro = Util::RemoverTags($bairro);
    }
    public function getBairro(): string
    {
        return $this->bairro;
    }


    public function setCEP($cep): void
    {
        $this->cep = Util::TirarCaracteresEspeciais($cep);
    }
    public function getCEP(): string
    {
        return $this->cep;
    }


    public function setCidade(string $cidade): void
    {
        $this->cidade = $cidade;
    }
    public function getCidade(): string
    {
        return $this->cidade;
    }


    public function setEstado(string $estado): void
    {
        $this->estado = $estado;
    }
    public function getEstado(): string
    {
        return $this->estado;
    }


    public function setSiglaEstado(string $sigla_estado): void
    {
        $this->sigla_estado = $sigla_estado;
    }
    public function getSiglaEstado(): string
    {
        return $this->sigla_estado;
    }

    public function setIdUsauarioEndereco(int $id_usuario_endereco): void
    {
        $this->id_usuario_endereco = $id_usuario_endereco;
    }
    public function getIdUsauarioEndereco(): int
    {
        return $this->id_usuario_endereco;
    }

    public function setIdPessoaEndereco(int $id_pessoa_endereco): void
    {
        $this->id_pessoa_endereco = $id_pessoa_endereco;
    }
    public function getIdPessoaEndereco(): int
    {
        return $this->id_pessoa_endereco;
    }


}