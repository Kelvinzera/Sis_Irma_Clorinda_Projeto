<div class="modal fade pront" id="triagem_excluir_item" tabindex="-1" aria-labelledby="exc_titulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="exc_titulo">Remover item</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
      </div>

      <div class="modal-body">
        <p class="mb-1">Deseja remover este item da triagem?</p>
        <p class="font-weight-bold mb-0" id="exc_descricao"></p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" onclick="TriagemEntrada.ConfirmarExclusao()">Remover</button>
      </div>

    </div>
  </div>
</div>