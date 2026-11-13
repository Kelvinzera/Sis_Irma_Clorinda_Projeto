<div class="modal fade" id="alterar_medicamento">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar medicamento: <span id="nome_medicamento_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <form id="formAltMedicamento" method="POST">

                    <input type="" name="id_alterar_medicamento" id="id_alterar_medicamento">

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Nome do Medicamento</label>
                                    <input type="text" onkeyup="VerificarNomeMedicamento('formMedicamento')" class="form-control obg"
                                        name="alterar_nome_medicamento" id="alterar_nome_medicamento"
                                        placeholder="Ex: Escitalopram">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Unidade de estoque</label>
                                    <select class="form-control obg" name="alterar_id_und_estoque_medicamento" id="alterar_id_und_estoque_medicamento"
                                        style="width: 100%;" onchange="AtualizarRotuloComposicao(this)">
                                        <option value="">Unidade de estoque</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card card-body bg-light border p-3 my-3 rounded">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label mb-0 text-dark font-weight-bold">
                                    <i class="fas fa-vial text-primary mr-1"></i> Composição do Medicamento
                                </label>

                                <button type="button" class="btn btn-sm btn-outline-primary"
                                    onclick="AdicionarLinhaComposicao('containerComposicaoAlterar')">
                                    <i class="fas fa-plus"></i> Adicionar componente
                                </button>

                            </div>

                            <div class="row px-2 mb-1 d-none d-md-flex text-muted font-weight-bold">
                                <div class="col-md-6">Substância / Componente</div>
                                <div class="col-md-5">Concentração (Qtd / Medida)</div>
                                <div class="col-md-1 text-center">Ação</div>
                            </div>

                            <div id="containerComposicaoAlterar">

                            </div>



                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tipo/Classe</label>
                                    <select class="form-control" name="alterar_id_tipo_medicamento" id="alterar_id_tipo_medicamento" style="width: 100%;">
                                        <option value="">Tipo de medicamento</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Valor Referência</label>
                                    <input oninput="mascaraDinheiro(this)" type="text" class="form-control" name="alterar_valor_referencia_medicamento" id="alterar_valor_referencia_medicamento" placeholder="Ex: 10,00">
                                </div>
                            </div>
                        </div>



                        <div class="row condicional-container">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status Especial</label>
                                    <div class="d-flex align-items-center justify-content-center" style="height: calc(2.25rem + 2px);">
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="alterar_medicamento_controlado" onchange="ocultarDesocultarSelect('div_input_nivel_controle', this)">
                                            <label class="custom-control-label" for="alterar_medicamento_controlado">Medicamento controlado?</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div id="div_input_nivel_controle" style="display:none;">
                                    <div class="form-group">
                                        <label>Nível de controle</label>
                                        <select class="form-control" name="alterar_id_nivel_controle_medicamento" id="alterar_id_nivel_controle_medicamento" style="width: 100%;">
                                            <option value="">Buscar níveis de controle</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </form>

            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_alterar_medicamento" id="btn_alterar_medicamento" onclick="AlterarMedicamento('formAltMedicamento')">Gravar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->