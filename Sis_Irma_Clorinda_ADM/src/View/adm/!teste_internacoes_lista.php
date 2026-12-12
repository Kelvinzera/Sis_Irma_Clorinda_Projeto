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
    <link rel="stylesheet" href="../../resource/css/custom.css">
</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
    <div class="wrapper">
        <?php
        include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_includes/_menu.php';
        ?>

        <div class="content-wrapper p-4">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="mb-0">Gestão de Internações</h3>
                    <!-- Botão que abre o modal de Nova Internação -->
                    <button class="btn btn-primary" data-toggle="modal" data-target="#modalNovaInternacao">
                        + Nova Internação
                    </button>
                </div>

                <!-- Filtros -->
                <div class="card-custom p-3 mb-3">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" class="form-control" placeholder="Buscar por paciente...">
                        </div>
                        <div class="col-md-3">
                            <select class="form-select">
                                <option value="">Todos os Status</option>
                                <option value="1">Em Admissão</option>
                                <option value="2">Internado</option>
                                <option value="3">Em Alta</option>
                                <option value="4">Encerrado</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Tabela de Listagem -->
                <div class="card-custom p-4">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#ID</th>
                                <th>Paciente</th>
                                <th>Entrada</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1024</td>
                                <td>João da Silva</td>
                                <td>24/05/2024 10:30</td>
                                <td><span class="badge bg-warning text-dark">Em Admissão</span></td>
                                <td>
                                    <a href="prontuario_dashboard.php" class="btn btn-sm btn-primary">Abrir Prontuário</a>
                                </td>
                            </tr>
                            <tr>
                                <td>1023</td>
                                <td>Maria Oliveira</td>
                                <td>20/05/2024 14:00</td>
                                <td><span class="badge bg-success">Internado</span></td>
                                <td>
                                    <a href="prontuario_dashboard.php" class="btn btn-sm btn-primary">Abrir Prontuário</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal: Nova Internação (O HTML da admissão vai aqui dentro) -->
        <div class="modal fade" id="modalNovaInternacao" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Nova Internação</h5>
                        <button type="button" class="btn-close btn-close-white" data-dismiss="modal"></button>
                    </div>
                    <form action="../controllers/salvar_internacao.php" method="POST">
                        <div class="modal-body">
                            <!-- Campos resumidos da admissão -->
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">Paciente (Busca)</label>
                                    <select class="form-select" id="pront_paciente_id" name="paciente_id" required>
                                        <option value="">Busque pelo nome ou CPF...</option>
                                        <option value="1">João da Silva</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Data/Hora Entrada</label>
                                    <input type="datetime-local" class="form-control" id="pront_data_entrada" name="data_entrada" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tipo</label>
                                    <select class="form-select" id="pront_tipo_internacao" name="tipo_internacao_id">
                                        <option value="1">Voluntária</option>
                                        <option value="2">Involuntária</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Confirmar e Ir para Triagem</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>
    </div>
</body>

</html>