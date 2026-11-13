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
                            <h1>Emissão de Documentos</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="card card-primary card-outline">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-file-signature mr-2"></i> Gerador de Termos Compostos</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>1. Escolha o Paciente</label>
                                        <select class="form-control select2" id="paciente_termo" style="width: 100%;">
                                            <option value="">Selecione...</option>
                                            </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>2. Tipo de Operação</label><br>
                                        <div class="btn-group btn-group-toggle d-flex" data-toggle="buttons">
                                            <label class="btn btn-outline-primary w-100">
                                                <input type="radio" name="tipo_grande_termo" value="entrada"> 
                                                <i class="fas fa-sign-in-alt mr-1"></i> Entrada Completa
                                            </label>
                                            <label class="btn btn-outline-primary w-100">
                                                <input type="radio" name="tipo_grande_termo" value="saida"> 
                                                <i class="fas fa-sign-out-alt mr-1"></i> Saída Completa
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <label>Pré-visualização do Documento (Composição das Tabelas)</label>
                                    <div id="preview_termo" style="border: 1px solid #ddd; padding: 30px; background: #fff; min-height: 400px; border-radius: 4px; box-shadow: inset 0 0 5px rgba(0,0,0,0.1);">
                                        <p class="text-muted text-center mt-5">
                                            <i class="fas fa-file-alt fa-3x mb-3"></i><br>
                                            Selecione o paciente e o tipo de termo para visualizar a composição automática.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="button" class="btn btn-default mr-2"><i class="fas fa-eraser"></i> Limpar</button>
                            <button type="button" class="btn btn-success" onclick="GerarTermo()"><i class="fas fa-save"></i> Gerar e Salvar Termo</button>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <?php include_once PATH . 'template/_includes/_footer.php' ?>

        <script src="../../resource/js/buscar_cep.js"></script>
        <script src="../../resource/js/mensagem.js"></script>
        <script src="../../template/mask/jquery.mask.min.js"></script>
        <script src="../../template/mask/mask.js"></script>

     
    </div>
</body>
</html>