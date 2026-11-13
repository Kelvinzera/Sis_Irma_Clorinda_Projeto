<div class="modal fade" id="baixa_aprazamento">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Registrar administração</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="baixa_formAprazamento">
                <div class="modal-body">
                    <input type="hidden" id="baixa_id_aprazamento">
                    <input type="hidden" id="baixa_id_receita_item">
                    <input type="hidden" id="baixa_id_medicamento">
                    <input type="hidden" id="baixa_qtd_administrada">

                    <select id="baixa_lote_id" style="display:none">
                        <option value="">Automático</option>
                    </select>


                    <div class="card card-outline card-primary mb-3" id="baixa_card_info">
                        <div class="card-body py-3">
                            <div class="row align-items-center">

                                <div class="col-md-7">
                                    <small class="text-muted d-block mb-1" id="baixa_paciente_referencia"></small>
                                    <div>
                                        <i class="fas fa-pills text-primary mr-1"></i>
                                        <span id="baixa_nome_medicamento" class="font-weight-bold"></span>
                                    </div>
                                    <small class="text-muted d-block" id="baixa_composicao"></small>
                                </div>

                                <div class="col-md-5 mt-2 mt-md-0">
                                    <div class="border-left pl-3">
                                        <small class="text-muted d-block" id="baixa_titulo_painel">Horário previsto</small>
                                        <div class="font-weight-bold" id="baixa_texto_previsto">—</div>
                                        <span class="badge mt-1" id="baixa_badge_horario"></span>
                                        <small class="text-muted d-block mt-1" id="baixa_detalhe_horario"></small>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>



                    <!-- LOTE: linha completa, somente leitura -->
                    <div class="form-group mb-3">
                        <label class="text-muted mb-1">
                            Lote <small>(selecionado automaticamente: vence primeiro)</small>
                        </label>
                        <div class="form-control bg-light d-flex align-items-center font-weight-bold text-dark">
                            <i class="fas fa-barcode mr-2 text-muted"></i>
                            <span id="baixa_lote_exibicao">-</span>
                        </div>
                    </div>

                    <div class="row">
                        <!-- DATA DA BAIXA -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted mb-1">Data da Baixa (Hoje)</label>
                                <div class="form-control bg-light d-flex align-items-center font-weight-bold text-dark">
                                    <i class="far fa-calendar-alt mr-2 text-muted"></i>
                                    <span id="baixa_data_hora_administracao">-</span>
                                </div>
                            </div>
                        </div>

                        <!-- DOSE: somente leitura -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="text-muted mb-1">Quantidade administrada</label>

                                <!-- somente leitura -->
                                <div id="baixa_qtd_leitura">
                                    <div class="form-control bg-light d-flex align-items-center font-weight-bold text-dark">
                                        <i class="fas fa-syringe mr-2 text-muted"></i>
                                        <span id="baixa_qtd_exibicao">-</span>
                                    </div>
                                </div>

                                <!-- editável: volume em período -->
                                <div id="baixa_qtd_editavel" style="display:none;">
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="baixa_qtd_digitada" min="0.001" step="any" oninput="AoDigitarVolumeBaixa()">
                                        <div class="input-group-append"><span class="input-group-text lbl-und-baixa">—</span></div>
                                    </div>
                                    <small class="text-muted" id="baixa_restante_texto"></small>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- CASCATA: só aparece para tipos com intervalo -->
                    <div class="form-group mb-3" id="baixa_div_cascata" style="display:none;">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="baixa_cascata">
                            <label class="custom-control-label" for="baixa_cascata">
                                Cascatear próximas doses
                                <small class="text-muted d-block">
                                    Desloca as doses futuras a partir do horário real desta administração, mantendo o intervalo do receituário.
                                </small>
                            </label>
                        </div>
                    </div>



                    <!-- JUSTIFICATIVA (aparece fora da tolerância) -->
                    <div class="card card-outline card-warning mb-3" id="baixa_div_justificativa" style="display:none;">
                        <div class="card-body py-3">
                            <div class="row align-items-center">

                                <div class="col-md-6">
                                    <label class="text-muted mb-1" for="baixa_justificativa_id">
                                        Justificativa <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control" id="baixa_justificativa_id" onchange="AoSelecionarJustificativaBaixa()">
                                        <option value="">Selecione...</option>
                                    </select>
                                    <div class="invalid-feedback">Selecione a justificativa da administração fora do horário.</div>
                                </div>

                                <div class="col-md-6 mt-2 mt-md-0" id="baixa_div_descricao_justificativa" style="display:none;">
                                    <div class="border-left pl-3">
                                        <div class="text-muted small mb-1">Descrição</div>
                                        <div class="justificativa-desc">
                                            <i class="fas fa-info-circle mr-1 text-info"></i>
                                            <span id="baixa_justificativa_descricao">Selecione a justificativa...</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                    <div class="form-group">
                        <label for="baixa_observacao">Observação</label>
                        <textarea class="form-control" id="baixa_observacao" rows="2"  oninput="$(this).removeClass('is-invalid')"></textarea>
                        <div class="invalid-feedback">Descreva o motivo na observação.</div>
                    </div>

                    <small class="text-muted d-block mb-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Se o lote exibido não cobrir a quantidade, o restante sai automaticamente do próximo lote que vence primeiro.
                    </small>

                    <div class="alert alert-danger py-2 mb-0" id="baixa_aviso_estoque" style="display: none;">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Estoque utilizável insuficiente para esta quantidade. Registre uma entrada de lote antes.
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" id="baixa_btn_confirmar" onclick="ConfirmarBaixaAprazamento('baixa_formAprazamento')">
                        <i class="fas fa-check mr-1"></i> Confirmar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>