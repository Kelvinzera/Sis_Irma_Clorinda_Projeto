// ============================================================
// ENTRADAS
// ============================================================
function AoClicarNovoEvento(dataStr, allDay) {
    AbrirModalFormEvento(null, dataStr || null, !!allDay);
}

// Ao clicar no evento 
function AoClicarEvento(idEvento) {
    AbrirModalDetalheEvento(idEvento);
}

async function AbrirModalEditarEvento(idEvento) {
    const retorno = await BuscarEventoPorIdAPI(idEvento);
    if (!retorno || typeof retorno === 'number') {
        MensagemEvento(retorno || ERRO_TECNICO);
        return;
    }
    if (retorno.evento.data_cancelamento_evento) {
        MensagemEvento(EVENTO_JA_CANCELADO);
        return;
    }
    AbrirModalFormEvento(retorno, null, false);
}


// ============================================================
// CICLO DE VIDA DA MODAL
// ============================================================
async function AbrirModalFormEvento(detalhe, dataPrefill, allDayPrefill) {
    const editando = !!detalhe;

    $('#modal_evento_form_titulo').text(editando ? 'Editar Evento' : 'Novo Evento');
    $('#evento_id').val(editando ? detalhe.evento.id_evento : '');
    $('#evento_serie_id').val(editando ? detalhe.evento.evento_serie_id_evento : '');

    LimparFormEvento();

    const [grupos, papeis, pacientes, pessoas] = await Promise.all([
        DetalharGrupoTipoEventoAPI(),
        DetalharPapelDesignadoEventoAPI(),
        DetalharPacienteEventoAPI(),
        DetalharPessoaEventoAPI(),
    ]);

    PopularGruposTipo(grupos, editando ? detalhe.evento.tipo_pai_id_evento : null);


    $('#evento_pacientes_chips').data('pacientes', pacientes || []);
    AtualizarPacientesEvento();


    $('#evento_pessoas_lista').data('pessoas', pessoas || []).data('papeis', papeis || []);

    if (editando && detalhe.evento.tipo_pai_id_evento) {
        const itens = await DetalharItemTipoEventoAPI(detalhe.evento.tipo_pai_id_evento);
        PopularItensTipo(itens, detalhe.evento.tipo_evento_id_evento);
    }

    if (editando) {
        PreencherFormEventoComDetalhe(detalhe);
    } else {
        PreencherFormEventoNovo(dataPrefill, allDayPrefill);
    }

    const temSerie = editando && detalhe.evento.evento_serie_id_evento !== null;
    $('#evento_escopo_bloco').toggleClass('d-none', !temSerie);
    $('#evento_escopo_este').prop('checked', true);

    $('#modal_evento_form').modal('show');
}

function LimparFormEvento() {
    $('#evento_titulo, #evento_local, #evento_obs').val('');
    $('#evento_tipo_grupo').val('');
    $('#evento_tipo').empty()
        .append('<option value="">Selecione a categoria primeiro</option>')
        .prop('disabled', true);

    $('#evento_pacientes_chips').empty().removeData('pacientes');
    AtualizarPacientesEvento();

    $('#evento_frequencia').val('');
    $('#evento_intervalo').val(1);
    $('#evento_data_inicio_date, #evento_data_fim_date, #evento_data_fim_serie').val('');
    $('#evento_data_inicio_datetime, #evento_data_fim_datetime').val('');
    $('#evento_dia_inteiro, #evento_recorrente').prop('checked', false);
    $('#evento_pessoas_lista').empty().removeData('pessoas').removeData('papeis');
    $('#evento_recorrencia_bloco, #evento_dias_semana_bloco').addClass('d-none');
    AoTrocarDiaInteiroEvento();
    AoTrocarFrequenciaEvento();
}


// ============================================================
// PREENCHIMENTO DE SELECTS
// ============================================================
function PopularGruposTipo(lista, selecionado) {
    const $s = $('#evento_tipo_grupo').empty()
        .append('<option value="">Selecione a categoria...</option>');
    (lista || []).forEach(g =>
        $s.append(new Option(g.nome, g.id, false, Number(g.id) === Number(selecionado))));
}

function PopularItensTipo(lista, selecionado) {
    const $s = $('#evento_tipo').empty()
        .append('<option value="">Selecione o tipo específico...</option>');
    (lista || []).forEach(i =>
        $s.append(new Option(i.nome, i.id, false, Number(i.id) === Number(selecionado))));
    $s.prop('disabled', !(lista && lista.length));
}


