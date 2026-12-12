

const API_CADASTRAR_DOMINIO = "CadastrarDominioAPI";
const API_CARREGAR_DOMINIO = "ConsultarDominioAPI";
const API_ALTERAR_DOMINIO = "AlterarDominioAPI";
const API_EXCLUIR_DOMINIO = "ExcluirDominioAPI";
const API_FILTRAR_DOMINIO = "FiltrarDominioAPI";

const API_VERIFICAR_MODULO_DOMINIO = "VerificarModuloDominioAPI";

const API_CADASTRAR_DOMINIO_GRUPO = "CadastrarDominioGrupoAPI";
const API_CARREGAR_DOMINIO_GRUPO = "ConsultarDominioGrupoAPI";
const API_ALTERAR_DOMINIO_GRUPO = "AlterarDominioGrupoAPI";
const API_EXCLUIR_DOMINIO_GRUPO = "ExcluirDominioGrupoAPI";
const API_VERIFICAR_NOME_DOMINIO_GRUPO = "VerificarNomeDominioGrupoAPI";

const API_CADASTRAR_DOMINIO_GRUPO_ITEM = "CadastrarDominioGrupoItemAPI";
const API_CARREGAR_DOMINIO_GRUPO_ITEM = "ConsultarDominioGrupoItemAPI";
const API_ALTERAR_DOMINIO_GRUPO_ITEM = "AlterarDominioGrupoItemAPI";
const API_EXCLUIR_DOMINIO_GRUPO_ITEM = "ExcluirDominioGrupoItemAPI";

//FINANCEIRO
//CONTA_BANCARIA ficou como o patinho feio dos nomes
const API_CADASTRAR_CONTA_BANCARIA = "CadastrarContaBancariaAPI";
const API_CARREGAR_CONTA_BANCARIA = "ConsultarContaBancariaAPI";
const API_ALTERAR_CONTA_BANCARIA = "AlterarContaBancariaAPI";
const API_EXCLUIR_CONTA_BANCARIA = "ExcluirContaBancariaAPI";

const API_DETALHAR_TIPO_CONTA_BANCARIA = "DetalharTipoContaBancariaAPI";
const ID_GRUPO_FINANCEIRO_TIPO_CONTA = 41;
const API_DETALHAR_STATUS_CONTA_BANCARIA = "DetalharStatusContaBancariaAPI";
const ID_GRUPO_FINANCEIRO_STATUS_CONTA = 42;
const API_FILTRAR_CONTA_BANCARIA = "FiltrarContaBancariaAPI";

const API_VERIFICAR_NOME_CONTA_BANCARIA = "VerificarNomeContaBancariaAPI";

const ITEM_TIPO_CONTA = 41
const ITEM_STATUS_CONTA = 42


//CENTRO_CUSTOS
const API_CADASTRAR_CENTRO_CUSTOS = "CadastrarCentroCustosAPI";
const API_CARREGAR_CENTRO_CUSTOS = "ConsultarCentroCustosAPI";
const API_ALTERAR_CENTRO_CUSTOS = "AlterarCentroCustosAPI";
const API_EXCLUIR_CENTRO_CUSTOS = "ExcluirCentroCustosAPI";

const API_DETALHAR_PESSOA_CENTRO_CUSTOS = "DetalharPessoaCentroCustosAPI";
const API_DETALHAR_TIPO_CENTRO_CUSTOS = "DetalharTipoCentroCustosAPI";
const API_DETALHAR_STATUS_CENTRO_CUSTOS = "DetalharStatusCentroCustosAPI";

const API_FILTRAR_CENTRO_CUSTOS = "FiltrarCentroCustosAPI";

const API_VERIFICAR_NOME_CENTRO_CUSTOS = "VerificarNomeCentroCustosAPI";

const ITEM_PESSOA_CENTRO_CUSTOS = 82;
const ITEM_TIPO_CENTRO_CUSTOS = 55;
const ITEM_STATUS_CENTRO_CUSTOS = 56;


//CATEGORIA_DESPESA
const API_CADASTRAR_CATEGORIA_DESPESA = "CadastrarCategoriaDespesaAPI";
const API_CARREGAR_CATEGORIA_DESPESA = "ConsultarCategoriaDespesaAPI";
const API_ALTERAR_CATEGORIA_DESPESA = "AlterarCategoriaDespesaAPI";
const API_EXCLUIR_CATEGORIA_DESPESA = "ExcluirCategoriaDespesaAPI";
const API_FILTRAR_CATEGORIA_DESPESA = "FiltrarCategoriaDespesaAPI";

const API_VERIFICAR_NOME_CATEGORIA_DESPESA = "VerificarNomeCategoriaDespesaAPI";
const API_DETALHAR_TIPO_CATEGORIA_DESPESA = "DetalharTipoCategoriaDespesaAPI";
const API_DETALHAR_STATUS_CATEGORIA_DESPESA = "DetalharStatusCategoriaDespesaAPI";
const API_DETALHAR_SUPERIOR_CATEGORIA_DESPESA = "DetalharSuperiorCategoriaDespesaAPI";
const API_DETALHAR_COR_CATEGORIA_DESPESA = "DetalharCorCategoriaDespesaAPI";
const API_DETALHAR_CENTRO_CUSTOS_CATEGORIA_DESPESA = "DetalharCentroCustosCategoriaDespesaAPI";

const ITEM_TIPO_CATEGORIA_DESPESA = 50;
const ITEM_STATUS_CATEGORIA_DESPESA = 51;
const ITEM_COR_CATEGORIA_DESPESA = 52;

const API_BUSCAR_FILHOS_CATEGORIA = "VerificarExcluirNomeCategoriaDespesaAPI";


