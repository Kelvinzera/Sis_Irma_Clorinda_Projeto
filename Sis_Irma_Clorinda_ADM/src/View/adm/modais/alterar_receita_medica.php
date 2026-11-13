<div class="modal fade" id="alterar_receita_item" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Alterar plano de medicação</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <strong id="alterar_resumo_paciente"></strong><br>
                    <span id="alterar_resumo_medicamento" class="font-weight-bold"></span><br>
                    <small id="alterar_resumo_composicao" class="text-muted"></small>
                    <div><span id="alterar_resumo_tipo" class="badge badge-light mt-1"></span></div>
                </div>

                <div id="alterar_aviso" class="alert alert-info py-2" style="display:none;"></div>
                <div id="alterar_erro" class="alert alert-danger py-2" style="display:none;"></div>

                <form id="form_alterar_receita_item" onsubmit="return false;">
                    <input type="hidden" id="alterar_id_receita_item" name="id_receita_item">
                    <input type="hidden" id="alterar_tipo_aprazamento_id_aprazamento" name="alterar_tipo_aprazamento_id_aprazamento">

                    <div class="form-row">
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_qtd_receita_item">
                            <label id="alterar_label_dose">Dose</label>
                            <input type="number" step="any" min="0" class="form-control" id="alterar_qtd_receita_item" name="alterar_qtd_receita_item">
                        </div>
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_dose_ataque_aprazamento">
                            <label>Dose de ataque</label>
                            <input type="number" step="any" min="0" class="form-control" id="alterar_dose_ataque_aprazamento" name="alterar_dose_ataque_aprazamento">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_data_inicio_tratamento_receita_item">
                            <label>Data de início</label>
                            <input type="date" class="form-control" id="alterar_data_inicio_tratamento_receita_item" name="alterar_data_inicio_tratamento_receita_item">
                        </div>
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_data_fim_tratamento_receita_item">
                            <label>Data de fim</label>
                            <input type="date" class="form-control" id="alterar_data_fim_tratamento_receita_item" name="alterar_data_fim_tratamento_receita_item">
                        </div>
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_primeira_hora_receita_item">
                            <label>Primeira hora</label>
                            <input type="time" class="form-control" id="alterar_primeira_hora_receita_item" name="alterar_primeira_hora_receita_item">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_intervalo_minuto_receita_item">
                            <label>Intervalo entre doses (minutos)</label>
                            <input type="number" min="0" class="form-control" id="alterar_intervalo_minuto_receita_item" name="alterar_intervalo_minuto_receita_item">
                        </div>
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_duracao_minuto_receita_item">
                            <label>Duração (minutos)</label>
                            <input type="number" min="0" class="form-control" id="alterar_duracao_minuto_receita_item" name="alterar_duracao_minuto_receita_item">
                        </div>
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_intervalo_minimo_minuto_receita_item">
                            <label>Intervalo mínimo (minutos)</label>
                            <input type="number" min="0" class="form-control" id="alterar_intervalo_minimo_minuto_receita_item" name="alterar_intervalo_minimo_minuto_receita_item">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-4 campo-alterar" data-campo="alterar_qtd_maxima_dia_receita_item">
                            <label>Máximo por dia</label>
                            <input type="number" step="any" min="0" class="form-control" id="alterar_qtd_maxima_dia_receita_item" name="alterar_qtd_maxima_dia_receita_item">
                        </div>
                        <div class="form-group col-md-8 campo-alterar" data-campo="alterar_criterio_uso_receita_item">
                            <label>Critério de uso</label>
                            <input type="text" maxlength="45" class="form-control" id="alterar_criterio_uso_receita_item" name="alterar_criterio_uso_receita_item">
                        </div>
                    </div>

                    <!-- HORÁRIO IRREGULAR: mesmo padrão do formulário principal -->
                    <div class="card card-outline card-primary mb-0 campo-alterar"
                        data-campo="alterar_bloco_irregular"
                        style="display:none;">
                        <div class="card-body py-3">
                            <label class="text-muted mb-1">
                                Horários do dia <small>(repetem todos os dias do período)</small>
                            </label>
                            <div id="alterar_lista_horarios"></div>
                            <button type="button" class="btn btn-sm btn-outline-success mt-1"
                                onclick="AdicionarHorarioIrregularAlterar()">
                                <i class="fas fa-plus mr-1"></i> Adicionar horário
                            </button>
                        </div>
                    </div>

                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="alterar_btn_salvar" onclick="SalvarAlterarReceitaItem()">Salvar</button>
            </div>
        </div>
    </div>
</div>