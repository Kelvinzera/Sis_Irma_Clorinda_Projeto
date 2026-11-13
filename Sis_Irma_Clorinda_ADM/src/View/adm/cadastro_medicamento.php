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
                            <h1>Farmácia - Gestão de Medicamentos</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-edit mr-2"></i> Cadastrar / Editar Medicamento</h3>
                        </div>
                        <form id="formMedicamento">
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label>Nome do Medicamento</label>
                                            <input type="text" onkeyup="VerificarNomeMedicamento('formMedicamento')" class="form-control obg" name="nome_medicamento" id="nome_medicamento" 
                                            placeholder="Ex: Escitalopram">
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Unidade de estoque</label>
                                            <select class="form-control obg" name="id_und_estoque_medicamento" id="id_und_estoque_medicamento"
                                                style="width: 100%;" onchange="AtualizarRotuloComposicao(this)">
                                                <option value="">Unidade de estoque</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bloco isolado de Composição -->
                                <div class="card card-body bg-light border p-3 my-3 rounded">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="form-label mb-0 text-dark font-weight-bold">
                                            <i class="fas fa-vial text-primary mr-1"></i> Composição do Medicamento
                                        </label>
                                        <button type="button" class="btn btn-sm btn-success shadow-sm" onclick="AdicionarLinhaComposicao()">
                                            <i class="fas fa-plus mr-1"></i> Adicionar Componente
                                        </button>
                                    </div>

                                    <!-- Cabeçalho Único da Tabela/Lista -->
                                    <div class="row px-2 mb-1 d-none d-md-flex text-muted font-weight-bold style-header-composicao">
                                        <div class="col-md-6">Substância / Componente</div>
                                        <div class="col-md-5">Concentração (Qtd / Medida)</div>
                                        <div class="col-md-1 text-center">Ação</div>
                                    </div>

                                    <!-- Container onde as linhas sem label serão inseridas -->
                                    <div id="containerComposicao"></div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Tipo/Classe</label>
                                            <select class="form-control obg" name="id_tipo_medicamento" id="id_tipo_medicamento" style="width: 100%;">
                                                <option value="">Tipo de medicamento</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Valor Referência</label>
                                            <input oninput="mascaraDinheiro(this)" type="text" class="form-control obg" name="valor_referencia_medicamento" id="valor_referencia_medicamento">
                                        </div>
                                    </div>
                                </div>



                                <div class="row condicional-container">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Status Especial</label>
                                            <div class="d-flex align-items-center justify-content-center" style="height: calc(2.25rem + 2px);">
                                                <div class="custom-control custom-switch">
                                                    <input type="checkbox" class="custom-control-input" id="medicamento_controlado" onchange="ocultarDesocultarSelect('div_input_paciente', this)">
                                                    <label class="custom-control-label" for="medicamento_controlado">Medicamento controlado?</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div id="div_input_paciente" style="display:none;">
                                            <div class="form-group">
                                                <label>Nível de controle</label>
                                                <select class="form-control select2" name="id_nivel_controle_medicamento" id="id_nivel_controle_medicamento" style="width: 100%;">
                                                    <option value="">Buscar níveis de controle</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="card-footer text-right">
                                <button type="button" class="btn btn-default mr-2" onclick="LimparCampos()">Limpar</button>
                                <button type="button" onclick="CadastrarMedicamento('formMedicamento')" class="btn btn-primary" id="btn_salvar_medicamento">
                                    <i class="fas fa-save mr-1"></i> Salvar Medicamento
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card shadow-sm border-top border-info">
                        <div class="card-header bg-white py-3">
                            <div class="row justify-content-center align-items-center">
                                <div class="col-auto">
                                    <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Catálogo de Medicamentos</h5>
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group shadow-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-primary border-primary">
                                                <i class="fas fa-search text-white"></i>
                                            </span>
                                        </div>
                                        <input onkeyup="FiltrarMedicamento()" id="filtrar_medicamento" class="form-control" placeholder="Filtrar...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover" id="tableResultMedicamento">
                            </table>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <?php include_once 'modais/alterar_medicamento.php'; ?>
        <?php include_once 'modais/excluir_medicamento.php'; ?>

        <?php include_once PATH . 'template/_includes/_footer.php' ?>

        <script src="../../resource/js/buscar_cep.js"></script>
        <script src="../../resource/js/mensagem.js"></script>
        <script src="../../template/mask/jquery.mask.min.js"></script>
        <script src="../../template/mask/mask.js"></script>

        <script src="../../Resource/ajax/farmaceutico_ajax.js"></script>

        <script>
            CarregarMedicamento();
            CarregarTipoMedicamento();
            CarregarNivelControleMedicamento();
            CarregarUnidadeMedidaConcentracaoMedicamento(); // Chamada para carregar o novo select
            CarregarComposicaoMedicamento();
            DetalharUnidadeBaseEstoqueIdMedicamento()
            adicionarLinha()
        </script>

    </div>
</body>

</html>