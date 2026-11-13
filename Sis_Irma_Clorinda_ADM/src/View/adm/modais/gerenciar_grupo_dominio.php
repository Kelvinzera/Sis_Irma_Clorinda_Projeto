<div class="modal fade" id="gerenciar_grupo_dominio">
    <div class="modal-dialog modal-xl"> <!-- modal-lg para dar mais espaço à tabela -->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title text-white">Gerenciar Grupos do Módulo</h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <!-- 1. FORMULÁRIO DE CADASTRO DE GRUPO -->
                <div class="card card-outline card-primary shadow-none border">
                    <div class="card-header">
                        <h3 class="card-title">Novo Grupo para: <b id="nome_modulo_dominio" class="text-primary"></b></h3>
                    </div>
                    <div class="card-body">
                        <form id="formGrupo" method="POST">
                            <!-- ID do Módulo Pai para saber a qual módulo o grupo pertence -->
                            <input type="" name="id_modulo_pai" id="id_modulo_pai">

                            <div id="formLimpar">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Nome do grupo <span class="text-danger">*</span></label>
                                        <input class="form-control obg" onkeyup="VerificarNomeDominioGrupo('nome_dominio_grupo')"  name="nome_dominio_grupo" id="nome_dominio_grupo" placeholder="Ex: Gerentes" style="text-transform: uppercase;">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Descrição do grupo</label>
                                        <input class="form-control obg" name="descricao_dominio_grupo" id="descricao_dominio_grupo"
                                            placeholder="Para que serve?">
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <button type="button" class="btn btn-success" id="btn_salvar_grupo" onclick="CadastrarDominioGrupo('formGrupo')">
                                    <i class="fas fa-plus mr-1"></i> Adicionar Grupo
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <hr>

                <!-- 2. LISTAGEM DE GRUPOS CADASTRADOS -->
                <div class="card shadow-none border">
                    <div class="card-header bg-light">
                        <h3 class="card-title text-muted"><i class="fas fa-list mr-2"></i>Grupos Existentes</h3>
                    </div>
                    <div class="card-body table-responsive p-0" style="max-height: 300px;">
                        <table class="table table-hover table-sm text-nowrap" id="tableResultGrupos">

                        </table>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button class="btn btn-default" data-dismiss="modal">Fechar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>