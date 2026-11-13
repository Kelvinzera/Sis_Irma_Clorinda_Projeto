<div class="modal fade" id="alterar_plano_financeiro" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl" role="document">
    <div class="modal-content">
      
      <div class="modal-header bg-light">
        <h5 class="modal-title font-weight-bold">
          <i class="fas fa-edit text-warning mr-1"></i> Alterar Plano Financeiro #<span id="alterar_id_plano_financeiro_label"></span>
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form id="form_alterar_plano_financeiro">
        <input type="hidden" id="alterar_id_plano_financeiro" name="alterar_id_plano_financeiro">

        <div class="modal-body">
          <!-- Bloco Informativo: Paciente e Descrição em SPAN (Leitura) -->
          <div class="card p-3 bg-light border mb-3">
            <div class="row">
              <div class="col-md-6 border-right">
                <small class="text-muted d-block text-uppercase font-weight-bold">Paciente</small>
                <span id="alt_plano_paciente_span" class="h6 font-weight-bold text-dark">-</span>
              </div>
              <div class="col-md-6">
                <small class="text-muted d-block text-uppercase font-weight-bold">Descrição do Plano</small>
                <span id="alterar_descricao_plano_financeiro" class="h6 font-weight-bold text-dark">-</span>
              </div>
            </div>
          </div>

          <!-- Configurações e Vínculos -->
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold">Conta Bancária (C/C)</label>
              <select class="form-control" id="alterar_conta_id_plano_financeiro" name="alterar_conta_id_plano_financeiro">
                <!-- Opções via JS -->
              </select>
            </div>

            <div class="col-md-6 form-group">
              <label class="font-weight-bold">Tipo de Movimento</label>
              <select class="form-control obg" name="alterar_tipo_id_plano_financeiro" id="alterar_tipo_id_plano_financeiro" 
              onchange="aplicarRegraAcolhimentoSolidario('alterar_tipo_id_plano_financeiro', 'alterar_percentual_plano_financeiro'); verificarTipoAcolhimentoAlterar();">
              </select>
            </div>
          </div>

          <!-- Datas e Parcelamento -->
          <div class="row">
            <div id="div_alterar_input_pessoa" class="col-md-4 form-group">
              <label class="font-weight-bold">Vincular Pessoa/Fornecedor?</label>
              <select class="form-control" name="alterar_pessoa_id_plano_financeiro" id="alterar_pessoa_id_plano_financeiro">
              </select>
            </div>

            <div class="col-md-4 form-group">
              <label class="font-weight-bold">Data de vencimento <span class="text-danger">*</span></label>
              <input class="form-control" id="alterar_data_inicio_plano_financeiro" name="alterar_data_inicio_plano_financeiro" required>
            </div>

            <div class="col-md-4 form-group">
              <label class="font-weight-bold">Qtd. de Parcelas <span class="text-danger">*</span></label>
              <input type="number" min="1" class="form-control" id="alterar_qtd_parcela_plano_financeiro" name="alterar_qtd_parcela_plano_financeiro" required>
            </div>
          </div>

          <!-- Alerta de Data Fim Recalculada -->
          <div class="alert alert-info py-2 mb-3" style="font-size: 0.85rem;">
            <i class="fas fa-info-circle mr-1"></i> Alterando a <strong>Data de Início</strong>, a data de término e os vencimentos das parcelas serão recalculados automaticamente pela API.
          </div>

          <!-- Bloco de Valores -->
          <div class="card p-3 border bg-light mb-0 calculo-desconto-container">
            <div class="row">
              <div class="col-md-3 form-group mb-0">
                <label class="font-weight-bold" id="alterar_label_valor_bruto">Valor Bruto (R$)</label>
                <input type="text" oninput="mascaraDinheiro(this)" onblur="CalcularDescontoPorBruto(this); AtualizarResumoPlano()" class="form-control mascara-moeda campo-bruto" id="alterar_valor_plano_financeiro" name="alterar_valor_plano_financeiro" placeholder="0,00">
              </div>

              <div class="col-md-3 form-group mb-0" id="alterar_div_desconto_valor">
                <label class="font-weight-bold">Desconto (R$)</label>
                <input type="text" oninput="mascaraDinheiro(this)" onblur="CalcularDescontoPorValor(this); AtualizarResumoPlano()" class="form-control mascara-moeda campo-desconto-valor" id="alterar_desconto_plano_financeiro" name="alterar_desconto_plano_financeiro" placeholder="0,00">
              </div>

              <div class="col-md-3 form-group mb-0" id="alterar_div_desconto_perc">
                <label class="font-weight-bold">Desconto (%)</label>
                <div class="input-group">
                  <input type="number" step="0.01" class="form-control campo-desconto-porcentagem" id="alterar_percentual_plano_financeiro" name="alterar_percentual_plano_financeiro" placeholder="0">
                  <div class="input-group-append">
                    <span class="input-group-text">%</span>
                  </div>
                </div>
              </div>
              <div class="col-md-3 form-group mb-0" id="alterar_div_valor_liquido">
                <label class="font-weight-bold">Valor Líquido (R$)</label>
                <input type="text" oninput="mascaraDinheiro(this)" class="form-control mascara-moeda campo-liquido" id="alterar_valor_liq_plano_financeiro" name="alterar_valor_liq_plano_financeiro" placeholder="0,00" readonly>
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="button" onclick="AlterarPlanoFinanceiroCompleto('form_alterar_plano_financeiro')" class="btn btn-warning">
            <i class="fas fa-save mr-1"></i> Salvar Alterações
          </button>
        </div>
      </form>

    </div>
  </div>
</div>