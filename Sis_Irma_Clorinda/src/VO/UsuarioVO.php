<?php

namespace Src\VO;

use Src\_Public\Util;


class UsuarioVO extends EnderecoVO
{
private int $id;
private string $nome_usuario;
private string $telefone_usuario;
private string $cpf_cnpj_ususario;
private string $email_usuario;
private int $tipo_usuario_id_usuario;

private string $senha_usuario;
private string $rep_senha_usuario;

private string $status_usuario;

private string $token_recuperacao_usuario;
private string $token_expiracao_usuario;

    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setNomeUsuario(string $p_nome_usuario): void
    {
        $this->nome_usuario = Util::RemoverTags($p_nome_usuario);
    }
    public function getNomeUsuario()
    {
        return $this->nome_usuario;
    }

    public function setCpfCnpjUsuario(string $p_cpf_cnpj_ususario): void
    {
        $this->cpf_cnpj_ususario = Util::TirarCaracteresEspeciais($p_cpf_cnpj_ususario);
    }
    public function getCpfCnpjUsuario(): string
    {
        return $this->cpf_cnpj_ususario;
    }

    public function setEmailUsuario(string $p_email_usuario): void
    {
        $this->email_usuario = Util::RemoverTags($p_email_usuario);
    }
    public function getEmailUsuario(): string
    {
        return $this->email_usuario;
    }

    public function setTipoUsuarioIdUsuario(int $p_tipo_usuario_id_usuario): void
    {
        $this->tipo_usuario_id_usuario = $p_tipo_usuario_id_usuario;
    }
    public function getTipoUsuarioIdUsuario(): int
    {
        return $this->tipo_usuario_id_usuario;
    }

    public function setSenhaUsuario(string $p_senha_usuario): void
    {
        $this->senha_usuario = Util::RemoverTags($p_senha_usuario);
    }
    public function getSenhaUsuario()
    {
        return $this->senha_usuario;
    }

    public function setRepSenhaUsuario(string $p_rep_senha_usuario): void
    {
        $this->rep_senha_usuario = Util::RemoverTags($p_rep_senha_usuario);
    }
    public function getRepSenhaUsuario()
    {
        return $this->rep_senha_usuario;
    }

    public function setStatusUsuario(string $p_status_usuario): void
    {
        $this->status_usuario = Util::RemoverTags($p_status_usuario);
    }
    public function getStatusUsuario(): string
    {
        return $this->status_usuario;
    }

    public function setTelefoneUsuario(string $p_telefone_usuario): void
    {
        $this->telefone_usuario = Util::TirarCaracteresEspeciais($p_telefone_usuario);
    }
    public function getTelefoneUsuario(): string
    {
        return $this->telefone_usuario;
    }


    
    public function setTokenRecuperacaoUsuario(string $p_token_recuperacao_usuario): void
    {
         $this->token_recuperacao_usuario = $p_token_recuperacao_usuario;
    }
    public function getTokenRecuperacaoUsuario(): string
    {
        return $this->token_recuperacao_usuario;
    }

    public function setTokenExpiracaoUsuario(string $p_token_expiracao_usuario): void
    {
        $this->token_expiracao_usuario = $p_token_expiracao_usuario;
    }
    public function getTokenExpiracaoUsuario(): string
    {
        return $this->token_expiracao_usuario;
    }

}
