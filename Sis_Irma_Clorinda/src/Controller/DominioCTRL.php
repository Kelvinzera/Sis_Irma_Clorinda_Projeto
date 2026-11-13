<?php

namespace Src\Controller;

use Src\_Public\Util;
use Src\VO\DominioVO;
use Src\VO\DominioGrupoVO;
use Src\VO\DominioItemVO;
use Src\Model\DominioMODEL;

class DominioCTRL
{
    private DominioMODEL $model;

    public function __construct()
    {
        $this->model = new DominioMODEL;
    }

//#region DOMINIO

    public function CadastrarDominioCTRL(DominioVO $vo): string
    {
        if (
            empty($vo->getModuloDominio()) || empty($vo->getDescricaoDominio())
        )
            return 0;

        return $this->model->CadastrarDominoMODEL($vo);
    }

    public function ConsultarDominioCTRL()
    {
        return $this->model->ConsultarDominioMODEL();
    }

    public function AlterarDominioCTRL(DominioVO $vo): int|string
    {
        if (
            empty($vo->getId()) || empty($vo->getModuloDominio()) || empty($vo->getDescricaoDominio())
        )
            return 0;

        return $this->model->AlterarDominoMODEL($vo);
    }

    public function ExcluirDominioCTRL(DominioVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirDominoMODEL($vo);
    }

    public function FiltrarDominioCTRL(DominioVO $vo): array
    {
        if (
            empty($vo->getModuloDominio()) || strlen($vo->getModuloDominio()) < 2
        )
            return [];

        return $this->model->FiltrarDominoMODEL($vo);
    }

    public function VerificarModuloDominioCTRL(DominioVO $vo)
    {
        if (
            empty($vo->getModuloDominio())
        ) {
            return -1;
        }
        return $this->model->VerificarModuloDominioMODEL($vo);
    }

//#endregion DOMINIO


//#Region DOMINIO GRUPO


    public function CadastrarDominioGrupoCTRL(DominioGrupoVO $vo): string
    {
        if (
            empty($vo->getDominioIdDominioGrupo()) || empty($vo->getNomeDominioGrupo()) || empty($vo->getDescricaoDominioGrupo())
        )
            return 0;

        return $this->model->CadastrarDominoGrupoMODEL($vo);
    }

    public function ConsultarDominioGrupo(DominioGrupoVO $vo)
    {
        if (
            empty($vo->getDominioIdDominioGrupo())
        )
            return 0;

        return $this->model->ConsultarDominioGrupo($vo);
    }

    public function AlterarDominioGrupoCTRL(DominioGrupoVO $vo): int|string
    {
        if (
            empty($vo->getId()) || empty($vo->getNomeDominioGrupo()) || empty($vo->getDescricaoDominioGrupo())
        )
            return 0;

        return $this->model->AlterarDominoGrupoMODEL($vo);
    }

    public function ExcluirDominioGrupoCTRL(DominioGrupoVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirDominoGrupoMODEL($vo);
    }

    public function VerificarNomeDominioGrupoCTRL(DominioGrupoVO $vo)
    {
        if (
            empty($vo->getNomeDominioGrupo())
        ) {
            return -1;
        }
        return $this->model->VerificarNomeDominioGrupoMODEL($vo);
    }

//#endregion DOMINIO GRUPO


//#Region DOMINIO GRUPO ITEM

   
    public function CadastrarDominioGrupoItemCTRL(DominioItemVO $vo): string
    {
        if (
            empty($vo->getDominioGrupoIdDominioItem()) || empty($vo->getValorDominioItem()) || empty($vo->getDescricaoDominioItem())
        )
            return 0;

        return $this->model->CadastrarDominoGrupoItemMODEL($vo);
    }

    public function ConsultarDominioGrupoItemCTRL(DominioItemVO $vo)
    {
        if (
            empty($vo->getDominioGrupoIdDominioItem())
        )
            return 0;

        return $this->model->ConsultarDominioGrupoItemMODEL($vo);
    }

    public function AlterarDominioGrupoItemCTRL(DominioItemVO $vo): int|string
    {
        if (
            empty($vo->getId()) || empty($vo->getValorDominioItem()) || empty($vo->getDescricaoDominioItem())
        )
            return 0;

        return $this->model->AlterarDominoGrupoItemMODEL($vo);
    }

    public function ExcluirDominioGrupoItemCTRL(DominioItemVO $vo): int
    {
        if (
            empty($vo->getId())
        )
            return 0;

        return $this->model->ExcluirDominoGrupoItemMODEL($vo);
    }

//#endregion DOMINIO GRUPO ITEM

}
