<div class="modal fade" id="modal_evento_presenca" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content shadow">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-clipboard-check mr-2"></i> Registrar Presença</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body bg-light">

                <p class="text-muted small mb-3">
                    Por padrão, todos os pacientes abaixo estão <strong>Presentes</strong>.
                    Clique no "X" para mover quem <strong>faltou</strong> para a lista da direita.
                </p>

                <div class="row">
                    <!-- Presentes -->
                    <div class="col-md-6">
                        <div class="card border-success h-100 shadow-sm">
                            <div class="card-header bg-success text-white py-2 font-weight-bold">
                                <i class="fas fa-check-circle mr-1"></i> Presentes (<span id="pres_qtd_presentes">0</span>)
                            </div>
                            <div class="card-body p-2" id="lista_presentes" style="max-height: 400px; overflow-y: auto;">
                                <!-- Linhas geradas via JS -->
                            </div>
                        </div>
                    </div>

                    <!-- Faltas -->
                    <div class="col-md-6">
                        <div class="card border-danger h-100 shadow-sm">
                            <div class="card-header bg-danger text-white py-2 font-weight-bold">
                                <i class="fas fa-times-circle mr-1"></i> Faltas (<span id="pres_qtd_faltas">0</span>)
                            </div>
                            <div class="card-body p-2" id="lista_faltas" style="max-height: 400px; overflow-y: auto;">
                                <!-- Linhas geradas via JS -->
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-info" id="btn_salvar_presenca" onclick="SalvarPresencaEvento()">
                    <i class="fas fa-save mr-1"></i> Confirmar Chamada
                </button>
            </div>
        </div>
    </div>
</div>