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
                            <h1>Movimentação da Despensa</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-exchange-alt mr-2"></i> Lançar Movimentação</h3>
                        </div>
                        <form id="form_mov_alimento">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Alimento</label>
                                            <select class="form-control select2" name="alimento_id_mov_alimento" required style="width: 100%;">
                                                <option value="">Selecione o alimento...</option>
                                                <option value="1">Arroz Integral (kg)</option>
                                                <option value="2">Feijão Preto (kg)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Tipo de Movimentação</label>
                                            <select class="form-control" name="tipo_movimentacao_id_mov_alimento" required>
                                                <option value="1">Entrada (Compra)</option>
                                                <option value="2">Saída (Consumo Interno)</option>
                                                <option value="3">Saída (Ajuste/Perda)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Quantidade</label>
                                            <input type="number" step="0.01" class="form-control" name="qtd_mov_alimento" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Data/Hora</label>
                                            <input type="datetime-local" class="form-control" name="data_mov_alimento" value="<?= date('Y-m-d\TH:i') ?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-check mr-1"></i> Confirmar Lançamento
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card card-outline card-dark mt-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list mr-2"></i> Extrato de Movimentações</h3>
                        </div>
                        
                        <div class="card-body border-bottom">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group mb-0">
                                        <label>Pesquisar Alimento</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            </div>
                                            <input type="text" class="form-control" id="filtro_alimento" placeholder="Nome do alimento...">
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
                                            <input type="date" class="form-control" id="filtro_data_mov">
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
                                <table class="table table-bordered table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Data/Hora</th>
                                            <th>Alimento</th>
                                            <th class="text-center">Tipo</th>
                                            <th class="text-right">Qtd</th>
                                            <th>Usuário</th>
                                            <th class="text-center" style="width: 120px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>27/04/2026 14:20</td>
                                            <td>Arroz Integral</td>
                                            <td class="text-center"><span class="badge badge-success">Entrada</span></td>
                                            <td class="text-right">10.00 kg</td>
                                            <td>Admin</td>
                                            <td class="text-center">
                                                <button class="btn btn-warning btn-xs" title="Editar"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-danger btn-xs" title="Excluir"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>27/04/2026 11:15</td>
                                            <td>Feijão Preto</td>
                                            <td class="text-center"><span class="badge badge-danger">Saída</span></td>
                                            <td class="text-right">2.50 kg</td>
                                            <td>Nutricionista Ana</td>
                                            <td class="text-center">
                                                <button class="btn btn-warning btn-xs" title="Editar"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-danger btn-xs" title="Excluir"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer clearfix">
                            <ul class="pagination pagination-sm m-0 float-right">
                                <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                            </ul>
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