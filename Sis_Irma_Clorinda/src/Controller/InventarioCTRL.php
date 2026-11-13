<?php

namespace Src\Controller;

use Src\_Public\Util;
use Src\VO\InventarioVO;
use Src\Model\InventarioMODEL;

class InventarioCTRL
{
    private InventarioMODEL $model;

    public function __construct()
    {
        $this->model = new InventarioMODEL;
    }

//#region INVENTARIO

    public function CadastrarInventarioCTRL(InventarioVO $vo)
    {
        if (
            empty($vo->getNomeInventario()) ||
            empty($vo->getUndMedidaIdInventario()) ||
            empty($vo->getValorReferenciaInventario()) ||
            empty($vo->getDescricaoInventario()) ||
            empty($vo->getQtdInventario())
        ) {
            return -1;
        }

        return $this->model->CadastrarInventarioMODEL($vo);
    }

    public function ConsultarInventarioCTRL(InventarioVO $vo)
    {

        if (
            empty($vo->getUndMedidaIdInventario())
        ) {
            return -1;
        }

        return $this->model->ConsultarInventarioMODEL($vo);
    }

    public function AlterarInventarioCTRL(InventarioVO $vo)
    {
        if (
            empty($vo->getNomeInventario()) ||
            empty($vo->getUndMedidaIdInventario()) ||
            empty($vo->getValorReferenciaInventario()) ||
            empty($vo->getDescricaoInventario()) ||
            empty($vo->getQtdInventario())
        ) {
            return -1;
        }

        return $this->model->AlterarInventarioMODEL($vo);
    }

    public function ExcluirInventarioCTRL(InventarioVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirInventarioMODEL($vo);
    }

    public function FiltrarInventarioCTRL(InventarioVO $vo)
    {
        if (
            empty($vo->getNomeInventario())
        ) {
            return -1;
        }

        return $this->model->FitrarInventarioMODEL($vo);
    }


    ///-------- COMPLEMENTARES

    public function DetalharUndMedidaInventarioCTRL(InventarioVO $vo)
    {
        if (
            empty($vo->getUndMedidaIdInventario())
        ) {
            return -1;
        }
        return $this->model->DetalharUndMedidaInventarioMODEL($vo);
    }

    public function VerificarNomeInventarioCTRL(InventarioVO $vo)
    {
        if (
            empty($vo->getNomeInventario())
        ) {
            return -1;
        }
        return $this->model->VerificarNomeInventarioMODEL($vo);
    }

//#endregion

}
