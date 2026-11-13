<div class="modal fade" id="alterar_dominio">
    <div class="modal-dialog">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Alterar domínio</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">

                <form id="formAltDom" method="POST">

                    <input  type="hidden" name="id_alterar_dominio" id="id_alterar_dominio">

                    <div>
                        <div class="form-group col-md-12">
                            <label>Nome do domínio </label>
                            <input class="form-control obg" onkeyup="VerificarModuloDominio('formAltDom')" name="modulo_dominio_modal" id="modulo_dominio_modal" placeholder="Ex: Financeiro" style="text-transform: uppercase;">
                        </div>

                        <div class="form-group col-md-12">
                            <label>Descrição do domínio</label>
                            <input class="form-control obg" name="descricao_dominio_modal" id="descricao_dominio_modal" placeholder="Para que serve este módulo?">
                        </div>
                    </div>

                </form>

            </div>
            <div class="modal-footer justify-content-between">
                <button class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_alterar" id="btn_alterar_dominio" onclick="AlterarDominio('formAltDom')">Gravar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->