<div class="modal fade" id="reabrir_periodo_fechamento_financeiro">

    <div class="modal-dialog">
        <div class="modal-content bg-default">
            <div class="modal-header">
                <h4 class="modal-title">Reabrir Período: <span id="periodo_reabertura_titulo" class="text-danger"></span></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="formReabrirPeriodo" method="POST">

                    <input type="" name="reabrir_mes_fechamento_financeiro" id="reabrir_mes_fechamento_financeiro">
                    <input type="" name="reabrir_ano_fechamento_financeiro" id="reabrir_ano_fechamento_financeiro">
                    <input type="" name="id_fechamento_financeiro" id="id_fechamento_financeiro">

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Motivo da Reabertura <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="motivo_reabertura_fechamento_financeiro" id="motivo_reabertura_fechamento_financeiro" rows="3" placeholder="Ex: Ajuste no lançamento de fornecedor X que ficou retido..."></textarea>
                            <small class="text-muted">Esta justificativa ficará registrada no log de auditoria do sistema.</small>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Senha de Confirmação <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" name="senha_reabertura_fechamento_financeiro" id="senha_reabertura_fechamento_financeiro" placeholder="Digite sua senha de acesso">
                            <small class="text-muted">Confirme sua senha para destravar os lançamentos deste período.</small>
                        </div>
                    </div>

                </form>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" name="btn_reabrir_fechamento_financeiro" id="btn_reabrir_fechamento_financeiro" onclick="ReabrirFechamentoFinanceiro('formReabrirPeriodoFechamentoFinanceiro')">Reabrir Período</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->