

// Monta o payload do formulário no formato que o EventoEndPoint espera.
// Não inclui usuario_id nem datas de criação/atualização — a API injeta (item 6).
function MontarPayloadEvento(form, idEvento, escopo) {
    const editando = !!idEvento;
    const allDay = !!form.dia_inteiro;

    const normaliza = (v) => {
        if (!v) return '';
        const s = v.replace('T', ' ');
        // AllDay: usa 00:00:00; o CTRL renormaliza para 00:00:00/23:59:59
        if (allDay) return s.split(' ')[0] + ' 00:00:00';
        return s.length === 16 ? s + ':00' : s;
    };

    const payload = {
        endpoint: API_CADASTRAR_EVENTO,   // trocado abaixo em edição
        titulo_evento: (form.titulo || '').trim(),
        tipo_evento: form.tipo_evento,
        dia_inteiro_evento: allDay ? 1 : 0,
        data_inicio_evento: normaliza(form.data_inicio),
        data_fim_evento: normaliza(form.data_fim),
        local_evento: form.local || '',
        obs_evento: form.obs || '',
        pacientes_evento: form.pacientes || [],
        pessoas_evento: form.pessoas || [],
        papeis_evento: form.papeis || [],   // paralelo a pessoas
    };

    if (form.frequencia) {
        payload.frequencia_evento_serie = form.frequencia;
        payload.intervalo_evento_serie = Number(form.intervalo) || 1;
        payload.dias_semana_evento_serie =
            form.frequencia === FREQUENCIA_SEMANAL ? (form.dias_semana || []) : [];
        payload.data_fim_evento_serie = form.data_fim_serie || '';
    }

    if (editando) {
        payload.endpoint = API_EDITAR_EVENTO;
        payload.id_evento = idEvento;
        payload.escopo_alteracao_evento = escopo;
    }

    return payload;
}


// --------- FEED DO CALENDÁRIO ---------
async function ListarEventosIntervaloAPI(dataInicio, dataFim) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_LISTAR_EVENTOS_INTERVALO,
                data_inicio_evento: dataInicio,
                data_fim_evento: dataFim,
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }

        //  Assumo 'result' com o array. Se o envelope for { result:1, data:[...] },
        //   troque a linha abaixo por: return objDados.data;
        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[ListarEventosIntervaloAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}


// --------- DETALHE ---------
async function BuscarEventoPorIdAPI(idEvento) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_BUSCAR_EVENTO_POR_ID,
                id_evento: idEvento,
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }

        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[BuscarEventoPorIdAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}


// --------- CADASTRAR ---------
async function CadastrarEventoAPI(payload) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(payload),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }

        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[CadastrarEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}


// --------- EDITAR ---------
async function EditarEventoAPI(payload) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(payload),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }

        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[EditarEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}


// --------- CANCELAR ---------
async function CancelarEventoAPI(idEvento, escopo, motivo) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_CANCELAR_EVENTO,
                id_evento: idEvento,
                escopo_alteracao_evento: escopo,
                motivo_cancelamento_evento: motivo,
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }

        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[CancelarEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}


// --------- REGISTRAR PRESENÇA ---------
async function RegistrarPresencaEventoAPI(idEvento, pacientes, presenca) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_REGISTRAR_PRESENCA,
                id_evento: idEvento,
                pacientes_evento: pacientes,
                presenca_evento: presenca,
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);

        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }

        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[RegistrarPresencaEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}


// ============================================================
// CACHE DE DOMÍNIOS — um objeto só, não uma global por domínio
// ============================================================
const EventoDominiosCache = {
    gruposTipoEvento: null,
    papeis: null,
    frequencias: null,
    motivos: null,
    presencas: null,
    itensPorGrupo: new Map(),
};

function NormalizarItemDominio(item) {
    if (!item || typeof item !== 'object') return null;
    const id = item.id_dominio_item
        ?? item.id_dominio_grupo
        ?? item.id_pessoa
        ?? item.pessoa_id_paciente
        ?? item.id
        ?? null;
    const nome = (item.valor_dominio_item
        ?? item.nome_dominio_grupo
        ?? item.nome_pessoa
        ?? item.nome
        ?? '').toString().trim();
    if (id === null || !nome) return null;
    return { id: Number(id), nome };
}


