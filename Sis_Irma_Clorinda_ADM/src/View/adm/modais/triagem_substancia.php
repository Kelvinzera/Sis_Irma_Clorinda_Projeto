<div class="modal fade pront" id="triagem_substancia" tabindex="-1" aria-labelledby="titulo_sel_substancia" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="titulo_sel_substancia">
          <i class="fas fa-capsules mr-1"></i> Selecionar Substância
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <!-- Filtros -->
        <div class="row mb-3">
          <div class="col-md-7 mb-2 mb-md-0">
            <label for="filtro_sub_texto" class="font-weight-bold small mb-1">Substância ou nome popular</label>
            <input type="text" id="filtro_sub_texto" class="form-control form-control-sm"
                   placeholder="Digite parte do nome, apelido ou ponto de atenção..."
                   onkeyup="FiltrarTabelaSubstanciasTriagem()">
          </div>

          <div class="col-md-5">
            <label for="filtro_sub_grupo" class="font-weight-bold small mb-1">Grupo / Categoria</label>
            <select id="filtro_sub_grupo" class="form-control form-control-sm"
                    onchange="FiltrarTabelaSubstanciasTriagem()">
              <option value="">Todos</option>
              <!-- Populado via JS com os grupos cadastrados -->
            </select>
          </div>
        </div>

        <!-- Tabela de resultados -->
        <div class="table-responsive" style="max-height: 320px; overflow-y: auto;">
          <table class="table table-hover table-sm mb-0" id="tabela_modal_substancias">
            <thead class="thead-light">
              <tr>
                <th>Substância</th>
                <th>Grupo</th>
                <th>Nomes populares / Observações</th>
              </tr>
            </thead>
            <tbody id="tbody_modal_substancias">
              <tr>
                <td colspan="3" class="text-center text-muted py-3">
                  Clique em "Selecionar" para carregar as substâncias.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="modal-footer py-2">
        <button type="button" class="btn btn-light btn-sm" data-dismiss="modal">Fechar</button>
      </div>

    </div>
  </div>
</div>