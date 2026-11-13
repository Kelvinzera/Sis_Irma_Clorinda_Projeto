<div class="modal fade" id="alterar_receita_item" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">
          <i class="fas fa-edit text-primary mr-1"></i> Alterar plano de medicação
        </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form id="form_alterar_receita_item" onsubmit="return false;">
        <div class="modal-body">

          <input type="hidden" id="alterar_id_receita_item" name="id_receita_item">
          <input type="hidden" id="alterar_tipo_aprazamento_id_aprazamento" name="alterar_tipo_aprazamento_id_aprazamento">

          <!-- CARD DE RESUMO (espelha o baixa_card_info) -->
          <div class="card card-outline card-primary mb-3">
            <div class="card-body py-3">
              <div class="row align-items-center">
                <div class="col-md-7">
                  <small class="text-muted d-block mb-1" id="alterar_resumo_paciente"></small>
                  <div>
                    <i class="fas fa-pills text-primary mr-1"></i>
                    <span id="alterar_resumo_medicamento" class="font-weight-bold"></span>
                  </div>
                  <small class="text-muted d-block" id="alterar_resumo_composicao"></small>
                </div>
                <div class="col-md-5 mt-2 mt-md-0">
                  <div class="border-left pl-3">
                    <small class="text-muted d-block">Tipo de aprazamento</small>
                    <span class="badge badge-light mt-1" id="alterar_resumo_tipo"></span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- AVISOS -->
          <div id="alterar_aviso" class="alert alert-info py-2" style="display:none;"></div>
          <div id="alterar_erro" class="alert alert-danger py-2" style="display:none;"></div>

          <!-- SEÇÃO: DOSE -->
          <div class="card card-outline card-primary mb-3" data-secao-altera>
            <div class="card-body py-3">
              <div class="form-row">
                <div class="form-group col-md-6 campo-alterar mb-md-0" data-campo="alterar_qtd_receita_item">
                  <label id="alterar_label_dose" class="text-muted mb-1">Dose</label>
                  <input type="number" step="any" min="0" stepy="any" class="form-control"
                    id="alterar_qtd_receita_item" name="alterar_qtd_receita_item">
                  <div class="invalid-feedback">Informe uma dose maior que zero.</div>
                </div>
                <div class="form-group col-md-6 campo-alterar mb-0" data-campo="alterar_dose_ataque_aprazamento">
                  <label class="text-muted mb-1">Dose de ataque</label>
                  <input type="number" step="any" min="0" stepy="any" class="form-control"
                    id="alterar_dose_ataque_aprazamento" name="alterar_dose_ataque_aprazamento">
                </div>
              </div>
            </div>
          </div>

          <!-- SEÇÃO: PERÍODO -->
          <div class="card card-outline card-primary mb-3" data-secao-altera>
            <div class="card-body py-3">
              <div class="form-row">
                <div class="form-group col-md-4 campo-alterar" data-campo="alterar_data_inicio_tratamento_receita_item">
                  <label class="text-muted mb-1">Data de início</label>
                  <input type="date" class="form-control"
                    id="alterar_data_inicio_tratamento_receita_item"
                    name="alterar_data_inicio_tratamento_receita_item">
                </div>
                <div class="form-group col-md-4 campo-alterar" data-campo="alterar_data_fim_tratamento_receita_item">
                  <label class="text-muted mb-1">Até qual data</label>
                  <input type="date" class="form-control"
                    id="alterar_data_fim_tratamento_receita_item"
                    name="alterar_data_fim_tratamento_receita_item">
                  <div class="invalid-feedback">A data de fim não pode ser anterior à data de início.</div>
                </div>
                <div class="form-group col-md-4 campo-alterar mb-0" data-campo="alterar_primeira_hora_receita_item">
                  <label class="text-muted mb-1">Primeiro horário</label>
                  <input type="time" class="form-control"
                    id="alterar_primeira_hora_receita_item"
                    name="alterar_primeira_hora_receita_item">
                </div>
              </div>
            </div>
          </div>
          <!-- SEÇÃO: INTERVALOS -->
          <div class="card card-outline card-primary mb-3" data-secao-altera>
            <div class="card-body py-3">
              <div class="form-row">
                <div class="form-group col-md-4 campo-alterar" data-campo="alterar_intervalo_minuto_receita_item">
                  <label class="text-muted mb-1">Intervalo (hh:mm)</label>
                  <input type="text" inputmode="numeric" maxlength="5" placeholder="hh:mm"
                    class="form-control campo-hhmm"
                    id="alterar_intervalo_minuto_receita_item"
                    name="alterar_intervalo_minuto_receita_item">
                </div>
                <div class="form-group col-md-4 campo-alterar" data-campo="alterar_duracao_minuto_receita_item">
                  <label class="text-muted mb-1">Duração (hh:mm)</label>
                  <input type="text" inputmode="numeric" maxlength="5" placeholder="hh:mm"
                    class="form-control campo-hhmm"
                    id="alterar_duracao_minuto_receita_item"
                    name="alterar_duracao_minuto_receita_item">
                </div>
                <div class="form-group col-md-4 campo-alterar mb-0" data-campo="alterar_intervalo_minimo_minuto_receita_item">
                  <label class="text-muted mb-1">Intervalo mínimo (hh:mm)</label>
                  <input type="text" inputmode="numeric" maxlength="5" placeholder="hh:mm"
                    class="form-control campo-hhmm"
                    id="alterar_intervalo_minimo_minuto_receita_item"
                    name="alterar_intervalo_minimo_minuto_receita_item">
                </div>
                <div class="form-group col-md-4 campo-alterar" data-campo="alterar_vazao_referencia">
                  <label class="text-muted mb-1">Vazão de referência</label>
                  <input type="text" class="form-control" id="alterar_vazao_referencia" readonly>
                </div>
              </div>
            </div>
          </div>

          <!-- SEÇÃO: LIMITES E CRITÉRIO -->
          <div class="card card-outline card-primary mb-3" data-secao-altera>
            <div class="card-body py-3">
              <div class="form-row">
                
                <div class="form-group col-md-4 campo-alterar" data-campo="alterar_qtd_maxima_dia_receita_item">
                  <label class="text-muted mb-1">Máximo por dia</label>
                  <input type="number" step="any" min="0" stepy="any" class="form-control"
                    id="alterar_qtd_maxima_dia_receita_item"
                    name="alterar_qtd_maxima_dia_receita_item">
                </div>

                <div class="form-group col-md-8 campo-alterar mb-0" data-campo="alterar_criterio_uso_receita_item">
                  <label class="text-muted mb-1">Critério / indicação de uso (opcional)</label>
                  <input type="text" maxlength="45" class="form-control"
                    id="alterar_criterio_uso_receita_item"
                    name="alterar_criterio_uso_receita_item">
                </div>
              </div>
            </div>
          </div>

          <!-- SEÇÃO: HORÁRIOS IRREGULARES (mesmo padrão do principal) -->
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

        </div>

        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-warning" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-success" id="alterar_btn_salvar" onclick="SalvarAlterarReceitaItem()">
            <i class="fas fa-check mr-1"></i> Salvar
          </button>
        </div>
      </form>
    </div>
  </div>
</div>