async function AoTrocarTipoGrupoEvento() {
    const grupoId = Number($('#evento_tipo_grupo').val()) || null;
    if (!grupoId) {
        $('#evento_tipo').empty()
            .append('<option value="">Selecione a categoria primeiro</option>')
            .prop('disabled', true);
        return;
    }
    const itens = await DetalharItemTipoEventoAPI(grupoId);
    PopularItensTipo(itens, null);
}


// ============================================================
// PREENCHIMENTO DE DADOS
// ============================================================
function PreencherFormEventoNovo(dataStr, allDay) {
    $('#evento_dia_inteiro').prop('checked', !!allDay);
    AoTrocarDiaInteiroEvento();

    if (dataStr) {
        const d = dataStr.substring(0, 10);
        $('#evento_data_inicio_date').val(d);
        $('#evento_data_fim_date').val(d);
        $('#evento_data_inicio_datetime').val(d + 'T08:00');
        $('#evento_data_fim_datetime').val(d + 'T09:00');
    }

    $('#evento_recorrente').prop('checked', false);
    AlternarRecorrenciaEvento();
}

function PreencherFormEventoComDetalhe(detalhe) {
    const ev = detalhe.evento;
    const allDay = Number(ev.dia_inteiro_evento) === 1;

    $('#evento_titulo').val(ev.titulo_evento || '');
    $('#evento_local').val(ev.local_evento || '');
    $('#evento_obs').val(ev.obs_evento || '');
    $('#evento_dia_inteiro').prop('checked', allDay);
    AoTrocarDiaInteiroEvento();

    if (allDay) {
        $('#evento_data_inicio_date').val(ev.data_inicio_evento.split(' ')[0]);
        $('#evento_data_fim_date').val(ev.data_fim_evento.split(' ')[0]);
    } else {
        $('#evento_data_inicio_datetime')
            .val(ev.data_inicio_evento.replace(' ', 'T').substring(0, 16));
        $('#evento_data_fim_datetime')
            .val(ev.data_fim_evento.replace(' ', 'T').substring(0, 16));
    }

    (detalhe.pessoas || []).forEach(p =>
        AdicionarLinhaPessoaEvento(p.id_pessoa, p.papel_designado_id_evento_pessoa));

    (detalhe.pacientes || []).forEach(p => AdicionarPacienteEvento(p.id_paciente));
    AtualizarPacientesEvento();

    if (ev.evento_serie_id_evento !== null && ev.frequencia_id_evento_serie) {
        $('#evento_recorrente').prop('checked', true);
        AlternarRecorrenciaEvento();
        $('#evento_frequencia').val(Number(ev.frequencia_id_evento_serie));
        AoTrocarFrequenciaEvento();
        $('#evento_intervalo').val(Number(ev.intervalo_evento_serie) || 1);


        const fimSerie = String(ev.data_fim_evento_serie || '');
        $('#evento_data_fim_serie').val(fimSerie ? fimSerie.split(' ')[0] : '');


        if (Number(ev.frequencia_id_evento_serie) === FREQUENCIA_SEMANAL) {
            String(ev.dias_semana_evento_serie || '')
                .split(',').filter(Boolean).map(Number)
                .forEach(d => $(`#ds_${d}`).prop('checked', true));
        }
    }
}

// ============================================================
// PACIENTES DINÂMICOS
// ============================================================

function PacientesSelecionadosEvento() {
    return $('#evento_pacientes_chips .evento-chip')
        .map((_, el) => Number($(el).data('id'))).get();
}

function AdicionarPacienteEvento(id) {
    id = Number(id);
    if (!id || PacientesSelecionadosEvento().includes(id)) return;

    const pacientes = $('#evento_pacientes_chips').data('pacientes') || [];
    const paciente = pacientes.find(p => Number(p.id) === id);
    if (!paciente) return;

    const $chip = $('<span class="evento-chip"></span>').data('id', id).text(paciente.nome);
    const $rm = $('<button type="button" title="Remover">&times;</button>')
        .on('click', () => { $chip.remove(); AtualizarPacientesEvento(); });

    $chip.append($rm);
    $('#evento_pacientes_chips').append($chip);
}

