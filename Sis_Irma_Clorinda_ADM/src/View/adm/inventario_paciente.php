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
                            <h1>Gestão de Pertences</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="card card-primary "> <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-boxes mr-2"></i> Movimentação de Objetos</h3>
                        </div>
                        
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Paciente</label>
                                        <select class="form-control select2" id="paciente_pertence" style="width: 100%;">
                                            <option value="">Selecione o paciente para gerenciar pertences...</option>
                                            </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-success btn-block" data-toggle="modal" data-target="#modalNovoPertence">
                                        <i class="fas fa-plus mr-1"></i> Registrar Entrada
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-hover">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>Item/Objeto</th>
                                            <th>Qtd</th>
                                            <th>Data Entrada</th>
                                            <th>Status</th>
                                            <th style="width: 100px;" class="text-center">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="corpo_tabela_pertences">
                                        <tr>
                                            <td>Aliança de Ouro</td>
                                            <td>1</td>
                                            <td>22/04/2026</td>
                                            <td class="text-center">
                                                <span class="badge badge-warning">Sob Custódia</span>
                                            </td>
                                            <td class="text-center">
                                                <button class="btn btn-info btn-xs" title="Registrar Saída">
                                                    <i class="fas fa-sign-out-alt"></i> Saída
                                                </button>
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

        <?php include_once PATH . 'template/_includes/_footer.php' ?>

        <script src="../../resource/js/buscar_cep.js"></script>
        <script src="../../resource/js/mensagem.js"></script>
        <script src="../../template/mask/jquery.mask.min.js"></script>
        <script src="../../template/mask/mask.js"></script>

       
    </div>
</body>
</html>