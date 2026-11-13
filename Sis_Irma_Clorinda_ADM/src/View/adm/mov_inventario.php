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
                            <h1>Movimentação de Itens Gerais</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-info card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-exchange-alt mr-2"></i> Lançar Movimentação</h3>
                        </div>
                        <form id="form_mov_item_geral">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Item Geral</label>
                                            <select class="form-control select2" name="item_geral_id_mov_item_geral" required style="width: 100%;">
                                                <option value="">Selecione o item...</option>
                                                </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Tipo de Movimentação</label>
                                            <select class="form-control" name="tipo_movimentacao_id_mov_item_geral" required>
                                                <option value="1">Entrada</option>
                                                <option value="2">Saída</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Quantidade</label>
                                            <input type="number" step="0.01" class="form-control" name="qtd_mov_item_geral" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Data/Hora</label>
                                            <input type="datetime-local" class="form-control" name="data_mov_item_geral" value="<?= date('Y-m-d\TH:i') ?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-info">
                                    <i class="fas fa-check mr-1"></i> Confirmar Movimentação
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card card-outline card-dark mt-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list mr-2"></i> Histórico de Movimentações</h3>
                        </div>
                        
                        <div class="card-body border-bottom">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label>Pesquisar Item</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            </div>
                                            <input type="text" class="form-control" id="busca_nome" placeholder="Nome do item geral...">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group mb-0">
                                        <label>Filtrar por Data</label>
                                        <input type="date" class="form-control" id="busca_data">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-dark btn-block">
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
                                            <th>Item Geral</th>
                                            <th class="text-center">Tipo</th>
                                            <th class="text-right">Qtd</th>
                                            <th>Usuário</th>
                                            <th class="text-center" style="width: 120px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>27/04/2026 14:50</td>
                                            <td>Papel A4</td>
                                            <td class="text-center"><span class="badge badge-success">Entrada</span></td>
                                            <td class="text-right">5.00</td>
                                            <td>Admin</td>
                                            <td class="text-center">
                                                <button class="btn btn-warning btn-xs" title="Editar"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-danger btn-xs" title="Excluir"><i class="fas fa-trash"></i></button>
                                            </td>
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