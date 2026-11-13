<!-- Modal Suspender Item do Receituário -->
<div class="modal fade" id="suspender_receita_item">
    <div class="modal-dialog modal-xl"> <!-- Mudei para XL para caber a descrição ao lado -->
        <div class="modal-content">

            <div class="modal-header">
                <h4 class="modal-title"><i class="fas fa-pause-circle text-warning mr-2"></i>Suspender Tratamento</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="suspender_id_receita_item">

                <div class="card card-outline card-secondary mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <!-- LADO ESQUERDO: Paciente, Medicamento e Composição -->
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1" id="suspender_paciente"></small>
                                <div class="mb-1">
                                    <i class="fas fa-pills text-primary mr-1"></i>
                                    <span id="suspender_medicamento" class="font-weight-bold"></span>
                                </div>
                                <small class="text-muted d-block" id="suspender_composicao" style="min-height: 16px;"></small>
                            </div>
                            <!-- LADO DIREITO: Data da Ação -->
                            <div class="col-md-6 text-right mt-3 mt-md-0">
                                <small class="text-muted d-block">Data da Suspensão</small>
                                <div class="font-weight-bold" id="suspender_data_acao">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-warning py-2 mb-3">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <strong>Atenção:</strong> As doses <strong>pendentes</strong> serão canceladas. As doses já administradas serão mantidas intactas no histórico.
                </div>

                <div class="card card-outline card-secondary mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">

                            <div class="col-md-6">
                                <label class="text-muted mb-1" for="suspender_motivo_id">
                                    Motivo da Suspensão <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="suspender_motivo_id" onchange="AoSelecionarMotivoSuspensao()">
                                    <option value="">Selecione...</option>
                                </select>
                                <div class="invalid-feedback">Selecione o motivo.</div>
                            </div>

                            <div class="col-md-6 mt-2 mt-md-0" id="suspender_div_descricao_motivo" style="display:none;">
                                <div class="border-left pl-3">
                                    <div class="text-muted small mb-1">Descrição</div>
                                    <div class="justificativa-desc">
                                        <i class="fas fa-info-circle mr-1 text-info"></i>
                                        <span id="suspender_motivo_descricao"></span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label for="suspender_observacao">Observação (Opcional)</label>
                    <textarea class="form-control" id="suspender_observacao" rows="2"></textarea>
                </div>
            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" id="suspender_btn_confirmar" onclick="ConfirmarSuspensaoReceitaItem()">
                    <i class="fas fa-pause mr-1"></i> Confirmar Suspensão
                </button>
            </div>
        </div>
    </div>
</div>