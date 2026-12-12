<div class="modal fade pront" id="triagem_pesquisa_medicamento" tabindex="-1" aria-labelledby="pmed_titulo" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="pmed_titulo">Buscar medicamento</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
      </div>

      <div class="modal-body">
        <div class="row mb-3">
          <div class="col-md-8">
            <label for="pmed_filtro_nome">Nome do medicamento</label>
            <input type="text" id="pmed_filtro_nome" class="form-control" autocomplete="off"
              placeholder="Digite parte do nome" oninput="TriagemEntrada.FiltrarMedicamentos()">
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-sm table-hover tabela-selecionavel mb-0">
            <thead>
              <tr>
                <th>Medicamento</th>
                <th>Apresentação</th>
                <th class="text-right">Ação</th>
              </tr>
            </thead>
            <!-- Linhas virão do back. Manter data-id e data-nome em cada <tr> -->
            <tbody id="pmed_tabela"></tbody>
          </table>
        </div>
        <div id="pmed_sem_resultado" class="estado-vazio mt-3 d-none">Nenhum medicamento encontrado para este filtro.</div>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
      </div>

    </div>
  </div>
</div>