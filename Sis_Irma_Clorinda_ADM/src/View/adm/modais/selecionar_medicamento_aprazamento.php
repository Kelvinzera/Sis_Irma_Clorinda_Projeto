<div class="modal fade" id="selecionar_medicamento_aprazamento" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-pills mr-2"></i>Selecionar Medicamento</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label>Medicamento</label>
                            <input type="text" class="form-control" id="filtro_med_texto" placeholder="Digite parte do nome..." oninput="FiltrarMedicamentosModal()">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Paciente</label>
                            <select class="form-control" id="filtro_med_paciente" onchange="FiltrarMedicamentosModal()">
                                <option value="">Todos</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Vencimento</label>
                            <select class="form-control" id="filtro_med_vencimento" onchange="FiltrarMedicamentosModal()">
                                <option value="0">Qualquer</option>
                                <option value="30">Vence em até 30 dias</option>
                                <option value="60">Vence em até 60 dias</option>
                                <option value="90">Vence em até 90 dias</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="table-responsive" style="max-height: 50vh; overflow-y: auto;">
                    <table id="tabelaMedicamentosAprazamentoModal" class="table table-hover table-sm mb-0">
                        
                        
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>