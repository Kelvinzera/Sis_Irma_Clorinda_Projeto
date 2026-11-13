<div class="modal fade" id="alterar_alimento">
    <div class="modal-dialog">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar alimento: <span id="nome_alimento_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <form id="formAltAlimento" method="POST">

                    <input type="" name="id_alterar_alimento" id="id_alterar_alimento">


                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Nome do alimento</label>
                            <input type="text" onkeyup="VerificarNomeAlimento('formAltAlimento')" class="form-control" name="alterar_nome_alimento" id="alterar_nome_alimento" placeholder="Ex: Itaú Empresa, Cofre Interno" >
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Categoria</label>
                            <select class="form-control select2" name="alterar_categoria_alimento" id="alterar_categoria_alimento"  style="width: 100%;">
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Unidade de medida</label>
                            <select class="form-control select2" name="alterar_und_medida_alimento" id="alterar_und_medida_alimento"  style="width: 100%;">
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Valor de referência do produto</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">R$</span>
                                </div>
                                <input oninput="mascaraDinheiro(this)" class="form-control" name="alterar_valor_referencia_alimento" id="alterar_valor_referencia_alimento">
                            </div>
                            <small class="text-muted">Valor médio/referência do alimento cadastrado.</small>
                        </div>
                    </div>


                </form>

            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-warning">Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_alterar_alimento" id="btn_alterar_alimento" onclick="AlterarAlimento('formAltAlimento')">Gravar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->