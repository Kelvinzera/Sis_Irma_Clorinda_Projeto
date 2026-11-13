<div class="modal fade" id="excluir_lote_entrada_medicamento">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Excluir lote</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <input type="" id="excluir_id_estoque_medicamento">

        <p class="mb-1">Você está prestes a excluir o lote:</p>
        <p class="mb-3">
          <i class="fas fa-pills text-primary mr-1"></i>
          <strong id="excluir_nome_medicamento"></strong><br>
          <small class="text-muted">Lote: <span id="excluir_lote_identificacao"></span></small>
        </p>

        <div class="alert alert-danger py-2 mb-0">
          <i class="fas fa-exclamation-triangle mr-1"></i>
          Esta ação é permanente e remove o lote do estoque.
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="excluir_btn_confirmar_entrada_medicamento"
          onclick="ExcluirEntradaMedicamento()">
          <i class="fas fa-trash mr-1"></i> Excluir
        </button>
      </div>
    </div>
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->