//CATEGORIA_RECEITA
const API_CADASTRAR_CATEGORIA_RECEITA = "CadastrarCategoriaReceitaAPI";
const API_CARREGAR_CATEGORIA_RECEITA = "ConsultarCategoriaReceitaAPI";
const API_ALTERAR_CATEGORIA_RECEITA = "AlterarCategoriaReceitaAPI";
const API_EXCLUIR_CATEGORIA_RECEITA = "ExcluirCategoriaReceitaAPI";
const API_FILTRAR_CATEGORIA_RECEITA = "FiltrarCategoriaReceitaAPI";

const API_VERIFICAR_NOME_CATEGORIA_RECEITA = "VerificarNomeCategoriaReceitaAPI";
const API_DETALHAR_TIPO_CATEGORIA_RECEITA = "DetalharTipoCategoriaReceitaAPI";
const API_DETALHAR_STATUS_CATEGORIA_RECEITA = "DetalharStatusCategoriaReceitaAPI";
const API_DETALHAR_SUPERIOR_CATEGORIA_RECEITA = "DetalharSuperiorCategoriaReceitaAPI";
const API_DETALHAR_COR_CATEGORIA_RECEITA = "DetalharCorCategoriaReceitaAPI";

const ITEM_COR_CATEGORIA_RECEITA = 52;
const ITEM_TIPO_CATEGORIA_RECEITA = 53;
const ITEM_STATUS_CATEGORIA_RECEITA = 54;

const API_BUSCAR_FILHOS_CATEGORIA_RECEITA = "VerificarExcluirNomeCategoriaReceitaAPI";


// MOVIMENTAÇÃO FINANCEIRA
const API_CADASTRAR_EM_ABERTO_MOV_FINANCEIRA = "CadastrarEmAbertoMovFinanceiraAPI";
const API_CARREGAR_MOV_FINANCEIRA = "ConsultarMovFinanceiraAPI";
const API_ALTERAR_MOV_FINANCEIRA = "AlterarMovFinanceiraAPI";
const API_EXCLUIR_MOV_FINANCEIRA = "ExcluirMovFinanceiraAPI";
const API_FILTRAR_MOV_FINANCEIRA = "FiltrarMovFinanceiraAPI";

const API_STATUS_CONCILIACAO_MOV_FINANCEIRA = "AlterarStatusConciliacaoMovFinanceiraAPI";

const API_DETALHAR_CENTRO_CUSTOS_MOV_FIN = "DetalharCentroCustosMovFinanceiraAPI";
const API_DETALHAR_CONTA_BANCARIA_MOV_FIN = "DetalharContaBancariaMovFinanceiraAPI";

const API_DETALHAR_TIPO_MOV_FIN = "DetalharTipoMovFinanceiraAPI";
const API_DETALHAR_DESPESA_MOV_FIN = "DetalharDespesaMovFinanceiraAPI";
const API_DETALHAR_RECEITA_MOV_FIN = "DetalharReceitaMovFinanceiraAPI";

const API_DETALHAR_PACIENTE_MOV_FIN = "DetalharPacienteMovFinanceiraAPI";
const API_DETALHAR_PESSOA_MOV_FIN = "DetalharFornecedorMovFinanceiraAPI";
const API_DETALHAR_FORMA_PG_MOV_FIN = "DetalharFormaPgMovFinanceiraAPI";

const API_BAIXA_MOV_FIN = "BaixaMovFinanceiraAPI";
const API_CANCELAMENTO_MOV_FIN = "CancelamentoMovFinanceiraAPI";
const API_RESTAURAR_MOV_FIN = "RestaurarMovFinanceiraAPI";
const API_ESTORNO_MOV_FIN = "EstornoMovFinanceiraAPI";

const MOV_FIN_ENTRADA = 188;
const MOV_FIN_SAIDA = 189;

const MOV_FINANCEIRA_EM_ABERTO = 1;
const MOV_FINANCEIRA_PAGO = 2;
const MOV_FINANCEIRA_VENCIDO = 3;
const MOV_FINANCEIRA_RECUSADO = 4;
const MOV_FINANCEIRA_ESTORNADO = 5;

const MOV_FINANCEIRA_CONCILIADA = 1;
const MOV_FINANCEIRA_NAO_CONCILIADA = 2;


//PLANO_FINANCEIRO
const API_CADASTRAR_PLANO_FINANCEIRO = "CadastrarPlanoFinanceiroAPI";
const API_CARREGAR_DETALHADO_PLANO_FINANCEIRO = "CarregarDetalhadoMovPlanoFinanceiroAPI";
const API_ALTERAR_PLANO_FINANCEIRO = "AlterarPlanoFinanceiroAPI";
const API_EXCLUIR_PLANO_FINANCEIRO = "ExcluirPlanoFinanceiroAPI";
const API_FILTRAR_PLANO_FINANCEIRO = "FiltrarPlanoFinanceiroAPI";

const API_DETALHAR_CONTA_BANCARIA_PLANO_FINANCEIRO = "DetalharContaBancariaPlanoFinanceiroAPI";
const API_DETALHAR_TIPO_PLANO_FINANCEIRO = "DetalharTipoPlanoFinanceiroAPI";
const API_DETALHAR_PACIENTE_PLANO_FINANCEIRO = "DetalharPacientePlanoFinanceiroAPI";
const API_DETALHAR_PESSOA_PLANO_FINANCEIRO = "DetalharFornecedorPlanoFinanceiroAPI";

