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
                            <h1>Categorias de Despesa</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i>Nova Categoria</h3>
                        </div>
                        <form id="form_categoria_despesa">

                            <div class="card-body">
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <div class="border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">
                                            <div class="form-group">
                                                <label>Alocação</label>
                                                <select onchange="VerificarNomeCategoriaDespesa('form_categoria_despesa'); gerenciarLabel('categoria_despesa_id_categoria_despesa', 'label_nome_categoria')" class="form-control" name="categoria_despesa_id_categoria_despesa" id="categoria_despesa_id_categoria_despesa" style="width: 100%;">
                                                    <option value="">Nova categoria principal</option>
                                                </select>
                                            </div>

                                            <div class="form-group" id="divCorCategoriaDespesa">
                                                <label>Cor</label>
                                                <select class="form-control" name="cor_categoria_id_categoria_despesa" id="cor_categoria_id_categoria_despesa" style="width: 100%;">
                                                    <option value="">Selecione</option>
                                                </select>
                                                <small id="regra_principal_principal_cor" class="d-block mb-1" style="color: #6c757d; font-weight: normal;">
                                                    ● A cor será alocado somente para criação de categoria principal.
                                                </small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">
                                            <div class="form-group mb-2">
                                                <label id="label_nome_categoria">Nome da categoria</label>
                                                <input type="text" class="form-control obg" onkeyup="VerificarNomeCategoriaDespesa('form_categoria_despesa')" name="nome_categoria_despesa" id="nome_categoria_despesa" placeholder="Ex: Salários, Medicamentos...">
                                            </div>

                                            <div id="div_nome_categoria_despesa">
                                                <div id="div_validacao_nome" class="pt-1 pl-1" style="font-size: 90%; line-height: 1.4;">
                                                    <small id="regra_principal_principal" class="d-block mb-1" style="color: #6c757d; font-weight: normal;">
                                                        ● Categorias principais devem ter nomes únicos (não podem repetir outras principais ou subcategorias);
                                                    </small>
                                                    <small id="regra_sub_principal" class="d-block mb-1" style="color: #6c757d; font-weight: normal;">
                                                        ● Subcategorias não podem utilizar o mesmo nome de uma categoria principal;
                                                    </small>
                                                    <small id="regra_sub_irma" class="d-block mb-1" style="color: #6c757d; font-weight: normal;">
                                                        ● Subcategorias não podem repetir nomes sob o mesmo pai (subcategorias irmãs);
                                                    </small>
                                                    <small id="regra_bloq_filhos" class="d-block" style="color: #6c757d; font-weight: normal;">
                                                        ● Categorias com subcategorias vinculadas não podem ser alteradas sem antes realocar ou excluir seus filhos.
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div id="div_subcategoria">
                                    <div class="border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">
                                        <div class="row">

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Centro de custos</label>
                                                    <select class="form-control obg" name="centro_custos_id_categoria_despesa" id="centro_custos_id_categoria_despesa" required style="width: 100%;">
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Natureza (Tipo)</label>
                                                    <select class="form-control obg" name="tipo_categoria_id_categoria_despesa" id="tipo_categoria_id_categoria_despesa" required style="width: 100%;">
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <select class="form-control obg" name="status_categoria_id_categoria_despesa" id="status_categoria_id_categoria_despesa" style="width: 100%;">
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group mb-0">
                                                    <label for="descricao_categoria_despesa">Descrição da categoria</label>
                                                    <textarea class="form-control obg" name="descricao_categoria_despesa" id="descricao_categoria_despesa"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer text-right">
                                <button type="button" class="btn btn-primary" id="btn_salvar" onclick="CadastrarCategoriaDespesa('form_categoria_despesa')"><i class="fas fa-save mr-1"></i>Salvar Categoria</button>
                            </div>

                        </form>
                    </div>

                    <div class="card card-outline card-dark mt-3">

                        <div class="card-body border-bottom bg-white py-3">
                            <div class="row justify-content-center align-items-center">
                                <div class="col-auto">
                                    <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Consultar Categorias</h5>
                                </div>
                                <div class="col-md-5">
                                    <div class="input-group shadow-sm">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text bg-primary border-primary">
                                                <i class="fas fa-search text-white"></i>
                                            </span>
                                        </div>
                                        <input type="text" onkeyup="FiltrarCategoriaDespesa()" id="filtrar_categoria_despesa" class="form-control" placeholder="Filtrar...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="tableResultCategoriaDespesa">
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <?php include_once 'modais/alterar_categoria_despesa.php'; ?>
        <?php include_once 'modais/excluir_categoria_despesa.php'; ?>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>
    </div>

    <script src="../../Resource/ajax/financeiro_ajax.js"></script>

    <script>
        CarregarCategoriaDespesa()
        CarregarSuperiorCategoriaDespesa()
        CarregarTipoCategoriaDespesa()
        CarregarStatusCategoriaDespesa()
        CarregarCorCategoriaDespesa()
        CarregarCentroCustosCategoriaDespesa()
    </script>

    <script>
        // 1. COMPORTAMENTO DA TELA DE CADASTRO (Tudo original do cadastro)
        gerenciarExibicaoCampos('categoria_despesa_id_categoria_despesa', 'divCorCategoriaDespesa', false);
        gerenciarExibicaoCampos('categoria_despesa_id_categoria_despesa', 'div_subcategoria', true);
    </script>
</body>

</html>