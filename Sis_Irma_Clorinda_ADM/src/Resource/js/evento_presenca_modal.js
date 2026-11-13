function AbrirModalPresencaEvento(detalheEvento) {
    if (!detalheEvento || !detalheEvento.pacientes) return;

    // Inicializa todos como presentes
    _listaPresentes = detalheEvento.pacientes.map(p => ({
        id: p.id_paciente,
        nome: p.nome_pessoa
    }));
    _listaFaltas = [];

    $('#modal_evento_detalhe').modal('hide');
    RenderizarListasPresenca();
    $('#modal_evento_presenca').data('id_evento', detalheEvento.evento.id_evento).modal('show');
}

function RenderizarListasPresenca() {
    const $pres = $('#lista_presentes').empty();
    const $falt = $('#lista_faltas').empty();

    // Desenha Presentes
    _listaPresentes.forEach(p => {
        $pres.append(`
            <div class="d-flex align-items-center justify-content-between border-bottom py-1 px-2 mb-1 bg-white rounded">
                <span class="text-truncate" style="font-size: .9rem;">${p.nome}</span>
                <button class="btn btn-sm text-danger" onclick="MoverParaFalta(${p.id})" title="Marcar falta">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `);
    });

    // Desenha Faltas
    _listaFaltas.forEach(p => {
        $falt.append(`
            <div class="d-flex align-items-center justify-content-between border-bottom py-1 px-2 mb-1 bg-white rounded">
                <span class="text-truncate text-muted" style="font-size: .9rem; text-decoration: line-through;">${p.nome}</span>
                <button class="btn btn-sm text-success" onclick="MoverParaPresente(${p.id})" title="Desfazer falta">
                    <i class="fas fa-undo"></i>
                </button>
            </div>
        `);
    });

    $('#pres_qtd_presentes').text(_listaPresentes.length);
    $('#pres_qtd_faltas').text(_listaFaltas.length);
}

function MoverParaFalta(id) {
    const idx = _listaPresentes.findIndex(p => p.id === id);
    if (idx > -1) {
        const [paciente] = _listaPresentes.splice(idx, 1);
        _listaFaltas.push(paciente);
        RenderizarListasPresenca();
    }
}

function MoverParaPresente(id) {
    const idx = _listaFaltas.findIndex(p => p.id === id);
    if (idx > -1) {
        const [paciente] = _listaFaltas.splice(idx, 1);
        _listaPresentes.push(paciente);
        RenderizarListasPresenca();
    }
}

async function SalvarPresencaEvento() {
    const idEvento = $('#modal_evento_presenca').data('id_evento');
    const idsPresentes = _listaPresentes.map(p => p.id);
    const idsFaltas = _listaFaltas.map(p => p.id);

    $('#btn_salvar_presenca').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Salvando...');

    try {
        let erro = false;

        // Se tem presentes, envia COMPARECEU
        if (idsPresentes.length > 0) {
            const r1 = await RegistrarPresencaEventoAPI(idEvento, idsPresentes, COMPARECEU);
            if (parseInt(r1) !== SUCESSO) erro = parseInt(r1);
        }

        // Se tem faltas, envia NAO_COMPARECEU
        if (!erro && idsFaltas.length > 0) {
            const r2 = await RegistrarPresencaEventoAPI(idEvento, idsFaltas, NAO_COMPARECEU);
            if (parseInt(r2) !== SUCESSO) erro = parseInt(r2);
        }

        if (erro) {
            MensagemEvento(erro);
        } else {
            $('#modal_evento_presenca').modal('hide');
            Mensagem('Chamada registrada com sucesso!', COR_MSG_SUCESSO);
            RecarregarCalendarioEventos();
        }
    } finally {
        $('#btn_salvar_presenca').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Confirmar Chamada');
    }
}