const API_RENEGOCIAR_PLANO_FINANCEIRO = "RenegociarPlanoFinanceiroAPI";
const API_CANCELAMENTO_PLANO_FINANCEIRO = "CancelamentoPlanoFinanceiroAPI";
const API_RESTAURAR_PLANO_FINANCEIRO = "RestaurarPlanoFinanceiroAPI";

const ACOLHIMENTO_BENEFICIENTE = 126;

const TIPO_ENTRADA_RECEITA = 118;

const CATEGORIA_DESPESA_ACOLHIMENTO_BENEFICENTE = 27;

const API_ALTERAR_PLANO_FINANCEIRO_COMPLETO = "AlterarPlanoFinanceiroCompletoAPI";
const API_ALTERAR_PLANO_FINANCEIRO_RESTRITO = "AlterarPlanoFinanceiroRestritoAPI";


//FECHAMENTO_FINANCEIRO
const API_CADASTRAR_ALTERAR_FECHAMENTO_FINANCEIRO = "CadastrarOuAlterarFechamentoFinanceiroAPI";
const API_CONSULTAR_RESUMO_FECHAMENTO_FINANCEIRO = "ConsultarResumoFechamentoFinanceiroAPI";
const API_REABRIR_FECHAMENTO_FINANCEIRO = "ReabrirFechamentoFinanceiroAPI";

const API_DETALHAR_MES_FECHAMENTO_FINANCEIRO = "DetalharMesFechamentoFinanceiroAPI";
const API_DETALHAR_ANO_FECHAMENTO_FINANCEIRO = "DetalharAnoFechamentoFinanceiroAPI";

const API_LISTAR_LANCAMENTOS_PAGOS_NAO_CONCILIADOS_FECHAMENTO_FINANCEIRO = "ListarLancamentosPagosNaoConciliadosAPI";
const API_LISTAR_TITULOS_ABERTO_VENCIDO_FECHAMENTO_FINANCEIRO = "ListarTitulosEmAbertoVencidosAPI";

const API_CARREGAR_FECHAMENTO_FINANCEIRO = "CarregarFechamentoFinanceiroAPI";



//PESSOAS
const API_CADASTRAR_PESSOA = "CadastrarPessoaAPI";
const API_CARREGAR_PESSOA = "CarregarPessoaAPI";
const API_ALTERAR_PESSOA = "AlterarPessoaAPI";
const API_EXCLUIR_PESSOA = "ExcluirPessoaAPI";
const API_FILTRAR_PESSOA = "FiltrarPessoaAPI";

const API_DETALHAR_SEXO_PESSOA = "DetalharSexoPessoaAPI";
const ID_SEXO_PESSOA = 43;
const API_DETALHAR_TIPO_PESSOA = "DetalharTipoPessoaAPI";
const ID_TIPO_PESSOA = 44;
const API_DETALHAR_PROFISSAO_PESSOA = "DetalharProfissaoPessoaAPI";
const ID_PROFISSAO_PESSOA = 45;

const STATUS_CONTA_ATIVA = 1;

const API_VERIFICAR_NOME_PESSOA = "VerificarNomePessoaAPI";


//PACIENTE
const API_CADASTRAR_PACIENTE = "CadastrarPacienteAPI";
const API_CARREGAR_PACIENTE = "ConsultarPacienteAPI";
const API_ALTERAR_PACIENTE = "AlterarPacienteAPI";
const API_EXCLUIR_PACIENTE = "ExcluirPacienteAPI";
const API_FILTRAR_PACIENTE = "FiltrarPacienteAPI";

const API_DETALHAR_PACIENTE_NAO_CADASTRADO = "DetalharPacienteNaoCadastradoAPI";
const API_DETALHAR_STATUS_PACIENTE = "DetalharStatusPacienteAPI";
const API_DETALHAR_PESSOA_RESPONSAVEL_PACIENTE = "DetalharPessoaResponsavelPacienteAPI";
const API_EXIBIR_NOME_PACIENTE_CADASTRADO = "ExibirNomePacienteCadastrado";


const GRUPO_TIPO_RECEITA_MEDICA = 60; //agora temos um padrão para grupo - item. Todas as váriaveis de ITEM.... devem ser reavaliadas, pois provavelmente são GRUPO...
//na verdade tudos irão para a Util

const ITEM_PESSOA_TIPO_PACIENTE = 28; // id item ACOLHIDO/PACIENTE (a partira daqui, essas const seram mapeadas)
const ITEM_PESSOA_TIPO_RESPONSAVEL = 82;
const ITEM_PESSOA_TIPO_MEDICO = 106;

const ITEM_STATUS_PACIENTE_INATIVO = 93;



//ALIMENTO
const API_CADASTRAR_ALIMENTO = "CadastrarAlimentoAPI";
const API_CARREGAR_ALIMENTO = "ConsultarAlimentoAPI";
const API_ALTERAR_ALIMENTO = "AlterarAlimentoAPI";
const API_EXCLUIR_ALIMENTO = "ExcluirAlimentoAPI";
const API_FILTRAR_ALIMENTO = "FiltrarAlimentoAPI";

const API_DETALHAR_CATEGORIA_ALIMENTO = "DetalharCategoriaAlimentoAPI";
const ID_CATEGORIA_ALIMENTO = 47;
const API_DETALHAR_UND_MED_ALIMENTO = "DetalharUndMedidaAlimentoAPI";
const ID_UND_MED_ALIMENTO = 46;

const API_VERIFICAR_NOME_ALIMENTO = "VerificarNomeAlimentoAPI";



