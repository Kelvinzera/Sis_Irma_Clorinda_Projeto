<div class="modal fade" id="excluir_dominio_grupo_item">
  <div class="modal-dialog">
    <div class="modal-content bg-default">
      <div class="modal-header">
        <h4 class="modal-title">Confirmar exclusão</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body">
        <input type="" name="id_excluir_dominio_grupo_item" id="id_excluir_dominio_grupo_item">
        <div class="form-group">
          <label>Deseja excluir o registro: <span id="nome_excluir_dominio_grupo_item"></span></label>
        </div>
      </div>
      <div class="modal-footer justify-content-between">

        <button type="button" class="btn btn-warning" onclick="VoltarModalExcluirGrupoItem()">Não</button>
        <button type="button" class="btn btn-danger" name="btn_excluir" onclick="ExcluirDominioGrupoItem()">Sim</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->