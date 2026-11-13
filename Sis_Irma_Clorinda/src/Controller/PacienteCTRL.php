<?php

namespace Src\Controller;

use Src\_Public\Util;
use Src\VO\PacienteVO;
use Src\VO\PessoaVO;
use Src\Model\PacienteMODEL;

class PacienteCTRL
{
    private PacienteMODEL $model;

    public function __construct()
    {
        $this->model = new PacienteMODEL;
    }

    //#region ALIMENTO

    public function CadastrarPacienteCTRL(PacienteVO $vo)
    {
        if (
            empty($vo->getPessoaIdPaciente()) || 
            empty($vo->getDataEntradaPaciente()) || 
            empty($vo->getStatusIdPaciente()) ||
            empty($vo->getObsPaciente()) ||
            empty($vo->getPessoaResponsavelIdPaciente())
        ) {
            return -1;
        }

        return $this->model->CadastrarPacienteMODEL($vo);
    }

    public function ConsultarPacienteCTRL(PacienteVO $vo)
    {

        if (
            empty($vo->getStatusIdPaciente())
            //empty($vo->getPessoaResponsavelIdPaciente())
        ) {
            return -1;
        }

        return $this->model->ConsultarPacienteMODEL($vo);
    }

    public function AlterarPacienteCTRL(PacienteVO $vo)
    {
        if (
            empty($vo->getPessoaResponsavelIdPaciente()) ||

            empty($vo->getPessoaIdPaciente()) || 
            empty($vo->getDataEntradaPaciente()) || 
            empty($vo->getStatusIdPaciente()) ||
            empty($vo->getObsPaciente())
        ) {
            return -1;
        }

        return $this->model->AlterarPacienteMODEL($vo);
    }

    
    public function ExcluirPacienteCTRL(PacienteVO $vo): int
    {
        if (
            empty($vo->getPessoaIdPaciente())
        )
            return 0;

        return $this->model->ExcluirPacienteMODEL($vo);
    }


    public function FiltrarPacienteCTRL(PacienteVO $vo)
    {

        if (
            empty($vo->getStatusIdPaciente()) ||
            //empty($vo->getPessoaResponsavelIdPaciente()) ||
            empty($vo->getNomePaciente())
        ) {
            return -1;
        }

        return $this->model->FitrarPacienteMODEL($vo);
    }

    ///-------- COMPLEMENTARES

    public function DetalharPacienteNaoCadastradoCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getTipoPessoaIdPessoa())
        ) {
            return -1;
        }

        return $this->model->DetalharPacienteNaoCadastradoMODEL($vo);
    }

    public function DetalharStatusPacienteCTRL(PacienteVO $vo)
    {
        if (
            empty($vo->getStatusIdPaciente())
        ) {
            return -1;
        }

        return $this->model->DetalharStatusPacienteMODEL($vo);
    }

    public function DetalharPessoaResponsavelPacienteCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getTipoPessoaIdPessoa())
        ) {
            return -1;
        }

        return $this->model->DetalharPessoaResponsavelPacienteMODEL($vo);
    }


    //#endregion

}
