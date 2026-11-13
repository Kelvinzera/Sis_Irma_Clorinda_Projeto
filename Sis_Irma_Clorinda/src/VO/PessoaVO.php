<?php

namespace Src\VO;

use Src\_Public\Util;

class PessoaVO extends EnderecoVO
{
    private $id;
    private $nome_pessoa;
    private $tipo_pessoa_id_pessoa;
    private $sexo_pessoa_id_pessoa;
    private $cpf_cnpj_pessoa;
    private $rg_pessoa;
    private $data_nascimento_pessoa;
    private $telefone_pessoa;
    private $endereco_pessoa;
    private $email_pessoa;
    private $grau_parentesco_pessoa;
    private $profissao_id_pessoa;
    private $certificado_profissional_id_pessoa;
    private $num_certificado_profissional_pessoa;
    
   

    //GET E SET ID  
    public function setIdPessoa(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdPessoa(): int
    {
        return $this->id;
    }

    public function setNomePessoa(string $p_nome_pessoa): void
    {
        $this->nome_pessoa = $p_nome_pessoa;
    }
    public function getNomePessoa(): string
    {
        return $this->nome_pessoa;
    }

    public function setTipoPessoaIdPessoa(int $p_tipo_pessoa_id_pessoa): void
    {
        $this->tipo_pessoa_id_pessoa = $p_tipo_pessoa_id_pessoa;
    }
    public function getTipoPessoaIdPessoa(): int
    {
        return $this->tipo_pessoa_id_pessoa;
    }

    public function setSexoPessoaIdPessoa(int $p_sexo_pessoa_id_pessoa): void
    {
        $this->sexo_pessoa_id_pessoa = $p_sexo_pessoa_id_pessoa;
    }
    public function getSexoPessoaIdPessoa(): int
    {
        return $this->sexo_pessoa_id_pessoa;
    }

    public function setCpfCnpjPessoa(string $p_cpf_cnpj_pessoa): void
    {
        $this->cpf_cnpj_pessoa = Util::TirarCaracteresEspeciais ($p_cpf_cnpj_pessoa);
    }
    public function getCpfCnpjPessoa(): string
    {
        return $this->cpf_cnpj_pessoa;
    }

    public function setRgPessoa(string $p_rg_pessoa): void
    {
        $this->rg_pessoa = Util::TirarCaracteresEspeciais ($p_rg_pessoa);
    }
    public function getRgPessoa(): string
    {
        return $this->rg_pessoa;
    }

    public function setDataNascimentoPessoa(string $p_data_nascimento_pessoa): void
    {
        $this->data_nascimento_pessoa = $p_data_nascimento_pessoa;
    }
    public function getDataNascimentoPessoa(): string
    {
        return $this->data_nascimento_pessoa;
    }

    public function setTelefonePessoa(string $p_telefone_pessoa): void
    {
        $this->telefone_pessoa = Util::TirarCaracteresEspeciais($p_telefone_pessoa);
    }
    public function getTelefonePessoa(): string
    {
        return $this->telefone_pessoa;
    }

    public function setEnderecoPessoa(string $p_endereco_pessoa): void
    {
        $this->endereco_pessoa = $p_endereco_pessoa;
    }
    public function getEnderecoPessoa(): string
    {
        return $this->endereco_pessoa;
    }

    public function setEmailPessoa(string $p_email_pessoa): void
    {
        $this->email_pessoa = Util::RemoverTags($p_email_pessoa);
    }
    public function getEmailPessoa(): string
    {
        return $this->email_pessoa;
    }

    public function setGrauParentescoPessoa(string $p_grau_parentesco_pessoa): void
    {
        $this->grau_parentesco_pessoa = $p_grau_parentesco_pessoa;
    }
    public function getGrauParentescoPessoa(): string
    {
        return $this->grau_parentesco_pessoa;
    }

    

    public function setProfissaoIdPessoa(int $p_profissao_id_pessoa): void
    {
        $this->profissao_id_pessoa = $p_profissao_id_pessoa;
    }
    public function getProfissaoIdPessoa(): int
    {
        return $this->profissao_id_pessoa;
    }


    public function setNumCertificadoProfissionalPessoa(string $p_num_certificado_profissional_pessoa): void
    {
        $this->num_certificado_profissional_pessoa = $p_num_certificado_profissional_pessoa;
    }
    public function getNumCertificadoProfissionalPessoa(): string
    {
        return $this->num_certificado_profissional_pessoa;
    }


}