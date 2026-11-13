<div class="modal fade" id="modal_evento_cancelar" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-danger shadow">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Cancelar Evento
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <p class="text-muted small mb-3">
                    O evento não será excluído do banco de dados, mas ficará marcado como <strong>Cancelado</strong> e não contará mais como presença.
                </p>

                <div class="form-group">
                    <label>Motivo do cancelamento <span class="text-danger">*</span></label>
                    <select id="cancel_motivo" class="form-control">
                        <option value="">Selecione o motivo...</option>
                    </select>
                </div>

                <!-- Só aparece se for evento de série -->
                <div id="cancel_escopo_bloco" class="d-none mt-4 border-top pt-3">
                    <label class="d-block mb-2">Aplica-se a:</label>
                    <div class="custom-control custom-radio mb-1">
                        <input type="radio" id="cancel_escopo_este" name="cancel_escopo" class="custom-control-input" value="1" checked>
                        <label class="custom-control-label" for="cancel_escopo_este">
                            Somente este evento
                        </label>
                    </div>
                    <div class="custom-control custom-radio">
                        <input type="radio" id="cancel_escopo_seguintes" name="cancel_escopo" class="custom-control-input" value="2">
                        <label class="custom-control-label" for="cancel_escopo_seguintes">
                            Este e os seguintes <br>
                            <small class="text-muted">As ocorrências futuras desta série também serão canceladas.</small>
                        </label>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Voltar</button>
                <button type="button" class="btn btn-danger" id="btn_confirmar_cancelamento" onclick="ConfirmarCancelamentoEvento()">
                    <i class="fas fa-ban mr-1"></i> Confirmar Cancelamento
                </button>
            </div>

        </div>
    </div>
</div>