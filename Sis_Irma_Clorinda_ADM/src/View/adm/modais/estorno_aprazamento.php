<!-- Modal Estorno de Aprazamento -->
<div class="modal fade" id="estorno_aprazamento">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fas fa-undo mr-2"></i>Estornar Administração</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="estorno_id_aprazamento">
                <input type="hidden" id="estorno_id_receita_item">

                <div class="card card-outline card-secondary mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <!-- LADO ESQUERDO: Paciente, Medicamento, Composição e Lote -->
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1" id="estorno_paciente"></small>
                                <div class="mb-1">
                                    <i class="fas fa-pills text-primary mr-1"></i>
                                    <span id="estorno_medicamento" class="font-weight-bold"></span>
                                </div>
                                <!-- Composição do medicamento -->
                                <small class="text-muted d-block" id="estorno_composicao" style="min-height: 16px;"></small>
                                <!-- Lote que será devolvido -->
                                <small class="text-muted d-block mt-1" id="estorno_lotes"></small>
                            </div>
                            <!-- LADO DIREITO: Data do Estorno -->
                            <div class="col-md-6 text-right mt-3 mt-md-0">
                                <small class="text-muted d-block">Data do Estorno</small>
                                <div class="font-weight-bold" id="estorno_data_acao">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info py-2 mb-3">
                    <i class="fas fa-info-circle mr-1"></i>
                    A quantidade será devolvida ao estoque e o histórico de administração será mantido para rastreabilidade.
                </div>

                <div class="card card-outline card-secondary mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <label class="text-muted mb-1" for="estorno_motivo_id">
                                    Motivo do Estorno <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="estorno_motivo_id" onchange="AoSelecionarMotivoEstorno()">
                                    <option value="">Selecione...</option>
                                </select>
                                <div class="invalid-feedback">Selecione o motivo.</div>
                            </div>

                            <div class="col-md-6 mt-2 mt-md-0" id="estorno_div_descricao_motivo" style="display:none;">
                                <div class="border-left pl-3">
                                    <div class="text-muted small mb-1">Descrição</div>
                                    <div class="justificativa-desc">
                                        <i class="fas fa-info-circle mr-1 text-info"></i>
                                        <span id="estorno_motivo_descricao"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label for="estorno_observacao">Observação (Opcional)</label>
                    <textarea class="form-control" id="estorno_observacao" rows="2"></textarea>
                </div>
            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-info" id="estorno_btn_confirmar" onclick="ConfirmarEstorno()">
                    <i class="fas fa-undo mr-1"></i> Confirmar Estorno
                </button>
            </div>
        </div>
    </div>
</div>