async function AbrirModalCancelarEvento(detalheEvento) {
    if (!detalheEvento || !detalheEvento.evento) return;

    const ev = detalheEvento.evento;
    
    // Fecha a modal de detalhe (opcional, mas melhora a UX)
    $('#modal_evento_detalhe').modal('hide');

    // Guarda o ID do evento na modal
    $('#modal_evento_cancelar').data('id_evento', ev.id_evento);

    // Limpa e carrega os motivos
    const $motivo = $('#cancel_motivo').empty().append('<option value="">Carregando...</option>');
    const motivos = await DetalharMotivoCancelamentoEventoAPI() || [];
    
    $motivo.empty().append('<option value="">Selecione o motivo...</option>');
    motivos.forEach(m => {
        $motivo.append(new Option(m.nome, m.id));
    });

    // Mostra o escopo só se for série
    const temSerie = ev.evento_serie_id_evento !== null;
    $('#cancel_escopo_bloco').toggleClass('d-none', !temSerie);
    $('#cancel_escopo_este').prop('checked', true); // Reseta para o padrão

    $('#modal_evento_cancelar').modal('show');
}

async function ConfirmarCancelamentoEvento() {
    const idEvento = $('#modal_evento_cancelar').data('id_evento');
    const motivo = Number($('#cancel_motivo').val());
    const escopo = Number($('input[name="cancel_escopo"]:checked').val()) || SOMENTE_ESTE;

    if (!motivo) {
        Mensagem('Selecione o motivo do cancelamento.', COR_MSG_ATENCAO);
        return;
    }

    $('#btn_confirmar_cancelamento').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Cancelando...');

    try {
        const retorno = await CancelarEventoAPI(idEvento, escopo, motivo);
        const codigo = parseInt(retorno);

        if (codigo === SUCESSO) {
            $('#modal_evento_cancelar').modal('hide');
            Mensagem('Evento cancelado com sucesso.', COR_MSG_SUCESSO);
            RecarregarCalendarioEventos();
        } else {
            MensagemEvento(codigo);
        }
    } finally {
        $('#btn_confirmar_cancelamento').prop('disabled', false).html('<i class="fas fa-ban mr-1"></i> Confirmar Cancelamento');
    }
}
