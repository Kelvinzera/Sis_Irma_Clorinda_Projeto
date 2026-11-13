<div class="modal fade" id="excluir_categoria_receita">
  <div class="modal-dialog">
    <div class="modal-content bg-default">
      <div class="modal-header">
        <h4 class="modal-title">Confirmar exclusão</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span></button>
      </div>
      
      <div class="modal-body">
        <input type="" name="id_excluir_categoria_receita" id="id_excluir_categoria_receita">
        <div class="form-group">
          <label>Deseja excluir o registro: <span id="excluir_nome_categoria_receita"></span></label>
        </div>

        <div id="container_bloqueio_exclusao" style="display: none;" class="alert alert-danger mt-3">
            <h5><strong>Aviso:</strong> Esta categoria possui subcategorias dependentes:</h5>
            <ul id="lista_filhos_exclusao" class="mb-0"></ul>
        </div>
      </div>
  
      <div class="modal-footer justify-content-between">
        <button class="btn btn-warning" data-dismiss="modal">Não</button>
        <button type="button" class="btn btn-danger" id="btn_confirmar_exclusao" onclick="ExcluirCategoriaReceita()">Sim</button>
      </div>
    </div>
  </div>
</div>