<?php

namespace Src\Controller;

use Src\_Public\Util;
use Src\VO\AlimentoVO;
use Src\Model\SuprimentoMODEL;

class SuprimentoCTRL
{
    private SuprimentoMODEL $model;

    public function __construct()
    {
        $this->model = new SuprimentoMODEL;
    }

    //#region ALIMENTO

    public function CadastrarAlimentoCTRL(AlimentoVO $vo)
    {
        if (
            empty($vo->getNomeAlimento()) || empty($vo->getValorReferenciaAlimento()) || empty($vo->getCategoriaAlimentoIdAlimento()) || empty($vo->getUndMedidaIdAlimento())
        ) {
            return -1;
        }

        return $this->model->CadastrarAlimentoMODEL($vo);
    }

    public function ConsultarAlimentoCTRL(AlimentoVO $vo)
    {

        if (
            empty($vo->getCategoriaAlimentoIdAlimento()) || empty($vo->getUndMedidaIdAlimento())
        ) {
            return -1;
        }

        return $this->model->ConsultarAlimentoMODEL($vo);
    }

    public function AlterarAlimentoCTRL(AlimentoVO $vo)
    {
        if (
            empty($vo->getNomeAlimento()) || empty($vo->getCategoriaAlimentoIdAlimento()) || empty($vo->getUndMedidaIdAlimento())
        ) {
            return -1;
        }

        return $this->model->AlterarAlimentoMODEL($vo);
    }

    public function ExcluirAlimentoCTRL(AlimentoVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirAlimentoMODEL($vo);
    }

    public function FiltrarAlimentoCTRL(AlimentoVO $vo)
    {

        if (
            empty($vo->getNomeAlimento())
        ) {
            return -1;
        }

        return $this->model->FitrarAlimentoMODEL($vo);
    }

    ///-------- COMPLEMENTARES

    public function VerificarNomeAlimentoCTRL(AlimentoVO $vo)
    {
        if (
            empty($vo->getNomeAlimento())
        ) {
            return -1;
        }
        return $this->model->VerificarNomeAlimentoMODEL($vo);
    }

    public function DetalharCategoriaAlimentoCTRL(AlimentoVO $vo)
    {
        if (
            empty($vo->getCategoriaAlimentoIdAlimento())
        ) {
            return -1;
        }
        return $this->model->DetalharCategoriaAlimentoMODEL($vo);
    }


    public function DetalharUndMedidaAlimentoCTRL(AlimentoVO $vo)
    {
        if (
            empty($vo->getUndMedidaIdAlimento())
        ) {
            return -1;
        }
        return $this->model->DetalharUndMedidaAlimentoMODEL($vo);
    }




    //#endregion

}
