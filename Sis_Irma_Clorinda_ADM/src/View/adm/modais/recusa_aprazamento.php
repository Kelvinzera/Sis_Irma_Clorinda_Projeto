<div class="modal fade" id="recusa_aprazamento">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Dose não administrada</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="recusa_id_aprazamento">
                <input type="hidden" id="recusa_id_receita_item">

                <div class="card card-outline card-secondary mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">

                            <!-- LADO ESQUERDO: Paciente, Medicamento e Composição -->
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1" id="recusa_paciente"></small>
                                <div class="mb-1">
                                    <i class="fas fa-pills text-primary mr-1"></i>
                                    <span id="recusa_medicamento" class="font-weight-bold"></span>
                                </div>
                                <!-- COMPOSIÇÃO AQUI -->
                                <small class="text-muted d-block" id="recusa_composicao"></small>
                            </div>

                            <!-- LADO DIREITO: Data da Ação Empurrada para a Direita -->
                            <div class="col-md-6 text-right mt-3 mt-md-0">
                                <small class="text-muted d-block">Data da Ação</small>
                                <div class="font-weight-bold" id="recusa_data_acao">—</div>
                                <!-- Badge e textos removidos conforme solicitado -->
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card card-outline card-secondary mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">

                            <div class="col-md-6">
                                <label class="text-muted mb-1" for="recusa_motivo_id">
                                    Motivo <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" id="recusa_motivo_id" onchange="AoSelecionarMotivoNaoAdministrar()">
                                    <option value="">Selecione...</option>
                                </select>
                                <div class="invalid-feedback">Selecione o motivo.</div>
                            </div>

                            <div class="col-md-6 mt-2 mt-md-0" id="recusa_div_descricao_motivo" style="display:none;">
                                <div class="border-left pl-3">
                                    <div class="text-muted small mb-1">Descrição</div>
                                    <div class="justificativa-desc">
                                        <i class="fas fa-info-circle mr-1 text-info"></i>
                                        <span id="recusa_motivo_descricao"></span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label for="recusa_observacao">Observação <span class="text-danger" id="recusa_obs_obrigatoria" style="display:none;">*</span></label>
                    <textarea class="form-control" id="recusa_observacao" rows="2" oninput="$(this).removeClass('is-invalid')"></textarea>
                    <div class="invalid-feedback">Descreva o motivo na observação.</div>
                </div>
            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-secondary" id="recusa_btn_confirmar" onclick="ConfirmarNaoAdministrar()">
                    <i class="fas fa-check mr-1"></i> Confirmar
                </button>
            </div>
        </div>
    </div>
</div>