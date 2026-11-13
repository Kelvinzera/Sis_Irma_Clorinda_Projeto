<!-- Modal Excluir Item do Receituário -->
<div class="modal fade" id="excluir_receita_item">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><i class="fas fa-trash text-danger mr-2"></i>Excluir Item do Receituário</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>

            <div class="modal-body">
                <input type="hidden" id="excluir_id_receita_item">

                <!-- CARD PADRÃO DE RESUMO -->
                <div class="card card-outline card-danger mb-3">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <small class="text-muted d-block mb-1" id="excluir_paciente"></small>
                                <div class="mb-1">
                                    <i class="fas fa-pills text-primary mr-1"></i>
                                    <span id="excluir_medicamento" class="font-weight-bold"></span>
                                </div>
                                <small class="text-muted d-block" id="excluir_composicao" style="min-height: 16px;"></small>
                            </div>
                            <div class="col-md-6 text-right mt-3 mt-md-0">
                                <small class="text-muted d-block">Data da Exclusão</small>
                                <div class="font-weight-bold text-danger" id="excluir_data_acao">—</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-danger py-2 mb-3">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <strong>Atenção:</strong> Como não há nenhuma administração registrada, este item será <strong>excluído permanentemente</strong>.
                </div>


            </div>

            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="excluir_btn_confirmar" onclick="ConfirmarExclusaoReceitaItem()">
                    <i class="fas fa-trash mr-1"></i> Excluir Definitivamente
                </button>
            </div>
        </div>
    </div>
</div>