<div class="modal fade" id="cancelar_mov_financeira" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            
            <!-- HEADER: MUDADO PARA DANGER (VERMELHO) -->
            <div class="modal-header bg-danger text-white">
                <h4 class="modal-title">
                    <i class="fas fa-ban mr-2"></i> Cancelamento de Movimentação Financeira
                </h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formCancelamentoMovFin" method="POST">
                <div class="modal-body">

                    <!-- Input oculto com o ID da movimentação -->
                    <input type="hidden" name="id_cancelamento_mov_financeira" id="id_cancelamento_mov_financeira">

                    <!-- RESUMO SOMENTE LEITURA (CALLOUT EM TONE DANGER) -->
                    <div class="callout callout-danger bg-light border-danger mb-4 shadow-sm">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Descrição da Movimentação</small>
                                <span id="cancelamento_descricao_mov_financeira" class="h5 font-weight-bold text-dark">-</span>
                            </div>
                            <div class="col-md-4 mb-3">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Valor</small>
                                <span id="cancelamento_valor_mov_financeira" class="h5 font-weight-bold text-danger">-</span>
                            </div>

                            <div class="col-md-4 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Tipo</small>
                                <span id="cancelamento_tipo_mov_financeira" class="badge px-2 py-1" style="font-size: 0.85rem;">-</span>
                            </div>
                            <div class="col-md-4 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Vencimento</small>
                                <span id="cancelamento_vencimento_mov_financeira" class="font-weight-bold text-secondary" style="font-size: 0.95rem;">-</span>
                            </div>
                            <div class="col-md-4 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Status Atual</small>
                                <span id="cancelamento_status_mov_financeira" class="font-weight-bold text-secondary" style="font-size: 0.95rem;">-</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Paciente</small>
                                <span id="cancelamento_paciente_mov_financeira" class="font-weight-bold text-dark" style="font-size: 0.9rem;">-</span>
                            </div>
                            <div class="col-md-6 mt-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Pessoa / Fornecedor</small>
                                <span id="cancelamento_pessoa_mov_financeira" class="font-weight-bold text-dark" style="font-size: 0.9rem;">-</span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-3">

                    <!-- CAMPOS DE PREENCHIMENTO DO CANCELAMENTO -->
                    <div class="row">
                        <!-- DATA DO CANCELAMENTO -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-muted">Data do Cancelamento</label>
                                <div class="form-control bg-light d-flex align-items-center font-weight-bold text-danger">
                                    <i class="far fa-calendar-alt mr-2"></i>
                                    <span id="data_cancelamento_exibicao">-</span>
                                </div>
                            </div>
                        </div>

                        <!-- MOTIVO DO CANCELAMENTO (TEXTAREA) -->
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="motivo_cancelamento_mov_financeira">Motivo do Cancelamento <span class="text-danger">*</span></label>
                                <textarea class="form-control obg" name="motivo_cancelamento_mov_financeira" id="motivo_cancelamento_mov_financeira" rows="3" placeholder="Descreva o motivo do cancelamento..." style="resize: none;"></textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- FOOTER COM BOTÃO PERIGO -->
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Sair
                    </button>
                    <button type="button" class="btn btn-danger px-4" id="btn_confirmar_cancelamento" onclick="ConfirmarCancelamentoMovFinanceira('formCancelamentoMovFin')">
                        <i class="fas fa-ban mr-1"></i> Confirmar Cancelamento
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>