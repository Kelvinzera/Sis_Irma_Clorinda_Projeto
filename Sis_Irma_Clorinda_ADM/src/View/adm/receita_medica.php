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
                            <h1>Emissão de Receituário</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <form id="form_receita_medica">
                        <div class="card card-primary card-outline">
                            <div class="card-header">
                                <h3 class="card-title"><i class="fas fa-file-medical mr-2"></i> Cabeçalho da Receita Medica</h3>
                            </div>

                            <div class="card-body">

                                <div class="mb-3 border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">
                                    <div class="row">

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Paciente</label>
                                                <select class="form-control obg" name="paciente_id_receita_medica" id="paciente_id_receita_medica">

                                                </select>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="row">
                                        <!-- O container pai agora recebe pt-3 para garantir o espaçamento sem quebrar o grid -->
                                        <div class="col-md-6 pt-3">
                                            <div class="form-group">
                                                <label>Médico / Emitente</label>
                                                <select class="form-control obg" name="medico_id_receita_medica" id="medico_id_receita_medica">

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6 pt-3">
                                            <div class="form-group">
                                                <label>Nº da Notificação (Série)</label>
                                                <input type="number" class="form-control  obg" name="num_notificacao_receita_medica" id="num_notificacao_receita_medica" placeholder="Ex: 85803">
                                                <small class="text-muted">Preencher apenas se for Notificação de Receita.</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-5 border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Tipo de Receituário</label>
                                                <select class="form-control obg" name="tipo_id_receita_medica" id="tipo_id_receita_medica">
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Descrição do tipo de receituário</label>
                                                <textarea class="form-control" name="desricao_tipo_id_receita_medica" id="desricao_tipo_id_receita_medica" disabled>
                                                </textarea>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                                <div class="border rounded p-3" id="container_datas_receita" style="border-color: #dee2e6 !important; background-color: #f8f9fa; transition: all 0.3s ease;">

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Data de Emissão</label>
                                                <input type="date" onblur="ValidarRangeDatas('data_emissao_receita_medica', 'data_vencimento_receita_medica', 'container_datas_receita')" onchange="ValidarRangeDatas('data_emissao_receita_medica', 'data_vencimento_receita_medica', 'container_datas_receita')" class="form-control obg" name="data_emissao_receita_medica" id="data_emissao_receita_medica">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Data de Vencimento</label>
                                                <input type="date" onblur="ValidarRangeDatas('data_emissao_receita_medica', 'data_vencimento_receita_medica', 'container_datas_receita')" onchange="ValidarRangeDatas('data_emissao_receita_medica', 'data_vencimento_receita_medica', 'container_datas_receita')" class="form-control obg" name="data_vencimento_receita_medica" id="data_vencimento_receita_medica">
                                            </div>
                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="card-footer">
                                <button onclick="CadastrarReceitaMedica('form_receita_medica')" type="button" class="btn btn-success float-right">
                                    Adicionar Receita <i class="fas fa-plus ml-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="card card-dark card-outline mt-4">

                        <div class="card-body">
                            <div class="card-header bg-white py-3">
                                <div class="row justify-content-center align-items-center">
                                    <div class="col-auto">
                                        <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Receitas cadastradas</h5>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="input-group shadow-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-primary border-primary">
                                                    <i class="fas fa-search text-white"></i>
                                                </span>
                                            </div>
                                            <input onkeyup="FiltrarReceitaMedica()" id="filtrar_receita_medica" class="form-control" placeholder="Filtrar...">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover table-striped mb-0" id="tableResultReceitaMedica">

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include_once 'modais/alterar_receita_medica.php'; ?>
        <?php include_once 'modais/excluir_receita_medica.php'; ?>

        <?php include_once PATH . 'template/_includes/_footer.php' ?>

        <script src="../../resource/js/mensagem.js"></script>
        <script src="../../resource/ajax/farmaceutico_ajax.js"></script>

        <script>
            CarregarReceitaMedica();

            CarregarPacienteReceitaMedica()
            CarregarMedicoReceitaMedica()
            CarregarTipoReceitaMedica()
        </script>
    </div>
</body>

</html>