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
    <style>
        .step-number {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: bold;
            margin-right: 12px;
            flex-shrink: 0;
        }
        .step-container {
            border-left: 2px dashed #dee2e6;
            margin-left: 15px;
            padding-left: 25px;
            padding-bottom: 25px;
        }
        .step-container:last-child {
            border-left: none;
            padding-bottom: 0;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
    <div class="wrapper">

        <?php
        include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_includes/_menu.php';
        ?>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <div class="container-fluid pt-4 pb-5">

                <!-- Cabeçalho da Página -->
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h3 class="mb-1 font-weight-bold text-dark"><i class="fas fa-lock text-primary mr-2"></i>Fechamento de Período</h3>
                        <p class="text-muted mb-0">Audite, consolide e trave as movimentações financeiras do mês.</p>
                    </div>
                </div>

                <!-- PAINEL PRINCIPAL DE FECHAMENTO (PASSO A PASSO) -->
                <div class="card card-outline card-secondary shadow-sm mb-5">
                    <div class="card-header py-3">
                        <h5 class="card-title font-weight-bold mb-0 text-secondary">
                            <i class="fas fa-tasks mr-2 text-primary"></i>Fluxo de Consolidação
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <!-- PASSO 1: Seleção do Mês -->
                        <div class="d-flex align-items-center mb-2">
                            <div class="step-number bg-primary">1</div>
                            <h5 class="mb-0 font-weight-bold">Selecione o Mês de Referência</h5>
                        </div>
                        <div class="step-container">
                            <p class="text-muted small mb-2">Escolha o mês e ano que deseja auditar e fechar:</p>
                            <div class="form-inline">
                                <select id="mesFechamento" class="form-control mr-2" style="max-width: 140px;">
                                    <option value="">Mês...</option>
                                    <option value="01">Janeiro</option>
                                    <option value="02">Fevereiro</option>
                                    <option value="03">Março</option>
                                    <option value="04">Abril</option>
                                    <option value="05">Maio</option>
                                    <option value="06">Junho</option>
                                    <option value="07">Julho</option>
                                    <option value="08">Agosto</option>
                                    <option value="09">Setembro</option>
                                    <option value="10">Outubro</option>
                                    <option value="11">Novembro</option>
                                    <option value="12">Dezembro</option>
                                </select>
                                <select id="anoFechamento" class="form-control mr-2" style="max-width: 110px;">
                                    <option value="">Ano...</option>
                                    <option value="2024">2024</option>
                                    <option value="2025">2025</option>
                                    <option value="2026">2026</option>
                                    <option value="2027">2027</option>
                                </select>
                                <button type="button" class="btn btn-primary" onclick="BuscarResumoPeriodo()">
                                    <i class="fas fa-search mr-1"></i> Iniciar Análise
                                </button>
                            </div>
                        </div>

                        <!-- PASSO 2: Checklist de Pendências -->
                        <div class="d-flex align-items-center mb-2">
                            <div class="step-number bg-secondary step-icon">2</div>
                            <h5 class="mb-0 font-weight-bold">Checklist de Pendências</h5>
                        </div>
                        <div class="step-container">
                            <p class="text-muted small mb-3">Verifique a saúde financeira do período antes do travamento.</p>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-between">
                                        <div>
                                            <h6 class="mb-1 text-warning font-weight-bold"><i class="fas fa-exclamation-circle mr-1"></i> Contas em Aberto</h6>
                                            <small class="text-muted">Receitas ou despesas não pagas</small>
                                        </div>
                                        <h3 class="text-warning font-weight-bold mb-0" id="resumoPendencias">0</h3>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3 bg-light d-flex align-items-center justify-content-between">
                                        <div>
                                            <h6 class="mb-1 text-danger font-weight-bold"><i class="fas fa-university mr-1"></i> Não Conciliadas</h6>
                                            <small class="text-muted">Lançamentos pendentes de conferência</small>
                                        </div>
                                        <h3 class="text-danger font-weight-bold mb-0" id="qtdNaoConciliadas">0</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="alert alert-info py-2 small mb-0 d-flex align-items-center">
                                <i class="fas fa-info-circle fa-lg mr-2"></i>
                                <span><strong>Recomendação:</strong> Zere as pendências antes de prosseguir. (<strong id="qtdConciliadas">0</strong> lançamentos já foram conciliados).</span>
                            </div>
                        </div>

                        <!-- PASSO 3: Resumo Financeiro -->
                        <div class="d-flex align-items-center mb-2">
                            <div class="step-number bg-secondary step-icon">3</div>
                            <h5 class="mb-0 font-weight-bold">Resumo Financeiro Consolidado</h5>
                        </div>
                        <div class="step-container">
                            <p class="text-muted small mb-3">Estes são os valores oficiais que serão congelados no histórico:</p>
                            
                            <div class="row text-center">
                                <div class="col-md-4 mb-2">
                                    <div class="p-3 border rounded bg-light">
                                        <small class="text-success text-uppercase font-weight-bold">Total Recebido</small>
                                        <h4 class="text-success font-weight-bold mb-0 mt-1" id="resumoReceitas">R$ 0,00</h4>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="p-3 border rounded bg-light">
                                        <small class="text-danger text-uppercase font-weight-bold">Total Pago</small>
                                        <h4 class="text-danger font-weight-bold mb-0 mt-1" id="resumoDespesas">R$ 0,00</h4>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <div class="p-3 border rounded bg-light">
                                        <small class="text-primary text-uppercase font-weight-bold">Saldo Final</small>
                                        <h4 class="text-primary font-weight-bold mb-0 mt-1" id="resumoSaldo">R$ 0,00</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- PASSO 4: Ação de Trava -->
                        <div class="d-flex align-items-center mb-2">
                            <div class="step-number bg-secondary step-icon">4</div>
                            <h5 class="mb-0 font-weight-bold">Concluir e Travar Mês</h5>
                        </div>
                        <div class="step-container border-left-0 pb-0">
                            <p class="text-muted small mb-3">Ao travar, nenhuma movimentação deste mês poderá ser criada, editada ou excluída.</p>
                            <button type="button" class="btn btn-success btn-lg shadow-sm" id="btnPrepararFechamento" disabled onclick="AbrirModalConfirmacao()">
                                <i class="fas fa-lock mr-2"></i> Executar Fechamento do Mês
                            </button>
                        </div>

                    </div>
                </div>

                <!-- SEÇÃO INFERIOR: HISTÓRICO COM FILTROS -->
                <div class="card card-outline card-secondary shadow-sm">
                    <div class="card-header py-3">
                        <div class="row align-items-center">
                            <div class="col-md-4 mb-2 mb-md-0">
                                <h5 class="card-title font-weight-bold mb-0 text-dark">
                                    <i class="fas fa-history text-secondary mr-2"></i>Histórico de Fechamentos
                                </h5>
                            </div>
                            <!-- Filtros de Pesquisa por Mês / Ano / Status -->
                            <div class="col-md-8">
                                <div class="form-row justify-content-md-end">
                                    <div class="col-auto">
                                        <select id="filtroMes" class="form-control form-control-sm">
                                            <option value="">Todos os Meses</option>
                                            <option value="01">Janeiro</option>
                                            <option value="02">Fevereiro</option>
                                            <option value="03">Março</option>
                                            <option value="04">Abril</option>
                                            <option value="05">Maio</option>
                                            <option value="06">Junho</option>
                                            <option value="07">Julho</option>
                                            <option value="08">Agosto</option>
                                            <option value="09">Setembro</option>
                                            <option value="10">Outubro</option>
                                            <option value="11">Novembro</option>
                                            <option value="12">Dezembro</option>
                                        </select>
                                    </div>
                                    <div class="col-auto">
                                        <select id="filtroAno" class="form-control form-control-sm">
                                            <option value="">Todos os Anos</option>
                                            <option value="2024">2024</option>
                                            <option value="2025">2025</option>
                                            <option value="2026">2026</option>
                                            <option value="2027">2027</option>
                                        </select>
                                    </div>
                                    <div class="col-auto">
                                        <select id="filtroStatus" class="form-control form-control-sm">
                                            <option value="">Todos os Status</option>
                                            <option value="fechado">Fechados</option>
                                            <option value="reaberto">Reabertos</option>
                                        </select>
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-sm btn-outline-primary" onclick="FiltrarHistorico()">
                                            <i class="fas fa-filter mr-1"></i> Filtrar
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" onclick="LimparFiltrosHistorico()">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped mb-0 text-sm align-middle">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Período</th>
                                        <th>Data do Fechamento</th>
                                        <th>Responsável</th>
                                        <th>Saldo Consolidado</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-right">Ações</th>
                                    </tr>
                                </thead>
                                <tbody id="tableResultHistoricoFechamento">
                                    <!-- Renderizado via JS -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- MODAL DE CONFIRMAÇÃO COM SENHA -->
        <div class="modal fade" id="modalConfirmarFechamento" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title font-weight-bold">
                            <i class="fas fa-shield-alt mr-2"></i>Confirmação de Segurança
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-3">
                            <i class="fas fa-lock fa-3x text-warning mb-2"></i>
                            <h5 class="font-weight-bold">Travar o mês de <span id="txtMesConfirmacao" class="text-primary">MM/AAAA</span>?</h5>
                        </div>

                        <div class="alert alert-warning small">
                            <i class="fas fa-exclamation-triangle mr-1"></i> 
                            Esta ação impedirá edições retroativas neste período por qualquer usuário.
                        </div>

                        <div class="form-group mt-4 mb-2">
                            <label for="senhaFechamento" class="font-weight-bold">Digite sua senha para autenticar:</label>
                            <div class="input-group">
                                <input type="password" id="senhaFechamento" class="form-control" placeholder="Sua senha de acesso">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="AlternarVisibilidadeSenha()">
                                        <i class="fas fa-eye" id="iconEye"></i>
                                    </button>
                                </div>
                            </div>
                            <small class="text-danger d-none" id="erroSenhaModal">A senha é obrigatória para prosseguir.</small>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" id="btnConfirmarModal" onclick="EfetuarFechamento()">
                            <i class="fas fa-check-circle mr-1"></i> Confirmar Fechamento
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>

    </div>

    <!-- Scripts da Página -->
    <script src="../../resource/js/mensagem.js"></script>

    <script>
        let dadosHistoricoMock = [
            { periodo: "04/2026", data_fechamento: "02/05/2026 18:30", responsavel: "Carlos Silva", saldo: "R$ 12.450,00", status: "fechado" },
            { periodo: "03/2026", data_fechamento: "01/04/2026 19:10", responsavel: "Ana Souza", saldo: "R$ 8.920,00", status: "fechado" },
            { periodo: "02/2026", data_fechamento: "02/03/2026 10:15", responsavel: "Carlos Silva", saldo: "R$ 15.100,00", status: "reaberto" }
        ];

        $(document).ready(() => RenderizarHistoricoFechamento(dadosHistoricoMock));

        // 1. Controle do fluxo do passo a passo
        function BuscarResumoPeriodo() {
            const mes = $('#mesFechamento').val();
            const ano = $('#anoFechamento').val();
            
            if (mes && ano) {
                $('#btnPrepararFechamento').prop('disabled', false);
                $('.step-icon').removeClass('bg-secondary').addClass('bg-primary');
                if (typeof MensagemSucesso === 'function') MensagemSucesso("Resumo do período carregado!");
            } else {
                const msg = "Selecione o Mês e o Ano no Passo 1.";
                typeof MensagemErro === 'function' ? MensagemErro(msg) : alert(msg);
            }
        }

        // 2. Abertura do Modal de Confirmação
        function AbrirModalConfirmacao() {
            const mes = $('#mesFechamento').val();
            const ano = $('#anoFechamento').val();
            
            $('#txtMesConfirmacao').text(mes && ano ? `${mes}/${ano}` : 'Período não selecionado');
            $('#senhaFechamento').val('');
            $('#erroSenhaModal').addClass('d-none');
            $('#modalConfirmarFechamento').modal('show');
        }

        // 3. Alternar visibilidade da senha
        function AlternarVisibilidadeSenha() {
            const input = $('#senhaFechamento');
            const isPass = input.attr('type') === 'password';
            input.attr('type', isPass ? 'text' : 'password');
            $('#iconEye').toggleClass('fa-eye fa-eye-slash');
        }

        // 4. Efetuar Fechamento
        function EfetuarFechamento() {
            const senha = $('#senhaFechamento').val().trim();
            if (!senha) return $('#erroSenhaModal').removeClass('d-none');

            $('#erroSenhaModal').addClass('d-none');
            const btn = $('#btnConfirmarModal').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Processando...');

            setTimeout(() => {
                btn.prop('disabled', false).html('<i class="fas fa-check-circle mr-1"></i> Confirmar Fechamento');
                $('#modalConfirmarFechamento').modal('hide');

                typeof MensagemSucesso === 'function' ? MensagemSucesso("Mês fechado e travado!") : alert("Mês fechado!");

                dadosHistoricoMock.unshift({
                    periodo: `${$('#mesFechamento').val()}/${$('#anoFechamento').val()}`,
                    data_fechamento: new Date().toLocaleString('pt-BR'),
                    responsavel: "Usuário Logado",
                    saldo: $('#resumoSaldo').text(),
                    status: "fechado"
                });
                RenderizarHistoricoFechamento(dadosHistoricoMock);
            }, 1000);
        }

        // 5. Renderizar Tabela de Histórico
        function RenderizarHistoricoFechamento(lista) {
            const tbody = $('#tableResultHistoricoFechamento');
            
            if (!lista?.length) {
                tbody.html(`
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="far fa-folder-open fa-2x mb-2 opacity-50"></i><br>
                            Nenhum histórico encontrado.
                        </td>
                    </tr>`);
                return;
            }

            tbody.html(lista.map(item => {
                const isFechado = item.status === "fechado";
                return `
                    <tr>
                        <td class="font-weight-bold text-dark">${item.periodo}</td>
                        <td>${item.data_fechamento}</td>
                        <td><i class="far fa-user text-muted mr-1"></i>${item.responsavel}</td>
                        <td class="font-weight-bold text-primary">${item.saldo}</td>
                        <td class="text-center">
                            <span class="badge ${isFechado ? 'badge-success' : 'badge-warning'} px-2 py-1">
                                ${isFechado ? 'Fechado' : 'Reaberto'}
                            </span>
                        </td>
                        <td class="text-right">
                            <button class="btn btn-sm btn-light border" title="Ver Relatório">
                                <i class="fas fa-file-alt text-secondary"></i>
                            </button>
                        </td>
                    </tr>`;
            }).join(''));
        }

        // 6. Filtros do Histórico
        function FiltrarHistorico() {
            const mes = $('#filtroMes').val();
            const ano = $('#filtroAno').val();
            const status = $('#filtroStatus').val();

            const resultado = dadosHistoricoMock.filter(item => {
                const matchMes = !mes || item.periodo.startsWith(mes);
                const matchAno = !ano || item.periodo.endsWith(ano);
                const matchStatus = !status || item.status === status;
                return matchMes && matchAno && matchStatus;
            });

            RenderizarHistoricoFechamento(resultado);
        }

        function LimparFiltrosHistorico() {
            $('#filtroMes, #filtroAno, #filtroStatus').val('');
            RenderizarHistoricoFechamento(dadosHistoricoMock);
        }
    </script>
</body>
</html>