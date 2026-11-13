<div class="modal fade" id="renegociar_plano_financeiro" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-handshake mr-2"></i> Renegociar Plano Financeiro</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formRenegociarPlano">
                <div class="modal-body">
                    <!-- Campos Ocultos exigidos pela API -->
                    <input type="hidden" id="reneg_id_plano_antigo" name="id_plano_antigo">
                    <input type="hidden" id="reneg_paciente_id_plano_financeiro" name="paciente_id_plano_financeiro">
                    <input type="hidden" id="reneg_pessoa_id_mov_financeira" name="pessoa_id_mov_financeira">

                    <!-- Resumo Informativo (Somente Leitura) -->
                    <div class="card bg-light mb-3">
                        <div class="card-body py-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">Paciente</small>
                                    <strong id="reneg_lbl_paciente">-</strong>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Total Pago Anteriormente</small>
                                    <span class="text-success font-weight-bold" id="reneg_lbl_total_pago">R$ 0,00</span>
                                </div>
                                <div class="col-md-3">
                                    <small class="text-muted d-block">Saldo Devedor Restante</small>
                                    <span class="text-danger font-weight-bold" id="reneg_lbl_saldo_devedor">R$ 0,00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light mb-3">
                        <div class="card-body py-2">
                            <div class="col-md-12 form-group mb-0">
                                <small class="text-muted d-block font-weight-bold">Plano renegociado</small>
                                <strong class="font-weight-bold" id="reneg_descricao_plano_financeiro">-</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Formulário do Novo Plano -->
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Pessoa</label>
                            <select class="form-control" id="renegociar_pessoa_id_plano_financeiro" name="renegociar_pessoa_id_plano_financeiro" required>
                                <!-- Opções via JS -->
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="font-weight-bold">Tipo de Movimentação</label>
                            <!-- ADICIONADO: evento onchange para aplicar a regra -->
                            <select class="form-control" id="renegociar_tipo_id_plano_financeiro" name="renegociar_tipo_id_plano_financeiro" required onchange="aplicarRegraAcolhimentoSolidario('renegociar_tipo_id_plano_financeiro', 'reneg_percentual_plano_financeiro'); verificarTipoAcolhimentoRenegociar();">
                                <!-- Opções via JS -->
                            </select>
                        </div>
                    </div>
                    
                    <!-- Linha: Conta / Qtd Parcelas / Data Início -->
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold">Conta bancária</label>
                            <select class="form-control" id="renegociar_conta_id_plano_financeiro" name="renegociar_conta_id_plano_financeiro" required>
                                <!-- Opções via JS -->
                            </select>
                        </div>

                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold">Qtd. de Parcelas</label>
                            <input type="number" min="1" class="form-control" id="reneg_qtd_parcelas_plano_financeiro" name="reneg_qtd_parcelas_plano_financeiro" required>
                        </div>

                        <div class="col-md-4 form-group">
                            <label class="font-weight-bold">Data de Início / 1º Vencimento</label>
                            <input type="date" class="form-control" id="reneg_data_inicio_plano_financeiro" name="reneg_data_inicio_plano_financeiro" required>
                        </div>
                    </div>

                    <!-- Bloco de Valores -->
                    <div class="card p-3 border bg-light mb-3 calculo-desconto-container">
                        <div class="row">
                            <div class="col-md-3 form-group mb-0">
                                <!-- ADICIONADO: ID reneg_label_valor_bruto -->
                                <label class="font-weight-bold" id="reneg_label_valor_bruto">Valor Bruto (R$)</label>
                                <input type="text" oninput="mascaraDinheiro(this)" onblur="CalcularDescontoPorBruto(this)" class="form-control mascara-moeda campo-bruto" id="reneg_valor_total_plano_financeiro" name="reneg_valor_total_plano_financeiro" placeholder="0,00" required>
                            </div>

                            <!-- ADICIONADO: ID reneg_div_desconto_valor -->
                            <div class="col-md-3 form-group mb-0" id="reneg_div_desconto_valor">
                                <label class="font-weight-bold">Desconto (R$)</label>
                                <input type="text" oninput="mascaraDinheiro(this)" onblur="CalcularDescontoPorValor(this)" class="form-control mascara-moeda campo-desconto-valor" id="renegociacao_valor_desconto_plano_financeiro" name="reneg_valor_desconto_plano_financeiro" placeholder="0,00">
                            </div>

                            <!-- ADICIONADO: ID reneg_div_desconto_perc -->
                            <div class="col-md-3 form-group mb-0" id="reneg_div_desconto_perc">
                                <label class="font-weight-bold">Desconto (%)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" class="form-control campo-desconto-porcentagem" id="reneg_percentual_plano_financeiro" name="reneg_percentual_plano_financeiro" placeholder="0">
                                    <div class="input-group-append">
                                        <span class="input-group-text">%</span>
                                    </div>
                                </div>
                            </div>

                            <!-- ADICIONADO: ID reneg_div_valor_liquido -->
                            <div class="col-md-3 form-group mb-0" id="reneg_div_valor_liquido">
                                <label class="font-weight-bold">Valor Líquido (R$)</label>
                                <input type="text" class="form-control mascara-moeda campo-liquido" id="reneg_valor_liq_plano_financeiro" name="reneg_valor_liq_plano_financeiro" placeholder="0,00" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Alerta -->
                    <div class="alert alert-info py-2 mb-0" style="font-size: 0.85rem;">
                        <i class="fas fa-info-circle mr-1"></i> A <strong>data de término</strong> e os vencimentos das parcelas serão calculados automaticamente pela API, com base na data de Início e na quantidade de parcelas.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-warning font-weight-bold" id="btnSalvarRenegociacao" onclick="ConfirmarRenegociarPlanoFinanceiro('formRenegociarPlano')">
                        <i class="fas fa-check mr-1"></i> Confirmar Renegociação
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>