//ALMOXARIFADO/INVENTARIO
const API_CADASTRAR_INVENTARIO = "CadastrarInventarioAPI";
const API_CARREGAR_INVENTARIO = "ConsultarInventarioAPI";
const API_ALTERAR_INVENTARIO = "AlterarInventarioAPI";
const API_EXCLUIR_INVENTARIO = "ExcluirInventarioAPI";
const API_FILTRAR_INVENTARIO = "FiltrarInventarioAPI";

const API_DETALHAR_CATEGORIA_INVENTARIO = "DetalharCategoriaInventarioAPI";

const API_DETALHAR_UND_MED_INVENTARIO = "DetalharUndMedidaInventarioAPI";
const ID_UND_MED_INVENTARIO = 58;

const API_VERIFICAR_NOME_INVENTARIO = "VerificarNomeInventarioAPI";



//MEDICAMENTO
const API_CADASTRAR_MEDICAMENTO = "CadastrarMedicamentoAPI";
const API_CARREGAR_MEDICAMENTO = "ConsultarMedicamentoAPI";
const API_ALTERAR_MEDICAMENTO = "AlterarMedicamentoAPI";
const API_EXCLUIR_MEDICAMENTO = "ExcluirMedicamentoAPI";
const API_FILTRAR_MEDICAMENTO = "FiltrarMedicamentoAPI";

const API_DETALHAR_COMPOSICAO_MEDICAMENTO = "DetalharComposicaoMedicamentoAPI";
const API_DETALHAR_UND_MEDIDA_CONCENTRACAO_MEDICAMENTO = "DetalharUnidadeMedidaConcentracaoMedicamentoAPI";
const API_DETALHAR_UND_BASE_ESTOQUE_MEDICAMENTO = "DetalharUnidadeBaseEstoqueIdMedicamentoAPI";
const API_DETALHAR_TIPO_MEDICAMENTO = "DetalharTipoMedicamentoAPI";
const API_DETALHAR_NIVEL_CONTROLE_MEDICAMENTO = "DetalharNivelControleMedicamentoAPI";

const ID_TIPO_MEDICAMENTO = 48;
const ID_NIVEL_CONTROLE_MEDICAMENTO = 49;

const MEDICAMENTO_CONTROLADO = 1;
const MEDICAMENTO_NAO_CONTROLADO = 2;

const API_VERIFICAR_NOME_MEDICAMENTO = "VerificarNomeMedicamentoAPI";


//MOVIMENTAÇÃO_MEDICAMENTO
const API_CADASTRAR_ENTRADA_MEDICAMENTO = "InserirEntradaMedicamentoAPI"

const API_CARREGAR_ESTOQUE_MEDICAMENTO = "ListarEstoqueMedicamentoAPI";
const API_CARREGAR_LOTE_MEDICAMENTO = "ListarLotesPorMedicamentoAPI";
const API_CARREGAR_ADM_LOTE_MEDICAMENTO = "ListarAdministracoesDoLoteMedicamentoAPI";

const API_ALTERAR_ENTRADA_MEDICAMENTO = "AlterarEntradaMedicamentoAPI";
const API_EXCLUIR_ENTRADA_MEDICAMENTO = "ExcluirEntradaMedicamentoAPI";
const API_FILTRAR_ENTRADA_MEDICAMENTO = "FiltrarEntradaMedicamentoAPI";
const API_AJUSTAR_SALDO_LOTE = "AjustarSaldoLoteAPI";

const API_CARREGAR_SELECT_MEDICAMENTO = "CarregarSelectMedicamentosAPI";
const API_CARREGAR_SELECT_TIPO_ENTRADA_MEDICAMENTO = "CarregarSelectTipoEntradaMedicamentoAPI";
const API_CARREGAR_SELECT_MOV_FINANCEIRA = "CarregarSelectMovFinanceiraAPI";
const API_CARREGAR_PACIENTE_ENTRADA_MEDICAMENTO = "DetalharPacienteEntradaMedicamentoAPI";

const API_CARREGAR_JUSTIFICATIVA_AJUSTE_SAIDA = "DetalharJustificativaAjusteSaidaAPI";
const API_CARREGAR_JUSTIFICATIVA_AJUSTE_ENTRADA = "DetalharJustificativaAjusteEntradaAPI";

const COMPRA_CLINICA = 148;
const DOACAO = 149;
const AJUSTE_ENTRADA = 150;
const AJUSTE_SAIDA = 231;
const COMPRA_DEDICADA_PACIENTE = 151;

const ENTRADA_ALTERADA = 1;
const ENTRADA_NAO_ENCONTRADA = -1;
const ENTRADA_DADOS_INVALIDOS = -2;
const ENTRADA_QTD_ABAIXO_CONSUMO = -3;
const ENTRADA_PRODUTO_VENCIDO = -4;

//RECEITAS MÉDICAS
const API_CADASTRAR_RECEITA_MEDICA = "CadastrarReceitaMedicaAPI";
const API_CARREGAR_RECEITA_MEDICA = "ConsultarReceitaMedicaAPI";
const API_ALTERAR_RECEITA_MEDICA = "AlterarReceitaMedicaAPI";
const API_EXCLUIR_RECEITA_MEDICA = "ExcluirReceitaMedicaAPI";
const API_FILTRAR_RECEITA_MEDICA = "FiltrarReceitaMedicaAPI";

const API_DETALHAR_PACIENTE_RECEITA_MEDICA = "DetalharPacienteReceitaMedicaAPI";
const API_DETALHAR_MEDICO_RECEITA_MEDICA = "DetalharMedicoReceitaMedicaAPI";
const API_DETALHAR_TIPO_RECEITA_MEDICA = "DetalharTipoReceitaMedicaAPI";


