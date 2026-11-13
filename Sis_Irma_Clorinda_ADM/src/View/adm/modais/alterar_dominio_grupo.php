<div class="modal fade" id="alterar_dominio_grupo">
    <div class="modal-dialog">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar grupo: <span id="nome_grupo_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <form id="formAltGrupo" method="POST">

                    <input  type="" name="id_alterar_dominio_grupo" id="id_alterar_dominio_grupo">

                    <div>
                        <div class="form-group col-md-12">
                            <label>Nome do grupo </label>
                            <input class="form-control obg" name="modulo_dominio_grupo_modal" id="modulo_dominio_grupo_modal" placeholder="Ex: Financeiro" style="text-transform: uppercase;">
                        </div>

                        <div class="form-group col-md-12">
                            <label>Descrição do grupo</label>
                            <input class="form-control obg" name="descricao_dominio_grupo_modal" id="descricao_dominio_grupo_modal" placeholder="Para que serve este grupo?">
                        </div>
                    </div>

                </form>

            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-warning" onclick="VoltarModalAlterarGrupo()" >Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_alterar" onclick="AlterarDominioGrupo('formAltGrupo')">Gravar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->