// Reconstrói o select (só com quem ainda não foi escolhido) e o contador
function AtualizarPacientesEvento() {
    const pacientes = $('#evento_pacientes_chips').data('pacientes') || [];
    const escolhidos = PacientesSelecionadosEvento();

    const $picker = $('#evento_paciente_picker').empty()
        .append('<option value="">Adicionar paciente...</option>');
    pacientes
        .filter(p => !escolhidos.includes(Number(p.id)))
        .forEach(p => $picker.append(new Option(p.nome, p.id)));

    $('#evento_pacientes_contador').text(
        escolhidos.length
            ? `(${escolhidos.length} selecionado${escolhidos.length > 1 ? 's' : ''})`
            : ''
    );
}

function AoEscolherPacienteEvento() {
    AdicionarPacienteEvento($('#evento_paciente_picker').val());
    AtualizarPacientesEvento();
}

function AdicionarTodosPacientesEvento() {
    ($('#evento_pacientes_chips').data('pacientes') || [])
        .forEach(p => AdicionarPacienteEvento(p.id));
    AtualizarPacientesEvento();
}

function LimparPacientesEvento() {
    $('#evento_pacientes_chips').empty();
    AtualizarPacientesEvento();
}





// ============================================================
// ALTERNÂNCIAS VISUAIS
// ============================================================
function AoTrocarDiaInteiroEvento() {
    const allDay = $('#evento_dia_inteiro').is(':checked');
    $('.evento-campo-date').toggleClass('d-none', !allDay);
    $('.evento-campo-datetime').toggleClass('d-none', allDay);
}

function AlternarRecorrenciaEvento() {
    $('#evento_recorrencia_bloco').toggleClass('d-none', !$('#evento_recorrente').is(':checked'));
}

function AoTrocarFrequenciaEvento() {
    const f = Number($('#evento_frequencia').val());
    const semanal = f === FREQUENCIA_SEMANAL;
    $('#evento_dias_semana_bloco').toggleClass('d-none', !semanal);

    const unidades = { 265: 'dias', 266: 'semanas', 267: 'meses' };
    $('#evento_intervalo_label').text(`A cada (${unidades[f] || 'dias'})`);

    if (semanal) MontarDiasSemanaEvento();
}

function MontarDiasSemanaEvento() {
    const $w = $('#evento_dias_semana');
    if ($w.children().length) return;
    Object.entries(ROTULOS).forEach(([id, label]) => {
        $w.append(`
            <div class="custom-control custom-checkbox mr-3 mb-1">
                <input type="checkbox" class="custom-control-input evento-dia-semana"
                       id="ds_${id}" value="${id}">
                <label class="custom-control-label" for="ds_${id}">${label}</label>
            </div>
        `);
    });
}


// ============================================================
// PESSOAS DINÂMICAS
// ============================================================
function AdicionarLinhaPessoaEvento(pessoaSel, papelSel) {
    const pessoas = $('#evento_pessoas_lista').data('pessoas') || [];
    const papeis = $('#evento_pessoas_lista').data('papeis') || [];

    const $linha = $('<div class="evento-pessoa-linha bg-light border rounded p-2 mb-2"></div>');

    // Select de Pessoa (largura total)
    const $pes = $('<select class="form-control form-control-sm evento-pessoa-select mb-1"><option value="">Selecione a pessoa...</option></select>');
    pessoas.forEach(p =>
        $pes.append(new Option(p.nome, p.id, false, Number(p.id) === Number(pessoaSel))));

    // Select de Papel (largura total) + Botão de remover ao lado
    const $divPapel = $('<div class="d-flex"></div>');
    const $pap = $('<select class="form-control form-control-sm evento-pessoa-papel mr-2"><option value="">Selecione a função...</option></select>');
    papeis.forEach(p =>
        $pap.append(new Option(p.nome, p.id, false, Number(p.id) === Number(papelSel))));

    const $rm = $('<button type="button" class="btn btn-sm btn-outline-danger" title="Remover"><i class="fas fa-trash-alt"></i></button>')
        .on('click', () => $linha.remove());

    $divPapel.append($pap, $rm);

    $linha.append($pes, $divPapel);
    $('#evento_pessoas_lista').append($linha);
}



// ============================================================
// COLETA E VALIDAÇÃO
// ============================================================
function ColetarDiasSemana() {
    return $('.evento-dia-semana:checked').map((_, el) => Number(el.value)).get();
}

