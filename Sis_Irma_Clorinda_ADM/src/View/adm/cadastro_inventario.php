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
                            <h1>Inventário/Almoxarifado</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-info card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-box mr-2"></i> Novo cadastro</h3>
                        </div>

                        <form id="form_item_geral">

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Nome do Item</label>
                                            <input type="text" onkeyup="VerificarNomeInventario('form_item_geral')" class="form-control obg" name="nome_item_geral" id="nome_item_geral" >
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Quantidade do item</label>
                                            <input type="number" class="form-control obg" onkeyup="qtdMinima('qtd_item_geral','btn_salvar')" name="qtd_item_geral" id="qtd_item_geral" >
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Unid. Medida (ID)</label>
                                            <select class="form-control obg" name="und_medida_id_item_geral" id="und_medida_id_item_geral" style="width: 100%;">
                                                <option value="">Selecione...</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Valor referência</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">R$</span>
                                                </div>
                                                <input oninput="mascaraDinheiro(this)" class="form-control obg" name="valor_ref_item_geral" id="valor_ref_item_geral">
                                            </div>
                                            <small class="text-muted">Valor presente na conta no momento do cadastro.</small>
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Descrição</label>
                                            <textarea class="form-control obg" name="descricao_item_geral" id="descricao_item_geral" rows="2"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="button" class="btn btn-success" id="btn_salvar_item_geral" onclick="CadastrarInventario('form_item_geral')">
                                    Salvar Item
                                </button>
                            </div>
                        </form>
                    </div>


                    <div class="card-body border-bottom bg-white py-3">
                        <div class="row justify-content-center align-items-center">
                            <div class="col-auto">
                                <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Consultar inventario</h5>
                            </div>
                            <div class="col-md-5">
                                <div class="input-group shadow-sm">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-primary border-primary">
                                            <i class="fas fa-search text-white"></i>
                                        </span>
                                    </div>
                                    <input type="text" onkeyup="FiltrarInventario()" id="filtrar_item_geral" class="form-control" placeholder="Filtrar...">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover mb-0" id="tableResultInventario">

                            </table>
                        </div>
                    </div>


                </div>
            </section>

        </div>

        
        <?php include_once 'modais/alterar_inventario.php'; ?>
        <?php include_once 'modais/excluir_inventario.php'; ?>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>

        <script src="../../Resource/ajax/inventario_ajax.js"></script>

        <script>
            CarregarInventario()
            CarregarUndMedidaInventario()
        </script>
    </div>
</body>

</html>