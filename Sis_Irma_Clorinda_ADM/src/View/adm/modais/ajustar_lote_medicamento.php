<div class="modal fade" id="modalAjustarLote">
    <div class="modal-dialog modal-lg"> <!-- Usei modal-lg para não ficar largo demais, mas pode ser xl -->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fas fa-balance-scale mr-2"></i> Ajustar Saldo do Lote</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formAjusteLote">
                <div class="modal-body">
                    <!-- Inputs ocultos -->
                    <input type="hidden" id="ajuste_id_lote">
                    <input type="hidden" id="ajuste_id_medicamento">

                    <!-- CARD DE INFORMAÇÕES (Igual ao de Baixa) -->
                    <div class="card card-outline card-primary mb-3">
                        <div class="card-body py-3">
                            <div class="row align-items-center">
                                <div class="col-md-7">
                                    <small class="text-muted d-block mb-1">Medicamento vinculado</small>
                                    <div>
                                        <i class="fas fa-pills text-primary mr-1"></i>
                                        <span id="ajuste_nome_medicamento" class="font-weight-bold"></span>
                                    </div>
                                    <small class="text-muted d-block" id="ajuste_composicao_medicamento"></small>
                                </div>
                                <div class="col-md-5 mt-2 mt-md-0">
                                    <div class="border-left pl-3">
                                        <small class="text-muted d-block">Lote selecionado</small>
                                        <div class="font-weight-bold" id="ajuste_lote_identificacao"></div>
                                        <span class="badge mt-1" id="ajuste_badge_status"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- INFORMAÇÕES DO LOTE E AJUSTE -->
                    <div class="row">
                        <!-- Linha 1: Saldo e Vencimento -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted mb-1">Saldo Atual</label>
                                <div class="form-control bg-light d-flex align-items-center font-weight-bold text-dark">
                                    <i class="fas fa-boxes mr-2 text-muted"></i>
                                    <span id="ajuste_saldo_atual">-</span> <span class="ml-1 text-sm" id="ajuste_und_medida"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted mb-1">Vencimento</label>
                                <div class="form-control bg-light d-flex align-items-center font-weight-bold text-dark">
                                    <i class="far fa-calendar-times mr-2 text-muted"></i>
                                    <span id="ajuste_data_vencimento">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Linha 2: Tipo e Quantidade lado a lado -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted mb-1">Tipo de Ajuste <span class="text-danger">*</span></label>
                                <select class="form-control obg" id="ajuste_tipo_movimentacao" onchange="CarregarJustificativasAjuste(this.value)" required>
                                    <option value="">Selecione...</option>
                                    <option value="150" id="opt_ajuste_entrada">Ajuste (Entrada)</option>
                                    <option value="231" id="opt_ajuste_saida">Ajuste (Saída)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted mb-1">Quantidade do Ajuste <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number" class="form-control obg" id="ajuste_qtd" min="0.001" step="any" required>
                                    <div class="input-group-append">
                                        <span class="input-group-text text-sm" id="ajuste_und_input">—</span>
                                    </div>
                                </div>
                                <small class="text-danger" id="ajuste_aviso_vencido" style="display:none;">
                                    <i class="fas fa-exclamation-triangle"></i> Lotes vencidos só permitem Ajuste de Saída.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- JUSTIFICATIVA (Estilo igual ao de baixa) -->
                    <div class="card card-outline card-warning mb-3" id="ajuste_div_justificativa" style="display:none;">
                        <div class="card-body py-3">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <label class="text-muted mb-1" for="ajuste_justificativa_id">
                                        Justificativa <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control obg" id="ajuste_justificativa_id" onchange="AoSelecionarJustificativaAjuste()">
                                        <option value="">Selecione o tipo primeiro...</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mt-2 mt-md-0" id="ajuste_div_descricao_justificativa" style="display:none;">
                                    <div class="border-left pl-3">
                                        <div class="text-muted small mb-1">Descrição</div>
                                        <div class="justificativa-desc">
                                            <i class="fas fa-info-circle mr-1 text-info"></i>
                                            <span id="ajuste_justificativa_descricao">Selecione a justificativa...</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- OBSERVAÇÃO -->
                    <div class="form-group">
                        <label for="ajuste_obs">Observação</label>
                        <textarea class="form-control" id="ajuste_obs" rows="2" placeholder="Opcional"></textarea>
                    </div>

                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" onclick="SalvarAjusteLote('formAjusteLote')">
                        <i class="fas fa-check mr-1"></i> Confirmar Ajuste
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>