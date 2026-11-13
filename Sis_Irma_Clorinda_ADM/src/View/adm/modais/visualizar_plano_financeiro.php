<div class="modal fade" id="visualizar_plano_financeiro" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header bg-light">
        <h5 class="modal-title font-weight-bold">
          <i class="fas fa-chart-line text-info mr-1"></i> Detalhes do Plano Financeiro #<span id="vis_plano_id"></span>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <!-- Indicadores / KPIs -->
        <div class="row text-center mb-3">
          <div class="col-md-3">
            <div class="border rounded p-2 bg-light">
              <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Valor Total</small>
              <span class="h5 font-weight-bold text-dark" id="vis_plano_valor_total">R$ 0,00</span>
            </div>
          </div>
          <div class="col-md-3">
            <div class="border rounded p-2 bg-light">
              <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Total Pago</small>
              <span class="h5 font-weight-bold text-success" id="vis_plano_total_pago">R$ 0,00</span>
            </div>
          </div>
          <div class="col-md-3">
            <div class="border rounded p-2 bg-light">
              <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Saldo Devedor</small>
              <span class="h5 font-weight-bold text-danger" id="vis_plano_saldo_devedor">R$ 0,00</span>
            </div>
          </div>
          <div class="col-md-3">
            <div class="border rounded p-2 bg-light">
              <small class="text-muted d-block text-uppercase font-weight-bold" style="font-size: 0.7rem;">Situação</small>
              <span id="vis_plano_status_badge" class="badge badge-info px-2 py-1 mt-1">-</span>
            </div>
          </div>
        </div>

        <!-- Informações Gerais do Plano -->
        <div class="card p-3 border mb-0">
          <h6 class="font-weight-bold text-secondary mb-3 border-bottom pb-2">
            <i class="fas fa-info-circle mr-1"></i> Dados Cadastrais
          </h6>
          <div class="row">
            <div class="col-md-6 mb-2">
              <span class="text-muted d-block">Paciente:</span>
              <strong id="vis_plano_paciente">-</strong>
            </div>
            <div class="col-md-6 mb-2">
              <span class="text-muted d-block">Descrição:</span>
              <strong id="vis_plano_descricao">-</strong>
            </div>
            <div class="col-md-6 mb-2">
              <span class="text-muted d-block">Data de Início:</span>
              <strong id="vis_plano_data_inicio">-</strong>
            </div>
            <div class="col-md-6 mb-2">
              <span class="text-muted d-block">Resumo de Parcelas:</span>
              <strong id="vis_plano_resumo_parcelas">-</strong>
            </div>
          </div>

          <!-- Rastreabilidade de Renegociação / Histórico -->
          <div id="vis_plano_alerta_historico" class="alert alert-warning mt-3 mb-0" style="display: none;">
            <i class="fas fa-history mr-1"></i> <span id="vis_plano_texto_historico"></span>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
      </div>
    </div>
  </div>
</div>