//const ID_TIPO_RECEITA_MEDICA = 48; REVER ESSA CONST, SE NÃO ALTEROU ALGUMA FUNÇÃO
const ID_TIPO_RECEITA_MEDICA = 60;

const API_DETALHAR_NIVEL_CONTROLE_RECEITA_MEDICA = "DetalharNivelControleReceitaMedicaAPI";
const ID_NIVEL_CONTROLE_RECEITA_MEDICA = 49;

const RECEITA_MEDICA_CONTROLADO = 1;
const RECEITA_MEDICA_NAO_CONTROLADO = 2;

const RECEITA_ATIVA = 1;
const RECEITA_VENCIDA = 0;


//RECEITA MÉDICA ITEM + APRAZAMENTO
const API_CADASTRAR_RECEITA_ITEM_APRAZAMENTO = "CadastrarReceitaItemAprazamentoAPI";
const API_ALTERAR_RECEITA_MEDICA_ITEM_APRAZAMENTO = "AlterarReceitaItemAprazamentoAPI";
const API_EXCLUIR_RECEITA_MEDICA_ITEM_APRAZAMENTO = "ExcluirReceitaItemAprazamentoAPI";

const API_CONSULTAR_APRAZAMENTO = "ConsultarAprazamentoAPI";
const API_CONSULTAR_RECEITA_ITEM = "ConsultarReceitaItemAPI";
const API_VISUALIZAR_RECEITA_ITEM = "VisualizarReceitaItemAPI";
const API_VISUALIZAR_DOSE_APRAZAMENTO = "VisualizarDoseAprazamentoAPI";
const API_LISTAR_GRADE_APRAZAMENTO = "ListarGradeAprazamentoAPI";
const API_LISTAR_MEDICAMENTO_NAO_VENCIDO = "ListarMedicamentoNaoVencidoAPI";

const API_DETALHAR_RECEITA_MEDICA = "DetalharReceitaMedicaAPI";
const API_DETALHAR_TIPO_APRAZAMENTO = "DetalharTipoAprazamentoAPI";
const API_DETALHAR_JUSTIFICATIVA_BAIXA_FORA_HORARIO_APRAZAMENTO = "DetalharJustificativaBaixaForaHorarioIdAprazamentoAPI";
const API_DETALHAR_MOTIVO_NAO_ADM_APRAZAMENTO = "DetalharMotivoNaoAdministrarAprazamentoAPI";
const API_DETALHAR_MOTIVO_ESTORNO_APRAZAMENTO = "DetalharMotivoEstornoIdAprazamentoAPI";
const API_DETALHAR_MOTIVO_SUSPENSAO_APRAZAMENTO = "DetalharMotivoSuspensaoIdAprazamentoAPI";

const API_VERIFICAR_MEDICAMENTO_ALOCADO = "VerificarNomeMedicamentoAlocadoAPI";

const API_BAIXA_APRAZAMENTO = "AdministrarAprazamentoAPI";
const API_CONFIRMAR_NAO_ADM_APRAZAMENTO = "ConfirmarNaoAdministrarAprazamentoAPI";
const API_CONFIRMAR_ESTORNO_APRAZAMENTO = "EstornarAdministracaoAprazamentoAPI";
const API_CONFIRMAR_SUSPENSAO_RECEITA_ITEM = "SuspenderReceitaItemAPI";

const MEDICAMENTO_ALOCADO = 1;
const MEDICAMENTO_NAO_ALOCADO = 0;

const TIPO_APRAZ_HORARIO_FIXO = 110;
const TIPO_APRAZ_ATAQUE_MANUTENCAO = 111;
const TIPO_APRAZ_SOS = 112;
const TIPO_APRAZ_ACM = 113;
const TIPO_APRAZ_DOSE_UNICA = 114;
const TIPO_APRAZ_VOLUME_EM_PERIODO = 115;
const TIPO_APRAZ_HORARIO_IRREGULAR = 186;

const JUSTIFICATIVA_OUTRO = 199;

const GRUPO_MOTIVO_NAO_ADMINISTRACAO = 79;
const OUTRO_MOTIVO_NAO_ADMINISTRACAO = 210;

const CLASSE_TIPO_APRAZAMENTO = {
  [TIPO_APRAZ_HORARIO_FIXO]: 'badge-info',
  [TIPO_APRAZ_ATAQUE_MANUTENCAO]: 'badge-primary',
  [TIPO_APRAZ_SOS]: 'badge-warning',
  [TIPO_APRAZ_ACM]: 'badge-warning',
  [TIPO_APRAZ_DOSE_UNICA]: 'badge-secondary',
  [TIPO_APRAZ_VOLUME_EM_PERIODO]: 'badge-dark',
  [TIPO_APRAZ_HORARIO_IRREGULAR]: 'badge-dark'
};


/*msgs aprazamento*/
const ESTOQUE_INSUFICIENTE = -2;
const DOSE_INESISTENTE_OU_BAIXADA = -3;
const DOSE_SOMENTE_VOLUME_ML = -4;
const TEMPO_MAIOR_DE_ZERO = -5;
const VOLUME_EXCEDE_PRESCRICAO = -6;
const DADOS_INVALIDOS = -7;
const ITEM_FORA_DO_PERIODO = -8;
const SOS_INTERVALO_MINIMO = -9;
const SOS_LIMITE_24H = -10;
const DATA_FINAL_INVALIDA = -11;
const JUSTIFICATIVA_BAIXA_OBRIGATORIA = -12;
const DOSE_ANTERIOR_PENDENTE = -13;


//USUÁRIO
//TIPOS DE USUARIO
const USUARIO_ADM = 1;

const SITUACAO_ATIVO = 1;
const SITUACAO_INATIVO = 2;

