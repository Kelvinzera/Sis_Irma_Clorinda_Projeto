<div class="modal fade" id="restaurar_plano_financeiro" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title font-weight-bold"><i class="fas fa-undo mr-2"></i> Restaurar Plano Financeiro</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
      </div>
      <form id="formRestaurarPlano">
        <div class="modal-body">
          <input type="" id="rest_id_plano_financeiro">
          <input type="" id="rest_paciente_id_plano_financeiro">

          <div class="alert alert-info py-2 mb-3"><i class="fas fa-info-circle mr-1"></i> As parcelas anteriormente canceladas serão reativadas para cobrança.</div>

          <div class="card bg-light mb-3">
            <div class="card-body py-2">
              <small class="text-muted d-block">Paciente</small>
              <strong id="rest_lbl_paciente">-</strong>
              <small class="text-muted d-block mt-2">Plano</small>
              <span id="rest_lbl_descricao" class="font-weight-bold text-secondary">-</span>
            </div>
          </div>

        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-dismiss="modal">Voltar</button>
          <button type="button" onclick="ConfirmarRestaurarPlanoFinanceiro('formRestaurarPlano')" class="btn btn-outline-success font-weight-bold" id="btnSalvarRestauracao">
            <i class="fas fa-undo mr-1"></i> Confirmar Restauração</button>
        </div>
      </form>
    </div>
  </div>
</div>