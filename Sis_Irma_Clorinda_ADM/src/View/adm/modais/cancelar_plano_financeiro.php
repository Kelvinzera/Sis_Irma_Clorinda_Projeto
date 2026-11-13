<div class="modal fade" id="cancelar_plano_financeiro" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      <div class="modal-header bg-secondary text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-ban mr-2"></i> Cancelar Plano Financeiro</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form id="formCancelarPlano" >
        <div class="modal-body">
          <input type="" id="canc_id_plano_financeiro" name="id_plano_financeiro">
          <input type="" id="canc_paciente_id_plano_financeiro" name="paciente_id_plano_financeiro">

          <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-1"></i> Esta ação irá cancelar apenas as parcelas <strong>em aberto / vencidas</strong> deste plano.
          </div>

          <div class="card bg-light mb-3">
            <div class="card-body py-2">
              <div class="row">
                <div class="col-md-6">
                  <small class="text-muted d-block">Paciente</small>
                  <strong id="canc_lbl_paciente">-</strong>
                </div>
                <div class="col-md-3">
                  <small class="text-muted d-block">Parcelas Afetadas</small>
                  <span class="badge badge-secondary" id="canc_lbl_qtd_parcelas">0</span>
                </div>
                <div class="col-md-3">
                  <small class="text-muted d-block">Saldo Cancelado</small>
                  <span class="text-danger font-weight-bold" id="canc_lbl_saldo_devedor">R$ 0,00</span>
                </div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Motivo do Cancelamento</label>
            <textarea class="form-control obg" id="canc_motivo_cancelamento" rows="3" placeholder="Informe o motivo da descontinuação do plano..." ></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Voltar</button>
          <button type="button" onclick="ConfirmarCancelamentoPlanoFinanceiro('formCancelarPlano')" class="btn btn-secondary font-weight-bold" id="btnSalvarCancelamento">
            <i class="fas fa-ban mr-1"></i> Confirmar Cancelamento
          </button>
        </div>
      </form>
    </div>
  </div>
</div>