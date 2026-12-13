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
    <link rel="stylesheet" href="../../resource/css/prontuario.css">

    <script>
        //Verify();
    </script>
</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
    <!-- Site wrapper -->
    <div class="wrapper">

        <?php
        include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_includes/_menu.php';
        ?>

        <input type="" id="tri_id_internacao" value="">
        <input type="" id="tri_id_triagem" value="">


        <div class="content-wrapper pront">

            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-6">
                            <h1 class="m-0">Triagem de entrada</h1>
                        </div>
                        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
                            <a href="internacoes.php" class="btn btn-outline-secondary btn-sm mr-2">
                                <i class="fas fa-arrow-left"></i> Voltar
                            </a>
                            <button type="button" id="tri_btn_finalizar" class="btn btn-success btn-sm" onclick="TriagemEntrada_AbrirFinalizar()">
                                <i class="fas fa-check"></i> Finalizar triagem
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">

                    <div id="tri_alerta" class="alert alert-warning alert-dismissible d-none" role="alert">
                        <span id="tri_alerta_texto"></span>
                        <button type="button" class="close" aria-label="Fechar" onclick="TriagemEntrada_FecharAlerta()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div id="tri_banner_finalizada" class="alert alert-success d-none" role="status">
                        <i class="fas fa-check-circle"></i> Triagem de entrada finalizada.
                        <a href="#" id="tri_banner_link" class="alert-link">Ir para o prontuário</a>
                    </div>

                    <!-- Abas -->
                    <ul class="nav abas" id="tri_abas" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link active" id="tri_aba_geral" data-target="#tri_painel_geral" role="tab"
                                onclick="TriagemEntrada_MostrarAba('geral')">
                                1. Avaliação geral<i class="fas fa-check-circle aba-check"></i>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="tri_aba_substancias" data-toggle="tab" data-target="#tri_painel_substancias" role="tab"
                                onclick="TriagemEntrada_MostrarAba('substancias')">
                                2. Uso de substâncias
                                <span class="badge badge-pill badge-secondary d-none" id="tri_contador_substancias">0</span>
                                <i class="fas fa-check-circle aba-check"></i>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="tri_aba_condicoes" data-target="#tri_painel_condicoes" role="tab"
                                onclick="TriagemEntrada_MostrarAba('condicoes')">
                                3. Condições de saúde
                                <span class="badge badge-pill badge-secondary d-none" id="tri_contador_condicoes">0</span>
                                <i class="fas fa-check-circle aba-check"></i>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="tri_aba_riscos" data-target="#tri_painel_riscos" role="tab"
                                onclick="TriagemEntrada_MostrarAba('riscos')">
                                4. Riscos
                                <span class="badge badge-pill badge-secondary d-none" id="tri_contador_riscos">0</span>
                                <i class="fas fa-check-circle aba-check"></i>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button type="button" class="nav-link" id="tri_aba_medicamentos" data-target="#tri_painel_medicamentos" role="tab"
                                onclick="TriagemEntrada_MostrarAba('medicamentos')">
                                5. Medicamentos
                                <span class="badge badge-pill badge-secondary d-none" id="tri_contador_medicamentos">0</span>
                                <i class="fas fa-check-circle aba-check"></i>
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content">

                        <!-- ABA 1: Avaliação geral -->
                        <div class="tab-pane fade show active painel-aba" id="tri_painel_geral" role="tabpanel">

                            <div class="secao-titulo">Dados da triagem</div>
                            <div class="card mb-3" id="tri_card_dados_triagem">
                                <div class="card-body py-3">
                                    <div class="border rounded bg-light p-3">
                                        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-2 mb-3">
                                            <div class="d-flex flex-wrap align-items-center mb-2 mb-md-0">
                                                <span class="font-weight-bold text-dark small mr-3">
                                                    <i class="fas fa-info-circle text-info mr-1"></i> Dados da triagem e contexto da admissão
                                                </span>
                                                <span class="badge badge-primary px-3 py-1 mr-3">Entrada</span>
                                                <span class="text-muted small">
                                                    <i class="far fa-clock mr-1"></i> Registro automático:
                                                    <strong class="text-dark" id="tri_data_exibicao">-</strong>
                                                </span>
                                            </div>
                                            <span class="badge badge-warning text-dark" id="tri_ctx_status">-</span>
                                        </div>

                                        <div class="row small">
                                            <div class="col-sm-5 mb-2">
                                                <span class="text-muted d-block">Paciente</span>
                                                <span class="font-weight-bold text-dark" id="tri_ctx_paciente">-</span>
                                            </div>
                                            <div class="col-sm-3 mb-2">
                                                <span class="text-muted d-block">Internação</span>
                                                <span class="font-weight-bold text-dark" id="tri_ctx_internacao">-</span>
                                            </div>
                                            <div class="col-sm-4 mb-2">
                                                <span class="text-muted d-block">Entrada</span>
                                                <span class="font-weight-bold text-dark" id="tri_ctx_entrada">-</span>
                                            </div>

                                            <div class="col-sm-4 mb-2">
                                                <span class="text-muted d-block">Modalidade</span>
                                                <span class="font-weight-bold text-dark" id="tri_ctx_modalidade">-</span>
                                            </div>
                                            <div class="col-sm-4 mb-2">
                                                <span class="text-muted d-block">Origem</span>
                                                <span class="font-weight-bold text-dark" id="tri_ctx_origem">-</span>
                                            </div>
                                            <div class="col-sm-4 mb-2">
                                                <span class="text-muted d-block">Tempo internado</span>
                                                <span class="font-weight-bold text-dark" id="tri_ctx_dias">-</span>
                                            </div>

                                            <div class="col-sm-6 mb-2 mb-sm-0">
                                                <span class="text-muted d-block">Motivo de entrada</span>
                                                <span class="font-weight-bold text-dark" id="tri_ctx_motivo">-</span>
                                            </div>
                                            <div class="col-sm-6">
                                                <span class="text-muted d-block">Responsável</span>
                                                <span class="font-weight-bold text-dark" id="tri_ctx_responsavel">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="secao-titulo">Sinais vitais na chegada</div>

                            <!-- Linha 1: Só a dupla PA -->
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div class="card border bg-light" id="card_dupla_pa">
                                        <div class="card-body py-2 px-3">
                                            <div class="small font-weight-bold text-dark mb-2">
                                                <i class="fas fa-heartbeat text-danger mr-1"></i> Pressão arterial (informar sistólica e diastólica juntas)
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <label for="tri_pa_sistolica" class="small mb-1">PA sistólica (mmHg)</label>
                                                    <input type="number" id="tri_pa_sistolica" class="form-control form-control-sm" min="40" max="300" step="1" inputmode="numeric">
                                                </div>
                                                <div class="col-6">
                                                    <label for="tri_pa_diastolica" class="small mb-1">PA diastólica (mmHg)</label>
                                                    <input type="number" id="tri_pa_diastolica" class="form-control form-control-sm" min="20" max="200" step="1" inputmode="numeric">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Linha 2: FC e Temperatura -->
                            <div class="row">
                                <div class="col-6 col-md-6 mb-3">
                                    <label for="tri_fc">FC (bpm)</label>
                                    <input type="number" id="tri_fc" class="form-control" min="20" max="250" step="1" inputmode="numeric">
                                </div>
                                <div class="col-6 col-md-6 mb-3">
                                    <label for="tri_temperatura">Temperatura (°C)</label>
                                    <input type="number" id="tri_temperatura" class="form-control" min="30" max="45" step="0.1" inputmode="decimal">
                                </div>
                            </div>

                            <!-- Linha 3: SpO2 e Glicemia -->
                            <div class="row">
                                <div class="col-6 col-md-6 mb-3">
                                    <label for="tri_spo2">SpO2 (%)</label>
                                    <input type="number" id="tri_spo2" class="form-control" min="50" max="100" step="1" inputmode="numeric">
                                </div>
                                <div class="col-6 col-md-6 mb-3">
                                    <label for="tri_glicemia">Glicemia capilar (mg/dL)</label>
                                    <input type="number" id="tri_glicemia" class="form-control" min="10" max="800" step="1" inputmode="numeric">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="nivel_consciencia_triagem">Nível de consciência <span class="text-danger">*</span></label>
                                    <select id="nivel_consciencia_triagem" class="form-control obg">
                                        <option value="">Selecione...</option>
                                    </select>
                                    <div class="invalid-feedback">Selecione o nível de consciência.</div>

                                    <div id="desc_nivel_consciencia_triagem" class="bg-light border-left border-info rounded p-2 mt-2 text-dark small d-none" style="border-left-width: 4px !important;">
                                        <i class="fas fa-info-circle text-info mr-1"></i>
                                        <span class="texto-desc"></span>
                                    </div>
                                </div>
                            </div>

                            <div class="secao-titulo">Sinais de alerta imediato</div>
                            <div class="card border-warning mb-3">
                                <div class="card-body py-3">
                                    <div class="row">

                                        <div class="col-md-4 mb-3">
                                            <div class="custom-control custom-switch">
                                                <input class="custom-control-input" type="checkbox" id="tri_sa_abstinencia">
                                                <label class="custom-control-label font-weight-normal" for="tri_sa_abstinencia">Abstinência grave</label>
                                            </div>
                                            <small class="form-text text-muted mt-1">Tremores intensos, sudorese profusa, alucinações ou risco convulsivo.</small>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <div class="custom-control custom-switch">
                                                <input class="custom-control-input" type="checkbox" id="tri_sa_psiquiatrico">
                                                <label class="custom-control-label font-weight-normal" for="tri_sa_psiquiatrico">Alerta psiquiátrico agudo</label>
                                            </div>
                                            <small class="form-text text-muted mt-1">Ideação ou tentativa recente de suicídio, heteroagressividade ou surto.</small>
                                        </div>

                                        <div class="col-md-4 mb-3">
                                            <div class="custom-control custom-switch">
                                                <input class="custom-control-input" type="checkbox" id="tri_sa_infeccioso">
                                                <label class="custom-control-label font-weight-normal" for="tri_sa_infeccioso">Alerta clínico ou infeccioso</label>
                                            </div>
                                            <small class="form-text text-muted mt-1">Febre, tosse prolongada, feridas ou quadro infeccioso suspeito.</small>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label for="tri_conduta_alerta">Conduta / encaminhamento diante dos alertas</label>
                                            <textarea id="tri_conduta_alerta" class="form-control" rows="2"
                                                placeholder="Registre a conduta ou encaminhamento à rede de saúde quando houver alerta"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="secao-titulo">Avaliação inicial do acolhido</div>
                            <div class="card mb-3">
                                <div class="card-body py-3">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="condicao_fisica_triagem">Condição física <span class="text-danger">*</span></label>
                                            <select id="condicao_fisica_triagem" class="form-control obg">
                                                <option value="">Selecione...</option>
                                            </select>
                                            <div class="invalid-feedback">Selecione a condição física.</div>
                                            <div id="desc_condicao_fisica_triagem" class="bg-light border-left border-info rounded p-2 mt-2 text-dark small d-none" style="border-left-width: 4px !important;">
                                                <i class="fas fa-info-circle text-info mr-1"></i>
                                                <span class="texto-desc"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="condicao_psicologica_triagem">Condição psicológica <span class="text-danger">*</span></label>
                                            <select id="condicao_psicologica_triagem" class="form-control obg">
                                                <option value="">Selecione...</option>
                                            </select>
                                            <div class="invalid-feedback">Selecione a condição psicológica.</div>
                                            <div id="desc_condicao_psicologica_triagem" class="bg-light border-left border-info rounded p-2 mt-2 text-dark small d-none" style="border-left-width: 4px !important;">
                                                <i class="fas fa-info-circle text-info mr-1"></i>
                                                <span class="texto-desc"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="comportamento_triagem">Comportamento <span class="text-danger">*</span></label>
                                            <select id="comportamento_triagem" class="form-control obg">
                                                <option value="">Selecione...</option>
                                            </select>
                                            <div class="invalid-feedback">Selecione o comportamento.</div>
                                            <div id="desc_comportamento_triagem" class="bg-light border-left border-info rounded p-2 mt-2 text-dark small d-none" style="border-left-width: 4px !important;">
                                                <i class="fas fa-info-circle text-info mr-1"></i>
                                                <span class="texto-desc"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="emocional_triagem">Emocional <span class="text-danger">*</span></label>
                                            <select id="emocional_triagem" class="form-control obg">
                                                <option value="">Selecione...</option>
                                            </select>
                                            <div class="invalid-feedback">Selecione o estado emocional.</div>
                                            <div id="desc_emocional_triagem" class="bg-light border-left border-info rounded p-2 mt-2 text-dark small d-none" style="border-left-width: 4px !important;">
                                                <i class="fas fa-info-circle text-info mr-1"></i>
                                                <span class="texto-desc"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="alimentacao_triagem">Alimentação <span class="text-danger">*</span></label>
                                            <select id="alimentacao_triagem" class="form-control obg">
                                                <option value="">Selecione...</option>
                                            </select>
                                            <div class="invalid-feedback">Selecione a alimentação.</div>
                                            <div id="desc_alimentacao_triagem" class="bg-light border-left border-info rounded p-2 mt-2 text-dark small d-none" style="border-left-width: 4px !important;">
                                                <i class="fas fa-info-circle text-info mr-1"></i>
                                                <span class="texto-desc"></span>
                                            </div>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="tri_sono">Sono <span class="text-danger">*</span></label>
                                            <select id="tri_sono" class="form-control obg">
                                                <option value="">Selecione...</option>
                                            </select>
                                            <div class="invalid-feedback">Selecione o sono.</div>
                                            <div id="desc_tri_sono" class="bg-light border-left border-info rounded p-2 mt-2 text-dark small d-none" style="border-left-width: 4px !important;">
                                                <i class="fas fa-info-circle text-info mr-1"></i>
                                                <span class="texto-desc"></span>
                                            </div>
                                        </div>

                                        <!-- Fechamento discreto: Estado geral + Observações gerais -->
                                        <div class="col-md-12 mt-1">
                                            <div class="border rounded bg-light p-3">
                                                <div class="mb-3">
                                                    <label for="estado_geral_triagem" class="font-weight-bold text-dark">
                                                        Estado geral <span class="text-danger">*</span>
                                                    </label>
                                                    <select id="estado_geral_triagem" class="form-control obg bg-white">
                                                        <option value="">Selecione...</option>
                                                    </select>
                                                    <div class="invalid-feedback">Selecione o estado geral.</div>
                                                    <div id="desc_estado_geral_triagem" class="bg-white border-left border-info rounded p-2 mt-2 text-dark small d-none" style="border-left-width: 4px !important;">
                                                        <i class="fas fa-info-circle text-info mr-1"></i>
                                                        <span class="texto-desc"></span>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label for="obs_avaliacao_inicial_triagem" class="font-weight-bold text-dark">
                                                        Observações gerais da avaliação inicial
                                                    </label>
                                                    <textarea id="obs_avaliacao_inicial_triagem" class="form-control bg-white" rows="2"
                                                        placeholder="Registre apenas observações relevantes sobre comportamento, emocional, alimentação, sono ou estado na chegada"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="painel-aba__rodape">
                                <span class="text-muted small">As demais abas são liberadas depois de salvar esta.</span>
                                <button type="button" class="btn btn-primary" onclick="TriagemEntrada_ConcluirAba('geral')">
                                    Salvar e continuar <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>

                        </div>


                        <!-- ABA 2: Uso de substâncias (tb_triagem_substancia) -->
                        <div class="tab-pane fade painel-aba" id="tri_painel_substancias" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="secao-titulo mb-0">Uso de substâncias psicoativas</div>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="AdicionarLinhaSubstancia()">
                                    <i class="fas fa-plus mr-1"></i> Adicionar substância
                                </button>
                            </div>

                            <!-- Container onde as linhas serão adicionadas -->
                            <div id="lista_linhas_substancias">

                                <!-- Linha 1 (modelo base) -->
                                <div class="card border mb-2 linha-substancia linha-item">
                                    <div class="card-body py-2 px-3">
                                        <div class="row align-items-end">

                                            <!-- Substância (via Modal #triagem_substancia) -->
                                            <div class="col-md-4 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Substância <span class="text-danger">*</span></label>
                                                <input type="hidden" class="sub-id-valor obg" value="">
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control sub-nome-display" placeholder="Nenhuma substância selecionada" readonly>
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-danger" onclick="AbrirModalSubstancia(this)">
                                                            <i class="fas fa-search mr-1"></i> Selecionar
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Via de administração -->
                                            <div class="col-md-2 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Via de adm. <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm sub-via js-select-desc obg" data-desc-target="item-desc-via">
                                                    <option value="">Selecione...</option>
                                                </select>
                                            </div>

                                            <!-- Frequência -->
                                            <div class="col-md-2 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Frequência <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm sub-frequencia js-select-desc obg" data-desc-target="item-desc-freq">
                                                    <option value="">Selecione...</option>
                                                </select>
                                            </div>

                                            <!-- Último uso (DATE no banco) -->
                                            <div class="col-md-2 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Último uso</label>
                                                <input type="date" class="form-control form-control-sm sub-ultimo-uso">
                                            </div>

                                            <!-- Ações da linha: Observação + Remover -->
                                            <div class="col-md-2 d-flex justify-content-end align-items-center mb-2 mb-md-0">
                                                <button type="button" class="btn btn-light border btn-acao-linha js-toggle-obs mr-1"
                                                    onclick="ToggleObservacaoLinha(this, '.linha-substancia')" title="Adicionar/ver observação">
                                                    <i class="fas fa-comment-dots"></i>
                                                </button>
                                                <button type="button" class="btn btn-light border text-danger btn-acao-linha js-btn-remover"
                                                    onclick="RemoverLinha(this, '.linha-substancia')" title="Remover substância" disabled>
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>

                                            <!-- Box de descrição da via / frequência -->
                                            <div class="col-12 mt-2 js-box-desc d-none">
                                                <div class="bg-light border-left border-info rounded p-2 text-dark small" style="border-left-width: 4px !important;">
                                                    <div class="js-item-desc item-desc-via d-none">
                                                        <i class="fas fa-info-circle text-info mr-1"></i>
                                                        <strong class="js-desc-titulo"></strong>: <span class="js-desc-texto"></span>
                                                    </div>
                                                    <div class="js-item-desc item-desc-freq d-none">
                                                        <i class="fas fa-info-circle text-info mr-1"></i>
                                                        <strong class="js-desc-titulo"></strong>: <span class="js-desc-texto"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Gaveta expansível de Observação -->
                                            <div class="col-12 mt-2 js-box-obs" style="display: none;">
                                                <label class="d-block small font-weight-bold mb-1 text-muted">Observações desta substância</label>
                                                <textarea class="form-control form-control-sm sub-obs js-campo-obs" rows="2"
                                                    placeholder="Quantidade habitual, tempo de uso, uso combinado, histórico de abstinência..."></textarea>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div> <!-- fecha #lista_linhas_substancias -->

                            <!-- Botão Salvar da Aba -->
                            <div class="row mt-3">
                                <div class="col-md-12 text-right">
                                    <button type="button" class="btn btn-primary" onclick="CadastrarTriagemSubstancia()">
                                        Salvar e avançar
                                    </button>
                                </div>
                            </div>
                        </div> <!-- fecha #tri_painel_substancias -->


                        <!-- ABA 3: Condições de saúde e Alergias -->
                        <div class="tab-pane fade painel-aba" id="tri_painel_condicoes" role="tabpanel">

                            <!-- Bloco A: Condições de saúde (tb_triagem_condicao_saude) -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="secao-titulo mb-0">Condições de saúde</div>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="AdicionarLinhaCondicao()">
                                    <i class="fas fa-plus mr-1"></i> Adicionar condição
                                </button>
                            </div>

                            <div id="lista_linhas_condicoes">
                                <div class="card border mb-2 linha-condicao linha-item">
                                    <div class="card-body py-2 px-3">
                                        <div class="row align-items-end">

                                            <div class="col-md-5 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Condição <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm cond-tipo js-select-desc obg" data-desc-target="item-desc-cond">
                                                    <option value="">Selecione...</option>
                                                </select>
                                                <div class="invalid-feedback">Selecione a condição.</div>
                                            </div>

                                            <div class="col-md-3 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Em tratamento <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm cond-em-tratamento obg">
                                                    <option value="">Selecione...</option>
                                                    <option value="0">Não</option>
                                                    <option value="1">Sim</option>
                                                </select>
                                                <div class="invalid-feedback">Informe se está em tratamento.</div>
                                            </div>

                                            <div class="col-md-2 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Alerta</label>
                                                <select class="form-control form-control-sm cond-alerta" data-default="0">
                                                    <option value="0" selected>Não</option>
                                                    <option value="1">Sim</option>
                                                </select>
                                            </div>

                                            <div class="col-md-2 d-flex justify-content-end align-items-center mb-2 mb-md-0">
                                                <button type="button" class="btn btn-light border btn-acao-linha js-toggle-obs mr-1"
                                                    onclick="ToggleObservacaoLinha(this, '.linha-condicao')" title="Adicionar/ver observação">
                                                    <i class="fas fa-comment-dots"></i>
                                                </button>
                                                <button type="button" class="btn btn-light border text-danger btn-acao-linha js-btn-remover"
                                                    onclick="RemoverLinha(this, '.linha-condicao')" title="Remover condição" disabled>
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>

                                            <div class="col-12 mt-2 js-box-desc d-none">
                                                <div class="bg-light border-left border-info rounded p-2 text-dark small" style="border-left-width: 4px !important;">
                                                    <div class="js-item-desc item-desc-cond d-none">
                                                        <i class="fas fa-info-circle text-info mr-1"></i>
                                                        <strong class="js-desc-titulo"></strong>: <span class="js-desc-texto"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-12 mt-2 js-box-obs" style="display: none;">
                                                <label class="d-block small font-weight-bold mb-1 text-muted">Observações desta condição</label>
                                                <textarea class="form-control form-control-sm cond-obs js-campo-obs" rows="2" maxlength="255"
                                                    placeholder="Detalhes do tratamento, acompanhamento, histórico..."></textarea>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Bloco B: Alergias (tb_triagem_alergia) -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="secao-titulo mb-0">Alergias</div>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="AdicionarLinhaAlergia()">
                                    <i class="fas fa-plus mr-1"></i> Adicionar alergia
                                </button>
                            </div>

                            <div id="lista_linhas_alergias">
                                <div class="card border mb-2 linha-alergia linha-item">
                                    <div class="card-body py-2 px-3">
                                        <div class="row align-items-end">

                                            <div class="col-md-3 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Tipo <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm alergia-tipo js-select-desc obg" data-desc-target="item-desc-alergia-tipo">
                                                    <option value="">Selecione...</option>
                                                </select>
                                                <div class="invalid-feedback">Selecione o tipo.</div>
                                            </div>

                                            <div class="col-md-3 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Agente <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control form-control-sm alergia-agente obg" maxlength="100"
                                                    placeholder="Ex.: Dipirona, Penicilina, Látex">
                                                <div class="invalid-feedback">Informe o agente.</div>
                                            </div>

                                            <div class="col-md-2 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Gravidade <span class="text-danger">*</span></label>
                                                <select class="form-control form-control-sm alergia-gravidade js-select-desc obg" data-desc-target="item-desc-alergia-grav">
                                                    <option value="">Selecione...</option>
                                                </select>
                                                <div class="invalid-feedback">Selecione a gravidade.</div>
                                            </div>

                                            <div class="col-md-3 mb-2 mb-md-0">
                                                <label class="d-block small font-weight-bold mb-1">Reação</label>
                                                <input type="text" class="form-control form-control-sm alergia-reacao" maxlength="100"
                                                    placeholder="Ex.: Urticária, falta de ar">
                                            </div>

                                            <div class="col-md-1 d-flex justify-content-end align-items-center mb-2 mb-md-0">
                                                <button type="button" class="btn btn-light border text-danger btn-acao-linha js-btn-remover"
                                                    onclick="RemoverLinha(this, '.linha-alergia')" title="Remover alergia" disabled>
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>

                                            <div class="col-12 mt-2 js-box-desc d-none">
                                                <div class="bg-light border-left border-info rounded p-2 text-dark small" style="border-left-width: 4px !important;">
                                                    <div class="js-item-desc item-desc-alergia-tipo d-none">
                                                        <i class="fas fa-info-circle text-info mr-1"></i>
                                                        <strong class="js-desc-titulo"></strong>: <span class="js-desc-texto"></span>
                                                    </div>
                                                    <div class="js-item-desc item-desc-alergia-grav d-none">
                                                        <i class="fas fa-info-circle text-info mr-1"></i>
                                                        <strong class="js-desc-titulo"></strong>: <span class="js-desc-texto"></span>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="painel-aba__rodape mt-3">
                                <button type="button" class="btn btn-light" onclick="TriagemEntrada_MostrarAba('substancias')">
                                    <i class="fas fa-arrow-left"></i> Voltar
                                </button>
                                <button type="button" class="btn btn-primary" onclick="CadastrarTriagemCondicaoSaude()">
                                    Salvar e continuar <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>

                        </div>

                        <!-- ABA 4: Riscos (tb_triagem_risco) -->
                        <div class="tab-pane fade painel-aba" id="tri_painel_riscos" role="tabpanel">
                            <div class="painel-aba__topo">
                                <div>
                                    <h2 class="painel-aba__titulo">Avaliação de riscos</h2>
                                    <p class="painel-aba__descricao">Registre cada risco identificado e a sua gravidade.</p>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="TriagemEntrada_Adicionar('riscos')">
                                    <i class="fas fa-plus"></i> Adicionar risco
                                </button>
                            </div>
                            <div id="tri_lista_riscos"></div>
                            <div class="painel-aba__rodape">

                                <button type="button" class="btn btn-light" onclick="TriagemEntrada_MostrarAba('condicoes')">
                                    <i class="fas fa-arrow-left"></i> Voltar
                                </button>

                                <button type="button" class="btn btn-primary" onclick="TriagemEntrada_ConcluirAba('riscos')">
                                    Salvar e continuar <i class="fas fa-arrow-right"></i>
                                </button>

                            </div>
                        </div>

                        <!-- ABA 5: Medicamentos (tb_triagem_medicamento) -->
                        <div class="tab-pane fade painel-aba" id="tri_painel_medicamentos" role="tabpanel">
                            <div class="painel-aba__topo">
                                <div>
                                    <h2 class="painel-aba__titulo">Medicamentos em uso</h2>
                                    <p class="painel-aba__descricao">Medicamentos que o paciente já utiliza, com dosagem e frequência.</p>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="tri_med_btn_adicionar"
                                    onclick="TriagemEntrada_Adicionar('medicamentos')">
                                    <i class="fas fa-plus"></i> Adicionar medicamento
                                </button>
                            </div>
                            <div class="mb-3">
                                <div class="custom-control custom-switch">
                                    <input class="custom-control-input" type="checkbox" id="tri_uso_medicamento"
                                        onchange="TriagemEntrada_AoAlterarUsoMedicamento()">
                                    <label class="custom-control-label font-weight-normal" for="tri_uso_medicamento">Paciente faz uso de medicamentos</label>
                                </div>
                                <div id="tri_uso_med_aviso" class="text-danger small mt-1 d-none">
                                    Remova os medicamentos desta aba antes de desativar esta opção.
                                </div>
                            </div>
                            <div id="tri_med_aviso_sem_uso" class="alert alert-light border" role="status">
                                O paciente está marcado como sem uso de medicamentos.
                                Ative a opção acima para listar medicamentos aqui.
                            </div>
                            <div id="tri_lista_medicamentos"></div>
                            <div class="painel-aba__rodape">
                                <button type="button" class="btn btn-light" onclick="TriagemEntrada_MostrarAba('riscos')">
                                    <i class="fas fa-arrow-left"></i> Voltar
                                </button>
                                <button type="button" class="btn btn-primary" onclick="TriagemEntrada_ConcluirAba('medicamentos')">
                                    Concluir e revisar <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

        </div>

        <?php include_once 'modais/triagem_substancia.php'; ?>

        <footer>
            <?php include_once PATH . 'Template/_includes/_footer.php'; ?>
        </footer>

        <!-- Máscaras -->
        <script src="../../template/mask/jquery.mask.min.js"></script>
        <script src="../../template/mask/mask.js"></script>

        <!-- Arquivos do sistema -->
        <script src="../../resource/js/mensagem.js"></script>
        <script src="../../resource/js/controle_abas_prontuario.js"></script>
        <script src="../../resource/js/funcoes.js"></script>
        <script src="../../resource/ajax/internacao_ajax.js"></script>
        <script src="../../resource/ajax/triagem_ajax.js"></script>

        <script>
            //aba "Avaliacao geral"
            TriagemEntrada_Iniciar();
            SelecionarNivelConscienciaTriagem();
            SelecionarCondicaoFisicaTriagem();
            SelecionarCondicaoPsicologicaTriagem();
            SelecionarComportamentoTriagem();
            SelecionarEmocionalTriagem();
            SelecionarAlimentacaoTriagem();
            SelecionarSonoTriagem();
            SelecionarEstadoGeralTriagem();
            //aba "uso substancia"
            SelecionarViaAdmSubstancia();
            SelecionarFrequenciaSubstancia();
        </script>

    </div>

</body>

</html>