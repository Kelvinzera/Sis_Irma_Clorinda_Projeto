const EVENTO_ERRO_MSG = {
    [ERRO_TECNICO]:                    'Erro técnico. Tente novamente ou contate o suporte.',
    [TITULO_INVALIDO]:                 'Informe um título de até 150 caracteres.',
    [TIPO_INVALIDO]:                   'Selecione um tipo de evento válido.',
    [PERIODO_INVALIDO]:                'O período está inválido: verifique início e fim.',
    [DIA_INTEIRO_INVALIDO]:            'Indicador de "dia inteiro" inválido.',
    [LOCAL_INVALIDO]:                  'O local deve ter no máximo 45 caracteres.',
    [PACIENTE_OBRIGATORIO]:            'Este tipo de evento exige ao menos um paciente.',
    [PACIENTE_INVALIDO]:               'Um ou mais pacientes são inválidos ou não existem.',
    [PESSOA_INVALIDA]:                 'Uma ou mais pessoas são inválidas ou não existem.',
    [PAPEL_INVALIDO]:                  'Selecione um papel válido para cada pessoa.',
    [PARTICIPANTE_DUPLICADO]:          'Um paciente não pode ser incluído também como pessoa da equipe.',
    [FREQUENCIA_INVALIDA]:             'Selecione uma frequência válida para a série.',
    [INTERVALO_INVALIDO]:              'O intervalo deve ser 1 ou mais.',
    [DIA_SEMANA_INVALIDO]:             'Um dos dias da semana é inválido.',
    [DATA_FIM_SERIE_INVALIDA]:         'A data-fim da série deve ser maior ou igual ao início.',
    [LIMITE_OCORRENCIAS_EXCEDIDO]:     'A série geraria ocorrências demais. Reduza o período ou aumente o intervalo.',
    [SERIE_SEM_OCORRENCIAS]:           'A série não gerou nenhuma ocorrência com esses parâmetros.',
    [EVENTO_NAO_ENCONTRADO]:           'Evento não encontrado.',
    [ESCOPO_INVALIDO]:                 'Escolha se a ação vale só para este evento ou também para os seguintes.',
    [EVENTO_JA_CANCELADO]:             'Este evento já está cancelado.',
    [EVENTO_JA_REALIZADO]:             'Este evento já foi realizado e não pode ser cancelado.',
    [MOTIVO_CANCELAMENTO_INVALIDO]:    'Selecione um motivo de cancelamento válido.',
    [PRESENCA_INVALIDA]:               'Selecione um status de presença válido.',
    [EVENTO_NAO_INICIADO]:             'Só é possível registrar presença depois do início do evento.',
    [PACIENTE_NAO_PARTICIPA]:          'Um ou mais pacientes não fazem parte deste evento.',
    [EVENTO_JA_INICIADO]:              'Este evento já começou e não pode mais ser editado.',
    [PERIODO_SOBREPOE_SERIE]:          'O novo início sobrepõe ocorrências da série anterior. Ajuste a data.',
    [CONFLITO_HORARIO]: 'Conflito de horário! Um ou mais pacientes ou membros da equipe já possuem eventos neste mesmo período.',
};

function MensagemEvento(codigo) {
    Mensagem(EVENTO_ERRO_MSG[parseInt(codigo)] || MSG_ERRO_CALL_API, COR_MSG_ATENCAO);
}


