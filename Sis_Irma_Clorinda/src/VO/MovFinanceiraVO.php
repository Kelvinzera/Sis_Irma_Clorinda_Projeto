<?php

namespace Src\VO;

use Src\_Public\Util;

class MovFinanceiraVO extends PlanoFinanceiroVO
{
    private int $id;
    private int $usuario_id_mov_financeira;
    private int | null $centro_custos_id_mov_financeira;
    private int $conta_id_mov_financeira;
    private int | null $tipo_movimentacao_id_mov_financeira;
    private int | null $categoria_despesa_id_mov_financeira;
    private int | null $fonte_receita_id_mov_financeira;

    private int | null $paciente_id_mov_financeira;
    private int | null $pessoa_id_mov_financeira;
    
    private string $descricao_mov_financeira;

    private int $valor_mov_financeira;
    private int $valor_desconto_plano_financeiro;
    private int $valor_liquido_plano_financeiro;

    private string $data_emissao_mov_financeira;
    private string | null $data_emissao_inicial_mov_financeira;
    private string | null $data_emissao_final_mov_financeira;
    private string $data_vencimento_mov_financeira;
    private int | null $status_pag_id_mov_financeira;
    
    private int | null $usuario_pagamento_id_mov_financeira;
    private int | null $forma_pagamento_id_mov_financeira;
    private string | null $data_pagamento_mov_financeira;

    private int | null $usuario_estorno_id_mov_financeira;
    private string | null $data_estorno_mov_financeira;
    private string | null $motivo_estorno_mov_financeira;

    private int | null $usuario_cancelamento_id_mov_financeira;
    private string | null $data_cancelamento_mov_financeira;
    private string | null $motivo_cancelamento_mov_financeira;

    private int | null $conciliacao_mov_financeira;
    private int | null $usuario_conciliacao_id_mov_financeira;

    //GET E SET ID  
    public function setIdMovFinanceira(int $p_id): void
    {
        $this->id = $p_id;
    }
    public function getIdMovFinanceira(): int
    {
        return $this->id;
    }

    public function setUsuarioIdMovFinanceira(int $p_usuario_id_mov_financeira): void
    {
        $this->usuario_id_mov_financeira = $p_usuario_id_mov_financeira;
    }
    public function getUsuarioIdMovFinanceira(): int
    {
        return $this->usuario_id_mov_financeira;
    }

    public function setCentroCustosIdMovFinanceira(int | null $p_centro_custos_id_mov_financeira): void
    {
        $this->centro_custos_id_mov_financeira = $p_centro_custos_id_mov_financeira;
    }
    public function getCentroCustosIdMovFinanceira(): int | null
    {
        return $this->centro_custos_id_mov_financeira;
    }


    public function setContaIdMovFinanceira(int $p_conta_id_mov_financeira): void
    {
        $this->conta_id_mov_financeira = $p_conta_id_mov_financeira;
    }
    public function getContaIdMovFinanceira(): int
    {
        return $this->conta_id_mov_financeira;
    }


    public function setTipoMovimentacaoIdMovFinanceira(int | null $p_tipo_movimentacao_id_mov_financeira): void
    {
        $this->tipo_movimentacao_id_mov_financeira = $p_tipo_movimentacao_id_mov_financeira;
    }
    public function getTipoMovimentacaoIdMovFinanceira(): int | null
    {
        return $this->tipo_movimentacao_id_mov_financeira;
    }


    public function setCategoriaDespesaIdMovFinanceira(int | null $p_categoria_despesa_id_mov_financeira): void
    {
        $this->categoria_despesa_id_mov_financeira = $p_categoria_despesa_id_mov_financeira;
    }
    public function getCategoriaDespesaIdMovFinanceira(): int | null
    {
        return $this->categoria_despesa_id_mov_financeira;
    }

