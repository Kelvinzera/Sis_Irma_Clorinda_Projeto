<div class="modal fade" id="modal_evento_form" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <div class="modal-content">

            <div class="modal-header bg-info">
                <h5 class="modal-title text-white">
                    <i class="fas fa-calendar-plus mr-2"></i>
                    <span id="modal_evento_form_titulo">Novo Evento</span>
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <input type="hidden" id="evento_id">
                <input type="hidden" id="evento_serie_id">

                <!-- 1. INFORMAÇÕES BÁSICAS -->
                <div class="container-secao">
                    <div class="container-secao-titulo">
                        <i class="fas fa-info-circle text-info"></i> Informações Básicas
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Título <span class="text-danger">*</span></label>
                                <input type="text" id="evento_titulo" class="form-control"
                                    maxlength="150" placeholder="Ex: Sessão de fisioterapia">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Categoria <span class="text-danger">*</span></label>
                                <select id="evento_tipo_grupo" class="form-control"
                                    onchange="AoTrocarTipoGrupoEvento()">
                                    <option value="">Selecione a categoria...</option>
                                </select>
                                <small class="text-muted">Filtra os tipos disponíveis abaixo</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tipo específico <span class="text-danger">*</span></label>
                                <select id="evento_tipo" class="form-control" disabled>
                                    <option value="">Selecione a categoria primeiro</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mb-2">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="evento_dia_inteiro"
                                onchange="AoTrocarDiaInteiroEvento()">
                            <label class="custom-control-label" for="evento_dia_inteiro">
                                Dia inteiro (sem horário)
                            </label>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Início <span class="text-danger">*</span></label>
                                <input type="date" id="evento_data_inicio_date"
                                    class="form-control evento-campo-date">
                                <input type="datetime-local" id="evento_data_inicio_datetime"
                                    class="form-control evento-campo-datetime d-none">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Fim <span class="text-danger">*</span></label>
                                <input type="date" id="evento_data_fim_date"
                                    class="form-control evento-campo-date">
                                <input type="datetime-local" id="evento_data_fim_datetime"
                                    class="form-control evento-campo-datetime d-none">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Local</label>
                                <input type="text" id="evento_local" class="form-control"
                                    maxlength="45" placeholder="Ex: Sala 3">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Observações</label>
                                <input type="text" id="evento_obs" class="form-control"
                                    maxlength="255" placeholder="Opcional">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. PARTICIPANTES -->
                <div class="container-secao">
                    <div class="container-secao-titulo">
                        <i class="fas fa-users text-info"></i> Participantes
                    </div>
                    <div class="row">

                    
                        <div class="col-md-6">
                            <label>Pacientes <small class="text-muted" id="evento_pacientes_contador"></small></label>
                            <div class="input-group input-group-sm mb-2">
                                <select id="evento_paciente_picker" class="form-control"
                                    onchange="AoEscolherPacienteEvento()">
                                    <option value="">Adicionar paciente...</option>
                                </select>
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-info"
                                        onclick="AdicionarTodosPacientesEvento()">Todos</button>
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="LimparPacientesEvento()">Limpar</button>
                                </div>
                            </div>
                            <div id="evento_pacientes_chips" class="evento-chips"></div>
                        </div>


                        <div class="col-md-6">
                            <label>Equipe / Pessoas</label>
                            <div id="evento_pessoas_lista"></div>
                            <button type="button" class="btn btn-sm btn-outline-success mt-1"
                                onclick="AdicionarLinhaPessoaEvento()">
                                <i class="fas fa-plus mr-1"></i> Adicionar pessoa
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 3. RECORRÊNCIA -->
                <div class="container-secao">
                    <div class="container-secao-titulo">
                        <i class="fas fa-redo text-info"></i> Recorrência
                    </div>
                    <div class="form-group mb-2">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="evento_recorrente"
                                onchange="AlternarRecorrenciaEvento()">
                            <label class="custom-control-label" for="evento_recorrente">
                                Este evento se repete
                            </label>
                        </div>
                    </div>

                    <div id="evento_recorrencia_bloco" class="d-none">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Frequência</label>
                                    <select id="evento_frequencia" class="form-control"
                                        onchange="AoTrocarFrequenciaEvento()">
                                        <option value="">Selecione...</option>
                                        <option value="265">Diária</option>
                                        <option value="266">Semanal</option>
                                        <option value="267">Mensal</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label id="evento_intervalo_label">A cada (dias)</label>
                                    <input type="number" id="evento_intervalo" class="form-control"
                                        min="1" step="1" value="1">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Repetir até <span class="text-danger">*</span></label>
                                    <input type="date" id="evento_data_fim_serie" class="form-control">
                                    <small class="text-muted">Limite de 366 ocorrências</small>
                                </div>
                            </div>
                        </div>

                        <div id="evento_dias_semana_bloco" class="form-group d-none">
                            <label>Dias da semana <span class="text-danger">*</span></label>
                            <div class="d-flex flex-wrap" id="evento_dias_semana"></div>
                        </div>
                    </div>
                </div>

                <!-- 4. ESCOPO (apenas em edição de série) -->
                <div class="container-secao d-none" id="evento_escopo_bloco">
                    <div class="container-secao-titulo">
                        <i class="fas fa-code-branch text-info"></i> Aplicar alteração a
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="evento_escopo"
                            id="evento_escopo_este" value="1" checked>
                        <label class="form-check-label" for="evento_escopo_este">
                            Somente este evento
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="evento_escopo"
                            id="evento_escopo_seguintes" value="2">
                        <label class="form-check-label" for="evento_escopo_seguintes">
                            Este e os seguintes
                            <small class="text-muted d-block">
                                Cria uma nova série a partir deste evento; as ocorrências anteriores permanecem.
                            </small>
                        </label>
                    </div>
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="evento_btn_salvar"
                    onclick="SalvarEvento()">
                    <i class="fas fa-save mr-1"></i> Salvar
                </button>
            </div>

        </div>
    </div>
</div>