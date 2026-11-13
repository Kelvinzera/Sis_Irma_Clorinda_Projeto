<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>
<!DOCTYPE html>
<html lang="pt-BR">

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

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <h1>Entrada e Gestão de Estoque de Medicamentos</h1>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <!-- FORMULÁRIO DE ENTRADA -->
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-boxes mr-1"></i> Nova Entrada de Lote</h3>
                        </div>

                        <!-- Tag FORM englobando corretamente todo o conteúdo do formulário -->
                        <form id="formEntradaEstoque">
                            <div class="card-body">
                                <!-- LINHA 1: MEDICAMENTO (Sempre visível) -->
                                <div class="row">
                                    <div class="col-md-12 form-group">
                                        <label for="nome_medicamento_selecionado">Medicamento <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="hidden" id="id_medicamento" name="id_medicamento" required>
                                            <input type="text" class="form-control obg bg-white" id="nome_medicamento_selecionado" name="nome_medicamento_selecionado" placeholder="Selecione um medicamento..." readonly required>
                                            <span class="input-group-append">
                                                <button type="button" class="btn btn-primary" onclick="DetatalharMedicamentoEntradaMedicamento()">
                                                    Buscar Medicamento
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- LINHA 2: TIPO DE MOVIMENTAÇÃO E CAMPOS DINÂMICOS LADO A LADO -->
                                <div class="row">
                                    <!-- Tipo de Movimentação -->
                                    <div class="col-md-6 form-group">
                                        <label for="tipo_movimentacao_id_medicamento">Tipo de Movimentação <span class="text-danger">*</span></label>
                                        <select class="form-control obg" id="tipo_movimentacao_id_medicamento" name="tipo_movimentacao_id_medicamento" onchange="tratarTipoEntrada()" required>
                                            <option value="">Selecione...</option>
                                            <!-- Preenchido via JS -->
                                        </select>
                                    </div>

                                    <!-- Campo Dinâmico 1: Movimentação Financeira (Compra) -->
                                    <div class="col-md-6 form-group" id="box_mov_financeira" style="display: none;">
                                        <label for="id_movimentacao_financeira_medicamento">Vínculo Financeiro (Título/NF) <span class="text-danger">*</span></label>
                                        <select class="form-control" id="id_movimentacao_financeira_medicamento" name="id_movimentacao_financeira_medicamento">
                                            <option value="">Selecione...</option>
                                        </select>
                                    </div>

                                    <!-- Campo Dinâmico 2: Valor Patrimonial (Doação/Ajuste) -->
                                    <div class="col-md-6 form-group" id="box_valor_patrimonial" style="display: none;">
                                        <label for="valor_total_estimado_medicamento">Valor total estimado (R$) <small class="text-muted">(para inventário)</small></label>
                                        <input type="text" oninput="mascaraDinheiro(this)" class="form-control" id="valor_total_estimado_medicamento" name="valor_total_estimado_medicamento" placeholder="0,00">
                                    </div>

                                    <!-- Campo Dinâmico 3: Paciente (Compra Dedicada) -->
                                    <div class="col-md-6 form-group" id="box_paciente" style="display: none;">
                                        <label for="id_paciente_medicamento">Paciente destinado</label>
                                        <select class="form-control" id="id_paciente_medicamento" name="id_paciente_medicamento">
                                            <option value="">Selecione...</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- ========================================== -->
                                <!-- BLOCO A: NOVO LOTE (Restante dos campos) -->
                                <!-- ========================================== -->
                                <div id="painel_novo_lote" style="display: none;">
                                    <div class="row">
                                        <!-- Identificação do Lote -->
                                        <div class="col-md-4 form-group">
                                            <label for="lote_identificacao_medicamento">Identificação do Lote <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control obg" id="lote_identificacao_medicamento" name="lote_identificacao_medicamento" placeholder="Ex: LT-2026-X" required>
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label for="data_fabricacao_medicamento">Data de fabricação <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control obg" id="data_fabricacao_medicamento" name="data_fabricacao_medicamento" required>
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label for="data_vencimento_medicamento">Data de vencimento <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control obg" id="data_vencimento_medicamento" name="data_vencimento_medicamento" required>
                                        </div>
                                    </div>


                                    <div class="card card-body bg-light border p-3 my-3 rounded">
                                        <label class="form-label mb-3 text-dark font-weight-bold">
                                            <i class="fas fa-box-open text-primary mr-1"></i> Quantidades recebidas
                                        </label>
                                        <div class="row">
                                            <div class="col-md-4 form-group">
                                                <label for="qtd_embalagem_medicamento">Nº de embalagens <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control obg" id="qtd_embalagem_medicamento" name="qtd_embalagem_medicamento" min="1" step="1" placeholder="Ex: 10" oninput="CalcularTotalEntradaMedicamento(false)" required>
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label for="und_por_embalagem_medicamento">Unidades por embalagem <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <input type="number" class="form-control obg" id="und_por_embalagem_medicamento" name="und_por_embalagem_medicamento" min="0.001" step="any" placeholder="Ex: 30" oninput="CalcularTotalEntradaMedicamento(false)" required>
                                                    <div class="input-group-append"><span class="input-group-text lbl-und-estoque">un.</span></div>
                                                </div>
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label for="quantidade_inicial_medicamento">Total recebido</label>
                                                <div class="input-group">
                                                    <input type="text" class="form-control bg-light font-weight-bold" id="quantidade_inicial_medicamento" name="quantidade_inicial_medicamento" readonly>
                                                    <div class="input-group-append"><span class="input-group-text lbl-und-estoque">un.</span></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="text-right mt-3">
                                        <button type="button" onclick="InserirEntradaMedicamento('formEntradaEstoque')" class="btn btn-success"><i class="fas fa-save mr-1"></i> Cadastrar Lote</button>
                                    </div>
                                </div>


                            </div>
                        </form>

                    </div>

                    <!-- TABELA DE GESTÃO DE ESTOQUE E HISTÓRICO -->
                    <div class="card card-outline card-secondary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-list mr-1"></i> Lotes Ativos e Histórico de Consumo</h3>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">

                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width:40px;"></th>
                                            <th>Medicamento</th>
                                            <th class="text-center">Lotes (Válidos / Vencidos)</th>
                                            <th>Saldo Físico (Disponível / Vencido)</th>
                                        </tr>
                                    </thead>

                                    <tbody id="tbodyEstoqueMedicamento"></tbody>
                                </table>
                            </div>
                        </div>

                    </div>

                </div><!-- /.container-fluid -->
            </section><!-- /.content -->
        </div><!-- /.content-wrapper -->

        <?php include_once 'modais/pesquisa_medicamento.php'; ?>
        <?php include_once 'modais/alterar_entrada_medicamento.php'; ?>
        <?php include_once 'modais/excluir_lote_entrada_medicamento.php'; ?>
        <?php include_once 'modais/ajustar_lote_medicamento.php'; ?>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php'; ?>
        </footer>

    </div><!-- /.wrapper -->

    <!-- Scripts da Página -->
    <script src="../../resource/js/buscar_cep.js"></script>
    <script src="../../resource/js/mensagem.js"></script>
    <script src="../../template/mask/jquery.mask.min.js"></script>
    <script src="../../template/mask/mask.js"></script>

    <script src="../../Resource/ajax/farmaceutico_ajax.js"></script>

    <script>
        DetalharTipoEntradaMedicamento();
        DetalharMovFinanceiraEntradaMedicamento();
        DetalharPacienteEntradaMedicamento();

        // Inicializa o ouvinte de cliques para abrir/fechar as linhas das tabelas
        ExpansaoNiveis();

        // Carrega o Nível 1 (Medicamentos) ao abrir a tela
        CarregarEstoqueMedicamento();
    </script>

</body>

</html>