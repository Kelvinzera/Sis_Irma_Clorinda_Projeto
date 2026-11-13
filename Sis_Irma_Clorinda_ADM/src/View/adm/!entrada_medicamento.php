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
                        <form id="formEntradaEstoque">
                            <div class="card-body">
                                <div class="row">

                                    <!-- Medicamento -->
                                    <div class="col-md-4 form-group">
                                        <label for="medicamento_id">Medicamento <span class="text-danger">*</span></label>
                                        <select class="form-control" id="medicamento_id" name="medicamento_id" required>
                                            <option value="">Selecione...</option>
                                            <option value="1">Escitalopram 10mg</option>
                                            <option value="2">Dipirona 500mg/ml</option>
                                        </select>
                                    </div>

                                    <!-- Tipo de Movimentação -->
                                    <div class="col-md-3 form-group">
                                        <label for="tipo_movimentacao_id">Tipo de Entrada <span class="text-danger">*</span></label>
                                        <select class="form-control" id="tipo_movimentacao_id" name="tipo_movimentacao_id" onchange="tratarTipoEntrada()" required>
                                            <option value="">Selecione...</option>
                                            <option value="1">Compra</option>
                                            <option value="2">Doação</option>
                                            <option value="3">Ajuste de Inventário</option>
                                        </select>
                                    </div>

                                    <!-- CAMPO DINÂMICO 1: Movimentação Financeira (Apenas Compra) -->
                                    <div class="col-md-5 form-group" id="box_mov_financeira" style="display: none;">
                                        <label for="movimentacao_financeira_id">Vínculo Financeiro (Título/NF) <span class="text-danger">*</span></label>
                                        <select class="form-control" id="movimentacao_financeira_id" name="movimentacao_financeira_id">
                                            <option value="">Selecione a movimentação bancária/pagamento...</option>
                                            <option value="101">NF 85803 - Distribuidora Saúde R$ 1.500,00 (20/01/2026)</option>
                                        </select>
                                    </div>

                                    <!-- CAMPO DINÂMICO 2: Valor Estimado Patrimonial (Apenas Doação/Ajuste) -->
                                    <div class="col-md-5 form-group" id="box_valor_patrimonial" style="display: none;">
                                        <label for="valor_unitario_estimado">Valor Unit. Estimado / Mercado (R$) <small class="text-muted">(para inventário)</small></label>
                                        <input type="text" class="form-control" id="valor_unitario_estimado" name="valor_unitario_estimado" placeholder="0,00">
                                    </div>

                                </div>

                                <div class="row">
                                    <!-- Lote -->
                                    <div class="col-md-3 form-group">
                                        <label for="lote_identificacao">Identificação do Lote <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="lote_identificacao" name="lote_identificacao" placeholder="Ex: LT-2026-X" required>
                                    </div>

                                    <!-- Quantidade -->
                                    <div class="col-md-2 form-group">
                                        <label for="quantidade_inicial">Qtd. Recebida <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" id="quantidade_inicial" name="quantidade_inicial" min="1" required>
                                    </div>

                                    <!-- Vencimento -->
                                    <div class="col-md-3 form-group">
                                        <label for="data_vencimento">Data de Vencimento <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="data_vencimento" name="data_vencimento" required>
                                    </div>

                                    <!-- Nota Fiscal / Documento -->
                                    <div class="col-md-4 form-group">
                                        <label for="numero_documento">Nº Nota Fiscal / Termo Doação</label>
                                        <input type="text" class="form-control" id="numero_documento" name="numero_documento" placeholder="Ex: NF-85803 ou Termo #12">
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer text-right">
                                <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Cadastrar Lote</button>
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
                                <table class="table table-hover table-striped mb-0" id="tabelaEstoque">
                                    <thead>
                                        <tr>
                                            <th style="width: 40px;"></th> <!-- Botão de expandir -->
                                            <th>Medicamento</th>
                                            <th>Lote</th>
                                            <th>Tipo Entrada</th>
                                            <th>Data Vencimento</th>
                                            <th>Saldo Atual</th>
                                            <th class="text-center" style="width: 100px;">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- LINHA PAI 1 -->
                                        <tr class="linha-pai" data-toggle="collapse" data-target="#historico_lote_1" style="cursor: pointer;">
                                            <td class="text-center">
                                                <i class="fas fa-chevron-right text-primary icone-expansao"></i>
                                            </td>
                                            <td class="font-weight-bold">Escitalopram 10mg</td>
                                            <td><span class="badge badge-light border">LT-2024-X</span></td>
                                            <td><span class="badge badge-info">Compra (NF-85803)</span></td>
                                            <td>20/12/2026</td>
                                            <td><strong class="text-success">280 un.</strong> <small class="text-muted">(de 300)</small></td>
                                            <td class="text-center" onclick="event.stopPropagation();">
                                                <button class="btn btn-warning btn-xs" title="Editar Entrada"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-danger btn-xs" title="Excluir Entrada"><i class="fas fa-trash"></i></button>
                                            </td>
                                        </tr>
                                        <!-- SUBNÍVEL (FILHO): HISTÓRICO DE ADMINISTRAÇÃO -->
                                        <tr>
                                            <td colspan="7" class="p-0 border-0">
                                                <div id="historico_lote_1" class="collapse bg-light p-3 border-bottom">
                                                    <h6 class="font-weight-bold text-secondary mb-2">
                                                        <i class="fas fa-history mr-1"></i> Últimas Administrações Deste Lote:
                                                    </h6>
                                                    <table class="table table-sm table-bordered bg-white mb-0">
                                                        <thead class="thead-light">
                                                            <tr>
                                                                <th>Data/Hora Adm.</th>
                                                                <th>Paciente</th>
                                                                <th>Dose Aplicada</th>
                                                                <th>Responsável</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>22/09/2026 14:00</td>
                                                                <td>João da Silva</td>
                                                                <td>10 mg (1 comprimido)</td>
                                                                <td>Enf. Maria Oliveira</td>
                                                            </tr>
                                                            <tr>
                                                                <td>21/09/2026 14:00</td>
                                                                <td>João da Silva</td>
                                                                <td>10 mg (1 comprimido)</td>
                                                                <td>Enf. Carlos Eduardo</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </td>
                                        </tr>
                                        <!-- FIM LINHA 1 -->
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

    <!-- Scripts da Página -->
    <script src="../../resource/js/mensagem.js"></script>

    <script>
        // Trata os campos exibidos no formulário conforme o tipo de movimentação escolhido
        function tratarTipoEntrada() {
            const tipo = $('#tipo_movimentacao_id').val();

            // 1 = Compra
            if (tipo === "1") {
                $('#box_mov_financeira').show();
                $('#movimentacao_financeira_id').attr('required', true);

                $('#box_valor_patrimonial').hide();
                $('#valor_unitario_estimado').val('').removeAttr('required');
            }
            // 2 = Doação ou 3 = Ajuste
            else if (tipo === "2" || tipo === "3") {
                $('#box_valor_patrimonial').show();

                $('#box_mov_financeira').hide();
                $('#movimentacao_financeira_id').val('').removeAttr('required');
            }
            // Nenhum selecionado
            else {
                $('#box_mov_financeira').hide();
                $('#box_valor_patrimonial').hide();
                $('#movimentacao_financeira_id').removeAttr('required');
            }
        }

        // Alterna a orientação do ícone da seta ao expandir/recolher a linha em cascata
        $(document).ready(function() {
            $('.collapse').on('show.bs.collapse', function() {
                $(this).closest('tr').prev('.linha-pai').find('.icone-expansao').removeClass('fa-chevron-right').addClass('fa-chevron-down');
            }).on('hide.bs.collapse', function() {
                $(this).closest('tr').prev('.linha-pai').find('.icone-expansao').removeClass('fa-chevron-down').addClass('fa-chevron-right');
            });
        });
    </script>
</body>

</html>