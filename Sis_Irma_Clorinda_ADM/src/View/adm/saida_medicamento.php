<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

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
                            <h1>Farmácia - Saída de Estoque</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-secondary card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-pills mr-2"></i> Registrar Saída/Administração</h3>
                        </div>
                        <form id="form_movimentacao">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Paciente</label>
                                            <select class="form-control select2" name="paciente_id_mov_medicamento" style="width: 100%;" required>
                                                <option value="">Selecione o paciente...</option>
                                                <option value="1">João Silva - CPF: 123.***.***-01</option>
                                                <option value="2">Maria Oliveira - CPF: 987.***.***-55</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tipo de Saída</label>
                                            <select class="form-control" name="tipo_movimentacao_id_mov_medicamento" required>
                                                <option value="1">Saída (Administração)</option>
                                                <option value="2">Saída (Ajuste/Perda)</option>
                                                <option value="3">Saída (Vencimento)</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Medicamento / Lote Disponível</label>
                                            <select class="form-control select2" name="medicamento_id_mov_medicamento" required style="width: 100%;">
                                                <option value="">Selecione o item...</option>
                                                <option value="101">Dipirona - Lote: DIP-9988 (Qtd: 50)</option>
                                                <option value="102">Escitalopram - Lote: LT-2024-X (Qtd: 300)</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Qtd</label>
                                            <input type="number" class="form-control" name="qtd_mov_medicamento" min="1" required>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Data/Hora</label>
                                            <input type="datetime-local" class="form-control" name="data_mov_medicamento" value="<?= date('Y-m-d\TH:i') ?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-secondary">
                                    <i class="fas fa-check-circle mr-1"></i> Confirmar Administração
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card card-outline card-dark">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-history mr-2"></i> Histórico de Movimentações</h3>
                        </div>
                        
                        <div class="card-body border-bottom">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group mb-0">
                                        <label>Pesquisar Medicamento ou Paciente</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            </div>
                                            <input type="text" class="form-control" id="filtro_geral" placeholder="Digite o nome para buscar...">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group mb-0">
                                        <label>Filtrar por Data</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            </div>
                                            <input type="date" class="form-control" id="filtro_data">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-sm btn-dark btn-block">
                                        <i class="fas fa-filter mr-1"></i> Filtrar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover table-striped mb-0">
                                    <thead>
                                        <tr>
                                            <th>Data/Hora</th>
                                            <th>Medicamento</th>
                                            <th>Qtd</th>
                                            <th>Paciente</th>
                                            <th>Tipo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>27/04/2026 10:15</td>
                                            <td>Dipirona Monoidratada (Lote: DIP-9988)</td>
                                            <td>2</td>
                                            <td>João Silva</td>
                                            <td><span class="badge badge-success">Administração</span></td>
                                        </tr>
                                        <tr>
                                            <td>27/04/2026 09:30</td>
                                            <td>Escitalopram (Lote: LT-2024-X)</td>
                                            <td>1</td>
                                            <td>Maria Oliveira</td>
                                            <td><span class="badge badge-success">Administração</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>
    </div>
</body>
</html>