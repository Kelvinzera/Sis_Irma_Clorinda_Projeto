<div class="modal fade pront" id="triagem_finalizar" tabindex="-1" aria-labelledby="fin_titulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="fin_titulo">Finalizar triagem de entrada</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
      </div>

      <div class="modal-body">
        <p class="text-muted">Revise o que foi registrado antes de finalizar.</p>

        <ul class="list-group mb-3" id="fin_resumo"></ul>

        <div id="fin_avisos" class="alert alert-warning mb-0 d-none" role="alert"></div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Voltar e revisar</button>
        <button type="button" class="btn btn-success" onclick="TriagemEntrada.ConfirmarFinalizacao()">Finalizar triagem</button>
      </div>

    </div>
  </div>
</div>