<div class="modal fade" id="modal_visualizar_aprazamento" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fas fa-eye text-info mr-1"></i> Detalhes do Aprazamento
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <!-- CARD DE STATUS -->
                <div class="card card-outline mb-3" id="vis_card_status">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1">Horário Previsto (Grade)</small>
                                <div class="font-weight-bold" id="vis_data_calc">—</div>
                            </div>
                            <div class="col-md-6 mt-2 mt-md-0 border-left">
                                <small class="text-muted d-block mb-1">Status da Dose</small>
                                <span class="badge" id="vis_badge_status">—</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD DE DADOS DA ADMINISTRAÇÃO -->
                <div class="card card-outline card-primary mb-3">
                    <div class="card-body py-3">
                        <div class="row">
                            <div class="col-md-6 form-group mb-md-0">
                                <label class="text-muted mb-1">Data/Hora da Administração Real</label>
                                <div class="font-weight-bold" id="vis_data_real">—</div>
                            </div>
                            <div class="col-md-3 form-group mb-md-0">
                                <label class="text-muted mb-1">Dose Administrada</label>
                                <div class="font-weight-bold" id="vis_dose_real">—</div>
                            </div>
                            <div class="col-md-3 form-group mb-md-0">
                                <label class="text-muted mb-1">Responsável</label>
                                <div class="font-weight-bold" id="vis_usuario_adm">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD DE JUSTIFICATIVA (Só aparece se houver) -->
                <div class="card card-outline card-warning mb-3" id="vis_card_justificativa" style="display: none;">
                    <div class="card-body py-3">
                        <label class="text-muted mb-1">Justificativa (Fora do Horário)</label>
                        <div class="font-weight-bold text-dark" id="vis_justificativa">—</div>
                    </div>
                </div>

                <!-- CARD DE OBSERVAÇÃO (Só aparece se houver) -->
                <div class="card card-outline card-secondary mb-3" id="vis_card_obs" style="display: none;">
                    <div class="card-body py-3">
                        <label class="text-muted mb-1">Observação</label>
                        <div class="text-dark" id="vis_obs">—</div>
                    </div>
                </div>

                <!-- CARD DE ESTORNO / NÃO ADMINISTRAÇÃO (Só aparece se houver) -->
                <div class="card card-outline card-danger mb-3" id="vis_card_estorno" style="display: none;">
                    <div class="card-body py-3">
                        <div class="row">
                            <div class="col-md-12 mb-2">
                                <label class="text-muted mb-1">Status Especial</label>
                                <div class="font-weight-bold text-danger" id="vis_status_especial">—</div>
                            </div>
                            <div class="col-md-6" id="vis_box_motivo">
                                <label class="text-muted mb-1">Motivo</label>
                                <div class="text-dark" id="vis_motivo">—</div>
                            </div>
                            <div class="col-md-6" id="vis_box_estorno">
                                <label class="text-muted mb-1">Estornado por</label>
                                <div class="text-dark" id="vis_usuario_estorno">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD DE LOTES UTILIZADOS -->
                <div class="card card-outline card-info mb-0" id="vis_card_lotes" style="display: none;">
                    <div class="card-body py-3">
                        <label class="text-muted mb-2">Lotes Utilizados (FEFO)</label>
                        <div id="vis_lista_lotes"></div>
                    </div>
                </div>

            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>