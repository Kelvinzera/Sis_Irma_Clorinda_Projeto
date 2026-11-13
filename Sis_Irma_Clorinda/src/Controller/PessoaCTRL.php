<?php

namespace Src\Controller;

use Src\_Public\Util;
use Src\VO\PessoaVO;
use Src\VO\EnderecoVO;
use Src\Model\PessoaMODEL;

class PessoaCTRL
{
    private PessoaMODEL $model;

    public function __construct()
    {
        $this->model = new PessoaMODEL;
    }

//#region PESSOA

    public function CadastrarPessoaCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getNomePessoa()) ||
            empty($vo->getEmailPessoa()) ||
            empty($vo->getDataNascimentoPessoa()) ||
            empty($vo->getCpfCnpjPessoa()) ||
            empty($vo->getRgPessoa()) ||
            empty($vo->getTelefonePessoa()) ||
            empty($vo->getSexoPessoaIdPessoa()) ||
            empty($vo->getTipoPessoaIdPessoa()) ||
            empty($vo->getProfissaoIdPessoa()) ||
            empty($vo->getNumCertificadoProfissionalPessoa()) ||

            empty($vo->getCidade()) ||
            empty($vo->getEstado()) ||
            empty($vo->getRua()) ||
            empty($vo->getBairro()) ||
            empty($vo->getCEP())
        ) {
            return -1;
        }

        return $this->model->CadastrarPessoaMODEL($vo);
    }

    public function CarregarPessoaCTRL(PessoaVO $vo)
    {

        if (
            empty($vo->getSexoPessoaIdPessoa()) ||
            empty($vo->getTipoPessoaIdPessoa()) ||
            empty($vo->getProfissaoIdPessoa())
        ) {
            return -1;
        }
        
        return $this->model->CarregarPessoaMODEL($vo);
    }

    public function AlterarPessoaCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getNomePessoa()) ||
            empty($vo->getEmailPessoa()) ||
            empty($vo->getDataNascimentoPessoa()) ||
            empty($vo->getCpfCnpjPessoa()) ||
            empty($vo->getRgPessoa()) ||
            empty($vo->getTelefonePessoa()) ||
            empty($vo->getSexoPessoaIdPessoa()) ||
            empty($vo->getTipoPessoaIdPessoa()) ||
            empty($vo->getProfissaoIdPessoa()) ||
            empty($vo->getNumCertificadoProfissionalPessoa()) ||

            empty($vo->getId()) ||

            empty($vo->getCidade()) ||
            empty($vo->getEstado()) ||
            empty($vo->getRua()) ||
            empty($vo->getBairro()) ||
            empty($vo->getCEP())
        ) {
            return -1;
        }

        return $this->model->AlterarPessoaMODEL($vo);
    }

    public function ExcluirPessoaCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getId())
        ) {
            return -1;
        }

        return $this->model->ExcluirPessoaMODEL($vo);
    }
    
    public function FiltrarPessoaCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getNomePessoa())
        ) {
            return -1;
        }

        return $this->model->FiltrarPessoaMODEL($vo);
    }

    //-------EXTRAS

    public function VerificarNomePessoaCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getNomePessoa())
        ) {
            return -1;
        }
        return $this->model->VerificarNomePessoaMODEL($vo);
    }

    public function DetalharSexoPessoaCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getSexoPessoaIdPessoa())
        ) {
            return -1;
        }
        return $this->model->DetalharSexoPessoaMODEL($vo);
    }

    public function DetalharTipoPessoaCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getTipoPessoaIdPessoa())
        ) {
            return -1;
        }
        return $this->model->DetalharTipoPessoaMODEL($vo);
    }

    public function DetalharProfissaoPessoaCTRL(PessoaVO $vo)
    {
        if (
            empty($vo->getProfissaoIdPessoa())
        ) {
            return -1;
        }
        return $this->model->DetalharProfissaoPessoaMODEL($vo);
    }

#endregion
}
