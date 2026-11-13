// Cor e ícone de cada grupo de tipo (calendário e legenda)
const TIPO_EVENTO_VISUAL = {
    [GRUPO_TERAPEUTICO_PSICOLOGICO]: { label: 'Terapêutico e psicológico',    cor: '#6f42c1', icone: 'fa-brain' },
    [GRUPO_ROTINA_DESENVOLVIMENTO]:  { label: 'Rotina e desenvolvimento',     cor: '#17a2b8', icone: 'fa-clipboard-list' },
    [GRUPO_ATIVIDADE_FISICA]:        { label: 'Atividade física e bem-estar', cor: '#28a745', icone: 'fa-running' },
    [GRUPO_CONVIVENCIA]:             { label: 'Convivência e reintegração',   cor: '#fd7e14', icone: 'fa-users' },
    [GRUPO_MEDICAMENTOS_ENFERMAGEM]: { label: 'Medicamentos e enfermagem',    cor: '#e83e8c', icone: 'fa-pills' },
    [GRUPO_SAIDAS_EXTERNAS]:         { label: 'Saídas e deslocamentos',       cor: '#007bff', icone: 'fa-door-open' },
    [GRUPO_ADMISSAO_EVOLUCAO]:       { label: 'Admissão e evolução clínica',  cor: '#343a40', icone: 'fa-notes-medical' },
};
const TIPO_EVENTO_VISUAL_PADRAO = { label: 'Outros', cor: '#6c757d', icone: 'fa-calendar' };

const STATUS_EVENTO_LABEL = {
    [AGENDADO]:     'Agendado',
    [EM_ANDAMENTO]: 'Em andamento',
    [REALIZADO]:    'Realizado',
    [CANCELADO]:    'Cancelado',
};
const STATUS_EVENTO_COR = {
    [AGENDADO]:     '#007bff',
    [EM_ANDAMENTO]: '#28a745',
    [REALIZADO]:    '#6c757d',
    [CANCELADO]:    '#dc3545',
};

const FREQUENCIA_LABEL = {
    [FREQUENCIA_DIARIA]:  'Diária',
    [FREQUENCIA_SEMANAL]: 'Semanal',
    [FREQUENCIA_MENSAL]:  'Mensal',
};
