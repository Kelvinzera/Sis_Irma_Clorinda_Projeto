<div class="modal fade" id="estornar_mov_financeira" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header bg-secondary text-white">
                <h4 class="modal-title">
                    <i class="fas fa-undo mr-2"></i> Estorno de Movimentação Financeira
                </h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formEstornoMovFin" method="POST">
                <div class="modal-body">

                    <!-- Input oculto com o ID da movimentação -->
                    <input type="hidden" name="id_estorno_mov_financeira" id="id_estorno_mov_financeira">

                    <!-- CALLOUT -->
                    <div class="callout callout-secondary bg-light border-secondary mb-4 shadow-sm">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Descrição da Movimentação</small>
                                <span id="estorno_descricao_mov_financeira" class="h5 font-weight-bold text-dark">-</span>
                            </div>
                            <div class="col-md-4 mb-3">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Valor</small>
                                <span id="estorno_valor_mov_financeira" class="h5 font-weight-bold text-secondary">-</span>
                            </div>

                            <div class="col-md-4 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Tipo</small>
                                <span id="estorno_tipo_mov_financeira" class="badge px-2 py-1" style="font-size: 0.85rem;">-</span>
                            </div>
                            <div class="col-md-4 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Data do Pagamento</small>
                                <span id="estorno_data_pagamento_mov_financeira" class="font-weight-bold text-secondary" style="font-size: 0.95rem;">-</span>
                            </div>
                            <div class="col-md-4 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Status Atual</small>
                                <span id="estorno_status_mov_financeira" class="font-weight-bold text-secondary" style="font-size: 0.95rem;">-</span>
                            </div>
                            <div class="col-md-6 mb-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Paciente</small>
                                <span id="estorno_paciente_mov_financeira" class="font-weight-bold text-dark" style="font-size: 0.9rem;">-</span>
                            </div>
                            <div class="col-md-6 mt-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Pessoa / Fornecedor</small>
                                <span id="estorno_pessoa_mov_financeira" class="font-weight-bold text-dark" style="font-size: 0.9rem;">-</span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-3">

                    <!-- CAMPOS DE PREENCHIMENTO DO ESTORNO -->
                    <div class="row">
                        <!-- DATA DO ESTORNO -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="text-muted">Data do Estorno</label>
                                <!-- DATA DO ESTORNO (box de leitura) -->
                                <div class="form-control bg-light d-flex align-items-center font-weight-bold text-secondary">
                                    <i class="far fa-calendar-alt mr-2"></i>
                                    <span id="data_estorno_exibicao">-</span>
                                </div>
                                <!-- Hidden real, existente no HTML (correção do bug da modal de cancelamento) -->
                                <input type="hidden" name="data_estorno_mov_financeira" id="data_estorno_mov_financeira">
                            </div>
                        </div>

                        <!-- MOTIVO DO ESTORNO (TEXTAREA) -->
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="motivo_estorno_mov_financeira">Motivo do Estorno <span class="text-danger">*</span></label>
                                <textarea class="form-control obg" name="motivo_estorno_mov_financeira" id="motivo_estorno_mov_financeira" rows="3" placeholder="Descreva o motivo do estorno..." style="resize: none;"></textarea>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- FOOTER COM BOTÃO WARNING -->
                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Sair
                    </button>
                    <!-- BOTÃO -->
                    <button type="button" class="btn btn-secondary px-4" id="btn_confirmar_estorno" onclick="ConfirmarEstornoMovFinanceira('formEstornoMovFin')">
                        <i class="fas fa-undo mr-1"></i> Confirmar Estorno
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>