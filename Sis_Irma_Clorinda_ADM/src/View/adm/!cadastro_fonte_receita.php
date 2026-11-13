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
                            <h1>Fontes de Receita</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-hand-holding-usd mr-2"></i> Nova Fonte de Receita</h3>
                        </div>
                        <form id="form_fonte_receita">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Nome da Fonte</label>
                                            <input type="text" class="form-control" name="nome_fonte_receita" placeholder="Ex: Unimed, Particular..." required>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Fonte Superior (Pai)</label>
                                            <select class="form-control select2" name="fonte_receita_id_fonte_receita" style="width: 100%;">
                                                <option value="">Nenhuma (Esta é uma fonte principal)</option>
                                                <option value="1">Convênios Médicos</option>
                                                <option value="2">Atendimento Particular</option>
                                                <option value="3">Venda de Produtos/Insumos</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Tipo de receita</label>
                                            <select class="form-control select2" name="fonte_receita_id_fonte_receita" style="width: 100%;">
                                                <option value="1">Receita variável</option>
                                                <option value="2">Receita Fixa</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select class="form-control" name="status_fonte_receita">
                                                <option value="1">Ativo</option>
                                                <option value="0">Inativo</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-1">
                                        <div class="form-group">
                                            <label>Cor</label>
                                            <input type="color" class="form-control" name="cor_fonte_receita" value="#28a745">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="descricao_fonte_receita">Descrição da fonte</label>
                                            <textarea name="descricao_fonte_receita" id="descricao_fonte_receita" class="form-control" rows="3" placeholder="Detalhes sobre a origem desta receita (ex: Repasses mensais do convênio X)..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Salvar Fonte</button>
                            </div>
                        </form>
                    </div>

                    <div class="card card-outline card-dark mt-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-search mr-2"></i> Consultar Fontes</h3>
                        </div>
                        <div class="card-body border-bottom">
                            <div class="row">
                                <div class="col-md-7">
                                    <div class="form-group mb-0">
                                        <label>Pesquisar por Nome</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-filter"></i></span>
                                            </div>
                                            <input type="text" class="form-control" id="buscar_nome_fonte" placeholder="Digite o nome para filtrar...">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group mb-0">
                                        <label>Status</label>
                                        <select class="form-control" id="buscar_status_fonte">
                                            <option value="">Todos</option>
                                            <option value="1">Ativo</option>
                                            <option value="0">Inativo</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-dark btn-block" onclick="PesquisarFontes()">
                                        <i class="fas fa-search mr-1"></i> Buscar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px" class="text-center">Cor</th>
                                            <th>Fonte de Receita</th>
                                            <th>Fonte Pai</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-center" style="width: 100px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr class="bg-light">
                                            <td class="text-center"><i class="fas fa-square" style="color: #17a2b8;"></i></td>
                                            <td><strong>Convênios Médicos</strong></td>
                                            <td><span class="badge badge-secondary">Principal</span></td>
                                            <td class="text-center"><span class="badge badge-success">Ativo</span></td>
                                            <td class="text-center">
                                                <button title="Editar" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-center"><i class="fas fa-square" style="color: #17a2b8;"></i></td>
                                            <td>&nbsp;&nbsp;&nbsp;↳ Unimed Londrina</td>
                                            <td><span class="badge badge-info">Convênios Médicos</span></td>
                                            <td class="text-center"><span class="badge badge-success">Ativo</span></td>
                                            <td class="text-center">
                                                <button title="Editar" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></button>
                                            </td>
                                        </tr>

                                        <tr class="bg-light">
                                            <td class="text-center"><i class="fas fa-square" style="color: #28a745;"></i></td>
                                            <td><strong>Atendimento Particular</strong></td>
                                            <td><span class="badge badge-secondary">Principal</span></td>
                                            <td class="text-center"><span class="badge badge-success">Ativo</span></td>
                                            <td class="text-center">
                                                <button title="Editar" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-center"><i class="fas fa-square" style="color: #28a745;"></i></td>
                                            <td>&nbsp;&nbsp;&nbsp;↳ Consultas à Vista</td>
                                            <td><span class="badge badge-info">Atendimento Particular</span></td>
                                            <td class="text-center"><span class="badge badge-success">Ativo</span></td>
                                            <td class="text-center">
                                                <button title="Editar" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></button>
                                            </td>
                                        </tr>
                                        
                                        <tr class="bg-light">
                                            <td class="text-center"><i class="fas fa-square" style="color: #fd7e14;"></i></td>
                                            <td><strong>Venda de Insumos</strong></td>
                                            <td><span class="badge badge-secondary">Principal</span></td>
                                            <td class="text-center"><span class="badge badge-success">Ativo</span></td>
                                            <td class="text-center">
                                                <button title="Editar" class="btn btn-warning btn-xs"><i class="fas fa-edit"></i></button>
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