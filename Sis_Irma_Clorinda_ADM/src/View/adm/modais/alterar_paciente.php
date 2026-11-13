<div class="modal fade" id="alterar_paciente">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar informações do paciente: <span id="nome_paciente_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <form id="formAltPaciente" method="POST">

                    <input type="" name="id_alterar_paciente" id="id_alterar_paciente">


                    <div class="card-body">

                        <div class="border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="text-muted mb-1">Paciente</label>

                                    <!-- Texto visível, sem contorno e inalterável -->
                                    <p class="mb-0 font-weight-bold text-uppercase" id="nome_pessoa_visivel">
                                        <!-- O JS vai injetar o nome aqui dentro -->
                                    </p>

                                </div>
                            </div>
                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Data/Hora entrada</label>
                                    <input type="date" class="form-control obg" name="alterar_data_entrada_paciente" id="alterar_data_entrada_paciente">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Data/Hora saída</label>
                                    <input type="date" class="form-control" name="alterar_data_saida_paciente" id="alterar_data_saida_paciente">
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Status do paciente</label>
                                    <select class="form-control obg" name="alterar_status_id_paciente" id="alterar_status_id_paciente" required>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Pessoa responsável</label>
                                    <select class="form-control obg" name="alterar_pessoa_responsavel_id_paciente" id="alterar_pessoa_responsavel_id_paciente">
                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Observações sobre o paciente</label>
                                <textarea class="form-control obg" name="alterar_obs_paciente" id="alterar_obs_paciente" placeholder="Ex: 500"></textarea>
                            </div>
                        </div>

                    </div>


                </form>

            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-warning">Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_alterar_paciente" id="btn_alterar_paciente" onclick="AlterarPaciente('formAltPaciente')">Gravar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->