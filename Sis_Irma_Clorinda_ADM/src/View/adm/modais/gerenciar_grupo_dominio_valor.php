<div class="modal fade" id="gerenciar_grupo_dominio_valor">
    <div class="modal-dialog modal-xl"> <!-- modal-lg para dar mais espaço à tabela -->
        <div class="modal-content">
            <div class="modal-header bg-primary">
                <h4 class="modal-title text-white">Gerenciar Itens do Grupo</h4>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">

                <!-- 1. FORMULÁRIO DE CADASTRO DE VALOR -->
                <div class="card card-outline card-primary shadow-none border">
                    <div class="card-header">
                        <h3 class="card-title">Novo Item para: <b id="nome_modulo_dominio_valor" class="text-primary"></b></h3>
                    </div>
                    <div class="card-body">

                        <form id="formValor" method="POST">
                            <!-- ID do Módulo Pai para saber a qual módulo o grupo pertence -->
                            <input type="" name="id_grupo_pai" id="id_grupo_pai">

                            <div id="formLimpar">
                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label>Nome do Item <span class="text-danger"></label>
                                        <input class="form-control obg" name="nome_dominio_grupo_valor" id="nome_dominio_grupo_valor"
                                            placeholder="Ex: Gerentes" style="text-transform: uppercase;">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Descrição do item</label>
                                        <input class="form-control obg" name="descricao_dominio_grupo_valor" id="descricao_dominio_grupo_valor"
                                            placeholder="Para que serve?">
                                    </div>
                                </div>
                            </div>

                            <div class="text-right">
                                <button type="button" class="btn btn-success" onclick="CadastrarDominioGrupoItem('formValor')">
                                    <i class="fas fa-plus mr-1"></i> Adicionar Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <hr>

                <!-- 2. LISTAGEM DE VALORES CADASTRADOS -->
                <div class="card shadow-none border">
                    <div class="card-header bg-light">
                        <h3 class="card-title text-muted"><i class="fas fa-list mr-2"></i>Valores Existentes</h3>
                    </div>
                    <div class="card-body table-responsive p-0" style="max-height: 300px;">
                        <table class="table table-hover table-sm text-nowrap" id="tableResultItem">

                        </table>
                    </div>
                </div>

            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-default" data-dismiss="modal">Fechar</button>

                <button type="button" class="btn btn-info float-right" onclick="VoltarParaModalGrupo()">
                    <i class="fas fa-arrow-left mr-1"></i> Voltar para Grupos
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>