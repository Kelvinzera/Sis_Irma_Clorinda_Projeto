<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Planos Financeiros</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome para Ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light p-4">

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-file-invoice-dollar text-primary"></i> Planos Financeiros</h2>
        <button class="btn btn-success" data-toggle="modal" data-target="#modalNovoPlano">
            <i class="fas fa-plus-circle"></i> Novo Plano Financeiro
        </button>
    </div>

    <!-- Tabela de Planos -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0" id="tabelaPlanos">
                    <thead class="thead-dark">
                        <tr>
                            <th>#ID</th>
                            <th>Paciente</th>
                            <th>Descrição</th>
                            <th>Valor Total</th>
                            <th>Parc.</th>
                            <th>Início</th>
                            <th>Status</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Os dados serão renderizados via PHP ou carregados via AJAX -->
                        <!-- Exemplo de Linha de Dado: -->
                        <tr id="tr-plano-10">
                            <td>#10</td>
                            <td>João da Silva</td>
                            <td>Tratamento 6 Meses</td>
                            <td>R$ 3.000,00</td>
                            <td>6x</td>
                            <td>10/05/2026</td>
                            <td>
                                <!-- Badges Dinâmicos -->
                                <span class="badge badge-warning">INADIMPLENTE</span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-info" onclick="abrirModalDetalhes(10)" title="Ver Parcelas/Cobranças">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-warning" onclick="abrirModalVencimento(10)" title="Alterar Vencimentos em Cascata">
                                        <i class="fas fa-calendar-alt"></i>
                                    </button>
                                    <button class="btn btn-primary" onclick="abrirModalRenegociar(10, 'João da Silva', 3000.00)" title="Renegociar Plano">
                                        <i class="fas fa-handshake"></i>
                                    </button>
                                    <button class="btn btn-danger" onclick="abrirModalCancelar(10)" title="Cancelar Plano">
                                        <i class="fas fa-ban"></i>
                                    </button>
                                    <button class="btn btn-secondary" onclick="restaurarPlano(10)" title="Restaurar Plano">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- INCLUSÃO DOS MODAIS -->
<?php include_once 'modais_plano_financeiro.php'; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="plano_financeiro.js"></script>
</body>
</html>