<div class="modal fade" id="alterar_entrada_medicamento">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar informações do lote de medicamento</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="alterar_formEntradaMedicamento">
                <div class="modal-body">

                    <input type="hidden" id="alterar_id_estoque_medicamento" name="alterar_id_estoque_medicamento">
                    <input type="hidden" id="alterar_id_medicamento" name="alterar_id_medicamento">

                    <!-- CARD PADRÃO -->
                    <div class="card card-outline card-primary mb-3">
                        <div class="card-body py-3">
                            <div class="row align-items-center">
                                <div class="col-md-7">
                                    <small class="text-muted d-block mb-1">Medicamento vinculado</small>
                                    <div>
                                        <i class="fas fa-pills text-primary mr-1"></i>
                                        <span id="alterar_nome_medicamento_composto" class="font-weight-bold"></span>
                                    </div>
                                    <small class="text-muted d-block" id="alterar_composicao_medicamento"></small>
                                </div>

                                <div class="col-md-5 mt-2 mt-md-0">
                                    <div class="border-left pl-3">
                                        <small class="text-muted d-block mb-1">Tipo de Entrada</small>
                                        <div class="font-weight-bold" id="alterar_tipo_entrada_texto">—</div>
                                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">Origem do lote não editável.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- AVISO DE CONSUMO -->
                    <div class="alert alert-warning py-2" id="alterar_aviso_consumo" style="display: none;">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <span id="alterar_texto_aviso_consumo"></span>
                    </div>

                    <!-- DATAS EM CIMA (Lado a Lado) -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="alterar_data_fabricacao_medicamento">Data de fabricação <span class="text-danger">*</span></label>
                            <input type="date" class="form-control obg" id="alterar_data_fabricacao_medicamento" name="alterar_data_fabricacao_medicamento" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="alterar_data_vencimento_medicamento">Data de vencimento <span class="text-danger">*</span></label>
                            <input type="date" class="form-control obg" id="alterar_data_vencimento_medicamento" name="alterar_data_vencimento_medicamento" required>
                        </div>
                    </div>

                    <!-- LOTE E CAMPO DINÂMICO EMBAIXO (Lado a Lado) -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="alterar_lote_identificacao_medicamento">Identificação do Lote <span class="text-danger">*</span></label>
                            <input type="text" class="form-control obg" id="alterar_lote_identificacao_medicamento" name="alterar_lote_identificacao_medicamento" required>
                        </div>

                        <!-- Container dos campos dinâmicos (ocupa a direita) -->
                        <div class="col-md-6">

                            <div class="form-group mb-0" id="alterar_box_mov_financeira" style="display: none;">
                                <label for="alterar_id_movimentacao_financeira_medicamento">Vínculo Financeiro (Título/NF) <span class="text-danger">*</span></label>
                                <select class="form-control" id="alterar_id_movimentacao_financeira_medicamento" name="alterar_id_movimentacao_financeira_medicamento">
                                    <option value="">Selecione...</option>
                                </select>
                            </div>

                            <div class="form-group mb-0" id="alterar_box_paciente" style="display: none;">
                                <label for="alterar_id_paciente_medicamento">Paciente destinado</label>
                                <select class="form-control" id="alterar_id_paciente_medicamento" name="alterar_id_paciente_medicamento">
                                    <option value="">Selecione...</option>
                                </select>
                            </div>

                            <div class="form-group mb-0" id="alterar_box_valor_patrimonial" style="display: none;">
                                <label for="alterar_valor_total_estimado_medicamento">Valor total estimado (R$)</label>
                                <input type="text" oninput="mascaraDinheiro(this)" class="form-control" id="alterar_valor_total_estimado_medicamento" name="alterar_valor_total_estimado_medicamento" placeholder="0,00">
                            </div>

                        </div>
                    </div>

                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="alterar_btn_gravar_entrada_medicamento" onclick="AlterarEntradaMedicamento('alterar_formEntradaMedicamento')">
                        <i class="fas fa-save mr-1"></i> Gravar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>