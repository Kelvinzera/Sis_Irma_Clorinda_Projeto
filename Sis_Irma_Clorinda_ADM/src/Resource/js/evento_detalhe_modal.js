// Guarda o detalhe atual para os botões (Cancelar/Presença/Editar) lerem
function DetalheEventoAtual() {
    return $('#modal_evento_detalhe').data('detalhe') || null;
}

async function AbrirModalDetalheEvento(idEvento) {
    const retorno = await BuscarEventoPorIdAPI(idEvento);

    if (!retorno || typeof retorno === 'number') {
        MensagemEvento(retorno || EVENTO_NAO_ENCONTRADO);
        return;
    }

    const detalhe = retorno;
    const ev = detalhe.evento;
    const status = CalcularStatusEvento(ev);

    // Data e hora → usar o helper que já existe (formatarDataHora)
    const inicio = formatarDataHora(ev.data_inicio_evento);
    const fim = formatarDataHora(ev.data_fim_evento);

    // Cabeçalho
    $('#det_evento_titulo').text(ev.titulo_evento || 'Evento');

    // Ícone pelo tipo pai
    const visual = TIPO_EVENTO_VISUAL[Number(ev.tipo_pai_id_evento)] || TIPO_EVENTO_VISUAL_PADRAO;
    $('#det_evento_icone').attr('class', 'fas ' + visual.icone + ' mr-2');

    // Badges
    $('#det_evento_badge_status')
        .text(RotuloStatusEvento(status))
        .css({ background: CorStatusEvento(status), color: '#fff' });

    $('#det_evento_badge_tipo').text(ev.tipo_evento || '—');

    // Campos
    $('#det_evento_inicio').text(inicio);
    $('#det_evento_fim').text(fim);
    $('#det_evento_local').text(ev.local_evento || '—');
    $('#det_evento_criado_por').text(ev.criado_por || '—');
    $('#det_evento_obs').text(ev.obs_evento || '—');

    // Cancelamento
    if (ev.data_cancelamento_evento) {
        $('#det_evento_cancel_linha').removeClass('d-none');
        $('#det_evento_cancel_motivo').text(ev.motivo_cancelamento || '—');
        $('#det_evento_cancel_meta').text(
            `Cancelado por ${ev.cancelado_por || '—'} em ${formatarDataHora(ev.data_cancelamento_evento)}`
        );
    } else {
        $('#det_evento_cancel_linha').addClass('d-none');
    }

    // Pacientes
    RenderizarPacientesDoDetalhe(detalhe.pacientes || []);

    // Equipe
    RenderizarPessoasDoDetalhe(detalhe.pessoas || []);

    // Série
    if (ev.evento_serie_id_evento !== null && ev.frequencia_id_evento_serie) {
        $('#det_evento_serie_bloco').removeClass('d-none');
        $('#det_evento_serie_info').html(ResumoSerieDetalhe(ev));
    } else {
        $('#det_evento_serie_bloco').addClass('d-none');
    }

    // Botões por status
    AplicarRegrasDeAcaoNoDetalhe(status, ev);

    // Estado
    $('#modal_evento_detalhe').data('detalhe', detalhe);

    $('#modal_evento_detalhe').modal('show');
}



function RenderizarPacientesDoDetalhe(lista) {
    const $c = $('#det_evento_pacientes').empty();

    if (!lista.length) {
        $c.append('<span class="text-muted small">Nenhum paciente vinculado.</span>');
        return;
    }

    const getStatusVisual = (presencaStr) => {
        if (!presencaStr) return { cor: 'bg-secondary', icone: 'fa-user', titulo: '—' };
        const s = presencaStr.toUpperCase();

        if (s.includes('NÃO') || s.includes('NAO')) {
            return { cor: 'bg-danger', icone: 'fa-times', titulo: presencaStr };
        }
        if (s.includes('COMPARECEU')) {
            return { cor: 'bg-success', icone: 'fa-check', titulo: presencaStr };
        }
        if (s.includes('AGUARDANDO')) {
            return { cor: 'bg-warning text-dark', icone: 'fa-clock', titulo: presencaStr };
        }
        return { cor: 'bg-info', icone: 'fa-user', titulo: presencaStr };
    };

    const todosAguardando = lista.every(p => !p.presenca || p.presenca.toUpperCase().includes('AGUARDANDO'));

    if (todosAguardando) {
        $c.append(`
            <div class="alert alert-warning shadow-sm py-2 px-3 mb-2 d-flex align-items-center">
                <i class="fas fa-clock mr-2 fa-lg"></i>
                <div><strong>${lista.length} pacientes</strong> aguardando chamada.</div>
            </div>
        `);
    }

    const $scroll = $('<div style="max-height: 250px; overflow-y: auto; padding-right: 5px;"></div>');

    lista.forEach(p => {
        const visual = getStatusVisual(p.presenca);

        $scroll.append(`
            <div class="row align-items-center mb-1 bg-white border rounded p-2 shadow-sm mx-0">
                <div class="col-8 text-dark font-weight-bold text-truncate" style="font-size:.9rem">${p.nome_pessoa}</div>
                <div class="col-4 d-flex justify-content-center">
                    <div class="${visual.cor} rounded-circle d-flex align-items-center justify-content-center" 
                         title="${visual.titulo}"
                         style="width:24px; height:24px;">
                        <i class="fas ${visual.icone}" style="font-size:.7rem"></i>
                    </div>
                </div>
            </div>
        `);
    });

    $c.append($scroll);
}

