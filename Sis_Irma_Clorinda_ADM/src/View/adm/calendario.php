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

    <!-- FullCalendar v6 + locales -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/locales-all.global.min.js"></script>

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
                            <h1>Agenda de Eventos</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div class="card card-info card-outline">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <h3 class="card-title">
                                <i class="fas fa-calendar-alt mr-2"></i>Calendário
                            </h3>
                            <button type="button" class="btn btn-success btn-sm" onclick="AoClicarNovoEvento()">
                                <i class="fas fa-plus mr-1"></i> Novo Evento
                            </button>
                        </div>

                        <div class="card-body">

                            <!-- Legenda dos Filtros -->
                            <div class="d-flex flex-wrap align-items-start mb-3 pb-3 border-bottom">

                                <!-- Bloco Esquerdo: Categorias -->
                                <div class="pr-4 border-right mb-2">
                                    <span class="text-muted font-weight-bold small d-block mb-2 text-uppercase">
                                        <i class="fas fa-tags mr-1"></i> Categorias
                                    </span>
                                    <div class="d-flex flex-wrap" id="legenda_tipos"></div>
                                </div>

                                <!-- Bloco Direito: Status -->
                                <div class="pl-4 mb-2">
                                    <span class="text-muted font-weight-bold small d-block mb-2 text-uppercase">
                                        <i class="fas fa-info-circle mr-1"></i> Status
                                    </span>
                                    <div class="d-flex flex-wrap" id="legenda_status"></div>
                                </div>

                            </div>

                            <div id="calendario">
                                
                            </div>

                        </div>
                    </div>

                </div>
            </section>
        </div>

        <!-- Modais das Partes 3 e 4. Descomentar quando os arquivos existirem. -->
        <?php include_once 'modais/modal_evento_form.php';    ?>
        <?php include_once 'modais/modal_evento_detalhe.php'; ?>
        <?php include_once 'modais/modal_evento_presenca.php'; ?>
        <?php include_once 'modais/modal_evento_cancelamento.php'; ?>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>

        <script src="../../resource/js/mensagem.js"></script>
        <script src="../../template/mask/jquery.mask.min.js"></script>
        <script src="../../template/mask/mask.js"></script>

        <!-- Módulo Evento — ordem importa -->
        <script src="../../resource/js/evento_constantes.js"></script>
        <script src="../../resource/js/evento_erros.js"></script>
        <script src="../../resource/js/funcoes.js"></script>
        <script src="../../resource/ajax/evento_ajax.js"></script>
        <script src="../../resource/js/evento_form_modal.js"></script>
        <script src="../../resource/js/evento_detalhe_modal.js"></script>
        <script src="../../resource/js/evento_presenca_modal.js"></script>
        <script src="../../resource/js/evento_cancelamento_modal.js"></script>
        <script src="../../resource/js/evento_calendario.js"></script>

    </div>
</body>

</html>