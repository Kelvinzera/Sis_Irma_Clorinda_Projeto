<div class="modal fade" id="modal_evento_detalhe" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content border-0 shadow">

            <div class="modal-header bg-light border-bottom-0 pb-0">
                <div class="w-100">
                    <h4 class="modal-title font-weight-bold mb-2" id="det_evento_titulo">Detalhe do Evento</h4>
                    <div class="d-flex flex-wrap align-items-center mb-2">

                        <span id="det_evento_badge_status" class="badge badge-pill px-3 py-1 mr-2 shadow-sm"></span>
                        <span id="det_evento_badge_tipo" class="text-muted small mr-3 font-weight-bold text-uppercase"></span>

                    </div>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body pt-0">

                <!-- Grid de Informações Básicas -->
                <div class="row bg-light rounded p-3 mb-4 mx-0 shadow-sm border">
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size:.7rem">Início</small>
                        <span class="text-dark" id="det_evento_inicio">—</span>
                    </div>
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size:.7rem">Fim</small>
                        <span class="text-dark" id="det_evento_fim">—</span>
                    </div>
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size:.7rem">Local</small>
                        <span class="text-dark" id="det_evento_local">—</span>
                    </div>
                    <div class="col-md-3 mb-2">
                        <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size:.7rem">Criado por</small>
                        <span class="text-dark" id="det_evento_criado_por">—</span>
                    </div>
                </div>

                <!-- Observações -->
                <div class="mb-4" id="det_evento_obs_linha">
                    <small class="text-muted font-weight-bold text-uppercase" style="font-size:.75rem">Observações</small>
                    <div class="p-2 bg-light border rounded mt-1 text-muted font-italic" id="det_evento_obs">—</div>
                </div>

                <!-- Cancelamento -->
                <div class="mb-4 d-none" id="det_evento_cancel_linha">
                    <div class="alert alert-danger shadow-sm mb-0">
                        <h6 class="font-weight-bold mb-1"><i class="fas fa-ban mr-1"></i> Evento Cancelado</h6>
                        <div class="small" id="det_evento_cancel_motivo">—</div>
                        <div class="small text-muted mt-1" id="det_evento_cancel_meta"></div>
                    </div>
                </div>

                <!-- Pacientes e Equipe -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6 class="text-info font-weight-bold border-bottom pb-1 mb-2">
                            <i class="fas fa-user-injured mr-1"></i> Pacientes
                        </h6>
                        <div class="row text-muted font-weight-bold mb-1 px-2" style="font-size: .75rem;">
                            <div class="col-8">Nome do Paciente</div>
                            <div class="col-4 text-center">Presença</div>
                        </div>
                        <div id="det_evento_pacientes" class="pl-1"></div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <h6 class="text-info font-weight-bold border-bottom pb-1 mb-2">
                            <i class="fas fa-user-md mr-1"></i> Equipe
                        </h6>
                        <div class="text-muted font-weight-bold mb-1 px-2" style="font-size: .75rem;">
                            Nome / Função
                        </div>
                        <div id="det_evento_pessoas" class="pl-1"></div>
                    </div>

                </div>


                <!-- Série -->
                <div id="det_evento_serie_bloco" class="d-none mt-2">
                    <div class="alert alert-light border shadow-sm py-2 px-3 mb-0 text-dark d-flex align-items-center">
                        <i class="fas fa-sync-alt text-info mr-2 fa-lg"></i>
                        <span class="badge badge-info mr-2">Recorrente</span>
                        <span id="det_evento_serie_info" class="small font-weight-bold"></span>
                    </div>
                </div>


            </div>

            <div class="modal-footer border-top-0 bg-light">
                <button type="button" class="btn btn-outline-info mr-auto d-none" id="det_btn_presenca"
                    onclick="AbrirModalPresencaDoDetalhe()">
                    <i class="fas fa-clipboard-check mr-1"></i> Registrar Presença
                </button>
                <button type="button" class="btn btn-outline-danger d-none" id="det_btn_cancelar"
                    onclick="AbrirModalCancelarDoDetalhe()">
                    <i class="fas fa-ban mr-1"></i> Cancelar
                </button>
                <button type="button" class="btn btn-primary d-none" id="det_btn_editar"
                    onclick="AbrirEdicaoDoDetalhe()">
                    <i class="fas fa-edit mr-1"></i> Editar
                </button>
                <button type="button" class="btn btn-default border" data-dismiss="modal">Fechar</button>
            </div>

        </div>
    </div>
</div>