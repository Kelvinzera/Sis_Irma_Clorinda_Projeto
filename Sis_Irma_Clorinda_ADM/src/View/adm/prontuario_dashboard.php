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
    <link rel="stylesheet" href="../../resource/css/prontuario.css">

    <script>
        //Verify();
    </script>

</head>


<body class="hold-transition sidebar-mini  sidebar-collapse">
    <!-- Site wrapper -->
    <div class="wrapper">

        <?php
        include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_includes/_menu.php';
        ?>

        <input type="hidden" id="pron_id_internacao" value="">

        <div class="content-wrapper pront">

            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Prontuário</h1>
                        </div>
                        <div class="col-sm-6 text-sm-right">
                            <a href-="internacoes.php" class="btn btn-outline-secondary btn-sm mr-2">
                                <i class="fas fa-arrow-left"></i> Voltar para a lista
                            </a>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-plus"></i> Nova triagem
                                </button>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="#" onclick="Prontuario_NovaTriagem('diaria'); return false;">Triagem diária</a>
                                    <a class="dropdown-item" href="#" onclick="Prontuario_NovaTriagem('saida'); return false;">Triagem de saída</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <!-- Ficha do paciente e da internação -->
                    <div class="card-pront ficha-paciente mb-3">
                        <div>
                            <span class="ficha-paciente__rotulo">Paciente</span>
                            <span class="ficha-paciente__valor" id="pron_paciente_nome">-</span>
                        </div>
                        <div>
                            <span class="ficha-paciente__rotulo">Responsável</span>
                            <span class="ficha-paciente__valor" id="pron_responsavel_nome">-</span>
                        </div>
                        <div>
                            <span class="ficha-paciente__rotulo">Internação</span>
                            <span class="ficha-paciente__valor" id="pron_internacao_id">-</span>
                        </div>
                        <div>
                            <span class="ficha-paciente__rotulo">Entrada</span>
                            <span class="ficha-paciente__valor" id="pron_data_entrada">-</span>
                        </div>
                        <div>
                            <span class="ficha-paciente__rotulo">Dias de internação</span>
                            <span class="ficha-paciente__valor" id="pron_dias_internacao">-</span>
                        </div>
                        <div>
                            <span class="ficha-paciente__rotulo">Motivo de entrada</span>
                            <span class="ficha-paciente__valor" id="pron_motivo_entrada">-</span>
                        </div>
                        <div>
                            <span class="ficha-paciente__rotulo">Situação</span>
                            <span class="ficha-paciente__valor" id="pron_situacao">-</span>
                        </div>
                    </div>

                    <!-- Abas -->
                    <ul class="nav abas" id="pron_abas" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link active" id="pron_aba_resumo" data-toggle="tab" data-target="#pron_painel_resumo" role="tab" aria-selected="true"
                                onclick="Prontuario_MostrarAba('resumo')">Resumo</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="pron_aba_triagens" data-toggle="tab" data-target="#pron_painel_triagens" role="tab" aria-selected="false"
                                onclick="Prontuario_MostrarAba('triagens')">Triagens</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="pron_aba_medicacao" data-toggle="tab" data-target="#pron_painel_medicacao" role="tab" aria-selected="false"
                                onclick="Prontuario_MostrarAba('medicacao')">Medicação</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="pron_aba_eventos" data-toggle="tab" data-target="#pron_painel_eventos" role="tab" aria-selected="false"
                                onclick="Prontuario_MostrarAba('eventos')">Eventos</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="pron_aba_ocorrencias" data-toggle="tab" data-target="#pron_painel_ocorrencias" role="tab" aria-selected="false"
                                onclick="Prontuario_MostrarAba('ocorrencias')">Ocorrências</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="pron_aba_pertences" data-toggle="tab" data-target="#pron_painel_pertences" role="tab" aria-selected="false"
                                onclick="Prontuario_MostrarAba('pertences')">Pertences</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="pron_aba_documentos" data-toggle="tab" data-target="#pron_painel_documentos" role="tab" aria-selected="false"
                                onclick="Prontuario_MostrarAba('documentos')">Documentos</button>
                        </li>
                    </ul>

                    <div class="tab-content">

                        <!-- RESUMO -->
                        <div class="tab-pane fade show active painel-aba" id="pron_painel_resumo" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-4 mb-3">
                                    <div class="bloco-resumo">
                                        <div class="bloco-resumo__titulo">Última triagem</div>
                                        <div id="pron_resumo_triagem" class="estado-vazio">Nenhuma triagem registrada.</div>
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-3">
                                    <div class="bloco-resumo">
                                        <div class="bloco-resumo__titulo">Riscos identificados</div>
                                        <div id="pron_resumo_riscos" class="estado-vazio">Nenhum risco registrado.</div>
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-3">
                                    <div class="bloco-resumo">
                                        <div class="bloco-resumo__titulo">Medicamentos em uso</div>
                                        <div id="pron_resumo_medicamentos" class="estado-vazio">Nenhum medicamento registrado.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="secao-titulo">Linha do tempo</div>
                            <div id="pron_linha_tempo" class="estado-vazio">
                                Triagens, ocorrências e eventos do paciente aparecem aqui conforme forem registrados.
                            </div>
                        </div>

                        <!-- TRIAGENS -->
                        <div class="tab-pane fade painel-aba" id="pron_painel_triagens" role="tabpanel">
                            <div class="painel-aba__topo">
                                <div>
                                    <h2 class="painel-aba__titulo">Triagens</h2>
                                    <p class="painel-aba__descricao">Triagens de entrada, diárias e de saída desta internação.</p>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-4 form-group">
                                    <label for="pron_filtro_tipo_triagem">Tipo</label>
                                    <select id="pron_filtro_tipo_triagem" class="form-control">
                                        <option value="">Todos os tipos</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="pron_filtro_triagem_de">De</label>
                                    <input type="date" id="pron_filtro_triagem_de" class="form-control">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label for="pron_filtro_triagem_ate">Até</label>
                                    <input type="date" id="pron_filtro_triagem_ate" class="form-control">
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Data e hora</th>
                                            <th>Tipo</th>
                                            <th>Registrada por</th>
                                            <th>Estado geral</th>
                                            <th>Avaliação geral</th>
                                            <th class="text-right">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pron_tabela_triagens">
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Nenhuma triagem registrada nesta internação.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- MEDICAÇÃO -->
                        <div class="tab-pane fade painel-aba" id="pron_painel_medicacao" role="tabpanel">
                            <div class="painel-aba__topo">
                                <div>
                                    <h2 class="painel-aba__titulo">Medicação</h2>
                                    <p class="painel-aba__descricao">Medicamentos e horários do paciente nesta internação.</p>
                                </div>
                            </div>
                            <div id="pron_lista_medicacao" class="estado-vazio">Nenhuma medicação registrada.</div>
                        </div>

                        <!-- EVENTOS -->
                        <div class="tab-pane fade painel-aba" id="pron_painel_eventos" role="tabpanel">
                            <div class="painel-aba__topo">
                                <div>
                                    <h2 class="painel-aba__titulo">Eventos</h2>
                                    <p class="painel-aba__descricao">Eventos agendados e realizados para este paciente.</p>
                                </div>
                            </div>
                            <div id="pron_lista_eventos" class="estado-vazio">Nenhum evento para este paciente.</div>
                        </div>

                        <!-- OCORRÊNCIAS -->
                        <div class="tab-pane fade painel-aba" id="pron_painel_ocorrencias" role="tabpanel">
                            <div class="painel-aba__topo">
                                <div>
                                    <h2 class="painel-aba__titulo">Ocorrências</h2>
                                    <p class="painel-aba__descricao">Fatos relevantes durante a internação e a providência tomada.</p>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="pron_btn_nova_ocorrencia">
                                    <i class="fas fa-plus"></i> Registrar ocorrência
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Data e hora do fato</th>
                                            <th>Tipo</th>
                                            <th>Gravidade</th>
                                            <th>Descrição</th>
                                            <th>Providência</th>
                                            <th class="text-right">Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody id="pron_tabela_ocorrencias">
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Nenhuma ocorrência registrada.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- PERTENCES -->
                        <div class="tab-pane fade painel-aba" id="pron_painel_pertences" role="tabpanel">
                            <div class="painel-aba__topo">
                                <div>
                                    <h2 class="painel-aba__titulo">Pertences</h2>
                                    <p class="painel-aba__descricao">Itens guardados na entrada e devolvidos na saída.</p>
                                </div>
                            </div>
                            <div id="pron_lista_pertences" class="estado-vazio">Nenhum pertence registrado.</div>
                        </div>

                        <!-- DOCUMENTOS -->
                        <div class="tab-pane fade painel-aba" id="pron_painel_documentos" role="tabpanel">
                            <div class="painel-aba__topo">
                                <div>
                                    <h2 class="painel-aba__titulo">Documentos</h2>
                                    <p class="painel-aba__descricao">Termos e documentos da internação.</p>
                                </div>
                            </div>
                            <div id="pron_lista_documentos" class="estado-vazio">Nenhum documento registrado.</div>
                        </div>

                    </div>
                </div>
            </section>

        </div>

        <footer>
            <?php include_once PATH . 'template/_includes/_footer.php' ?>
        </footer>

        <!--mascaras-->
        <script src="../../resource/js/mensagem.js"></script>
        
        <script src="../../resource/ajax/internacao_ajax.js"></script>
        <script src="../../resource/ajax/triagem_ajax.js"></script>

    </div>

</body>

</html>