    public function setFonteReceitaIdMovFinanceira(int | null $p_fonte_receita_id_mov_financeira): void
    {
        $this->fonte_receita_id_mov_financeira = $p_fonte_receita_id_mov_financeira;
    }
    public function getFonteReceitaIdMovFinanceira(): int | null
    {
        return $this->fonte_receita_id_mov_financeira;
    }

    public function setPacienteIdMovFinanceira(int | null $p_paciente_id_mov_financeira): void
    {
        $this->paciente_id_mov_financeira = $p_paciente_id_mov_financeira;
    }
    public function getPacienteIdMovFinanceira(): int| null
    {
        return $this->paciente_id_mov_financeira;
    }

    public function setPessoaIdMovFinanceira(int | null $p_pessoa_id_mov_financeira): void
    {
        $this->pessoa_id_mov_financeira = $p_pessoa_id_mov_financeira;
    }
    public function getPessoaIdMovFinanceira(): int | null
    {
        return $this->pessoa_id_mov_financeira;
    }

    public function setDescricaoMovFinanceira(string $p_descricao_mov_financeira): void
    {
        $this->descricao_mov_financeira = $p_descricao_mov_financeira;
    }
    public function getDescricaoMovFinanceira(): string
    {
        return $this->descricao_mov_financeira;
    }


    public function setValorMovFinanceira(int $p_valor_mov_financeira): void
    {
        $this->valor_mov_financeira = $p_valor_mov_financeira;
    }
    public function getValorMovFinanceira(): int
    {
        return $this->valor_mov_financeira;
    }


    public function setValorDescontoMovFinanceira(int $p_valor_desconto_plano_financeiro): void
    {
        $this->valor_desconto_plano_financeiro = $p_valor_desconto_plano_financeiro;
    }
    public function getValorDescontoMovFinanceira(): int
    {
        return $this->valor_desconto_plano_financeiro;
    }

    public function setValorLiquidoMovFinanceira(int $p_valor_liquido_mov_financeira): void
    {
        $this->valor_liquido_plano_financeiro = $p_valor_liquido_mov_financeira;
    }
    public function getValorLiquidoMovFinanceira(): int
    {
        return $this->valor_liquido_plano_financeiro;
    }


    public function setDataEmissaoMovFinanceira(string $p_data_emissao_mov_financeira): void
    {
        $this->data_emissao_mov_financeira = $p_data_emissao_mov_financeira;
    }
    public function getDataEmissaoMovFinanceira(): string
    {
        return $this->data_emissao_mov_financeira;
    }

    public function setDataEmissaoInicialMovFinanceira(string | null $p_data_emissao_inicial_mov_financeira): void
    {
        $this->data_emissao_inicial_mov_financeira = $p_data_emissao_inicial_mov_financeira;
    }
    public function getDataEmissaoInicialMovFinanceira(): string | null
    {
        return $this->data_emissao_inicial_mov_financeira;
    }

    public function setDataEmissaoFinalMovFinanceira(string | null $p_data_emissao_final_mov_financeira): void
    {
        $this->data_emissao_final_mov_financeira = $p_data_emissao_final_mov_financeira;
    }
    public function getDataEmissaoFinalMovFinanceira(): string | null
    {
        return $this->data_emissao_final_mov_financeira;
    }


    public function setDataVencimentoMovFinanceira(string $p_data_vencimento_mov_financeira): void
    {
        $this->data_vencimento_mov_financeira = $p_data_vencimento_mov_financeira;
    }
    public function getDataVencimentoMovFinanceira(): string
    {
        return $this->data_vencimento_mov_financeira;
    }

    public function setStatusPagIdMovFinanceira(int | null $p_status_pag_id_mov_financeira): void
    {
        $this->status_pag_id_mov_financeira = $p_status_pag_id_mov_financeira;
    }
    public function getStatusPagIdMovFinanceira(): int | null
    {
        return $this->status_pag_id_mov_financeira;
    }




