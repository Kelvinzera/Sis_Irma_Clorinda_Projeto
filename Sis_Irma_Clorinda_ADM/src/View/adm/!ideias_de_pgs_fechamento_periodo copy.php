<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fechamento Financeiro - Mock</title>
    <!-- Bootstrap CSS & FontAwesome -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; color: #333; }
        .step-box { border-left: 4px solid #007bff; background: #fff; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,.1); margin-bottom: 20px; }
        .step-box.locked { opacity: 0.5; pointer-events: none; border-left-color: #6c757d; }
        .summary-card { padding: 15px; border-radius: 8px; color: #fff; }
        .bg-recebido { background-color: #28a745; }
        .bg-pago { background-color: #dc3545; }
        .bg-saldo { background-color: #007bff; }
    </style>
</head>
<body>

<div class="container mt-4">
    <h2 class="mb-4"><i class="fas fa-lock mr-2 text-primary"></i> Fechamento Financeiro</h2>

    <ul class="nav nav-tabs mb-4">
        <li class="nav-item">
            <a class="nav-link active" href="#aba-novo-fechamento" data-toggle="tab">Novo Fechamento</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#aba-historico" data-toggle="tab">Histórico</a>
        </li>
    </ul>

    <div class="tab-content">
        <!-- ABA: NOVO FECHAMENTO -->
        <div class="tab-pane active" id="aba-novo-fechamento">
            
            <!-- Passo 1 -->
            <div class="step-box" id="passo1">
                <h5>1. Selecionar Período</h5>
                <div class="row align-items-end mt-3">
                    <div class="col-md-3">
                        <label>Mês</label>
                        <select id="mesFechamento" class="form-control">
                            <option value="">Selecione...</option>
                            <option value="04">Abril</option>
                            <option value="05">Maio</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Ano</label>
                        <select id="anoFechamento" class="form-control">
                            <option value="">Selecione...</option>
                            <option value="2026">2026</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary btn-block" onclick="ProcessarPeriodo()">Continuar <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>
            </div>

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
                    <button class="btn btn-sm btn-outline-warning">Ver Lançamentos</button>
                </div>

                <div class="alert alert-info d-flex justify-content-between align-items-center">
                    <div>
                        <strong><i class="fas fa-clock mr-1"></i> Títulos em Aberto/Vencidos neste mês:</strong> 
                        <span id="qtdEmAberto">0</span>
                        <br><small>Não afetam o consolidado deste mês (entrarão no mês em que forem pagos).</small>
                    </div>
                    <button class="btn btn-sm btn-outline-info">Ver Inadimplentes</button>
                </div>
            </div>

            <!-- Passo 3 -->
            <div class="step-box locked" id="passo3">
                <h5>3. Resumo Consolidado Real</h5>
                <p class="text-muted small">Valores baseados unicamente em lançamentos que já possuem data de pagamento/recebimento no período.</p>
                <div class="row text-center mt-3">
                    <div class="col-md-4">
                        <div class="summary-card bg-recebido">
                            <h6>Total Recebido</h6>
                            <h4 id="valorRecebido">R$ 0,00</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-card bg-pago">
                            <h6>Total Pago</h6>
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
                    <button class="btn btn-success btn-lg" onclick="AbrirModalSenha('fechar')">
                        <i class="fas fa-check-circle mr-1"></i> Efetuar Fechamento
                    </button>
                </div>
            </div>
        </div>

        <!-- ABA: HISTÓRICO -->
        <div class="tab-pane" id="aba-historico">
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

<!-- MODAL DE VALIDAÇÃO DE SENHA / AÇÃO -->
<div class="modal fade" id="modalAcaoFinanceira" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title" id="tituloModalAcao">Confirmar Ação</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p id="textoModalAcao">Por favor, insira sua senha para confirmar.</p>
                
                <!-- Div Condicional: Só aparece se for Reabertura -->
                <div id="divMotivoReabertura" style="display: none;" class="form-group">
                    <label class="font-weight-bold text-danger">Motivo da Reabertura <span class="text-muted">*</span></label>
                    <textarea id="motivoReabertura" class="form-control" rows="3" placeholder="Ex: Correção de lançamento esquecido na data X..."></textarea>
                    <small class="form-text text-muted">Esta informação ficará registrada no log de auditoria.</small>
                </div>

                <div class="form-group mt-3">
                    <label class="font-weight-bold">Senha de Autenticação</label>
                    <input type="password" id="senhaAcao" class="form-control" placeholder="Sua senha de login">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnConfirmarAcao">Confirmar</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script>
    // Variável global para saber qual ação a modal está executando ('fechar' ou 'reabrir')
    let acaoAtual = ''; 
    let periodoAlvo = ''; // Guarda qual período está sendo reaberto, por exemplo

    // Dados Mockados do Histórico (Note que o de Março foi reaberto e depois fechado novamente, refletindo sua regra de subscrever mantendo rastro)
    let dadosHistorico = [
        { id: 1, periodo: '03/2026', data_fechamento: '05/04/2026', responsavel: 'Admin', saldo: 'R$ 15.200,00', status: 'fechado', tem_reabertura_anterior: true },
        { id: 2, periodo: '02/2026', data_fechamento: '02/03/2026', responsavel: 'Financeiro', saldo: 'R$ -2.300,00', status: 'fechado', tem_reabertura_anterior: false },
        { id: 3, periodo: '01/2026', data_fechamento: '05/02/2026', responsavel: 'Admin', saldo: 'R$ 34.000,00', status: 'reaberto', tem_reabertura_anterior: false }
    ];

    $(document).ready(function() {
        RenderizarHistorico();
    });

    // --- FLUXO DE NOVO FECHAMENTO ---
    function ProcessarPeriodo() {
        const mes = $('#mesFechamento').val();
        const ano = $('#anoFechamento').val();

        if(!mes || !ano) {
            alert('Selecione Mês e Ano');
            return;
        }

        // Simula busca na API
        $('#passo2, #passo3').removeClass('locked');
        
        // Preenchendo dados mockados (Opção A: Saldo conta tudo, checklist mostra alertas)
        $('#qtdNaoConciliados').text('5');
        $('#qtdEmAberto').text('12');
        
        $('#valorRecebido').text('R$ 45.000,00');
        $('#valorPago').text('R$ 12.000,00');
        $('#valorSaldo').text('R$ 33.000,00');
        periodoAlvo = `${mes}/${ano}`;
    }

    // --- FLUXO DA MODAL DE SENHA E AÇÕES ---
    function AbrirModalSenha(tipoAcao, periodo = '') {
        acaoAtual = tipoAcao;
        $('#senhaAcao').val('');
        $('#motivoReabertura').val('');

        if(tipoAcao === 'fechar') {
            $('#tituloModalAcao').text('Confirmar Fechamento');
            $('#textoModalAcao').text(`Você está prestes a fechar o período ${periodoAlvo}. Confirme com sua senha.`);
            $('#divMotivoReabertura').hide();
            $('#btnConfirmarAcao').removeClass('btn-danger').addClass('btn-success');
        } 
        else if(tipoAcao === 'reabrir') {
            periodoAlvo = periodo;
            $('#tituloModalAcao').text('Reabrir Período');
            $('#textoModalAcao').html(`Atenção: Você está reabrindo o período <b>${periodo}</b>. Esta ação ficará registrada.`);
            $('#divMotivoReabertura').show();
            $('#btnConfirmarAcao').removeClass('btn-success').addClass('btn-danger');
        }

        $('#btnConfirmarAcao').off('click').on('click', ExecutarAcaoFinanceira);
        $('#modalAcaoFinanceira').modal('show');
    }

    function ExecutarAcaoFinanceira() {
        const senha = $('#senhaAcao').val();
        const motivo = $('#motivoReabertura').val();

        if(!senha) { alert('Digite a senha.'); return; }
        if(acaoAtual === 'reabrir' && !motivo) { alert('O motivo da reabertura é obrigatório.'); return; }

        // MOCK: Aqui no back-end aconteceria a chamada 1 (ValidarSenha) e chamada 2 (Fechamento/Reabertura)
        const btn = $('#btnConfirmarAcao');
        const txtOriginal = btn.text();
        btn.html('<i class="fas fa-spinner fa-spin"></i> Validando...').prop('disabled', true);

        setTimeout(() => {
            alert(`Sucesso! Ação '${acaoAtual}' executada com sucesso para o período ${periodoAlvo}.`);
            $('#modalAcaoFinanceira').modal('hide');
            btn.html(txtOriginal).prop('disabled', false);
            
            // Se for fechamento, limpa a tela 1
            if(acaoAtual === 'fechar') {
                $('#mesFechamento, #anoFechamento').val('');
                $('#passo2, #passo3').addClass('locked');
            }
        }, 1000);
    }

    // --- RENDERIZAÇÃO DO HISTÓRICO ---
    function RenderizarHistorico(dados = dadosHistorico) {
        const tbody = $('#tabelaHistorico');
        
        if (dados.length === 0) {
            tbody.html('<tr><td colspan="6" class="text-center text-muted">Nenhum registro encontrado.</td></tr>');
            return;
        }

        tbody.html(dados.map(item => {
            const isFechado = item.status === "fechado";
            const badgeClass = isFechado ? 'badge-success' : 'badge-warning text-dark';
            
            // Botões de Ação
            let botoes = `<button class="btn btn-sm btn-light border mr-1" title="Ver Relatório">
                            <i class="fas fa-file-alt text-secondary"></i>
                          </button>`;
            
            // Só permite reabrir se estiver fechado
            if(isFechado) {
                botoes += `<button class="btn btn-sm btn-outline-danger" title="Reabrir Período" onclick="AbrirModalSenha('reabrir', '${item.periodo}')">
                            <i class="fas fa-unlock"></i> Reabrir
                           </button>`;
            }

            // Indicador de auditoria (se já foi reaberto no passado)
            const alertaAuditoria = item.tem_reabertura_anterior ? `<i class="fas fa-info-circle text-info ml-1" title="Este período possui histórico de reabertura"></i>` : '';

            return `
                <tr>
                    <td class="font-weight-bold text-dark">${item.periodo}${alertaAuditoria}</td>
                    <td>${item.data_fechamento}</td>
                    <td><i class="far fa-user text-muted mr-1"></i>${item.responsavel}</td>
                    <td class="font-weight-bold text-primary">${item.saldo}</td>
                    <td class="text-center">
                        <span class="badge ${badgeClass} px-2 py-1">${isFechado ? 'Fechado' : 'Reaberto'}</span>
                    </td>
                    <td class="text-right">${botoes}</td>
                </tr>`;
        }).join(''));
    }

    function FiltrarHistorico() {
        const status = $('#filtroStatus').val();
        const resultado = dadosHistorico.filter(item => !status || item.status === status);
        RenderizarHistorico(resultado);
    }
</script>
</body>
</html>