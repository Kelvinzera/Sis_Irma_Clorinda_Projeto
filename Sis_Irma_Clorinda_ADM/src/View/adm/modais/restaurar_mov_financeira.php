<div class="modal fade" id="restaurar_mov_financeira" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h4 class="modal-title"><i class="fas fa-undo mr-2"></i> Restaurar Movimentação Financeira</h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formRestaurarMovFin" method="POST">
                <div class="modal-body">

                    <!-- Input oculto com o ID da movimentação -->
                    <input type="hidden" name="id_restaurar_mov_financeira" id="id_restaurar_mov_financeira">

                    <!-- RESUMO SOMENTE LEITURA (INFORMATIVO) -->
                    <div class="callout callout-info bg-light border-info mb-4 shadow-sm">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Descrição da Movimentação</small>
                                <span id="restaurar_descricao_mov_financeira" class="h5 font-weight-bold text-dark">-</span>
                            </div>
                            <div class="col-md-4 mb-3">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Valor</small>
                                <span id="restaurar_valor_mov_financeira" class="h5 font-weight-bold text-info">-</span>
                            </div>

                            <div class="col-md-6 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Paciente</small>
                                <span id="restaurar_paciente_mov_financeira" class="font-weight-bold text-dark" style="font-size: 0.9rem;">-</span>
                            </div>
                            <div class="col-md-6 mt-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Pessoa / Fornecedor</small>
                                <span id="restaurar_pessoa_mov_financeira" class="font-weight-bold text-dark" style="font-size: 0.9rem;">-</span>
                            </div>

                            <div class="col-md-4">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Tipo</small>
                                <span id="restaurar_tipo_mov_financeira" class="badge px-2 py-1" style="font-size: 0.85rem;">-</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Motivo do Cancelamento</small>
                                <span id="restaurar_motivo_cancelamento_mov_financeira" class="font-weight-bold text-secondary" style="font-size: 0.95rem;">-</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Data do Cancelamento</small>
                                <span id="restaurar_data_cancelamento_mov_financeira" class="font-weight-bold text-secondary" style="font-size: 0.95rem;">-</span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-3">

                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <span>Essa ação vai limpar os dados de cancelamento e reabrir o título como <strong>Em Aberto</strong>.</span>
                    </div>

                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-info px-4" id="btn_confirmar_restaurar" onclick="ConfirmarRestaurarMovFinanceira('formRestaurarMovFin')">
                        <i class="fas fa-undo mr-1"></i> Confirmar Restauração
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>