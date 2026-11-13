let _calendarioEventos = null;

document.addEventListener('DOMContentLoaded', function () {
    MontarLegendaTipos();
    MontarLegendaStatus();
    IniciarCalendarioEventos();
});

// ---- Legenda ---------------------------------------------------------
function MontarLegendaTipos() {
    const el = document.getElementById('legenda_tipos');
    if (!el) return;
    el.innerHTML = Object.values(TIPO_EVENTO_VISUAL).map(v =>
        `<span class="evento-legenda-chip">
            <i class="fas ${v.icone}" style="color:${v.cor}"></i> ${v.label}
         </span>`
    ).join('');
}

function MontarLegendaStatus() {
    const el = document.getElementById('legenda_status');
    if (!el) return;
    el.innerHTML = Object.entries(STATUS_EVENTO_LABEL).map(([id, label]) =>
        `<span class="evento-legenda-chip">
            <span class="evento-legenda-dot" style="background:${STATUS_EVENTO_COR[id]}"></span> ${label}
         </span>`
    ).join('');
}

// ---- Datas -----------------------------------------------------------
// Converte Date → 'YYYY-MM-DD HH:mm:ss' (formato exigido pelo CTRL)
function DataParaAPI(d) {
    const p = n => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())} `
        + `${p(d.getHours())}:${p(d.getMinutes())}:${p(d.getSeconds())}`;
}

// ---- FullCalendar ----------------------------------------------------
function IniciarCalendarioEventos() {
    const el = document.getElementById('calendario');
    if (!el) return;

    _calendarioEventos = new FullCalendar.Calendar(el, {
        locale: 'pt-br',
        initialView: 'dayGridMonth',
        height: 700,
        nowIndicator: true,
        editable: false,
        selectable: false,
        dayMaxEvents: 3,
        eventDisplay: 'block',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },

        // Feed: o FC entrega Date objects em info.start / info.end (end é exclusivo)
        events: async function (info, successCallback) {
            const dias = (info.end - info.start) / 86400000;
            if (dias > INTERVALO_MAXIMO_DIAS) {
                Mensagem(
                    `O período visível excede o limite de ${INTERVALO_MAXIMO_DIAS} dias.`,
                    COR_MSG_ATENCAO
                );
                successCallback([]);
                return;
            }

            const inicio = DataParaAPI(info.start);
            const fim = DataParaAPI(new Date(info.end.getTime() - 1000));

            const linhas = await ListarEventosIntervaloAPI(inicio, fim);

            if (!Array.isArray(linhas)) {
                successCallback([]);
                return;
            }

            successCallback(EventosDeFeedParaFullCalendar(linhas));
        },

        // Conteúdo do card: ícone do tipo + título
        eventContent: function (arg) {
            const icone = arg.event.extendedProps.icone || 'fa-calendar';
            const wrap = document.createElement('div');
            wrap.className = 'evento-card-conteudo';

            const i = document.createElement('i');
            i.className = 'fas ' + icone + ' evento-card-icone';

            const span = document.createElement('span');
            span.className = 'fc-event-title';
            span.textContent = arg.event.title;

            wrap.appendChild(i);
            wrap.appendChild(span);
            return { domNodes: [wrap] };
        },

        eventClick: function (info) {
            info.jsEvent.preventDefault();
            AoClicarEvento(parseInt(info.event.id));
        },

        dateClick: function (info) {
            AoClicarNovoEvento(info.dateStr, info.allDay);
        },

        // Tooltip nativo montado a partir de extendedProps
        eventDidMount: function (info) {
            const p = info.event.extendedProps;
            const linhas = [info.event.title];
            if (p.statusLabel) linhas.push('Status: ' + p.statusLabel);
            if (p.tipoNome) linhas.push('Tipo: ' + p.tipoNome);
            if (p.local) linhas.push('Local: ' + p.local);
            if (p.pacientes) linhas.push('Pacientes: ' + p.pacientes);
            info.el.title = linhas.join('\n');

            // Aplica o filtro logo que o evento é desenhado na tela
            if (_filtroTipoAtivo || _filtroStatusAtivo) {
                const combinaTipo = !_filtroTipoAtivo || (Number(p.tipoPaiId) === _filtroTipoAtivo);
                const combinaStatus = !_filtroStatusAtivo || (Number(p.status) === _filtroStatusAtivo);

                if (!combinaTipo || !combinaStatus) {
                    info.el.classList.add('evento-filtrado-fora');
                }
            }
        },

    });

    _calendarioEventos.render();
}

// Refetch programático (usado pelas modais após salvar/cancelar)
function RecarregarCalendarioEventos() {
    if (_calendarioEventos) _calendarioEventos.refetchEvents();
}


// Dia inteiro: o FullCalendar trata o fim como EXCLUSIVO, então somamos 1 dia
function DiaSeguinteEvento(dataStr) {
    const d = new Date(dataStr.substring(0, 10) + 'T00:00:00');
    d.setDate(d.getDate() + 1);
    return DataParaAPI(d).substring(0, 10);
}

// Linhas do feed (back) -> eventos do FullCalendar
function EventosDeFeedParaFullCalendar(linhas) {
    return linhas.map(l => {
        const diaInteiro = Number(l.dia_inteiro_evento) === 1;
        const visual = TIPO_EVENTO_VISUAL[l.tipo_pai_id_evento] || TIPO_EVENTO_VISUAL_PADRAO;
        const status = Number(l.status_evento);

        const classes = ['evento-card'];
        if (status === CANCELADO) classes.push('evento-cancelado');
        if (status === REALIZADO) classes.push('evento-realizado');

        return {
            id: String(l.id_evento),
            title: l.titulo_evento,
            start: l.data_inicio_evento.replace(' ', 'T'),
            end: diaInteiro ? DiaSeguinteEvento(l.data_fim_evento) : l.data_fim_evento.replace(' ', 'T'),
            allDay: diaInteiro,
            backgroundColor: visual.cor,
            borderColor: STATUS_EVENTO_COR[status],
            classNames: classes,
            extendedProps: {
                icone: visual.icone,
                status: status,
                statusLabel: STATUS_EVENTO_LABEL[status],
                tipoNome: l.tipo_evento,
                local: l.local_evento,
                pacientes: l.pacientes,
                idSerie: l.evento_serie_id_evento,
            },
        };
    });
}




// ---- Variáveis de Estado do Filtro ----
let _filtroTipoAtivo = null;
let _filtroStatusAtivo = null;

// ---- Legenda ---------------------------------------------------------
function MontarLegendaTipos() {
    const el = document.getElementById('legenda_tipos');
    if (!el) return;
    el.innerHTML = Object.entries(TIPO_EVENTO_VISUAL).map(([id, v]) =>
        `<span class="evento-legenda-chip" style="cursor:pointer;" 
               data-tipo="${id}" onclick="AlternarFiltroTipo(${id})">
            <i class="fas ${v.icone}" style="color:${v.cor}"></i> ${v.label}
         </span>`
    ).join('');
}

function MontarLegendaStatus() {
    const el = document.getElementById('legenda_status');
    if (!el) return;
    el.innerHTML = Object.entries(STATUS_EVENTO_LABEL).map(([id, label]) =>
        `<span class="evento-legenda-chip" style="cursor:pointer;" 
               data-status="${id}" onclick="AlternarFiltroStatus(${id})">
            <span class="evento-legenda-dot" style="background:${STATUS_EVENTO_COR[id]}"></span> ${label}
         </span>`
    ).join('');
}

// ---- Lógica de Filtro ------------------------------------------------
function AlternarFiltroTipo(id) {
    // Se clicar no mesmo que já está ativo, desmarca. Se clicar em outro, muda.
    _filtroTipoAtivo = (_filtroTipoAtivo === id) ? null : id;
    AtualizarVisualLegenda();
    AplicarFiltroVisual();
}

function AlternarFiltroStatus(id) {
    _filtroStatusAtivo = (_filtroStatusAtivo === id) ? null : id;
    AtualizarVisualLegenda();
    AplicarFiltroVisual();
}

function AtualizarVisualLegenda() {
    // Tira o 'ativo' de todos
    $('.evento-legenda-chip').removeClass('ativo');

    // Põe o 'ativo' nos selecionados
    if (_filtroTipoAtivo) $(`.evento-legenda-chip[data-tipo="${_filtroTipoAtivo}"]`).addClass('ativo');
    if (_filtroStatusAtivo) $(`.evento-legenda-chip[data-status="${_filtroStatusAtivo}"]`).addClass('ativo');
}

// Aplica a classe de opacidade nos eventos do calendário
function AplicarFiltroVisual() {
    if (!_calendarioEventos) return;

    const eventos = _calendarioEventos.getEvents();

    eventos.forEach(ev => {
        const props = ev.extendedProps;

        // Verifica se o evento combina com os filtros ativos
        const combinaTipo = !_filtroTipoAtivo || (Number(props.tipoPaiId) === _filtroTipoAtivo);
        const combinaStatus = !_filtroStatusAtivo || (Number(props.status) === _filtroStatusAtivo);

        // Busca o elemento no DOM (FullCalendar v6 usa data-event-id)
        const $el = $(`.fc-event[data-event-id="${ev.id}"]`);

        if ($el.length > 0) {
            if (combinaTipo && combinaStatus) {
                $el.removeClass('evento-filtrado-fora');
            } else {
                $el.addClass('evento-filtrado-fora');
            }
        }
    });
}

