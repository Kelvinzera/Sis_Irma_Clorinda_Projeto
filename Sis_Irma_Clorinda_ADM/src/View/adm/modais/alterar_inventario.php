<div class="modal fade" id="alterar_inventario">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar alimento: <span id="nome_alimento_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <form id="formAltInventario" method="POST">

                    <input type="" name="id_alterar_item_geral" id="id_alterar_item_geral">


                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nome do Item</label>
                                    <input type="text" onkeyup="VerificarNomeInventario('formAltInventario')" class="form-control" name="alterar_nome_item_geral" id="alterar_nome_item_geral" >
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label>Quantidade do item</label>
                                    <input type="number" onkeyup="qtdMinima('alterar_qtd_item_geral','btn_alterar')"  class="form-control" name="alterar_qtd_item_geral" id="alterar_qtd_item_geral" >
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Unid. Medida (ID)</label>
                                    <select class="form-control select2" name="alterar_und_medida_id_item_geral" id="alterar_und_medida_id_item_geral" style="width: 100%;">
                                        <option value="">Selecione...</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Valor referência</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">R$</span>
                                        </div>
                                        <input oninput="mascaraDinheiro(this)" class="form-control" name="alterar_valor_referencia_item_geral" id="alterar_valor_referencia_item_geral">
                                    </div>
                                    <small class="text-muted">Valor médio/aproximado do item.</small>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Descrição</label>
                                    <textarea class="form-control" name="alterar_descricao_item_geral" id="alterar_descricao_item_geral" rows="2"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>


                </form>

            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-warning">Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_alterar" id="btn_alterar_item_geral" onclick="AlterarInventario('formAltInventario')">Gravar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->