<div class="modal fade" id="baixa_mov_financeira" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- CABEÇALHO NEUTRO: bg-dark -->
            <div class="modal-header bg-light">
                <h4 class="modal-title"><i class="fas fa-check-double mr-2"></i> Dar Baixa em Movimentação Financeira</h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formBaixaMovFin" method="POST">
                <div class="modal-body">

                    <!-- Input oculto com o ID da movimentação -->
                    <input type="hidden" name="id_baixa_mov_financeira" id="id_baixa_mov_financeira">

                    <!-- RESUMO SOMENTE LEITURA (INFORMATIVO) - Borda e destaques neutros -->
                    <div class="callout callout-info bg-light border-secondary mb-4 shadow-sm">
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Descrição da Movimentação</small>
                                <span id="baixa_descricao_mov_financeira" class="h5 font-weight-bold text-dark">-</span>
                            </div>
                            <div class="col-md-4 mb-3">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Valor</small>
                                <span id="baixa_valor_mov_financeira" class="h5 font-weight-bold text-dark">-</span>
                            </div>

                            <div class="col-md-4">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Tipo</small>
                                <span id="baixa_tipo_mov_financeira" class="badge px-2 py-1" style="font-size: 0.85rem;">-</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Vencimento</small>
                                <span id="baixa_vencimento_mov_financeira" class="font-weight-bold text-secondary" style="font-size: 0.95rem;">-</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Status</small>
                                <span id="baixa_status_mov_financeira" class="font-weight-bold text-secondary" style="font-size: 0.95rem;">-</span>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Paciente</small>
                                <span id="baixa_paciente_mov_financeira" class="font-weight-bold text-dark" style="font-size: 0.9rem;">-</span>
                            </div>
                            <div class="col-md-4 mt-2">
                                <small class="text-muted text-uppercase d-block font-weight-bold">Pessoa / Fornecedor</small>
                                <span id="baixa_pessoa_mov_financeira" class="font-weight-bold text-dark" style="font-size: 0.9rem;">-</span>
                            </div>
                        </div>
                    </div>

                    <hr class="my-3">

                    <!-- CAMPOS DE PREENCHIMENTO DA BAIXA -->
                    <div class="row">
                        <!-- DATA DA BAIXA -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted">Data da Baixa (Hoje)</label>
                                <div class="form-control bg-light d-flex align-items-center font-weight-bold text-dark">
                                    <i class="far fa-calendar-alt mr-2 text-muted"></i>
                                    <span id="data_pagamento_exibicao">-</span>
                                </div>
                            </div>
                        </div>

                        <!-- FORMA DE PAGAMENTO -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="forma_pagamento_id_mov_financeira">Forma de Pagamento <span class="text-danger">*</span></label>
                                <select class="form-control select2 obg" name="forma_pagamento_id_mov_financeira" id="forma_pagamento_id_mov_financeira" style="width: 100%;">
                                    <option value="">Selecione...</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <!-- BOTÃO PRINCIPAL DE AÇÃO: btn-primary (Azul padrão corporativo/ação) -->
                    <button type="button" class="btn btn-primary px-4 font-weight-bold" id="btn_confirmar_baixa" onclick="ConfirmarBaixaMovFinanceira('formBaixaMovFin')">
                        <i class="fas fa-check-circle mr-1"></i> Confirmar Baixa
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>