const API_CADASTRAR_USUARIO = "CadastrarUsuarioAPI";
const API_FILTRAR_USUARIO = "FiltrarUsuarioAPI";
const API_DETALHAR_USUARIO = "DetalharUsuarioAPI";
const API_ALTERAR_USUARIO = "AlterarUsuarioAPI";
const API_EXCLUIR_USUARIO = "ExcluirUsuarioAPI";

const API_DETALHAR_TIPO_USUARIO = "DetalharTipoUsuarioAPI";

const API_VERIFICAR_SENHA = "VerificarSenhaAPI";
const API_ALTERAR_SENHA = "AlterarSenhaAPI";


//GERAIS USUARIO
const API_VERIFICAR_EMAIL_DUPLICADO = "VerificarEmailDuplicadoAPI";
const API_ALTERAR_STATUS_USUARIO = "AlterarStatusUsuarioAPI";

const TAMANHO_SENHA_PERMITIDA = 6;

const API_VALIDAR_LOGIN = "ValidarLoginAPI";
const API_REDEFINIR_SENHA = "RedefinirSenhaAPI";
const API_VALIDAR_TOKEN = "ValidarTokenAPI";
const API_SOLICITAR_RECUPERACAO = "SolicitarRecuperacaoAPI";


//#endregion


//#region EVENTO CALENDARIO

const API_CADASTRAR_EVENTO = "CadastrarEventoAPI";
const API_LISTAR_EVENTOS_INTERVALO = "ListarEventosIntervaloAPI";
const API_BUSCAR_EVENTO_POR_ID = "BuscarEventoPorIdAPI";
const API_CANCELAR_EVENTO = "CancelarEventoAPI";
const API_REGISTRAR_PRESENCA = "RegistrarPresencaAPI";
const API_MONTAR_EVENTO = "MontarEventoVO";
const API_EDITAR_EVENTO = "EditarEventoAPI";

const API_DETALHAR_GRUPO_TIPO_EVENTO = "DetalharGrupoTipoEventoAPI";
const API_DETALHAR_ITEM_TIPO_EVENTO = "DetalharItemTipoEventoAPI";
const API_DETALHAR_PACIENTE_EVENTO = "DetalharPacienteEventoAPI";
const API_DETALHAR_PESSOA_EVENTO = "DetalharPessoaEventoAPI";
const API_DETALHAR_PAPEL_DESIGNADO_PESSOA_EVENTO = "DetalharPapelDesignadoPessoaAPI";
const API_DETALHAR_TIPO_FREQUENCIA_EVENTO = "DetalharTipoFrequenciaAPI";
const API_DETALHAR_MOTIVO_CANCELAMENTO_EVENTO = "DetalharMotivoCancelamentoAPI";
const API_DETALHAR_STATUS_PRESENCA_EVENTO = "DetalharStatusPresencaEventoAPI";

const SEGUNDA = 1;
const TERCA = 2;
const QUARTA = 3;
const QUINTA = 4;
const SEXTA = 5;
const SABADO = 6;
const DOMINGO = 7;

const ROTULOS = {
  [SEGUNDA]: 'Segunda',
  [TERCA]: 'Terça',
  [QUARTA]: 'Quarta',
  [QUINTA]: 'Quinta',
  [SEXTA]: 'Sexta',
  [SABADO]: 'Sábado',
  [DOMINGO]: 'Domingo',
};

//---status evento
const AGENDADO = 1;
const EM_ANDAMENTO = 2;
const REALIZADO = 3;
const CANCELADO = 4;

//---para cancelamento

const SOMENTE_ESTE = 1;
const ESTE_E_SEGUINTES = 2;

const GRUPO_MOTIVO_CANCELAMENTO = 95;

//---unidades frequencia

const DOMINIO_GRUPO_FREQUENCIA_EVENTO = 92;

const FREQUENCIA_DIARIA = 265;
const FREQUENCIA_SEMANAL = 266;
const FREQUENCIA_MENSAL = 267;

const LIMITE_OCORRENCIAS_EVENTO = 366; //dias
const INTERVALO_MAXIMO_DIAS = 100; //dias

//---presença

const GRUPO_PRESENCA = 93;

//---status presença

const COMPARECEU = 268;
const NAO_COMPARECEU = 269;
const AGUARDANDO_EVENTO = 290;

//---primeiro do tipo

const DOMINIO_GRUPO_PAPEL_DESIGNADO = 94;


//---códigos de retorno

const SUCESSO = 1;
const ERRO_TECNICO = -1;
const TITULO_INVALIDO = -2;
const TIPO_INVALIDO = -3;
const PERIODO_INVALIDO = -4;
const DIA_INTEIRO_INVALIDO = -5;
const LOCAL_INVALIDO = -6;
const PACIENTE_OBRIGATORIO = -7;
const PACIENTE_INVALIDO = -8;
const PESSOA_INVALIDA = -9;
const PAPEL_INVALIDO = -10;
const PARTICIPANTE_DUPLICADO = -11;
const FREQUENCIA_INVALIDA = -12;
const INTERVALO_INVALIDO = -13;
const DIA_SEMANA_INVALIDO = -14;
const DATA_FIM_SERIE_INVALIDA = -15;
const LIMITE_OCORRENCIAS_EXCEDIDO = -16;
const SERIE_SEM_OCORRENCIAS = -17;
const EVENTO_NAO_ENCONTRADO = -18;

const ESCOPO_INVALIDO = -19;
const EVENTO_JA_CANCELADO = -20;
const EVENTO_JA_REALIZADO = -21;
const MOTIVO_CANCELAMENTO_INVALIDO = -22;