    public function setUsuarioPagamentoIdMovFinanceira(int | null $p_usuario_pagamento_id_mov_financeira): void
    {
        $this->usuario_pagamento_id_mov_financeira = $p_usuario_pagamento_id_mov_financeira;
    }
    public function getUsuarioPagamentoIdMovFinanceira(): int | null
    {
        return $this->usuario_pagamento_id_mov_financeira;
    }

    public function setFormaPagamentoIdMovFinanceira(int | null $p_forma_pagamento_id_mov_financeira): void
    {
        $this->forma_pagamento_id_mov_financeira = $p_forma_pagamento_id_mov_financeira;
    }
    public function getFormaPagamentoIdMovFinanceira(): int | null
    {
        return $this->forma_pagamento_id_mov_financeira;
    }

    public function setDataPagamentoMovFinanceira(string | null $p_data_pagamento_mov_financeira): void
    {
        $this->data_pagamento_mov_financeira = $p_data_pagamento_mov_financeira;
    }
    public function getDataPagamentoMovFinanceira(): string | null
    {
        return $this->data_pagamento_mov_financeira;
    }

    



    public function setUsuarioEstornoIdMovFinanceira(int | null $p_usuario_estorno_id_mov_financeira): void
    {
        $this->usuario_estorno_id_mov_financeira = $p_usuario_estorno_id_mov_financeira;
    }
    public function getUsuarioEstornoIdMovFinanceira(): int | null
    {
        return $this->usuario_estorno_id_mov_financeira;
    }

    public function setDataEstornoMovFinanceira(string | null $p_data_estorno_mov_financeira): void
    {
        $this->data_estorno_mov_financeira = $p_data_estorno_mov_financeira;
    }
    public function getDataEstornoMovFinanceira(): string | null
    {
        return $this->data_estorno_mov_financeira;
    }

    public function setMotivoEstornoMovFinanceira(string | null $p_motivo_estorno_mov_financeira): void
    {
        $this->motivo_estorno_mov_financeira = $p_motivo_estorno_mov_financeira;
    }
    public function getMotivoEstornoMovFinanceira(): string | null
    {
        return $this->motivo_estorno_mov_financeira;
    }





    public function setUsuarioCancelamentoIdMovFinanceira(int | null $p_usuario_cancelamento_id_mov_financeira): void
    {
        $this->usuario_cancelamento_id_mov_financeira = $p_usuario_cancelamento_id_mov_financeira;
    }
    public function getUsuarioCancelamentoIdMovFinanceira(): int | null
    {
        return $this->usuario_cancelamento_id_mov_financeira;
    }

    public function setDataCancelamentoMovFinanceira(string | null $p_data_cancelamento_mov_financeira): void
    {
        $this->data_cancelamento_mov_financeira = $p_data_cancelamento_mov_financeira;
    }
    public function getDataCancelamentoMovFinanceira(): string | null
    {
        return $this->data_cancelamento_mov_financeira;
    }

    public function setMotivoCancelamentoMovFinanceira(string | null $p_motivo_cancelamento_mov_financeira): void
    {
        $this->motivo_cancelamento_mov_financeira = $p_motivo_cancelamento_mov_financeira;
    }
    public function getMotivoCancelamentoMovFinanceira(): string | null
    {
        return $this->motivo_cancelamento_mov_financeira;
    }




    
    public function setConciliacaoMovFinanceira(int | null $p_conciliacao_mov_financeira): void
    {
        $this->conciliacao_mov_financeira = $p_conciliacao_mov_financeira;
    }
    public function getConciliacaoMovFinanceira(): int | null
    {
        return $this->conciliacao_mov_financeira;
    }


    public function setUsuarioConciliacaoIdMovFinanceira(int | null $p_usuario_conciliacao_id_mov_financeira): void
    {
        $this->usuario_conciliacao_id_mov_financeira = $p_usuario_conciliacao_id_mov_financeira;
    }
    public function getUsuarioConciliacaoIdMovFinanceira(): int | null
    {
        return $this->usuario_conciliacao_id_mov_financeira;
    }
}
