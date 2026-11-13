<div class="modal fade" id="pesquisa_medicamento" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-search mr-2"></i> Consultar e Selecionar Medicamento</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <!-- Filtros -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="filtro_nome_modal">Nome ou princípio ativo</label>
                    <input type="text" id="filtro_nome_modal" class="form-control"
                        placeholder="Buscar por nome ou princípio ativo..." autocomplete="off"
                        oninput="FiltrarMedicamentoModal()">
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_tipo_modal">Tipo / Classe</label>
                        <select id="filtro_tipo_modal" class="form-control" onchange="FiltrarMedicamentoModal()">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="filtro_nivel_modal">Nível de Controle</label>
                        <select id="filtro_nivel_modal" class="form-control" onchange="FiltrarMedicamentoModal()">
                            <option value="">Todos</option>
                        </select>
                    </div>
                </div>

                <!-- Resultados -->
                <div class="table-responsive border" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover table-striped table-sm mb-0">
                       
                        <tbody id="tabela_medicamentos_modal"></tbody>
                        
                    </table>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            </div>

        </div>
    </div>
</div>