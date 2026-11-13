<div class="modal fade" id="alterar_pessoa">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar pessoa: <span id="nome_pessoa" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form id="formAltPessoa" method="POST">
                <div class="modal-body">
                    
                    <div class="card card-primary">
                        <div class="card-header">  
                            <h3 class="card-header-title">Dados Pessoais</h3>
                        </div>
                        
                        <div class="card-body">
                            
                            <input type="" name="id_alterar_pessoa" id="id_alterar_pessoa">

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group obg">
                                        <label for="alterar_nome_pessoa">Nome Completo</label>
                                        <input class="form-control obg" onkeyup="VerificarNomePessoa('formAltPessoa')" type="text" name="alterar_nome_pessoa" id="alterar_nome_pessoa" placeholder="Digite o nome..." required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group obg">
                                        <label for="alterar_email_pessoa">Email</label>
                                        <input class="form-control obg" type="email" name="alterar_email_pessoa" id="alterar_email_pessoa" onblur="validarEmail(this.value)" placeholder="email@exemplo.com" required>
                                    </div>
                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-4">

                                    <div class="form-group obg">
                                        <label for="alterar_data_nascimento_pessoa">Data de Nascimento</label>
                                        <input class="form-control obg" type="date" name="alterar_data_nascimento_pessoa" id="alterar_data_nascimento_pessoa" required>
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="form-group obg">
                                        <label for="alterar_cpf_cnpj_pessoa">CPF / CNPJ</label>
                                        <input class="form-control obg" name="alterar_cpf_cnpj_pessoa" id="alterar_cpf_cnpj_pessoa" onblur="validarCpf(this)" placeholder="Somente números" required>
                                    </div>

                                </div>

                                <div class="col-md-4">
                                    <div class="form-group obg">
                                        <label for="alterar_rg_pessoa">RG</label>
                                        <input class="form-control obg" type="text" name="alterar_rg_pessoa" id="alterar_rg_pessoa" placeholder="Digite o RG" required>
                                    </div>
                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-4">

                                    <div class="form-group obg">
                                        <label for="alterar_telefone_pessoa">Telefone / WhatsApp</label>
                                        <input class="form-control obg" type="text" name="alterar_telefone_pessoa" id="alterar_telefone_pessoa" placeholder="(00) 00000-0000" required>
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="form-group">
                                        <label for="alterar_sexo_pessoa_id_pessoa">Sexo</label>
                                        <select name="alterar_sexo_pessoa_id_pessoa" id="alterar_sexo_pessoa_id_pessoa" class="form-control">
                                            <option value="">Selecione...</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="form-group obg">
                                        <label for="alterar_tipo_pessoa_id_pessoa">Tipo de Pessoa</label>
                                        <select name="alterar_tipo_pessoa_id_pessoa" id="alterar_tipo_pessoa_id_pessoa" class="form-control" required>
                                            <option value="">Selecione...</option>
                                        </select>
                                    </div>

                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-6">

                                    <div class="form-group obg">
                                        <label for="alterar_profissao_pessoa_id_pessoa">Profissão</label>
                                        <select name="alterar_profissao_pessoa_id_pessoa" id="alterar_profissao_pessoa_id_pessoa" class="form-control" required>
                                            <option value="">Selecione...</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="col-md-6">
                                    <div class="form-group obg">
                                        <label for="alterar_identificacao">Identificação profissional</label>
                                        <input class="form-control obg" name="alterar_identificacao" id="alterar_identificacao" placeholder="Digite aqui..." required>
                                    </div>
                                </div>

                            </div>


                            <div id="divDadosEndereco">

                                <div class="form-group obg">
                                    <label for="cep_modal">CEP</label>
                                    <input class="form-control obg" onchange="pesquisaCepMODAL(this.value)" placeholder="Digite aqui..." name="cep_modal" id="cep_modal" required>
                                </div>


                                <div class="row">

                                    <div class="form-group col-md-6 obg">

                                        <label for="rua_modal">Rua</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="rua_modal" id="rua_modal" required>

                                    </div>

                                    <div class="form-group col-md-6 obg">
                                        <label for="bairro_modal">Bairro</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="bairro_modal" id="bairro_modal" required>
                                    </div>

                                </div>


                                <div class="row">

                                    <div class="form-group col-md-6 obg">
                                        <label for="estado_modal">Estado</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="estado_modal" id="estado_modal" required>
                                    </div>

                                    <div class="form-group col-md-6 obg">

                                        <label for="cidade_modal">Cidade</label>
                                        <input class="form-control obg" placeholder="Digite aqui..." name="cidade_modal" id="cidade_modal" required>

                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="card-footer">

                            <div class="row">

                                <div class="col-4 text-left">
                                    <button type="button" onclick="voltarPg('consulta_pessoa')" class="btn btn-danger">Cancelar cadastro</button>
                                </div>

                                <div class="col-4 text-center">
                                    <button type="reset" class="btn btn-default">Limpar formulário</button>
                                </div>

                                <div class="col-4 text-right">
                                    <button type="button" name="btn_alterar_pessoa" id="btn_alterar_pessoa"  onclick="AlterarPessoa('formAltPessoa')" class="btn btn-success">Salvar cadastro</button>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

        <!-- /.modal-content -->

    </div>

    <!-- /.modal-dialog -->

</div>

<!-- /.modal -->