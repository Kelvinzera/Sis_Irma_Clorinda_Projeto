<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova Internação | Prontuário Eletrônico</title>

    <!-- AdminLTE 3 / Bootstrap 4 / FontAwesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">

    <style>
        /* ===== estilo das seções numeradas (do 2º protótipo) ===== */
        .section-title {
            font-size: 1rem;
            font-weight: 600;
            color: #007bff;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 6px;
            margin: 10px 0 15px 0;
        }

        .section-title .num {
            display: inline-block;
            background: #007bff;
            color: #fff;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            text-align: center;
            font-size: .8rem;
            line-height: 22px;
            margin-right: 6px;
        }

        .card-internacao {
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        }

        .card-internacao .card-header {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            font-weight: 700;
            font-size: 1.05rem;
        }
    </style>
    <base target="_blank">
</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
    <div class="wrapper">

        <!-- ================= TOPO ================= -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="#" class="nav-link">Início</a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fas fa-user-circle mr-1"></i> Usuário Logado</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fas fa-sign-out-alt"></i></a>
                </li>
            </ul>
        </nav>

        <!-- ================= MENU LATERAL ================= -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="#" class="brand-link">
                <i class="fas fa-notes-medical brand-image"></i>
                <span class="brand-text font-weight-light">Prontuário Eletrônico</span>
            </a>

            <div class="sidebar">
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-home"></i>
                                <p>Início</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Pacientes</p>
                            </a>
                        </li>
                        <li class="nav-item menu-open">
                            <a href="#" class="nav-link active">
                                <i class="nav-icon fas fa-procedures"></i>
                                <p>Internações<i class="fas fa-angle-left right"></i></p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="#" class="nav-link active">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Nova Internação</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Lista de Internações</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-folder-open"></i>
                                <p>Prontuários</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-cog"></i>
                                <p>Configurações</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- ================= CONTEÚDO ================= -->
        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1><i class="fas fa-procedures mr-1"></i> Nova Internação</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="#">Início</a></li>
                                <li class="breadcrumb-item"><a href="#">Internações</a></li>
                                <li class="breadcrumb-item active">Cadastro</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <!-- ALERTA: página de simulação -->
                    <div class="alert alert-warning alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        <i class="icon fas fa-flask"></i>
                        <strong>Simulação:</strong> protótipo de tela, nenhum dado será salvo.
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-md-11 col-lg-8">

                            <form id="formInternacao" onsubmit="return fakeSubmit(event)">
                                <input type="hidden" name="id_internacao" id="id_internacao" value="0">

                                <!-- ============ CARD ÚNICO COM SEÇÕES NUMERADAS ============ -->
                                <div class="card card-internacao">
                                    <div class="card-header">
                                        <i class="fas fa-hospital mr-1 text-primary"></i> Dados do Episódio de Internação
                                    </div>

                                    <div class="card-body p-4">

                                        <!-- ===== SEÇÃO 1: PACIENTE ===== -->
                                        <div class="section-title"><span class="num">1</span> Identificação do Paciente</div>

                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label>Paciente <span class="text-danger">*</span></label>
                                                <select class="form-control" name="paciente_id_internacao" id="paciente_id_internacao" required>
                                                    <option value="">Busque pelo nome ou CPF do paciente...</option>
                                                    <option value="1">João da Silva (CPF: 123.456.789-00)</option>
                                                    <option value="2">Maria Souza (CPF: 987.654.321-00)</option>
                                                    <option value="3">Pedro Oliveira (CPF: 456.789.123-00)</option>
                                                    <option value="novo">+ Cadastrar Novo Paciente</option>
                                                </select>
                                                <small class="form-text text-muted">
                                                    O cadastro demográfico fica na tabela de pacientes. Aqui criamos a estadia.
                                                </small>
                                            </div>
                                        </div>

                                        <!-- ===== SEÇÃO 2: DETALHES DA ENTRADA ===== -->
                                        <div class="section-title"><span class="num">2</span> Detalhes da Entrada</div>

                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label>Data/Hora de Entrada <span class="text-danger">*</span></label>
                                                <input type="datetime-local" class="form-control"
                                                    name="data_entrada_paciente_internacao"
                                                    id="data_entrada_paciente_internacao"
                                                    value="2026-11-17T09:00" required>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Motivo da Entrada <span class="text-danger">*</span></label>
                                                <select class="form-control" name="motivo_entrada_id_internacao" id="motivo_entrada_id_internacao" required>
                                                    <option value="">Selecione...</option>
                                                    <option value="1">Desintoxicação</option>
                                                    <option value="2">Internação compulsória</option>
                                                    <option value="3">Recaída</option>
                                                    <option value="4">Avaliação inicial</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label>Pessoa Responsável <span class="text-danger">*</span></label>
                                                <select class="form-control" name="pessoa_responsavel_id_internacao" id="pessoa_responsavel_id_internacao" required>
                                                    <option value="">Selecione o responsável...</option>
                                                    <option value="1">Dr. Carlos — Equipe A</option>
                                                    <option value="2">Dra. Ana — Equipe B</option>
                                                    <option value="3">Enf. Roberto — Equipe A</option>
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Status da Internação <span class="text-danger">*</span></label>
                                                <select class="form-control" name="status_internacao" id="status_internacao" required>
                                                    <option value="">Selecione...</option>
                                                    <option value="1" selected>Em Admissão</option>
                                                    <option value="2">Internado</option>
                                                    <option value="3">Alta</option>
                                                    <option value="4">Evasão</option>
                                                    <option value="5">Transferido</option>
                                                </select>
                                            </div>
                                        </div>

                                        <!-- ===== BLOCO DE SAÍDA (só aparece se status = Alta/Evasão/Transferido) ===== -->
                                        <div id="blocoSaida" style="display:none;">
                                            <div class="section-title"><span class="num"><i class="fas fa-door-open" style="font-size:.7rem"></i></span> Dados da Saída</div>
                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label>Data/Hora de Saída <span class="text-danger">*</span></label>
                                                    <input type="datetime-local" class="form-control"
                                                        name="data_saida_paciente_internacao"
                                                        id="data_saida_paciente_internacao">
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <label>Motivo da Saída <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="motivo_saida_id_internacao" id="motivo_saida_id_internacao">
                                                        <option value="">Selecione o motivo...</option>
                                                        <option value="1">Alta terapêutica</option>
                                                        <option value="2">Alta administrativa</option>
                                                        <option value="3">Evasão</option>
                                                        <option value="4">Óbito</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ===== SEÇÃO 3: OBSERVAÇÕES ===== -->
                                        <div class="section-title"><span class="num">3</span> Observações da Admissão</div>

                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <label>Observações Iniciais <small class="text-muted">(opcional)</small></label>
                                                <textarea class="form-control" name="obs_admissao" id="obs_admissao" rows="3"
                                                    placeholder="Informações trazidas no ato da entrada, estado em que chegou, etc."></textarea>
                                            </div>
                                        </div>

                                    </div><!-- /.card-body -->

                                    <!-- RODAPÉ DO CARD: ações principais -->
                                    <div class="card-footer bg-white text-right border-top">
                                        <a href="#" class="btn btn-default">
                                            <i class="fas fa-arrow-left mr-1"></i> Voltar para Lista
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save mr-1"></i> Confirmar Admissão e Iniciar Triagem
                                            <i class="fas fa-arrow-right ml-1"></i>
                                        </button>
                                    </div>
                                </div><!-- /.card -->
                            </form>

                            <!-- explicação do botão -->
                            <div class="alert alert-info mt-3">
                                <i class="icon fas fa-info-circle"></i>
                                <strong>Ação do botão azul:</strong> cria a internação com status
                                <strong>"Em Admissão"</strong>, registra quem criou e redireciona para a
                                <strong>Triagem de Entrada</strong>.
                            </div>

                        </div><!-- /.col -->
                    </div><!-- /.row -->

                </div><!-- /.container-fluid -->
            </section>
        </div>
        <!-- ================= /.CONTEÚDO ================= -->

        <!-- ================= FOOTER ================= -->
        <footer class="main-footer">
            <div class="float-right d-none d-sm-inline">Versão 1.0</div>
            <strong>Prontuário Eletrônico</strong> — Protótipo de telas
        </footer>

    </div><!-- /.wrapper -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {

            // Exibe/oculta o bloco de saída conforme o status
            $('#status_internacao').on('change', function() {
                const status = $(this).val();
                const emAndamento = (status === '1' || status === '2'); // Em Admissão / Internado
                $('#blocoSaida').toggle(!emAndamento);
                $('#data_saida_paciente_internacao').prop('required', !emAndamento);
                $('#motivo_saida_id_internacao').prop('required', !emAndamento);
                if (emAndamento) {
                    $('#data_saida_paciente_internacao').val('');
                    $('#motivo_saida_id_internacao').val('');
                }
            });

            // Dispara o change na carga da página
            $('#status_internacao').trigger('change');

        });

        // Submit fake só pra demonstrar a validação
        function fakeSubmit(e) {
            e.preventDefault();

            const status = $('#status_internacao').val();
            if (!emAndamentoStatus(status) && !$('#data_saida_paciente_internacao').val()) {
                Swal.fire('Atenção', 'Informe a data/hora de saída.', 'warning');
                return false;
            }

            Swal.fire({
                icon: 'success',
                title: 'Simulação!',
                html: 'Aqui o sistema salvaria e redirecionaria para a<br><strong>Triagem de Entrada</strong>.',
                confirmButtonText: 'OK'
            });
            return false;
        }

        function emAndamentoStatus(s) {
            return s === '1' || s === '2';
        }
    </script>

</body>

</html>