<?php

namespace Src\VO;

use Src\_Public\Util;

class TipoTermoVO
{
    private int $id;
    private int $usuario_id_tipo_termo;
    private int $motivo_saida_id_tipo_termo;
    private string $nome_tipo_termo;
    private string $resumo_tipo_termo;
    private string $conteudo_tipo_termo;
    private int $status_tipo_termo_id_tipo_termo;

    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setUsuarioIdTipoTermo(int $p_usuario_id_tipo_termo): void
    {
        $this->usuario_id_tipo_termo = $p_usuario_id_tipo_termo;
    }
    public function getUsuarioIdTipoTermo(): int
    {
        return $this->usuario_id_tipo_termo;
    }

    public function setMotivoSaidaIdTipoTermo(int $p_motivo_saida_id_tipo_termo): void
    {
        $this->motivo_saida_id_tipo_termo = $p_motivo_saida_id_tipo_termo;
    }
    public function getMotivoSaidaIdTipoTermo(): int
    {
        return $this->motivo_saida_id_tipo_termo;
    }

    public function setNomeTipoTermo(string $p_nome_tipo_termo): void
    {
        $this->nome_tipo_termo = $p_nome_tipo_termo;
    }
    public function getNomeTipoTermo(): string
    {
        return $this->nome_tipo_termo;
    }

    public function setResumoTipoTermo(string $p_resumo_tipo_termo): void
    {
        $this->resumo_tipo_termo = $p_resumo_tipo_termo;
    }
    public function getResumoTipoTermo(): string
    {
        return $this->resumo_tipo_termo;
    }

    public function setConteudoTipoTermo(string $p_conteudo_tipo_termo): void
    {
        $this->conteudo_tipo_termo = $p_conteudo_tipo_termo;
    }
    public function getConteudoTipoTermo(): string
    {
        return $this->conteudo_tipo_termo;
    }

    public function setStatusTipoTermoIdTipoTermo(int $p_status_tipo_termo_id_tipo_termo): void
    {
        $this->status_tipo_termo_id_tipo_termo = $p_status_tipo_termo_id_tipo_termo;
    }
    public function getStatusTipoTermoIdTipoTermo(): int
    {
        return $this->status_tipo_termo_id_tipo_termo;
    }


}