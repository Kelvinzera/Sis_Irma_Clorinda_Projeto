<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>

<!DOCTYPE html>
<html>

<head>
    <?php
    include_once PATH . 'Template/_includes/_head.php';
    include_once PATH . 'Template/_includes/_scripts.php';
    ?>

    <!-- Estilos Customizados do Fechamento Financeiro -->
    <style>
        .step-box {
            border-left: 4px solid #007bff;
            background: #fff;
            padding: 20px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .1);
            margin-bottom: 20px;
        }

        .step-box.locked {
            opacity: 0.5;
            pointer-events: none;
            border-left-color: #6c757d;
        }

        .summary-card {
            padding: 15px;
            border-radius: 8px;
            color: #fff;
        }

        .bg-recebido {
            background-color: #28a745;
        }

        .bg-pago {
            background-color: #dc3545;
        }

        .bg-saldo {
            background-color: #007bff;
        }
    </style>

    <script>
        //Verify();
    </script>

</head>


<body class="hold-transition sidebar-mini  sidebar-collapse">
    <!-- Site wrapper -->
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
                            <h1><i class="fas fa-lock mr-2 text-primary"></i> Fechamento Financeiro</h1>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">

                    <ul class="nav nav-tabs mb-4">
                        <li class="nav-item">
                            <a class="nav-link active" href="#aba_novo_fechamento" data-toggle="tab">Novo Fechamento</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#aba_historico" data-toggle="tab" onclick="CarregarHistoricoFechamentoFinanceiro()">Histórico</a>
                        </li>
                    </ul>

                    <div class="tab-content">
                        <!-- ABA: NOVO FECHAMENTO -->
                        <div class="tab-pane active" id="aba_novo_fechamento">

                            <!-- Passo 1 -->
                            <form id="form_periodo_fechamento_financeiro">
                                <div class="step-box" id="passo1">
                                    <h5>1. Selecionar Período</h5>
                                    <div class="row align-items-end mt-3">
                                        <div class="col-md-3">
                                            <label>Mês</label>
                                            <select id="mes_fechamento_financeiro" class="form-control obg">
                                                <option value="">Selecione...</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label>Ano</label>
                                            <select id="ano_fechamento_financeiro" class="form-control obg">
                                                <option value="">Selecione...</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <button type="button" class="btn btn-primary btn-block" onclick="CarregarIndicadoresFechamentoFinanceiro('form_periodo_fechamento_financeiro')">Continuar <i class="fas fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <!-- Passo 2 -->
                            <div class="step-box locked" id="passo2">
                                <h5>2. Checklist do Período</h5>
                                <p class="text-muted small">Verificações administrativas. Você pode fechar o período mesmo com pendências abaixo.</p>

                                <div class="alert alert-warning d-flex justify-content-between align-items-center mt-3">
                                    <div>
                                        <strong><i class="fas fa-exclamation-triangle mr-1"></i> Lançamentos Pagos Não Conciliados:</strong>
                                        <span id="qtdNaoConciliados">0</span>
                                        <br><small>Já contabilizados no saldo real, mas pendentes de conferência bancária.</small>
                                    </div>
                                    <button class="btn btn-sm btn-light" type="button" data-toggle="collapse" data-target="#listaNaoConciliados"
                                        onclick="ListarLancamentosPagosNaoConciliados()">
                                        Ver Lançamentos
                                    </button>
                                </div>
                                <div class="collapse mb-3" id="listaNaoConciliados">
                                    <div class="table-responsive bg-white rounded shadow-sm p-2">
                                        <table class="table table-sm table-hover mb-0">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Tipo</th>
                                                    <th>Descrição</th>
                                                    <th>Pessoa</th>
                                                    <th>Paciente</th>
                                                    <th>Valor</th>
                                                    <th>Vencimento</th>
                                                    <th>Pagamento</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tabelaNaoConciliados"></tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="alert alert-info d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><i class="fas fa-clock mr-1"></i> Títulos em Aberto/Vencidos neste mês:</strong>
                                        <span id="qtdEmAberto">0</span>
                                        <br><small>Não afetam o consolidado deste mês (entrarão no mês em que forem pagos).</small>
                                    </div>
                                    <button class="btn btn-sm btn-light" type="button" data-toggle="collapse" data-target="#listaEmAberto"
                                        onclick="ListarTitulosAbertoVencido()">
                                        Ver Inadimplentes
                                    </button>
                                </div>
                                <div class="collapse mb-3" id="listaEmAberto">
                                    <div class="table-responsive bg-white rounded shadow-sm p-2">
                                        <table class="table table-sm table-hover mb-0">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Tipo</th>
                                                    <th>Descrição</th>
                                                    <th>Pessoa</th>
                                                    <th>Paciente</th>
                                                    <th>Valor</th>
                                                    <th>Vencimento</th>
                                                </tr>
                                            </thead>
                                            <tbody id="tabelaEmAberto"></tbody>
                                        </table>
                                    </div>
                                </div>

                            </div>

                            <!-- Passo 3 -->
                            <div class="step-box locked" id="passo3">
                                <h5>3. Resumo Consolidado Real</h5>
                                <p class="text-muted small">Valores baseados unicamente em lançamentos que já possuem data de pagamento/recebimento no período.</p>
                                <div class="row text-center mt-3">
                                    <div class="col-md-4">
                                        <div class="summary-card bg-recebido">
                                            <h6>Total Recebido (Entradas)</h6>
                                            <h4 id="valorRecebido">R$ 0,00</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-card bg-pago">
                                            <h6>Total Pago (Saídas)</h6>
                                            <h4 id="valorPago">R$ 0,00</h4>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="summary-card bg-saldo">
                                            <h6>Saldo do Período</h6>
                                            <h4 id="valorSaldo">R$ 0,00</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 text-right">
                                    <button id="btnEfetuarFechamento" class="btn btn-success btn-lg" onclick="AbrirModalConfirmacaoFechamento()">
                                        <i class="fas fa-check-circle mr-1"></i> Efetuar Fechamento
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- ABA: HISTÓRICO -->
                        <div class="tab-pane" id="aba_historico">
                            <div class="card card-body mb-3">
                                <div class="row">
                                    <div class="col-md-3">
                                        <select class="form-control" id="filtroStatus">
                                            <option value="">Todos os Status</option>
                                            <option value="fechado">Fechado</option>
                                            <option value="reaberto">Reaberto</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <button class="btn btn-secondary" onclick="FiltrarHistorico()">Filtrar</button>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive bg-white rounded shadow-sm">
                                <table class="table table-hover mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Período</th>
                                            <th>Data Fechamento</th>
                                            <th>Responsável</th>
                                            <th>Saldo Consolidado</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-right">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tabelaHistorico">
                                        <!-- Preenchido via JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
            <!-- /.content -->
        </div>

        <?php include_once 'modais/validar_senha_fechamento_financeiro.php'; ?>
        <?php include_once 'modais/reabrir_periodo_fechamento_financeiro.php'; ?>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>



        <?php //include_once 'modais/alterar_alocacao.php' 
        ?>
        <?php //include_once 'modais/excluir_alocacao.php' 
        ?>

        <!--mascaras-->
        <script src="../../resource/js/buscar_cep.js"></script>
        <script src="../../resource/js/mensagem.js"></script>
        <script src="../../template/mask/jquery.mask.min.js"></script>
        <script src="../../template/mask/mask.js"></script>

        <script src="../../Resource/ajax/financeiro_ajax.js"></script>

    </div>

    <script>
        CarregarMesFechamentoFinanceiro()
        CarregarAnoFechamentoFinanceiro()
    </script>

</body>

</html>