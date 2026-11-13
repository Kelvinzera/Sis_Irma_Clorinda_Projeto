<div class="modal fade" id="validar_senha_fechamento_financeiro">
    <div class="modal-dialog">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Efetuar Fechamento: <span id="periodo_fechamento_titulo" class="text-primary"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formFecharPeriodoFinanceiro" method="POST">
                    
                    <input type="hidden" name="fechar_mes_fechamento_financeiro" id="fechar_mes_fechamento_financeiro">
                    <input type="hidden" name="fechar_ano_fechamento_financeiro" id="fechar_ano_fechamento_financeiro">

                    <div class="col-md-12 mb-3">
                        <div class="alert alert-info border-info mb-0">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ao efetuar o fechamento, os lançamentos deste mês não poderão mais ser alterados ou excluídos sem uma reabertura posterior.
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Senha de Confirmação <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="senha_fechamento_financeiro" id="senha_fechamento_financeiro" placeholder="Digite sua senha de acesso">
                            <small class="text-muted">Informe sua senha para autorizar o fechamento consolidado.</small>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" name="btn_confirmar_fechamento_financeiro" id="btn_confirmar_fechamento_financeiro" onclick="EfetuarFechamento('formFecharPeriodoFinanceiro')">Confirmar e Fechar</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->