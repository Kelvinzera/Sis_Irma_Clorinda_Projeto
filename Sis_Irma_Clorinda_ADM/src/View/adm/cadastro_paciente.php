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

  <script>
    //Verify();
  </script>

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
              <h1>Gerenciar cadastro de paciente</h1>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="container-fluid">

          <div class="card card-success card-outline">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-apple-alt mr-2"></i>Novo paciente</h3>
            </div>

            <form id="formPaciente">

              <div class="card-body">

                <div class="border rounded p-3" style="border-color: #dee2e6 !important; background-color: #f8f9fa;">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Selecionar pessoa</label>
                      <select class="form-control obg" name="pessoa_id_paciente" id="pessoa_id_paciente" style="width: 100%;">
                      </select>
                    </div>
                  </div>
                </div>
                <div class="row">

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Data/Hora entrada</label>
                      <input type="date" class="form-control obg" name="data_entrada_paciente" id="data_entrada_paciente">
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Data/Hora saída</label>
                      <input type="date" class="form-control" name="data_saida_paciente" id="data_saida_paciente">
                    </div>
                  </div>

                </div>

                <div class="row">

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Status do paciente</label>
                      <select class="form-control obg" name="status_id_paciente" id="status_id_paciente">
                      </select>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <div class="form-group">
                      <label>Pessoa responsável</label>
                      
                      <select class="form-control obg" name="pessoa_responsavel_id_paciente" id="pessoa_responsavel_id_paciente">
                      </select>

                    </div>
                  </div>

                </div>

                <div class="col-md-12">
                  <div class="form-group">
                    <label>Observações sobre o paciente</label>
                    <textarea class="form-control obg" name="obs_paciente" id="obs_paciente" placeholder="Ex: 500"></textarea>
                  </div>
                </div>

              </div>
              <div class="card-footer text-right">
                <button type="button" class="btn btn-success" id="btn_salvar_paciente" onclick="CadastrarPaciente('formPaciente')">
                  <i class="fas fa-save mr-1"></i> Salvar Paciente
                </button>
              </div>

            </form>

          </div>

          <div class="card shadow-sm border-top border-info">
            <div class="card-header bg-white py-3">
              <div class="row justify-content-center align-items-center">
                <div class="col-auto">
                  <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Pacientes</h5>
                </div>
                <div class="col-md-5">
                  <div class="input-group shadow-sm">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-primary border-primary">
                        <i class="fas fa-search text-white"></i>
                      </span>
                    </div>
                    <input onkeyup="FiltrarPaciente()" id="filtrar_paciente" class="form-control" placeholder="Filtrar...">
                  </div>
                </div>
              </div>
            </div>

            <div class="card-body table-responsive p-0">
              <table class="table table-hover" id="tableResultPaciente">
              </table>
            </div>
          </div>

        </div>
      </section>
    </div>

    <?php include_once 'modais/alterar_paciente.php'; ?>
    <?php include_once 'modais/excluir_paciente.php'; ?>


    <footer>
      <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>

  </div>

  <script src="../../Resource/ajax/paciente_ajax.js"></script>

  <script>
    CarregarPaciente()
    DetalharPacienteNaocadastrado()
    DetalharStatusPaciente()
    DetalharPessoaResponsavelPaciente()
  </script>

</body>

</html>