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
                            <h1>Gerenciar Despensa</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-apple-alt mr-2"></i> Novo Alimento</h3>
                        </div>
                        <form id="formAlimento">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label>Nome do Alimento</label>
                                            <input type="text" class="form-control" onkeyup="VerificarNomeAlimento('formAlimento')" name="nome_alimento" id="nome_alimento" placeholder="Ex: Arroz Integral, Leite Desnatado" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Categoria</label>
                                            <select class="form-control select2" name="id_categoria_alimento" id="id_categoria_alimento" required style="width: 100%;">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Unid. Medida</label>
                                            <select class="form-control" name="id_und_medida" id="id_und_medida" required>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Vlr. Referência</label>
                                            <input oninput="mascaraDinheiro(this)" class="form-control" name="valor_referencia" id="valor_referencia" placeholder="Ex: 500">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="button" class="btn btn-success" id="btn_salvar_alimento" onclick="CadastrarAlimento('formAlimento')">
                                    <i class="fas fa-save mr-1"></i> Salvar Alimento
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card card-outline card-dark mt-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-utensils mr-2"></i> Itens na Despensa</h3>
                        </div>

                        <div class="card-body border-bottom">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-0">
                                        <label>Pesquisar Alimento</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            </div>
                                            <input onkeyup="FiltrarAlimento()" type="text" class="form-control" id="filtrar_alimento" placeholder="Digite o nome ou categoria para filtrar...">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover mb-0" id="tableResultAlimento">

                                </table>
                            </div>
                        </div>

                    </div>

                </div>
            </section>
        </div>

        <?php include_once 'modais/alterar_alimento.php'; ?>
        <?php include_once 'modais/excluir_alimento.php'; ?>


        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>

    </div>

    <script src="../../Resource/ajax/suprimento_ajax.js"></script>
    <script>
        CarregarAlimento()
        CarregarCategoriaAlimento()
        CarregarUndMedidaAlimento()
    </script>
</body>

</html>