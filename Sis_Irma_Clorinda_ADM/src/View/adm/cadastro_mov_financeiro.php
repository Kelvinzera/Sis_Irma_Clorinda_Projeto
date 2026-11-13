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
    <style>

    </style>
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
                            <h1>Movimentação Financeira</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-file-invoice-dollar mr-2"></i> Novo Lançamento</h3>
                        </div>
                        <form id="form_movimentacao_financeira">
                            <div class="card-body">


                                <div class="row condicional-container">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="switch_paciente" onchange="toggleSlice('div_input_paciente', this)">
                                                <label class="custom-control-label" for="switch_paciente">Vincular Paciente?</label>
                                            </div>
                                            <div id="div_input_paciente" class="mt-2" style="display:none;">
                                                <select class="form-control" name="paciente_id_mov_financeira" id="paciente_id_mov_financeira">
                                                    <option value="">Buscar Paciente...</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="custom-control custom-switch">
                                                <input type="checkbox" class="custom-control-input" id="switch_pessoa" onchange="toggleSlice('div_input_pessoa', this)">
                                                <label class="custom-control-label" for="switch_pessoa">Vincular Pessoa/Fornecedor?</label>
                                            </div>
                                            <div id="div_input_pessoa" class="mt-2" style="display:none;">
                                                <select class="form-control" name="pessoa_id_mov_financeira" id="pessoa_id_mov_financeira">
                                                    <option value="">Buscar Pessoa...</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row condicional-container">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Conta Bancária (C/C)</label>
                                            <select class="form-control obg" name="conta_id_mov_financeira" id="conta_id_mov_financeira">

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Data Vencimento</label>
                                            <input type="date" class="form-control obg" name="data_vencimento_mov_financeira" id="data_vencimento_mov_financeira">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Tipo de Movimento</label>
                                            <select class="form-control obg" name="tipo_id_mov_financeira" id="tipo_id_mov_financeira" onchange="AlternarTipo('tipo_id_mov_financeira','div_fonte','div_categoria')">

                                            </select>
                                        </div>
                                    </div>

                                    <!-- Fonte da Receita (Entrada - ocupa col-md-8) -->
                                    <div class="col-md-3" id="div_fonte">
                                        <div class="form-group">
                                            <label>Fonte da Receita</label>
                                            <select class="form-control" name="categoria_receita_id_mov_financeira" id="categoria_receita_id_mov_financeira">
                                                <option value="">Selecione a fonte...</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Container da Despesa e Centro de Custos  -->
                                    <div class="col-md-3" id="div_categoria">

                                        <div class="form-group">
                                            <label>Categoria da Despesa</label>
                                            <select class="form-control" name="categoria_despesa_id_mov_financeira" id="categoria_despesa_id_mov_financeira">
                                                <option value="">Selecione a categoria...</option>
                                            </select>
                                        </div>
                                        
                                    </div>

                                </div>

                                <!-- CONTAINER DO FORMULÁRIO DE DESCONTO -->
                                <div class="row calculo-desconto-container condicional-container">

                                    <!-- 1. Valor Bruto -->
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group">
                                            <label for="valor_mov_financeira" class="form-label">Valor Bruto (R$)</label>
                                            <input type="text" oninput="mascaraDinheiro(this)" onblur="CalcularDescontoPorBruto(this)" min="0" class="form-control campo-bruto obg" placeholder="0,00" name="valor_mov_financeira" id="valor_mov_financeira">
                                        </div>
                                    </div>

                                    <!-- 2. Desconto em R$ -->
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group">
                                            <label for="valor_desconto_mov_financeira" class="form-label">Desconto (R$)</label>
                                            <input type="text" oninput="mascaraDinheiro(this)" onblur="CalcularDescontoPorValor(this)" min="0" class="form-control campo-desconto-valor" placeholder="0,00" name="valor_desconto_mov_financeira" id="valor_desconto_mov_financeira">
                                        </div>
                                    </div>

                                    <!-- 3. Desconto em % -->
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group">
                                            <label for="percentual_desconto" class="form-label">Desconto (%)</label>
                                            <div class="input-group">
                                                <input type="number" step="0.01" min="0" max="100" onblur="CalcularDescontoPorPercentual(this)" class="form-control campo-desconto-porcentagem" id="percentual_desconto" placeholder="0">
                                                <div class="input-group-append">
                                                    <span class="input-group-text">%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- 4. Valor Líquido -->
                                    <div class="col-md-3 mb-3">
                                        <div class="form-group">
                                            <label for="valor_liquido_mov_financeira" class="form-label">Valor Líquido (R$)</label>
                                            <input type="text" class="form-control campo-liquido bg-light" readonly placeholder="0,00" name="valor_liquido_mov_financeira" id="valor_liquido_mov_financeira">
                                        </div>
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Descrição</label>
                                            <input type="text" class="form-control obg" name="descricao_mov_financeira" id="descricao_mov_financeira" placeholder="Ex: Referente a...">
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="card-footer text-right">
                                <button type="button" onclick="CadastrarMovFinanceira('form_movimentacao_financeira')" class="btn btn-primary px-5"><i class="fas fa-check-circle mr-1"></i> Salvar Registro Financeiro</button>
                            </div>
                        </form>
                    </div>

                    <!-- CARD 2: PESQUISA E TABELA (SEPARADO) -->
                    <div class="card shadow-sm border-top border-info">
                        <div class="card-header bg-white py-3">
                            <div class="row justify-content-center align-items-center">
                                <div class="col-auto">
                                    <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Movimentações (verde (entrada) vermelho (saída))</h5>
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group shadow-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-primary border-primary">
                                                <i class="fas fa-search text-white"></i>
                                            </span>
                                        </div>
                                        <input onkeyup="FiltrarMovFin()" id="filtrar_mov_financeira" class="form-control" placeholder="Filtrar...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover" id="tableResultMovFinanceira">
                            </table>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <?php include_once 'modais/baixa_mov_financeira.php'; ?>
        <?php include_once 'modais/cancelar_mov_financeira.php'; ?>
        <?php include_once 'modais/restaurar_mov_financeira.php'; ?>
        <?php include_once 'modais/alterar_mov_financeira.php'; ?>
        <?php include_once 'modais/estornar_mov_financeira.php'; ?>
        <?php include_once 'modais/visualizar_mov_financeira.php'; ?>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>
    </div>

    <script src="../../Resource/ajax/financeiro_ajax.js"></script>

    <script>
        CarregarMovFinanceira()
        //CarregarCentroCustosMovFin()
        CarregarContaBancariaMovFin()
        CarregarTipoMovFin()
        CarregarCategoriaDespesaMovFin()
        CarregarCategoriaReceitaMovFin()
        CarregarPacientePgMovFin()
        CarregarPessoaMovFin()

        // Lógica de cálculo bidirecional do desconto
    </script>

</body>

</html>