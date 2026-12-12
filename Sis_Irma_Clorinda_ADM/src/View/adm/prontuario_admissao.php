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

    <div class="content-wrapper pront">

      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>Admissão de paciente</h1>
            </div>
            <div class="col-sm-6 text-sm-right">
              <a href="prontuario_internacao.php" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Voltar para a lista
              </a>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="container-fluid">

          <div class="card-pront">
            <div class="card-pront__cabecalho">Dados da internação</div>

            <div class="card-pront__corpo" id="adm_formulario">

              <div class="secao-titulo">1. Paciente e responsável</div>
              <div class="row">
                <!-- COLUNA DO PACIENTE -->
                <div class="col-md-6 form-group">
                  <label for="paciente_internacao">Paciente<span class="text-danger">*</span></label>

                  <select id="paciente_internacao" class="form-control obg" onchange="Admissao_AoSelecionarPaciente()">
                  </select>

                  <div class="invalid-feedback">Selecione o paciente.</div>
                  <small class="form-text text-muted">
                    Não encontrou? <a href="#" id="adm_link_novo_paciente">Cadastrar novo paciente</a>
                  </small>
                </div>

                <!-- COLUNA DO RESPONSÁVEL -->
                <div class="col-md-6 form-group">
                  <label for="responsavel_internacao">Pessoa responsável <span class="text-danger">*</span></label>
                  <select id="responsavel_internacao" class="form-control obg" onchange="Admissao_AoSelecionarResponsavel()">
                    <option value="">Selecione o responsável...</option>
                  </select>
                  <div class="invalid-feedback">Selecione a pessoa responsável.</div>
                  <small class="form-text text-muted">
                    Não encontrou? <a href="#" id="adm_link_nova_pessoa">Cadastrar nova pessoa</a>
                  </small>
                </div>
              </div>

              <!-- CARD DO PACIENTE -->
              <div class="row">
                <div class="col-md-6">
                  <div id="adm_resumo_paciente" class="card card-outline card-info d-none mb-3">
                    <div class="card-header py-2">
                      <h5 class="card-title mb-0"><i class="fas fa-user-injured"></i> Dados do paciente</h5>
                    </div>
                    <div class="card-body p-2">
                      <div class="mb-1"><strong id="adm_resumo_nome"></strong></div>
                      <div class="mb-1"><small class="text-muted">Status</small><br>
                        <span class="badge badge-info" id="adm_resumo_status">-</span>
                      </div>
                      <div class="row no-gutters">
                        <div class="col-6 mb-1"><small class="text-muted">CPF</small><br><span id="adm_resumo_cpf">-</span></div>
                        <div class="col-6 mb-1"><small class="text-muted">RG</small><br><span id="adm_resumo_rg">-</span></div>
                      </div>
                      <div class="mb-1"><small class="text-muted">Nascimento</small><br><span id="adm_resumo_nascimento">-</span></div>
                      <div class="mb-1" id="adm_resumo_obs_container" style="display:none;">
                        <small class="text-muted">Observações</small><br><span id="adm_resumo_obs"></span>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- CARD DO RESPONSÁVEL -->
                <div class="col-md-6">
                  <div id="adm_resumo_responsavel" class="card card-outline card-success d-none mb-3">
                    <div class="card-header py-2">
                      <h5 class="card-title mb-0"><i class="fas fa-user-friends"></i> Dados do responsável</h5>
                    </div>
                    <div class="card-body p-2">
                      <div class="mb-1"><strong id="adm_res_resp_nome"></strong></div>
                      <div class="row no-gutters">
                        <div class="col-6 mb-1"><small class="text-muted">CPF/CNPJ</small><br><span id="adm_res_resp_cpf">-</span></div>
                        <div class="col-6 mb-1"><small class="text-muted">RG</small><br><span id="adm_res_resp_rg">-</span></div>
                      </div>
                      <div class="row no-gutters">
                        <div class="col-6 mb-1"><small class="text-muted">Nascimento</small><br><span id="adm_res_resp_nascimento">-</span></div>
                        <div class="col-6 mb-1"><small class="text-muted">Telefone</small><br><span id="adm_res_resp_telefone">-</span></div>
                      </div>
                      <div class="mb-1"><small class="text-muted">Parentesco</small><br><span id="adm_res_resp_parentesco">-</span></div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- ALERTA DE INTERNAÇÃO ATIVA -->
              <div class="row">
                <div class="col-12">
                  <div id="adm_alerta_internado" class="alert alert-warning d-none mb-3" role="alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    Este paciente já possui uma internação ativa. Encerre a internação atual antes de registrar uma nova.
                  </div>
                </div>
              </div>

              <div class="secao-titulo">2. Entrada</div>

              <!-- LINHA 1: MODALIDADE E MOTIVO -->
              <div class="row">
                <div class="col-md-6 form-group">
                  <label for="adm_modalidade">Modalidade da internação <span class="text-danger">*</span></label>

                  <select id="modalidade_internacao" class="form-control obg">
                  </select>

                  <div class="invalid-feedback">Selecione a modalidade da internação.</div>
                </div>

                <div class="col-md-6 form-group">
                  <label for="adm_motivo_entrada">Motivo / gatilho de entrada <span class="text-danger">*</span></label>

                  <select id="motivo_gatilho_entrada_internacao" class="form-control obg">
                  </select>

                  <div class="invalid-feedback">Selecione o motivo de entrada.</div>
                </div>
              </div>

              <!-- LINHA 2: ORIGEM E DATA/HORA -->
              <div class="row">
                <div class="col-md-6 form-group">
                  <label for="adm_origem_encaminhamento">Origem do encaminhamento <span class="text-danger">*</span></label>

                  <select id="origem_encaminhamento_internacao" class="form-control obg">
                  </select>

                  <div class="invalid-feedback">Selecione a origem do encaminhamento.</div>
                </div>

                <div class="col-md-6 form-group">
                  <label for="adm_data_entrada">Data e hora da entrada <span class="text-danger">*</span></label>
                  
                  <input type="datetime-local" id="adm_data_entrada" class="form-control obg">
                  
                  <div class="invalid-feedback">Informe a data e a hora da entrada.</div>
                </div>
              </div>

              <!-- LINHA 3: OBSERVAÇÃO RÁPIDA (OPCIONAL) -->
              <div class="row">
                <div class="col-12 form-group">
                  <label for="adm_obs_entrada">Observações da recepção / admissão</label>
                  <textarea id="adm_obs_entrada" class="form-control" rows="2" placeholder="Ex.: Paciente chegou agitado, acompanhado pelo irmão; trouxe documentos e medicações de uso contínuo..."></textarea>
                </div>
              </div>

            </div>

            <div class="card-pront__rodape">
              <small class="text-muted">
                Ao confirmar, a internação é registrada e você segue para a triagem de entrada.
              </small>

              <button type="button" class="btn btn-primary" onclick="CadastrarInternacao()">
                Confirmar admissão e iniciar triagem <i class="fas fa-arrow-right"></i>
              </button>

            </div>
          </div>

        </div>
      </section>

    </div>

    <footer>
      <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>

    <!--mascaras-->
    <script src="../../template/mask/jquery.mask.min.js"></script>
    <script src="../../template/mask/mask.js"></script>

    <!-- Arquivos do sistema -->
    <script src="../../resource/js/mensagem.js"></script>
    <script src="../../resource/js/funcoes.js"></script>
    <script src="../../resource/ajax/internacao_ajax.js"></script>

  </div>

  <script>
    SelecionarPacienteInternacao()
    SelecionarPessoaResponsavel()
    SelecionarModalidadeinternacao()
    SelecionarMotivoGatilhointernacao()
    SelecionarOrigemEncaminhamentointernacao()
  </script>

</body>

</html>