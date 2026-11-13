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
                            <h1>Gestão de Contas e Caixas</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-success card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-university mr-2"></i> Nova Conta</h3>
                        </div>

                        <form id="formConta">

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Nome da Conta / Banco</label>
                                            <input type="text" onchange="VerificarNomeContaBancaria('formConta')" class="form-control" name="nome_conta" id="nome_conta" placeholder="Ex: Itaú Empresa, Cofre Interno" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Tipo de Conta</label>
                                            <select class="form-control" onchange="VerificarNomeContaBancaria('formConta')" name="tipo_conta_bancaria" id="tipo_conta_bancaria" required style="width: 100%;">
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Status da Conta</label>
                                            <select class="form-control" name="status_conta_bancaria" id="status_conta_bancaria" required style="width: 100%;">
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Saldo Inicial</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">R$</span>
                                                </div>
                                                <input oninput="mascaraDinheiro(this)" class="form-control" name="saldo_inicial_conta" id="saldo_inicial_conta">
                                            </div>
                                            <small class="text-muted">Valor presente na conta no momento do cadastro.</small>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                            <div class="card-footer text-right">
                                <button type="button" class="btn btn-success" id="btn_salvar_conta_bancaria" onclick="CadastrarContaBancaria('formConta')">
                                    <i class="fas fa-save mr-1"></i> Salvar Conta
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card card-outline card-dark mt-3">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list mr-2"></i> Contas Cadastradas</h3>
                        </div>

                        <div class="card-body border-bottom">
                            <div class="row">
                                <div class="col-md-12">
                                    
                                    <div class="form-group mb-0">
                                        <label>Pesquisar Conta</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            </div>
                                            <input onkeyup="FiltrarContaBancaria()" type="text" class="form-control" id="filtrar_conta" placeholder="Digite o nome da conta para buscar...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-hover mb-0" id="tableResultContaBancaria">
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <?php include_once 'modais/alterar_conta_bancaria.php'; ?>
        <?php include_once 'modais/excluir_conta_bancaria.php'; ?>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>
    </div>

    <script src="../../Resource/ajax/financeiro_ajax.js"></script>
    <script>
        CarregarTipoContaBancaria()
        CarregarContaBancaria()
        CarregarStatusContaBancaria()
    </script>

</body>

</html>