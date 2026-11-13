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
                            <h1>Gerenciar itens de inventário gereal</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-apple-alt mr-2"></i>Novo item de inventário</h3>
                        </div>
                        <form id="formItemInventario">
                            <div class="card-body">

                                <div class="row">

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Nome do item</label>
                                            <input type="text" class="form-control" name="nome_item_geral" id="nome_item_geral" placeholder="Ex: Arroz Integral, Leite Desnatado" required>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Unid. Medida</label>
                                            <select class="form-control" name="id_und_medida" id="id_und_medida" required>

                                            </select>
                                        </div>
                                    </div>


                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Valor referência</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">R$</span>
                                                </div>
                                                <input oninput="mascaraDinheiro(this)" class="form-control" name="valor_ref_item_geral" id="valor_ref_item_geral">
                                            </div>
                                            <small class="text-muted">Valor presente na conta no momento do cadastro.</small>
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Descrição</label>
                                        <textarea type="text" class="form-control" name="descricao_item_geral" id="descricao_item_geral" placeholder="Ex: Arroz Integral, Leite Desnatado" required> </textarea>
                                    </div>
                                </div>


                            </div>
                            <div class="card-footer text-right">
                                <button type="button" class="btn btn-success" onclick="CadastrarItemInventario('formItemInventario')">
                                    <i class="fas fa-save mr-1"></i> Salvar item inventário
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card card-outline card-dark mt-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-utensils mr-2"></i>Itens de inventário</h3>
                        </div>

                        <div class="card-body border-bottom">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-0">
                                        <label>Pesquisar item</label>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            </div>
                                            <input onkeyup="FiltrarItemInventario()" type="text" class="form-control" id="filtrar_item_geral" placeholder="Digite o nome ou categoria para filtrar...">
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover mb-0" id="tableResultItemGeral">

                                </table>
                            </div>
                        </div>

                    </div>

                </div>
            </section>
        </div>

        <?php include_once 'modais/alterar_item_geral.php'; ?>
        <?php include_once 'modais/excluir_item_geral.php'; ?>


        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>

    </div>

    <script src="../../Resource/ajax/financeiro_ajax.js"></script>
    
    <script>
        CarregarItemGeral()

        CarregarUndMedidaItemGeral()
    </script>
</body>

</html>