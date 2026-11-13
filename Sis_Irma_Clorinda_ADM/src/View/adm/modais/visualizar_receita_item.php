<div class="modal fade" id="visualizar_receita_item" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <i class="fas fa-file-medical-alt text-primary mr-1"></i> Detalhes do Plano
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <!-- CARD DO PACIENTE E MEDICAMENTO -->
                <div class="card card-outline card-primary mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <small class="text-muted d-block mb-1" id="vr_paciente_receita">—</small>
                                <div>
                                    <i class="fas fa-pills text-primary mr-1"></i>
                                    <span id="vr_medicamento" class="font-weight-bold" style="font-size: 1.1rem;">—</span>
                                </div>
                                <small class="text-muted d-block" id="vr_composicao">—</small>
                            </div>
                            <div class="col-md-4 mt-2 mt-md-0 border-left">
                                <small class="text-muted d-block mb-1">Tipo de Aprazamento</small>
                                <div class="font-weight-bold mb-1" id="vr_tipo_descricao">—</div>
                                <div id="vr_badge_status">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ALERTA DE SUSPENSÃO -->
                <div class="alert alert-warning py-2 mb-3" id="vr_alerta_suspensao" style="display: none;">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <span id="vr_texto_suspensao">—</span>
                </div>

                <!-- CARD DE ANDAMENTO -->
                <div class="card card-outline card-info mb-3">
                    <div class="card-body py-3">
                        <label class="text-muted mb-2"><i class="fas fa-chart-pie mr-1"></i> Andamento do Tratamento</label>
                        <div class="row text-center mb-2">
                            <div class="col-3 border-right">
                                <div class="font-weight-bold text-success" id="vr_and_adm" style="font-size: 1.2rem;">0</div>
                                <small class="text-muted">Administradas</small>
                            </div>
                            <div class="col-3 border-right">
                                <div class="font-weight-bold text-info" id="vr_and_pend" style="font-size: 1.2rem;">0</div>
                                <small class="text-muted">Pendentes</small>
                            </div>
                            <div class="col-3 border-right">
                                <div class="font-weight-bold text-warning" id="vr_and_atrasadas" style="font-size: 1.2rem;">0</div>
                                <small class="text-muted">Atrasadas</small>
                            </div>
                            <div class="col-3">
                                <div class="font-weight-bold text-secondary" id="vr_and_total" style="font-size: 1.2rem;">0</div>
                                <small class="text-muted">Total Previsto</small>
                            </div>
                        </div>



                        <!--VOLUME ADMINISTRADO E FALTANTE-->
                        <div class="mt-3 border-top pt-2" id="vr_container_quantidade" style="display: none;">

                        </div>




                        <div class="row mt-2" id="vr_box_proxima" style="display: none;">
                            <div class="col-12">
                                <small class="text-muted d-block">Próxima dose prevista</small>
                                <strong class="text-primary" id="vr_proxima_dose">—</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- CARD DE REGRAS DA PRESCRIÇÃO -->
                <div class="card card-outline card-secondary mb-3">
                    <div class="card-body py-3">
                        <label class="text-muted mb-2"><i class="fas fa-clipboard-list mr-1"></i> Informações da Prescrição</label>
                        <div class="row">
                            <div class="col-md-4 form-group mb-2">
                                <small class="text-muted d-block">Dose Prescrita</small>
                                <div class="font-weight-bold" id="vr_dose">—</div>
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <small class="text-muted d-block">Data de Início</small>
                                <div class="font-weight-bold" id="vr_data_inicio">—</div>
                            </div>
                            <div class="col-md-4 form-group mb-2">
                                <small class="text-muted d-block">Data de Fim (Previsão)</small>
                                <div class="font-weight-bold" id="vr_data_fim">—</div>
                            </div>

                            <!-- Grade / Fixo / Ataque -->
                            <div class="col-md-4 form-group mb-2 vr_campo_grade" style="display: none;">
                                <small class="text-muted d-block">Primeira Hora</small>
                                <div class="font-weight-bold" id="vr_primeira_hora">—</div>
                            </div>
                            <div class="col-md-4 form-group mb-2 vr_campo_grade" style="display: none;">
                                <small class="text-muted d-block">Intervalo</small>
                                <div class="font-weight-bold" id="vr_intervalo">—</div>
                            </div>
                            <div class="col-md-4 form-group mb-2 vr_campo_ataque" style="display: none;">
                                <small class="text-muted d-block">Dose de Ataque</small>
                                <div class="font-weight-bold text-danger" id="vr_dose_ataque">—</div>
                            </div>

                            <!-- SOS / ACM -->
                            <div class="col-md-4 form-group mb-2 vr_campo_sos" style="display: none;">
                                <small class="text-muted d-block">Intervalo Mínimo</small>
                                <div class="font-weight-bold" id="vr_intervalo_min">—</div>
                            </div>
                            <div class="col-md-4 form-group mb-2 vr_campo_sos" style="display: none;">
                                <small class="text-muted d-block">Máx. Doses / Dia</small>
                                <div class="font-weight-bold" id="vr_max_dia">—</div>
                            </div>

                            <!-- Volume em Período -->
                            <div class="col-md-4 form-group mb-2 vr_campo_volume" style="display: none;">
                                <small class="text-muted d-block">Duração da Infusão</small>
                                <div class="font-weight-bold" id="vr_duracao">—</div>
                            </div>

                            <!-- Critério de Uso (SOS/ACM) -->
                            <div class="col-md-8 form-group mb-0 vr_campo_sos" style="display: none;">
                                <small class="text-muted d-block">Critério / Indicação de Uso</small>
                                <div class="font-weight-bold text-dark" id="vr_criterio">—</div>
                            </div>
                        </div>

                        <!-- Horários Irregulares -->
                        <div id="vr_box_irregulares" style="display: none;" class="mt-2 border-top pt-2">
                            <small class="text-muted d-block mb-1">Horários Fixos do Dia</small>
                            <div id="vr_lista_irregulares" class="d-flex flex-wrap"></div>
                        </div>
                    </div>
                </div>

                <!-- CARD DE AUDITORIA -->
                <div class="d-flex justify-content-between align-items-center bg-light rounded px-3 py-2 text-muted small mt-3">
                    <div>
                        <i class="fas fa-user-plus mr-1 text-secondary"></i> Cadastrado por: <strong id="vr_user_cad">—</strong>
                    </div>
                    <div>
                        <i class="fas fa-user-edit mr-1 text-secondary"></i> Última alteração: <strong id="vr_user_alt">—</strong>
                    </div>
                </div>

            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>