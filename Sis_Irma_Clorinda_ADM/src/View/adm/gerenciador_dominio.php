<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <?php include_once PATH . 'Template/_includes/_head.php'; ?>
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
                    <h4><i class="fas fa-sitemap mr-2 text-primary"></i>Gestão de Domínios</h4>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <!-- CARD 1: FORMULÁRIO DE CADASTRO -->
                    <div class="card shadow-sm border-top border-primary">
                        <div class="card-header bg-white">
                            <h3 class="card-title text-uppercase mt-1"><b>1. Cadastro de Módulos</b></h3>
                        </div>
                        <div class="card-body">
                            <form id="formID" method="POST">
                                <div>
                                    <div class="form-group col-md-12">
                                        <label>Nome do domínio</label>
                                        <input class="form-control obg" onkeyup="VerificarModuloDominio('modulo_dominio')" name="modulo_dominio" id="modulo_dominio" placeholder="Ex: Financeiro" style="text-transform: uppercase;">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label>Descrição do domínio</label>
                                        <input class="form-control obg" name="descricao_dominio" id="descricao_dominio" placeholder="Para que serve este módulo?">
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <button type="button" class="btn btn-success" name="btn_salvar" id="btn_salvar_dominio" onclick="CadastrarDominio('formID')">
                                            <i class="fas fa-save mr-1"></i> Gravar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- CARD 2: PESQUISA E TABELA (SEPARADO) -->
                    <div class="card shadow-sm border-top border-info">
                        <div class="card-header bg-white py-3">
                            <div class="row justify-content-center align-items-center">
                                <div class="col-auto">
                                    <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Módulos</h5>
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group shadow-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-primary border-primary">
                                                <i class="fas fa-search text-white"></i>
                                            </span>
                                        </div>
                                        <input onkeyup="FiltrarDominio()" id="modulo_pesquisa" class="form-control" placeholder="Filtrar...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover" id="tableResult">
                            </table>
                        </div>
                    </div>

                </div> <!-- /.container-fluid -->
            </section>
        </div> <!-- /.content-wrapper -->
        <?php include_once 'modais/alterar_dominio.php'; ?>
        <?php include_once 'modais/alterar_dominio_grupo.php'; ?>
        <?php include_once 'modais/alterar_dominio_grupo_item.php'; ?>
        <?php include_once 'modais/excluir_dominio.php'; ?>
        <?php include_once 'modais/excluir_dominio_grupo.php'; ?>
        <?php include_once 'modais/excluir_dominio_grupo_item.php'; ?>
        <?php include_once 'modais/gerenciar_grupo_dominio.php'; ?>
        <?php include_once 'modais/gerenciar_grupo_dominio_valor.php'; ?>


        <footer class="main-footer">
            <?php include_once PATH . 'Template/_includes/_footer.php' ?>
        </footer>

    </div> <!-- ./wrapper -->

    <?php
    include_once PATH . 'Template/_includes/_scripts.php';
    include_once PATH . 'Template/_includes/_msg.php';
    ?>
    <script src="../../Resource/ajax/dominio_ajax.js"></script>

    <script>
        CarregarDominio()
    </script>

</body>

</html>