function RenderizarPessoasDoDetalhe(lista) {
    const $c = $('#det_evento_pessoas').empty();
    
    if (!lista.length) {
        $c.append('<span class="text-muted small">Nenhum membro na equipe.</span>');
        return;
    }
    
    lista.forEach(p => {
        $c.append(`
            <div class="mb-1 bg-white border rounded p-2 shadow-sm d-flex align-items-center">
                <!-- Avatar redondo cinza -->
                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center mr-2" style="width:28px; height:28px; min-width:28px;">
                    <i class="fas fa-user-md" style="font-size:.8rem"></i>
                </div>
                <!-- Nome e Função empilhados -->
                <div style="flex: 1; overflow: hidden;">
                    <div class="text-dark font-weight-bold text-truncate" style="font-size:.9rem">${p.nome_pessoa}</div>
                    <div class="text-muted" style="font-size:.75rem; white-space: normal;">${p.papel || '—'}</div>
                </div>
            </div>
        `);
    });
}




function ResumoSerieDetalhe(ev) {
    const freqMapa = { 265: 'Diário', 266: 'Semanal', 267: 'Mensal' };
    const freq = freqMapa[Number(ev.frequencia_id_evento_serie)] || '—';
    const intervalo = Number(ev.intervalo_evento_serie) || 1;
    const unidade = { 265: 'dia(s)', 266: 'semana(s)', 267: 'mês(es)' }[Number(ev.frequencia_id_evento_serie)] || '';

    let txt = `<strong class="text-dark">${freq}</strong>, a cada ${intervalo} ${unidade}`;

    if (Number(ev.frequencia_id_evento_serie) === FREQUENCIA_SEMANAL && ev.dias_semana_evento_serie) {
        const labels = String(ev.dias_semana_evento_serie).split(',')
            .filter(Boolean).map(Number).map(d => ROTULOS[d]).join(', ');
        txt += ` (${labels})`;
    }
    if (ev.data_fim_evento_serie) {
        txt += ` — repete até <strong class="text-dark">${formatarData(ev.data_fim_evento_serie)}</strong>`;
    }
    return txt;
}


// Regras do CTRL/model
function AplicarRegrasDeAcaoNoDetalhe(status, ev) {
    const ehSerie = ev.evento_serie_id_evento !== null;

    // Editar: só AGENDADO. O CTRL bloqueia se já iniciou (-26)
    const podeEditar = status === AGENDADO;

    // Cancelar: AGENDADO ou EM_ANDAMENTO. O CTRL bloqueia realizado (-21) e já cancelado (-20)
    const podeCancelar = status === AGENDADO || status === EM_ANDAMENTO;

    // Presença: só depois de iniciado e não cancelado
    const podePresenca = (status === EM_ANDAMENTO || status === REALIZADO);

    $('#det_btn_editar').toggleClass('d-none', !podeEditar);
    $('#det_btn_cancelar').toggleClass('d-none', !podeCancelar);
    $('#det_btn_presenca').toggleClass('d-none', !podePresenca);
}

// ---- Pontes para outras modais (implementadas nos 3B-2 e 3B-3) ----
function AbrirEdicaoDoDetalhe() {
    const d = DetalheEventoAtual();
    if (!d) return;
    $('#modal_evento_detalhe').modal('hide');
    // função já existe em evento_form_modal.js
    AbrirModalEditarEvento(d.evento.id_evento);
}

function AbrirModalCancelarDoDetalhe() {
    const d = DetalheEventoAtual();
    if (d) AbrirModalCancelarEvento(d);
}

function AbrirModalPresencaDoDetalhe() {
    if (typeof AbrirModalPresencaEvento === 'function') {
        AbrirModalPresencaEvento(DetalheEventoAtual());
    } else {
        Mensagem('Presença chega na Parte 3B-3.', COR_MSG_ATENCAO);
    }
}