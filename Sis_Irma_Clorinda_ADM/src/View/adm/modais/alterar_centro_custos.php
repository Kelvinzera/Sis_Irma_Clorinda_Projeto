<div class="modal fade" id="alterar_centro_custos">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar conta bancaria: <span id="nome_conta_bancaria_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <form id="formAltCentroCustos" method="POST">

                    <input type="" name="id_alterar_conta_bancaria" id="id_alterar_centro_custos">


                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-layer-group mr-2"></i> Novo Centro de Custo</h3>
                        </div>
                        <form id="form_alt_centro_custo">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Nome do Centro de Custo</label>
                                            <input type="text" onkeyup="VerificarNomeCentroCustos('formAltCentroCustos')" class="form-control obg" name="alterar_nome_centro_custos" id="alterar_nome_centro_custos" placeholder="Ex: Cozinha, Administrativo..." required>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Responsável</label>
                                            <select class="form-control obg" onkeyup="VerificarNomeCentroCustos('formAltCentroCustos')" name="alterar_pessoa_id_centro_custos" id="alterar_pessoa_id_centro_custos"  style="width: 100%;">
                                                <option value="">Selecione...</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Classificação (Tipo)</label>
                                            <select class="form-control obg" name="alterar_tipo_id_centro_custos"  id="alterar_tipo_id_centro_custos" required style="width: 100%;">
                                                <option value="">Selecione...</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control obg" name="alterar_status_id_centro_custos" id="alterar_status_id_centro_custos" required>
                                                <option value="">Selecione...</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                    </div>

                </form>

            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-warning">Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_alterar_centro_custos" id="btn_alterar_centro_custos" onclick="AlterarCentroCustos('formAltCentroCustos')">Gravar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->