const PRESENCA_INVALIDA = -23;
const EVENTO_NAO_INICIADO = -24;
const PACIENTE_NAO_PARTICIPA = -25;

const EVENTO_JA_INICIADO = -26;
const PERIODO_SOBREPOE_SERIE = -27;

const CONFLITO_HORARIO = -28;

//---grupos de tipo de consult. segmenta grupos que precisam de ao menos um pacinete

const DOMINIO_TIPOS_EVENTO = 32;

const GRUPO_TERAPEUTICO_PSICOLOGICO = 84;
const GRUPO_ROTINA_DESENVOLVIMENTO = 85;
const GRUPO_ATIVIDADE_FISICA = 86;
const GRUPO_CONVIVENCIA = 87;
const GRUPO_MEDICAMENTOS_ENFERMAGEM = 88;
const GRUPO_SAIDAS_EXTERNAS = 89;
const GRUPO_ADMISSAO_EVOLUCAO = 90;

//#endregion


//#region MENSAGENS DO AMBIENTE
const SITUACAO_AGUARDANDO = "AGUARDANDO ATENDIMENTO";
const SITUACAO_EM_ATENDIMENTO = "EM ATENDIMENTO";
const SITUACAO_ENCERRADO = "ENCERRADO";

const MSG_ERRO_CALL_API = "Erro ao chamar API.";
const MSG_SENHA_ERRADA = "Senha incorreta.";
const MSG_SUCESSO = "Ação realizada com sucesso.";
const MSG_ERRO = "Ocorreu um erro na operação, tente mais tarde.";
const MSG_CAMPOS_VAZIOS = "Preencher todos os campos obrigatórios.";

//Interpolação
const MSG_SENHA_MENOR = `Preencher a senha com no mínimo ${TAMANHO_SENHA_PERMITIDA}.`;
const MSG_SENHA_REPETIR_NAO_CONFERE = "A senha SENHA e REPETIR SENHA não confere.";
const MSG_DADOS_NAO_ENCONTRADOS = "Não foi encontrado nenhum registro.";
const MSG_USUARIO_NAO_ENCONTRADO = "Usuário não foi encontrado."

const COR_MSG_SUCESSO = 1;
const COR_MSG_ERRO = -1;
const COR_MSG_INFORMACAO = 2;
const COR_MSG_ATENCAO = 0;
const NAO_AUTORIZADO = -1000;

//#endregion


//region INTERNAÇÃO E TRIAGEM

//PROTUARIO ELETRONICO
// =====================================================================
// ENDPOINTS: TRIAGEM
// =====================================================================
const API_CADASTRAR_TRIAGEM = 'CadastrarTriagemAPI';
const API_ATUALIZAR_TRIAGEM = 'AtualizarTriagemAPI';
const API_DETALHAR_TRIAGEM = 'DetalharTriagemAPI';
const API_LISTAR_TRIAGEM_INTERNACAO = 'ListarTriagensInternacaoAPI';

const API_CADASTRAR_TRIAGEM_SUBSTANCIA = 'CadastrarTriagemSubstanciaAPI';
const API_ATUALIZAR_TRIAGEM_SUBSTANCIA = 'AtualizarTriagemSubstanciaAPI';
const API_EXCLUIR_TRIAGEM_SUBSTANCIA = 'ExcluirTriagemSubstanciaAPI';
const API_LISTAR_TRIAGEM_SUBSTANCIA = 'ListarTriagemSubstanciaAPI';

const API_CADASTRAR_TRIAGEM_CONDICAO_SAUDE = 'CadastrarTriagemCondicaoSaudeAPI';
const API_ATUALIZAR_TRIAGEM_CONDICAO_SAUDE = 'AtualizarTriagemCondicaoSaudeAPI';
const API_EXCLUIR_TRIAGEM_CONDICAO_SAUDE = 'ExcluirTriagemCondicaoSaudeAPI';
const API_LISTAR_TRIAGEM_CONDICAO_SAUDE = 'ListarTriagemCondicaoSaudeAPI'; // ← corrigi o typo da versão antiga

const API_CADASTRAR_TRIAGEM_RISCO = 'CadastrarTriagemRiscoAPI';
const API_ATUALIZAR_TRIAGEM_RISCO = 'AtualizarTriagemRiscoAPI';
const API_EXCLUIR_TRIAGEM_RISCO = 'ExcluirTriagemRiscoAPI';
const API_LISTAR_TRIAGEM_RISCO = 'ListarTriagemRiscoAPI';

const API_CADASTRAR_TRIAGEM_MEDICAMENTO = 'CadastrarTriagemMedicamentoAPI';
const API_ATUALIZAR_TRIAGEM_MEDICAMENTO = 'AtualizarTriagemMedicamentoAPI';
const API_EXCLUIR_TRIAGEM_MEDICAMENTO = 'ExcluirTriagemMedicamentoAPI';
const API_LISTAR_TRIAGEM_MEDICAMENTO = 'ListarTriagemMedicamentoAPI';

const API_BUSCAR_TRIAGEM_ENTRADA_INTERNACAO = 'BuscarTriagemEntradaInternacaoAPI';


