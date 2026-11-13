<div class="modal fade" id="alterar_categoria_despesa">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar alimento: <span id="nome_alimento_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <form id="formAltCatDesp" method="POST">

                    <input type="" name="id_alterar_categoria_despesa" id="id_alterar_categoria_despesa">

                    <div class="card-body">
                        <div class="row  mb-4">

                            <div class="col-md-6">

                                <div class="border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">

                                    <div class="form-group">
                                        <label>Alocação</label>
                                        <select onkeyup="VerificarNomeCategoriaDespesa('formAltCatDesp'); gerenciarLabel('alterar_categoria_despesa_id_categoria_despesa', 'alterar_label_nome_categoria')" class="form-control" name="alterar_categoria_despesa_id_categoria_despesa" id="alterar_categoria_despesa_id_categoria_despesa" style="width: 100%;">
                                            <option value="">Nova categoria principal</option>

                                        </select>
                                    </div>

                                    <div class="form-group" id="AltDivCorCategoriaDespesa">
                                        <label>Cor</label>
                                        <select class="form-control" name="alterar_cor_categoria_id_categoria_despesa" id="alterar_cor_categoria_id_categoria_despesa" style="width: 100%;">
                                            <option value="">Selecione</option>
                                        </select>
                                        <small id="regra_principal_principal" class="d-block mb-1" style="color: #6c757d; font-weight: normal;">
                                            ● A cor será alocado somente para criação de categoria principal.
                                        </small>
                                    </div>

                                </div>
                            </div>
                            <div class="col-md-6">

                                <div class="border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">

                                    <div class="form-group mb-2">
                                        <div id="divLabel">
                                            <label id="alterar_label_nome_categoria">Nome da categoria</label>
                                        </div>
                                        <input type="text" class="form-control obg" onkeyup="VerificarNomeCategoriaDespesa('formAltCatDesp')" name="alterar_nome_categoria_despesa" id="alterar_nome_categoria_despesa" placeholder="Ex: Salários, Medicamentos...">
                                    </div>

                                    <div id="div_nome_categoria_despesa">
                                        <div id="div_validacao_nome" class="pt-1 pl-1" style="font-size: 90%; line-height: 1.4;">
                                            <small id="regra_principal_principal" class="d-block mb-1" style="color: #6c757d; font-weight: normal;">
                                                ● Categorias principais devem ter nomes únicos (não podem repetir outras principais ou subcategorias);
                                            </small>
                                            <small id="regra_sub_principal" class="d-block mb-1" style="color: #6c757d; font-weight: normal;">
                                                ● Subcategorias não podem utilizar o mesmo nome de uma categoria principal;
                                            </small>
                                            <small id="regra_sub_irma" class="d-block mb-1" style="color: #6c757d; font-weight: normal;">
                                                ● Subcategorias não podem repetir nomes sob o mesmo pai (subcategorias irmãs);
                                            </small>
                                            <small id="regra_bloq_filhos" class="d-block" style="color: #6c757d; font-weight: normal;">
                                                ● Categorias com subcategorias vinculadas não podem ser alteradas sem antes realocar ou excluir seus filhos.
                                            </small>
                                        </div>
                                    </div>

                                </div>

                            </div>

                        </div>


                        <div id="div_alt_subcategoria">
                            <div class="border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Centro de custos</label>
                                            <select class="form-control obg" name="alterar_centro_custos_id_categoria_despesa" id="alterar_centro_custos_id_categoria_despesa" required style="width: 100%;">
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Natureza (Tipo)</label>
                                            <select class="form-control obg" name="alterar_tipo_categoria_id_categoria_despesa" id="alterar_tipo_categoria_id_categoria_despesa" required style="width: 100%;">

                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control obg" name="alterar_status_categoria_id_categoria_despesa" id="alterar_status_categoria_id_categoria_despesa">>

                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="descricao_categoria_despesa">Descrição da categoria</label>
                                        <textarea class="form-control obg" name="alterar_descricao_categoria_despesa" id="alterar_descricao_categoria_despesa" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button class="btn btn-warning">Cancelar</button>
                        <button type="button" class="btn btn-primary" name="btn_alterar" id="btn_alterar" onclick="AlterarCategoriaDespesa('formAltCatDesp')">Alerar</button>
                    </div>

                </form>

            </div>

        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->