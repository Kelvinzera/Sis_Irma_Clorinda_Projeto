<div class="modal fade" id="visualizar_mov_financeira" tabindex="-1" role="dialog" aria-labelledby="visualizar_mov_financeira_label" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="visualizar_mov_financeira_label">
          <i class="fas fa-eye mr-2"></i>Detalhes da Movimentação
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <div class="row">
          <div class="col-md-8">
            <small class="text-muted">Descrição</small>
            <p class="font-weight-bold mb-2" id="visualizar_descricao_mov_financeira">-</p>
          </div>
          <div class="col-md-4">
            <small class="text-muted">Status</small>
            <p class="mb-2"><span class="badge badge-secondary" id="visualizar_status_mov_financeira">-</span></p>
          </div>
        </div>

        <div class="row">
          <div class="col-md-4">
            <small class="text-muted">Tipo</small>
            <p class="mb-2" id="visualizar_tipo_movimentacao">-</p>
          </div>
          <div class="col-md-4">
            <small class="text-muted">Categoria</small>
            <p class="mb-2" id="visualizar_categoria_mov_financeira">-</p>
          </div>
          <div class="col-md-4">
            <small class="text-muted">Valor Líquido</small>
            <p class="font-weight-bold mb-2" id="visualizar_valor_mov_financeira">-</p>
          </div>
        </div>

        <hr>

        <div class="row">
          <div class="col-md-4">
            <small class="text-muted">Forma de Pagamento</small>
            <p class="mb-2" id="visualizar_forma_pagamento_mov_financeira">-</p>
          </div>
          <div class="col-md-4">
            <small class="text-muted">Conta</small>
            <p class="mb-2" id="visualizar_conta_mov_financeira">-</p>
          </div>
          <div class="col-md-4">
            <small class="text-muted">Centro de Custos</small>
            <p class="mb-2" id="visualizar_centro_custos_mov_financeira">-</p>
          </div>
        </div>

        <hr>

        <div class="row">
          <div class="col-md-3">
            <small class="text-muted">Emissão</small>
            <p class="mb-2" id="visualizar_data_emissao_mov_financeira">-</p>
          </div>
          <div class="col-md-3">
            <small class="text-muted">Vencimento</small>
            <p class="mb-2" id="visualizar_data_vencimento_mov_financeira">-</p>
          </div>
          <div class="col-md-3">
            <small class="text-muted">Pagamento</small>
            <p class="mb-2" id="visualizar_data_pagamento_mov_financeira">-</p>
          </div>
          <div class="col-md-3">
            <small class="text-muted">Estorno</small>
            <p class="mb-2" id="visualizar_data_estorno_mov_financeira">-</p>
          </div>
        </div>

        <div class="row" id="visualizar_bloco_cancelamento" style="display:none;">
          <div class="col-md-4">
            <small class="text-muted">Cancelamento</small>
            <p class="mb-2" id="visualizar_data_cancelamento_mov_financeira">-</p>
          </div>
          <div class="col-md-8">
            <small class="text-muted">Motivo do Cancelamento</small>
            <p class="mb-2" id="visualizar_motivo_cancelamento_mov_financeira">-</p>
          </div>
        </div>

        <div class="row" id="visualizar_bloco_estorno" style="display:none;">
          <div class="col-md-12">
            <small class="text-muted">Motivo do Estorno</small>
            <p class="mb-2" id="visualizar_motivo_estorno_mov_financeira">-</p>
          </div>
        </div>

        <hr>

        <div class="row">
          <div class="col-md-6" id="visualizar_linha_paciente" style="display:none;">
            <small class="text-muted">Paciente</small>
            <p class="mb-2" id="visualizar_paciente_mov_financeira">-</p>
          </div>
          <div class="col-md-6" id="visualizar_linha_pessoa" style="display:none;">
            <small class="text-muted">Pessoa</small>
            <p class="mb-2" id="visualizar_pessoa_mov_financeira">-</p>
          </div>
        </div>

        <div class="row">
          <div class="col-md-3">
            <small class="text-muted">Lançado por</small>
            <p class="mb-2" id="visualizar_usuario_lancamento_mov_financeira">-</p>
          </div>
          <div class="col-md-3" id="visualizar_linha_usuario_baixa" style="display:none;">
            <small class="text-muted">Baixado por</small>
            <p class="mb-2" id="visualizar_usuario_baixa_mov_financeira">-</p>
          </div>
          <div class="col-md-3" id="visualizar_linha_usuario_cancelamento" style="display:none;">
            <small class="text-muted">Cancelado por</small>
            <p class="mb-2" id="visualizar_usuario_cancelamento_mov_financeira">-</p>
          </div>
          <div class="col-md-3" id="visualizar_linha_usuario_estorno" style="display:none;">
            <small class="text-muted">Estornado por</small>
            <p class="mb-2" id="visualizar_usuario_estorno_mov_financeira">-</p>
          </div>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>