// ============================================================
// MONTAGEM DE PAYLOAD (pertence a esta camada)
// ============================================================
function MontarPayloadEvento(form, idEvento, escopo) {
    const editando = !!idEvento;
    const allDay = !!form.dia_inteiro;

    const normaliza = (v) => {
        if (!v) return '';
        const s = v.replace('T', ' ');
        if (allDay) return s.split(' ')[0] + ' 00:00:00';
        return s.length === 16 ? s + ':00' : s;
    };

    const payload = {
        endpoint: API_CADASTRAR_EVENTO,
        titulo_evento: (form.titulo || '').trim(),
        tipo_evento: form.tipo_evento,
        dia_inteiro_evento: allDay ? 1 : 0,
        data_inicio_evento: normaliza(form.data_inicio),
        data_fim_evento: normaliza(form.data_fim),
        local_evento: form.local || '',
        obs_evento: form.obs || '',
        pacientes_evento: form.pacientes || [],
        pessoas_evento: form.pessoas || [],
        papeis_evento: form.papeis || [],
    };

    if (form.frequencia) {
        payload.frequencia_evento_serie = form.frequencia;
        payload.intervalo_evento_serie = Number(form.intervalo) || 1;
        payload.dias_semana_evento_serie =
            form.frequencia === FREQUENCIA_SEMANAL ? (form.dias_semana || []) : [];
        payload.data_fim_evento_serie = form.data_fim_serie || '';
    }

    if (editando) {
        payload.endpoint = API_EDITAR_EVENTO;
        payload.id_evento = idEvento;
        payload.escopo_alteracao_evento = escopo;
    }

    return payload;
}