function ColetarFormEvento() {
    const allDay = $('#evento_dia_inteiro').is(':checked');

    const inicio = allDay
        ? $('#evento_data_inicio_date').val()
        : $('#evento_data_inicio_datetime').val();
    const fim = allDay
        ? $('#evento_data_fim_date').val()
        : $('#evento_data_fim_datetime').val();

    const pacientes = PacientesSelecionadosEvento();

    const pessoas = [];
    const papeis = [];
    $('#evento_pessoas_lista .evento-pessoa-linha').each(function () {
        const idPes = Number($(this).find('.evento-pessoa-select').val());
        const idPap = Number($(this).find('.evento-pessoa-papel').val());
        if (idPes && idPap) { pessoas.push(idPes); papeis.push(idPap); }
    });

    const recorrente = $('#evento_recorrente').is(':checked');
    const frequencia = recorrente ? Number($('#evento_frequencia').val()) : null;

    return {
        titulo: ($('#evento_titulo').val() || '').trim(),
        tipo_evento: Number($('#evento_tipo').val()) || null,
        dia_inteiro: allDay ? 1 : 0,
        data_inicio: inicio,
        data_fim: fim,
        local: $('#evento_local').val(),
        obs: $('#evento_obs').val(),
        pacientes, pessoas, papeis,
        frequencia,
        intervalo: recorrente ? Number($('#evento_intervalo').val()) : null,
        dias_semana: recorrente && frequencia === FREQUENCIA_SEMANAL ? ColetarDiasSemana() : [],
        data_fim_serie: recorrente ? $('#evento_data_fim_serie').val() : null,
    };
}

function ValidarFormEvento(form) {

    if (!form.titulo) {
        Mensagem('Informe o título.', COR_MSG_ATENCAO); return false;
    }

    if (!$('#evento_tipo_grupo').val()) {
        Mensagem('Selecione a categoria do evento.', COR_MSG_ATENCAO); return false;
    }

    if (!form.tipo_evento) {
        Mensagem('Selecione o tipo específico do evento.', COR_MSG_ATENCAO); return false;
    }

    if (!form.data_inicio || !form.data_fim) {
        Mensagem('Informe início e fim.', COR_MSG_ATENCAO); return false;
    }

    if (new Set(form.pacientes).size !== form.pacientes.length) {
        Mensagem('Há pacientes repetidos na lista.', COR_MSG_ATENCAO); return false;
    }

    if (form.dia_inteiro) {
        // dia inteiro: só compara datas; mesmo dia é válido
        if (form.data_fim < form.data_inicio) {
            Mensagem('A data final não pode ser anterior à data inicial.', COR_MSG_ATENCAO); return false;
        }

    } else {
        // com horário: fim precisa ser depois do início
        if (form.data_fim <= form.data_inicio) {
            Mensagem('O fim deve ser posterior ao início.', COR_MSG_ATENCAO); return false;
        }
    }

    if (form.frequencia) {

        if (form.intervalo < 1) {
            Mensagem('O intervalo deve ser 1 ou mais.', COR_MSG_ATENCAO); return false;
        }

        if (form.frequencia === FREQUENCIA_SEMANAL && !form.dias_semana.length) {
            Mensagem('Selecione ao menos um dia da semana.', COR_MSG_ATENCAO); return false;
        }

        if (!form.data_fim_serie) {
            Mensagem('Informe a data final da série.', COR_MSG_ATENCAO); return false;
        }

        const inicioDia = form.data_inicio.split('T')[0].split(' ')[0];

        if (form.data_fim_serie < inicioDia) {
            Mensagem('A data final da série não pode ser anterior ao início.', COR_MSG_ATENCAO);
            return false;
        }
    }
    return true;
}


// ============================================================
// SALVAR
// ============================================================
async function SalvarEvento() {
    const form = ColetarFormEvento();
    if (!ValidarFormEvento(form)) return;

    const idEdicao = $('#evento_id').val();
    const editando = !!idEdicao;
    const escopo = editando
        ? Number($('input[name="evento_escopo"]:checked').val())
        : null;

    const payload = MontarPayloadEvento(form, editando ? parseInt(idEdicao) : null, escopo);

    $('#evento_btn_salvar').prop('disabled', true);
    try {
        const retorno = editando
            ? await EditarEventoAPI(payload)
            : await CadastrarEventoAPI(payload);

        const codigo = parseInt(retorno);
        if (codigo === SUCESSO) {
            $('#modal_evento_form').modal('hide');
            Mensagem(MSG_SUCESSO, COR_MSG_SUCESSO);
            RecarregarCalendarioEventos();
        } else {
            MensagemEvento(codigo);
        }
    } finally {
        $('#evento_btn_salvar').prop('disabled', false);
    }
}



