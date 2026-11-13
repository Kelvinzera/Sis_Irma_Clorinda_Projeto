<div class="modal fade" id="alterar_plano_financeiro_restrito" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      
      <div class="modal-header bg-light">
        <h5 class="modal-title font-weight-bold">
          <i class="fas fa-edit text-warning mr-1"></i> Editar Plano Parcial #<span id="alt_rest_plano_id_label"></span>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form id="form_alterar_plano_financeiro_restrito">
        <input type="hidden" id="alt_rest_plano_id" name="id_plano_financeiro">

        <div class="modal-body">
          

          <!-- Bloco Informativo: Paciente e Descrição -->
          <div class="card p-3 bg-light border mb-3">
            <div class="row">
              <div class="col-md-6 border-right">
                <small class="text-muted d-block text-uppercase font-weight-bold">Paciente</small>
                <span id="alt_rest_plano_paciente_span" class="h6 font-weight-bold text-dark">-</span>
              </div>
              <div class="col-md-6">
                <small class="text-muted d-block text-uppercase font-weight-bold">Descrição do Plano</small>
                <span id="alt_rest_plano_descricao_span" class="h6 font-weight-bold text-dark">-</span>
              </div>
            </div>
          </div>

          <!-- Campos Editáveis -->
          <div class="row">
            <div class="col-md-5 form-group">
              <label class="font-weight-bold">Conta Bancária (C/C)</label>
              <select class="form-control" id="alterar_conta_id_plano_financeiro_restrito" name="alterar_conta_id_plano_financeiro_restrito">
                <!-- Opções via JS -->
              </select>
            </div>

            <div class="col-md-4 form-group">
              <label class="font-weight-bold">Pessoa/Fornecedor</label>
              <select class="form-control" id="alterar_pessoa_id_plano_financeiro_restrito" name="alterar_pessoa_id_plano_financeiro_restrito">
                <!-- Opções via JS -->
              </select>
            </div>

            <div class="col-md-3 form-group">
              <label class="font-weight-bold">Próxima data de vencimento <span class="text-danger">*</span></label>
              <input class="form-control" id="alterar_data_inicio_plano_financeiro_restrito" name="alterar_data_inicio_plano_financeiro_restrito" required>
            </div>
          </div>

          <!-- Alerta -->
          <div class="alert alert-warning py-2 mb-3" style="font-size: 0.85rem;">
            <i class="fas fa-exclamation-triangle mr-1"></i> 
            Alterações na <strong>data de vencimento</strong> serão cascateadas <strong>apenas para as parcelas vencidas e em aberto.</strong>.
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-warning" onclick="AlterarPlanoFinanceiroRestrito('form_alterar_plano_financeiro_restrito')">
            <i class="fas fa-save mr-1"></i> Aplicar Alterações
          </button>
        </div>
      </form>

    </div>
  </div>
</div>