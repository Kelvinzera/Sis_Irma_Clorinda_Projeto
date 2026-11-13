<?php

namespace Src\VO;

use Src\_Public\Util;



class LogErroVO
{

    private null|string $erro_tecnico;
    private $cod_logado;
    private $funcao_erro;

    public function setErroTecnico(string | null $p)
    {
        $this->erro_tecnico = $p;
    }

    public function getErroTecnico(): string | null
    {
        return $this->erro_tecnico;
    }

    public function setCodLogado($p)
    {
        $this->cod_logado =$p;
    }

    public function getCodLogado()
    {
        return $this->cod_logado;
    }

    public function setFuncaoErro(string $p): void
    {
        $this->funcao_erro = $p;
    }

    public function getFuncaoErro(): string | null
    {
        return $this->funcao_erro;
    }

    public function getDataErro(): string | null
    {
        return Util::DataAtualBr();
    }

    public function getHoraErro(): string | null
    {
        return Util::HoraAtual();

    }
}