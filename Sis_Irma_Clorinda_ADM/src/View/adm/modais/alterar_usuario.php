<div class="modal fade" id="alterar_usuario">
    <div class="modal-dialog modal-lg"> <!-- Adicionado modal-lg para melhor disposição dos campos em telas grandes -->
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar usuário: <span id="nome_usuario_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <form id="formAltUsuario" method="POST">

                    <!-- Corrigido para type="hidden" -->
                    <input type="" name="id_alterar_usuario" id="id_alterar_usuario">

                    <!-- Removido o style="display: none;" para os campos aparecerem na edição -->
                    <div id="divDadosUsuario">

                        <div class="card card-outline card-secondary mb-3"> <!-- "Retângulo cinza" visual via AdminLTE -->
                            <div class="card-body">
                                <div class="form-group">
                                    <label>Escolha o tipo de usuário</label>
                                    <select class="form-control obg" name="alterar_tipo_usuario" id="alterar_tipo_usuario" onchange="CarregarCamposUsuario(this.value)">
                                        <option value="">Selecione</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================================================== -->
                        <!-- BLOCO 3: DADOS PESSOAIS DO USUÁRIO                                             -->
                        <!-- ============================================================================== -->
                        <div class="card card-outline card-secondary mb-3">
                            <div class="card-header">
                                <h4 class="card-title text-secondary">Dados Pessoais</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-9">
                                        <label>Nome</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="alterar_nome_usuario" id="alterar_nome_usuario">
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label>Telefone</label>
                                        <input class="form-control num cel obg" placeholder="Digite aqui..." name="alterar_telefone_usuario" id="alterar_telefone_usuario">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>CPF</label>
                                        <input class="form-control cpf num obg" onblur="validarCpf(this)" placeholder="Digite aqui..." name="alterar_cpf_cnpj_usuario" id="alterar_cpf_cnpj_usuario">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>E-mail</label>
                                        <input class="form-control obg" onblur="VerificarEmailDuplicado(this)" placeholder="Digite aqui..." name="alterar_email_usuario" id="alterar_email_usuario">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- FIM DO BLOCO: DADOS -->


                        <!-- ============================================================================== -->
                        <!-- BLOCO 4: ENDEREÇO DO USUÁRIO                                                   -->
                        <!-- ============================================================================== -->
                        <div class="card card-outline card-secondary mb-3">
                            <div class="card-header">
                                <h4 class="card-title text-secondary">Endereço</h4>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>CEP</label>
                                    <input class="form-control obg" onchange="pesquisaCepMODAL(this.value)" placeholder="Digite aqui..." name="cep_modal" id="cep_modal">
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Rua</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="rua_modal" id="rua_modal">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Bairro</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="bairro_modal" id="bairro_modal">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Estado</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="estado_modal" id="estado_modal">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label>Cidade</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="cidade_modal" id="cidade_modal">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- FIM DO BLOCO: ENDEREÇO -->

                    </div>
                </form>
            </div>

            <div class="modal-footer justify-content-between">
                <!-- Adicionado type="button" e data-dismiss="modal" para fechar corretamente -->
                <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>

                <!-- Corrigido ID, Name e a função onclick para "Usuario" em vez de "Alimento" -->
                <button type="button" class="btn btn-primary" name="btn_alterar_usuario" id="btn_alterar_usuario" onclick="AlterarUsuario('formAltUsuario')">Gravar Alterações</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->