const API_DETALHAR_NIVEL_CONSCIENCIA_TRIAGEM = 'DetalharNivelConscienciaTriagemAPI';
const API_DETALHAR_CONDICAO_FISICA_TRIAGEM = 'DetalharCondicaoFisicaTriagemAPI';
const API_DETALHAR_CONDICAO_PSICOLOGICA_TRIAGEM = 'DetalharCondicaoPsicologicaTriagemAPI';
const API_DETALHAR_COMPORTAMENTO_TRIAGEM = 'DetalharComportamentoTriagemAPI';
const API_DETALHAR_ESTADO_EMOCIONAL_TRIAGEM = 'DetalharEstadoEmocionalTriagemAPI';
const API_DETALHAR_ALIMENTACAO_TRIAGEM = 'DetalharAlimentacaoTriagemAPI';
const API_DETALHAR_SONO_TRIAGEM = 'DetalharSonoTriagemAPI';
const API_DETALHAR_ESTADO_GERAL_TRIAGEM = 'DetalharEstadoGeralTriagemAPI';


// =====================================================================
// ENDPOINTS: INTERNAÇÃO
// =====================================================================
const API_CADASTRAR_INTERNACAO = 'CadastrarInternacaoAPI';
const API_ATUALIZAR_INTERNACAO = 'AtualizarInternacaoAPI';
const API_DETALHAR_INTERNACAO = 'DetalharInternacaoAPI';
const API_LISTAR_INTERNACAO = 'ListarInternacoesAPI';
const API_CANCELAR_INTERNACAO = 'CancelarInternacaoAPI';

const API_DATALHAR_STATUS_INTERNACAO = 'DetalharStatusInternacaoAPI';
const API_DATALHAR_PACIENTE_INTERNACAO = 'DetalharPacienteInternacaoAPI';
const API_DATALHAR_MODALIDADE_INTERNACAO = 'DetalharModalidadeInternacaoAPI';
const API_DATALHAR_MOTIVO_ENTRADA_GATILHO_INTERNACAO = 'DetalharMotivoEntradaGatilhoInternacaoAPI';
const API_DATALHAR_ORIGEM_ENCAMINHAMENTO_INTERNACAO = 'DetalharOrigemEncaminhamentoInternacaoAPI';

const API_DATALHAR_GRUPO_SUBSTANCIA = 'DetalharGrupoSubstanciaAPI';

const API_DATALHAR_VIA_ADM_SUBSTANCIA = 'DetalharViaAdmSubstanciaAPI';
const API_DATALHAR_FREQUENCIA_USO_SUBSTANCIA = 'DetalharFrequenciaUsoSubstanciaAPI';

// =====================================================================
// CÓDIGOS DE RETORNO DO BACK (espelham as constantes do PHP)
// =====================================================================
// TRIAGEM
const TRIAGEM_TIPO_JA_EXISTE = -2;
const TRIAGEM_COM_MEDICAMENTO = -3;
const TRIAGEM_SEM_USO_MEDICAMENTO = -4;
const TRIAGEM_NAO_ENCONTRADA = -5;
const TRIAGEM_DADOS_INVALIDOS = -6;

// INTERNAÇÃO
const PACIENTE_JA_INTERNADO = -7;
const INTERNACAO_NAO_ENCONTRADA = -8;
const INTERNACAO_DADOS_INVALIDOS = -9;
const INTERNACAO_PACIENTE_INEXISTENTE = -10;
const INTERNACAO_JA_FINALIZADA = -11;
const INTERNACAO_SEM_TRIAGEM_ENTRADA = -12;
const INTERNACAO_JA_EM_ANDAMENTO = -13;

const TRIAGEM_PA_INCOMPLETA = -14;

const TRIAGEM_SUBSTANCIA_JA_EXISTE = -15;


// LIMITES
const DOSAGEM_TAMANHO_MAXIMO = 45;

// =====================================================================
// IDs DE DOMÍNIO (tabela tb_dominio_item)
// =====================================================================
// TRIAGEM
const ITEM_TRIAGEM_TIPO_ENTRADA = 291;
const ITEM_TRIAGEM_TIPO_SAIDA = 292;
// TODO: TRIAGEM_TIPO_DIARIA ainda não veio. Precisa dela para a tela triagem_diaria.php.
// Chutar um valor quebra o filtro da ListarTriagensInternacao. Me passa o ID real.

const GRUPO_CONDICAO_FISICA_TRIAGEM = 102;
const GRUPO_NIVEL_CONSCIENCIA_TRIAGEM = 103;
const GRUPO_CONDICAO_PSICOLOGICA_TRIAGEM = 104;
const GRUPO_COMPORTAMENTO_TRIAGEM = 105;
const GRUPO_ESTADO_EMOCIONAL_TRIAGEM = 106;
const GRUPO_ALIMENTACAO_TRIAGEM = 107;
const GRUPO_SONO_TRIAGEM = 108;
const GRUPO_ESTADO_GERAL_TRIAGEM = 109;



// INTERNAÇÃO
const INTERNACAO_STATUS_EM_ADMISSAO = 295;
const INTERNACAO_STATUS_ATIVO = 293;  // "Internado"
const INTERNACAO_STATUS_ALTA = 294;
const INTERNACAO_STATUS_CANCELADA = 297;

const INTERNACAO_STATUS_TRIAGEM_NAO_INICIADA = 396;

//---const especifica de status da traigem de entrada

const ABA_STATUS_AVALIACAO_GERAL_CONCLUIDO = 1;
const ABA_STATUS_USO_SUBSTANCIA_CONCLUIDO = 2;
const ABA_STATUS_CONDICAO_SAUDE_CONCLUIDO = 3;
const ABA_STATUS_RISCO_CONCLUIDO = 4;
const ABA_STATUS_MEDICAMENTO_E_TRIAGEM_ENTRADA_CONCLUIDO = 5;

//PACIENTE
const GRUPO_STATUS_PACIENTE = 59;
const ITEM_APTO_PARA_INTERNACAO = 92;


//#endregion


//#region Constantes de negócio

//#endregion

//#region MÓDULOS/GRUPOS/ITENS







