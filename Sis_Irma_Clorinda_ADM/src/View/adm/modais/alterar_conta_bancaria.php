<div class="modal fade" id="alterar_conta_bancaria">
    <div class="modal-dialog">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar conta bancaria: <span id="nome_conta_bancaria_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <form id="formAltContaBancaria" method="POST">

                    <input type="" name="id_alterar_conta_bancaria" id="id_alterar_conta_bancaria">


                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Nome da Conta / Banco</label>
                            <input type="text" onchange="VerificarNomeContaBancaria('formAltContaBancaria')" class="form-control"  name="alterar_nome_conta" id="alterar_nome_conta" placeholder="Ex: Itaú Empresa, Cofre Interno" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Tipo de Conta</label>
                            <select  onchange="VerificarNomeContaBancaria('formAltContaBancaria')" class="form-control select2" name="alterar_tipo_conta_bancaria" id="alterar_tipo_conta_bancaria" required style="width: 100%;">
                            </select>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Status da Conta</label>
                            <select class="form-control select2" name="alterar_status_conta_bancaria" id="alterar_status_conta_bancaria" required style="width: 100%;">
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Saldo Inicial</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">R$</span>
                                </div>
                                <input oninput="mascaraDinheiro(this)" class="form-control" name="alterar_saldo_inicial_conta" id="alterar_saldo_inicial_conta">
                            </div>
                            <small class="text-muted">Valor presente na conta no momento do cadastro.</small>
                        </div>
                    </div>


                </form>

            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-warning">Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_alterar_conta_bancaria" id="btn_alterar_conta_bancaria" onclick="AlterarContaBancaria('formAltContaBancaria')">Gravar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->