// ============================================================
// CRUD DO EVENTO
// ============================================================
async function ListarEventosIntervaloAPI(dataInicio, dataFim) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_LISTAR_EVENTOS_INTERVALO,
                data_inicio_evento: dataInicio,
                data_fim_evento: dataFim,
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[ListarEventosIntervaloAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function BuscarEventoPorIdAPI(idEvento) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({ endpoint: API_BUSCAR_EVENTO_POR_ID, id_evento: idEvento }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[BuscarEventoPorIdAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function CadastrarEventoAPI(payload) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(payload),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[CadastrarEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function EditarEventoAPI(payload) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify(payload),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[EditarEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function CancelarEventoAPI(idEvento, escopo, motivo) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_CANCELAR_EVENTO,
                id_evento: idEvento,
                escopo_alteracao_evento: escopo,
                motivo_cancelamento_evento: motivo,
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[CancelarEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function RegistrarPresencaEventoAPI(idEvento, pacientes, presenca) {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_REGISTRAR_PRESENCA,
                id_evento: idEvento,
                pacientes_evento: pacientes,
                presenca_evento: presenca,
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        return objDados?.result ?? objDados;
    } catch (e) {
        console.error('[RegistrarPresencaEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}


// ============================================================
// DOMÍNIOS
// ============================================================
async function DetalharGrupoTipoEventoAPI() {
    if (EventoDominiosCache.gruposTipoEvento) 
        return EventoDominiosCache.gruposTipoEvento;

    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({ 
                endpoint: API_DETALHAR_GRUPO_TIPO_EVENTO 
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        const linhas = objDados?.result ?? objDados;
        const lista = Array.isArray(linhas) ? linhas.map(NormalizarItemDominio).filter(Boolean) : [];
        EventoDominiosCache.gruposTipoEvento = lista;
        return lista;
    } catch (e) {
        console.error('[DetalharGrupoTipoEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function DetalharItemTipoEventoAPI(dominioGrupo) {
    const grupoId = Number(dominioGrupo);
    if (!grupoId) return [];
    if (EventoDominiosCache.itensPorGrupo.has(grupoId)) {
        return EventoDominiosCache.itensPorGrupo.get(grupoId);
    }
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({
                endpoint: API_DETALHAR_ITEM_TIPO_EVENTO,
                dominio_grupo: grupoId,
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        const linhas = objDados?.result ?? objDados;
        const lista = Array.isArray(linhas) ? linhas.map(NormalizarItemDominio).filter(Boolean) : [];
        EventoDominiosCache.itensPorGrupo.set(grupoId, lista);
        return lista;
    } catch (e) {
        console.error('[DetalharItemTipoEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function DetalharPacienteEventoAPI() {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({ 
                endpoint: API_DETALHAR_PACIENTE_EVENTO 
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        const linhas = objDados?.result ?? objDados;
        return Array.isArray(linhas) ? linhas.map(NormalizarItemDominio).filter(Boolean) : [];
    } catch (e) {
        console.error('[DetalharPacienteEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function DetalharPessoaEventoAPI() {
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({ 
                endpoint: API_DETALHAR_PESSOA_EVENTO 
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        const linhas = objDados?.result ?? objDados;
        return Array.isArray(linhas) ? linhas.map(NormalizarItemDominio).filter(Boolean) : [];
    } catch (e) {
        console.error('[DetalharPessoaEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function DetalharPapelDesignadoEventoAPI() {
    if (EventoDominiosCache.papeis) return EventoDominiosCache.papeis;
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({ 
                endpoint: API_DETALHAR_PAPEL_DESIGNADO_PESSOA_EVENTO 
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        const linhas = objDados?.result ?? objDados;
        const lista = Array.isArray(linhas) ? linhas.map(NormalizarItemDominio).filter(Boolean) : [];
        EventoDominiosCache.papeis = lista;
        return lista;
    } catch (e) {
        console.error('[DetalharPapelDesignadoEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function DetalharTipoFrequenciaEventoAPI() {
    if (EventoDominiosCache.frequencias) return EventoDominiosCache.frequencias;
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({ 
                endpoint: API_DETALHAR_TIPO_FREQUENCIA_EVENTO 
            }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        const linhas = objDados?.result ?? objDados;
        const lista = Array.isArray(linhas) ? linhas.map(NormalizarItemDominio).filter(Boolean) : [];
        EventoDominiosCache.frequencias = lista;
        return lista;
    } catch (e) {
        console.error('[DetalharTipoFrequenciaEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function DetalharMotivoCancelamentoEventoAPI() {
    if (EventoDominiosCache.motivos) 
        return EventoDominiosCache.motivos;
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({ endpoint: API_DETALHAR_MOTIVO_CANCELAMENTO_EVENTO }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        const linhas = objDados?.result ?? objDados;
        const lista = Array.isArray(linhas) ? linhas.map(NormalizarItemDominio).filter(Boolean) : [];
        EventoDominiosCache.motivos = lista;
        return lista;
    } catch (e) {
        console.error('[DetalharMotivoCancelamentoEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}

async function DetalharStatusPresencaEventoAPI() {
    if (EventoDominiosCache.presencas) return EventoDominiosCache.presencas;
    try {
        const response = await fetch(BASE_URL_API_EVENTO(), {
            method: 'POST',
            headers: HEADER_COM_AUTENTICACAO(),
            body: JSON.stringify({ endpoint: API_DETALHAR_STATUS_PRESENCA_EVENTO }),
        });
        if (!response.ok) throw new Error(MSG_ERRO_CALL_API);
        const objDados = await response.json();
        if (objDados == NAO_AUTORIZADO) { Sair(); return null; }
        const linhas = objDados?.result ?? objDados;
        const lista = Array.isArray(linhas) ? linhas.map(NormalizarItemDominio).filter(Boolean) : [];
        EventoDominiosCache.presencas = lista;
        return lista;
    } catch (e) {
        console.error('[DetalharStatusPresencaEventoAPI]', e);
        Mensagem(MSG_ERRO_CALL_API, COR_MSG_ERRO);
        return null;
    }
}
