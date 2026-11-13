<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <?php
    include_once PATH . 'Template/_includes/_head.php';
    include_once PATH . 'Template/_includes/_scripts.php';
    ?>

</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
    <div class="wrapper">

        <?php
        include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_includes/_menu.php';
        ?>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Plano de Medicação (Aprazamento)</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-default">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-0">
                                        <label>Selecione a Receita Ativa</label>

                                        <select class="form-control obs" name="id_receita" id="id_receita">

                                        </select>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card card-info card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-clock mr-2"></i>Definir Horários e Doses</h3>
                        </div>
                        <div class="card-body">

                            <div class="card-body" id="form_aprazamento">

                            
                                <!-- CONTAINER 1: TIPO DE APRAZAMENTO -->
                                <div class="container-secao">
                                    <div class="container-secao-titulo">
                                        <i class="fas fa-calendar-alt text-info"></i> Tipo de Aprazamento
                                    </div>
                                    <div class="row align-items-center">
                                        <div class="col-md-4">
                                            <div class="form-group mb-md-0">
                                                <label>Tipo</label>
                                                <select class="form-control" id="tipo_aprazamento_select" onchange="AoSelecionarTipoAprazamento()" required></select>
                                            </div>
                                        </div>

                                        <div class="col-md-8">
                                            <label>Descrição</label>
                                            <div class="descricao-tipo-aprazamento">
                                                <i class="fas fa-info-circle text-info mr-1 flex-shrink-0"></i>
                                                <span id="descricao_tipo_texto">Selecione o tipo de aprazamento...</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CONTAINER 2: MEDICAMENTO E DOSAGEM -->
                                <div class="container-secao">
                                    <div class="container-secao-titulo">
                                        <i class="fas fa-pills text-info"></i> Medicamento e Dosagem
                                    </div>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Medicamento <small class="text-muted">(somente com estoque)</small></label>
                                                <input type="hidden" id="id_medicamento">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" id="nome_medicamento" placeholder="Nenhum medicamento selecionado" readonly>
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-info" onclick="AbrirModalMedicamento()">
                                                            <i class="fas fa-search mr-1"></i> Selecionar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label id="lbl_dose">Dose</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" id="dose_item" oninput="AtualizarVazaoReferencia()" min="0.001" step="any" placeholder="Ex: 0,5" required>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text lbl-und-medicamento" style="font-size:.8rem; padding:0 .6rem;">—</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="callout callout-info py-2 px-3 mb-0" id="box_info_estoque" style="display: none;">
                                        <div class="row">
                                            <div class="col-md-4"><small class="text-muted d-block">Saldo em estoque</small><strong id="info_saldo_total"></strong></div>
                                            <div class="col-md-4"><small class="text-muted d-block">Lotes ativos</small><strong id="info_total_lotes"></strong></div>
                                            <div class="col-md-4"><small class="text-muted d-block">Próximo vencimento</small><strong id="info_proximo_vencimento"></strong></div>
                                        </div>
                                    </div>
                                </div>

                                <!-- CONTAINER 3: DETALHES (a regra de exibição está em data-tipos) -->
                                <div class="container-secao">
                                    <div class="container-secao-titulo">
                                        <i class="fas fa-sliders-h text-info"></i> Detalhes do Aprazamento
                                    </div>
                                    <div class="row">
                                        <div class="col-md-3 campo-tipo" data-tipos="110,111,112,113,114,115,186" style="display:none;"> <!-- Inicio -->
                                            <div class="form-group">
                                                <label>Início do tratamento</label>
                                                <input type="date" class="form-control" id="data_inicio_tratamento" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 campo-tipo" data-tipos="110,111,112,113,186" style="display:none;"> <!-- Fim -->
                                            <div class="form-group">
                                                <label>Até qual data (fim)</label>
                                                <input type="date" class="form-control" id="data_fim_tratamento" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 campo-tipo" data-tipos="110,111,114,115" style="display:none;">
                                            <div class="form-group">
                                                <label id="lbl_primeira_hora" class="text-nowrap">Primeiro horário (hh:mm)</label>
                                                <input type="time" class="form-control" id="primeira_hora" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 campo-tipo" data-tipos="110,111" style="display:none;">
                                            <div class="form-group">
                                                <label>Intervalo (horas)</label>
                                                <input type="number" class="form-control" id="intervalo_horas" min="0.5" step="any" placeholder="Ex: 6" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 campo-tipo" data-tipos="111" style="display:none;">
                                            <div class="form-group">
                                                <label>Dose de ataque</label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control" id="dose_ataque" min="0.001" step="any" required disabled>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text lbl-und-medicamento" style="font-size:.8rem; padding:0 .6rem;">—</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- SOS -->
                                        <div class="col-md-3 campo-tipo" data-tipos="112" style="display:none;">
                                            <div class="form-group">
                                                <label class="text-nowrap">Intervalo mínimo (hh:mm)</label>
                                                <input type="time" class="form-control" id="intervalo_minimo_horas" min="0.01" step="any" placeholder="Ex: 6" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 campo-tipo" data-tipos="112" style="display:none;">
                                            <div class="form-group">
                                                <label>Máx. de doses por dia</label>
                                                <input type="number" class="form-control" id="qtd_maxima_dia" min="1" step="1" placeholder="Ex: 4" required disabled>
                                            </div>
                                        </div>

                                        <!-- SOS (obrigatório) e ACM (opcional) -->
                                        <div class="col-md-6 campo-tipo" data-tipos="112,113" style="display:none;">
                                            <div class="form-group">
                                                <label id="lbl_criterio">Critério / indicação de uso</label>
                                                <input type="text" class="form-control" id="criterio_uso" maxlength="255" placeholder="Ex: Se dor ou febre > 38°C" disabled>
                                            </div>
                                        </div>


                                        <!-- VOLUME EM PERÍODO -->
                                        <div class="col-md-3 campo-tipo" data-tipos="115" style="display:none;">
                                            <div class="form-group">
                                                <label>Duração (horas)</label>
                                                <input type="number" class="form-control" id="duracao_horas" min="0.5" step="any"
                                                    placeholder="Ex: 12" oninput="AtualizarVazaoReferencia()" required disabled>
                                            </div>
                                        </div>
                                        <div class="col-md-3 campo-tipo" data-tipos="115" style="display:none;">
                                            <div class="form-group">
                                                <label>Vazão de referência</label>
                                                <input type="text" class="form-control" id="vazao_referencia" readonly disabled>
                                            </div>
                                        </div>

                                        <!-- IRREGULAR -->
                                        <div class="col-12 campo-tipo" data-tipos="186" style="display:none;">
                                            <label>Horários do dia <small class="text-muted">(repetem todos os dias do período)</small></label>
                                            <div id="irregular_lista_horarios"></div>
                                            <button type="button" class="btn btn-sm btn-outline-success mt-1"
                                                onclick="AdicionarHorarioIrregular()">
                                                <i class="fas fa-plus mr-1"></i> Adicionar horário
                                            </button>
                                        </div>

                                    </div>
                                </div>

                                <div class="text-right mt-3">
                                    <button class="btn btn-success" id="btn_salvar_item" onclick="CadastrarReceitaMedicaItem()">
                                        <i class="fas fa-save mr-1"></i> Salvar Item
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="card card-dark mt-4">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-search mr-2"></i> Consultar Planos de Medicação</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Pesquisar por Paciente</label>
                                        <select class="form-control select2" id="busca_paciente_id">
                                            <option value="">Todos os pacientes</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label>Pesquisar por Nº Receita</label>
                                        <select class="form-control select2" id="busca_receita_num">
                                            <option value="">Todas as receitas</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-warning btn-block text-white" onclick="CarregarPlanosAprazamento()">
                                        <i class="fas fa-filter mr-1"></i> Filtrar
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive mt-3">
                                <table class="table table-hover table-bordered" id="tabelaAprazamentos">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width: 50px; text-align: center;"></th>
                                            <th>Paciente / Referência</th>
                                            <th>Medicamento</th>
                                            <th>Dose</th>
                                            <th>Tipo</th>
                                            <th>Status</th>
                                            <th style="text-align: center;">Ações do Item</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyPlanosAprazamento">

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include_once 'modais/baixa_aprazamento.php'; ?>
        <?php include_once 'modais/selecionar_medicamento_aprazamento.php'; ?>
        <?php include_once 'modais/recusa_aprazamento.php'; ?>
        <?php include_once 'modais/estorno_aprazamento.php'; ?>
        <?php include_once 'modais/suspender_receita_item.php'; ?>
        <?php include_once 'modais/visualizar_receita_item.php'; ?>
        <?php include_once 'modais/visualizar_aprazamento.php'; ?>
        <?php include_once 'modais/excluir_receita_medica_item.php'; ?>
        <?php include_once 'modais/alterar_receita_item.php'; ?>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>

        <script src="../../resource/js/buscar_cep.js"></script>
        <script src="../../resource/js/mensagem.js"></script>
        <script src="../../template/mask/jquery.mask.min.js"></script>
        <script src="../../template/mask/mask.js"></script>

        <script src="../../resource/ajax/farmaceutico_ajax.js"></script>

        <script>
            AlocarReceitaAtiva();
            //CarregarMedicamentosDisponiveis();
            CarregarPlanosAprazamento();
            // + popular #busca_paciente_id e #busca_receita_num com as APIs de paciente e receita que você já tem
            DetalharTipoApazamento()
            DetalharJustificativaBaixaForaHorarioApazamento()
            DetalharMotivoNaoAdmApazamento()
            DetalharMotivoSuspensaoAprazamento()
        </script>


    </div>
</body>

</html>