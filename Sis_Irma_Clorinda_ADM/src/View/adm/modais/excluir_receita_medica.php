<div class="modal fade" id="excluir_receita_medica">
  <div class="modal-dialog">
    <div class="modal-content bg-default">
      <div class="modal-header">
        <h4 class="modal-title">Confirmar exclusão</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <input type="" name="id_excluir_receita_medica" id="id_excluir_receita_medica">
        <div class="form-group">
          <label>Deseja excluir o registro: <span id="nome_excluir_receita_medica"></span></label>
        </div>
      </div>
      <div class="modal-footer justify-content-between">
        <button class="btn btn-warning" data-dismiss="modal">Não</button>
        <button type="button" class="btn btn-danger" name="btn_excluir" onclick="ExcluirReceitaMedica()">Sim</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->