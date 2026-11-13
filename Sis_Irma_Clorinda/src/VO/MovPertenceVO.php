<?php

namespace Src\VO;

use Src\_Public\Util;

class MovPertenceVO
{
    private int $id;
    private int $cadastro_pertence_id_mov_pertence;
    private int $paciente_id_mov_pertence;
    private int $usuario_id_mov_pertence;
    private int $tipo_movimentacao_id_mov_pertence;
    private string $qtd_mov_pertence;
    private string $data_entrada_mov_pertence;
    private string $data_saida_mov_pertence;
  
    //GET E SET ID  
    public function setId(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getId(): int
    {
        return $this->id;
    }

    public function setCadastroPertenceIdMovPertence(int $p_cadastro_pertence_id_mov_pertence): void
    {
        $this->cadastro_pertence_id_mov_pertence = $p_cadastro_pertence_id_mov_pertence;
    }
    public function getCadastroPertenceIdMovPertence(): int
    {
        return $this->cadastro_pertence_id_mov_pertence;
    }

    public function setPacienteIdMovPertence(int $p_paciente_id_mov_pertence): void
    {
        $this->paciente_id_mov_pertence = $p_paciente_id_mov_pertence;
    }
    public function getPacienteIdMovPertence(): int
    {
        return $this->paciente_id_mov_pertence;
    }  

    public function setUsuarioIdMovpertence(int $p_usuario_id_mov_pertence): void
    {
        $this->usuario_id_mov_pertence = $p_usuario_id_mov_pertence;
    }
    public function getUsuarioIdMovpertence(): int
    {
        return $this->usuario_id_mov_pertence;
    }

    public function setTipoMoviemntacaoIdMovPertence(int $p_tipo_movimentacao_id_mov_pertence): void
    {
        $this->tipo_movimentacao_id_mov_pertence = $p_tipo_movimentacao_id_mov_pertence;
    }
    public function getTipoMoviemntacaoIdMovPertence(): int
    {
        return $this->tipo_movimentacao_id_mov_pertence;
    }
  
    public function setQtdMovPertence(int $p_qtd_mov_pertence): void
    {
        $this->qtd_mov_pertence = $p_qtd_mov_pertence;
    }
    public function get(): int
    {
        return $this->qtd_mov_pertence;
    }

    public function setDataEntregaMovPertence(string $p_data_entrada_mov_pertence): void
    {
        $this->data_entrada_mov_pertence = $p_data_entrada_mov_pertence;
    }
    public function getDataEntregaMovPertence(): string
    {
        return $this->data_entrada_mov_pertence;
    }

    public function setDataSaidaMovPertence(string $p_data_saida_mov_pertence): void
    {
        $this->data_saida_mov_pertence = $p_data_saida_mov_pertence;
    }
    public function getDataSaidaMovPertence(): string
    {
        return $this->data_saida_mov_pertence;
    }

  
}