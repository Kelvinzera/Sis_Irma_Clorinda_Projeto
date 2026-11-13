<div class="modal fade" id="alterar_mov_financeira" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title font-weight-bold"><i class="fas fa-edit mr-2"></i> Alterar Movimentação Financeira</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="form_alterar_mov_financeira" method="POST">
                <div class="modal-body">
                    <!-- Inputs Ocultos -->
                    <input type="hidden" name="id_alterar_mov_financeira" id="id_alterar_mov_financeira">
                    <input type="hidden" name="alterar_valor_mov_financeira" id="alterar_valor_mov_financeira">
                    <input type="hidden" name="alterar_paciente_id_mov_financeira" id="alterar_paciente_id_mov_financeira">

                    <!-- Resumo Informativo (Somente Leitura) -->
                    <div class="card bg-light mb-4">
                        <div class="card-body py-2">
                            <div class="row">
                                <div class="col-md-8">
                                    <small class="text-muted d-block">Paciente Vinculado</small>
                                    <strong id="alterar_lbl_paciente_nome">-</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block">Valor Original</small>
                                    <span class="text-primary font-weight-bold" id="alterar_lbl_valor_span" style="font-size: 1.1rem;">R$ 0,00</span>
                                </div>
                            </div>

                            <!--para quando for mov de plano, pois não haverá alteração aqui-->
                            <div class="row mt-2 d-none" id="alterar_info_plano_container">
                                <div class="col-md-8">
                                    <small class="text-muted d-block">Tipo de Movimento</small>
                                    <strong id="alterar_lbl_tipo_span">-</strong>
                                </div>
                                <div class="col-md-4">
                                    <small class="text-muted d-block" id="alterar_lbl_categoria_titulo">Categoria</small>
                                    <strong id="alterar_lbl_categoria_span">-</strong>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Campos Editáveis -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="font-weight-bold">Descrição</label>
                                <input type="text" class="form-control obg" name="alterar_descricao_mov_financeira" id="alterar_descricao_mov_financeira" placeholder="Ex: Referente a...">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Conta Bancária (C/C)</label>
                                <select class="form-control obg" name="alterar_conta_id_mov_financeira" id="alterar_conta_id_mov_financeira"></select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold">Data Vencimento</label>
                                <input class="form-control obg" name="alterar_data_vencimento_mov_financeira" id="alterar_data_vencimento_mov_financeira">
                            </div>
                        </div>
                    </div>

                    <div class="row condicional-container" id="alterar_row_tipo_editavel">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold">Tipo de Movimento</label>
                                <select class="form-control obg" name="alterar_tipo_id_mov_financeira" id="alterar_tipo_id_mov_financeira" onchange="AlternarTipo('alterar_tipo_id_mov_financeira','alterar_div_fonte','alterar_div_categoria')"></select>
                            </div>
                        </div>

                        <!-- Fonte da Receita -->
                        <div class="col-md-8" id="alterar_div_fonte">
                            <div class="form-group">
                                <label class="font-weight-bold">Fonte da Receita</label>
                                <select class="form-control" name="alterar_categoria_receita_id_mov_financeira" id="alterar_categoria_receita_id_mov_financeira">
                                    <option value="">Selecione a fonte...</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-8" id="alterar_div_categoria" style="display:none;">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Categoria da Despesa</label>
                                        <select class="form-control" name="alterar_categoria_despesa_id_mov_financeira" id="alterar_categoria_despesa_id_mov_financeira">
                                            <option value="">Selecione a categoria...</option>
                                        </select>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- Pessoa / Fornecedor -->
                    <div class="row mt-2">
                        <div class="col-md-12">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold">Pessoa / Fornecedor</label>
                                <select class="form-control" name="alterar_pessoa_id_mov_financeira" id="alterar_pessoa_id_mov_financeira">
                                    <option value="">Selecione...</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Cancelar
                    </button>
                    <button type="button" class="btn btn-warning font-weight-bold text-dark" id="btn_confirmar_alterar" onclick="AlterarMovFinanceira('form_alterar_mov_financeira')">
                        <i class="fas fa-check-circle mr-1"></i> Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>