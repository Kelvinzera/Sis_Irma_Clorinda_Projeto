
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
          <h1>Realizar Triagem</h1>
        </div>
      </section>

      <section class="content">
        <div class="container-fluid">
          <form action="triagem_controller.php" method="POST">

            <!-- BLOCO FIXO: Identificação do Atendimento -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-check mr-2"></i> Identificação do Atendimento</h3>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Paciente / Acolhido</label>
                      <select name="paciente_id_triagem" class="form-control select2" required>
                        <option value="">Selecione o paciente...</option>
                        <!-- PHP loop aqui -->
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Tipo de Triagem</label>
                      <select name="tipo_triagem_id_triagem" id="tipo_triagem" class="form-control" required onchange="GerenciarModulos(this.value)">
                        <option value="">Selecione o tipo de registro...</option>
                        <option value="1">Entrada / Admissão</option>
                        <option value="2">Evolução Diária</option>
                        <option value="3">Saída / Alta</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- MÓDULO 1: ENTRADA + MEDICAMENTOS (Exibe se Tipo == 1) -->
            <div id="modulo_entrada" style="display: none;">
              <div class="card card-info">
                <div class="card-header">
                  <h3 class="card-title"><i class="fas fa-sign-in-alt mr-2"></i> Módulo: Admissão / Entrada</h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Data da Entrada</label>
                        <input type="datetime-local" name="data_triagem" class="form-control">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Motivo da Entrada</label>
                        <select name="motivo_entrada_triagem" class="form-control">
                          <option value="">Escolha...</option>
                          <option value="1">Droga</option>
                          <option value="2">Álcool</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Condição Física</label>
                        <textarea name="condicao_fisica_triagem" class="form-control" rows="2"></textarea>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Condição Psicológica</label>
                        <textarea name="condicao_psicologica_triagem" class="form-control" rows="2"></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Estado Geral</label>
                    <textarea name="estado_geral_entrada_triagem" class="form-control" rows="2"></textarea>
                  </div>
                  <div class="form-group">
                    <label>Medicamento na Entrada?</label>
                    <select name="uso_medicamento_entrada_triagem" id="uso_medicamento" class="form-control">
                      <option value="0">Não</option>
                      <option value="1">Sim</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Medicamentos (Parte do bloco de entrada) -->
              <div class="card card-outline card-secondary shadow-sm">
                <div class="card-header bg-secondary text-white py-2">
                  <h3 class="card-title text-sm"><i class="fas fa-pills mr-1"></i> Listar Medicamentos</h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="input-group input-group-sm mb-3">
                        <select id="select_remedio" class="form-control select2">
                          <option value="">Medicamento...</option>
                        </select>
                        <input type="text" id="dosagem_remedio" class="form-control" placeholder="Dose">
                        <select id="unidade_medida" class="form-control">
                          <option value="">Unidade...</option>
                          <option value="mg">mg</option>
                        </select>
                        <div class="input-group-append">
                          <button type="button" class="btn btn-success"><i class="fas fa-plus"></i></button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <table class="table table-sm table-bordered">
                    <thead>
                      <tr><th>Nome</th><th>Dose</th><th>Unidade</th><th>Ação</th></tr>
                    </thead>
                    <tbody id="tabela_medicamentos_corpo"></tbody>
                  </table>
                </div>
              </div>
            </div>

            <!-- MÓDULO 2: EVOLUÇÃO DIÁRIA COMPLETO (Exibe se Tipo == 2) -->
            <div id="modulo_evolucao" style="display: none;">
              <div class="card card-success">
                <div class="card-header">
                  <h3 class="card-title"><i class="fas fa-chart-line mr-2"></i> Módulo: Evolução Diária</h3>
                </div>
                <div class="card-body">
                  <div class="row mb-3">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Data da Evolução</label>
                        <input type="date" name="data_evolucao_dia" class="form-control">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Rotina Diária</label>
                        <select name="rotina_diaria_triagem" class="form-control">
                          <option value="">Selecione...</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <!-- Seção de Comportamento e Estados -->
                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Comportamento</label>
                        <select name="comportamento_id_triagem" class="form-control">
                          <option value="">Selecione...</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-8">
                      <div class="form-group">
                        <label>Descrição comportamento</label>
                        <textarea name="descricao_comportamento" class="form-control" rows="1"></textarea>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Estado Emocional</label>
                        <select name="emocional_id_triagem" class="form-control">
                          <option value="">Selecione...</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-8">
                      <div class="form-group">
                        <label>Descrição estado emocional</label>
                        <textarea name="descricao_estado_emocional" class="form-control" rows="1"></textarea>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-4">
                      <div class="form-group">
                        <label>Estado Espiritual</label>
                        <select name="espiritual_id_triagem" class="form-control">
                          <option value="">Selecione...</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-8">
                      <div class="form-group">
                        <label>Descrição estado espiritual</label>
                        <textarea name="descricao_estado_espiritual" class="form-control" rows="1"></textarea>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Alimentação</label>
                        <select name="alimentacao_id_triagem" class="form-control">
                          <option value="">Selecione...</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Sono</label>
                        <select name="sono_id_triagem" class="form-control">
                          <option value="">Selecione...</option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Ocorrência do Dia</label>
                        <textarea name="ocorrencia_dia_triagem" class="form-control" rows="2"></textarea>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Estado geral (Evolução)</label>
                        <textarea name="estado_geral_evolucao_triagem" class="form-control" rows="2"></textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- MÓDULO 3: SAÍDA COMPLETO (Exibe se Tipo == 3) -->
            <div id="modulo_saida" style="display: none;">
              <div class="card card-danger">
                <div class="card-header">
                  <h3 class="card-title"><i class="fas fa-door-open mr-2"></i> Módulo: Saída</h3>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Data da Saída</label>
                        <input type="datetime-local" name="data_saida_triagem" class="form-control">
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-group">
                        <label>Motivo Saída (Categoria)</label>
                        <select name="motivo_saida_id_triagem" class="form-control">
                          <option value="">Selecione...</option>
                        </select>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label>Descrição do Motivo da Saída</label>
                    <textarea name="descricao_motivo_saida_triagem" class="form-control" rows="3"></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="card-footer text-right" id="footer_acao" style="display: none;">
              <button type="submit" class="btn btn-primary btn-lg">Salvar Triagem</button>
            </div>

          </form>
        </div>
      </section>
    </div>

    <footer>
      <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>
  </div>

  <script>
    function GerenciarModulos(tipo) {
      // Esconder todos os blocos e o botão salvar
      $("#modulo_entrada").hide();
      $("#modulo_evolucao").hide();
      $("#modulo_saida").hide();
      $("#footer_acao").hide();

      if (tipo == "") return;

      $("#footer_acao").show();

      // Mostrar apenas o bloco selecionado
      if (tipo == "1") {
        $("#modulo_entrada").fadeIn();
      } else if (tipo == "2") {
        $("#modulo_evolucao").fadeIn();
      } else if (tipo == "3") {
        $("#modulo_saida").fadeIn();
      }
    }
  </script>

  <!-- Scripts Adicionais -->
  <script src="../../resource/js/mensagem.js"></script>
  <script src="../../template/mask/jquery.mask.min.js"></script>
  <script src="../../template/mask/mask.js"></script>

</body>
</html>