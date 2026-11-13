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
              <h1>Centro de Custos</h1>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="container-fluid">

          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title"><i class="fas fa-layer-group mr-2"></i> Novo Centro de Custo</h3>
            </div>

            <form id="formCentroCustos">

              <div class="card-body">
                <div class="row">
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>Nome do Centro de Custo</label>
                      <input type="text" onkeyup="VerificarNomeCentroCustos('formCentroCustos')" class="form-control obg" name="nome_centro_custos" id="nome_centro_custos" placeholder="Ex: Cozinha, Administrativo..." required>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Responsável</label>
                      <select class="form-control obg" name="pessoa_id_centro_custos" id="pessoa_id_centro_custos" style="width: 100%;">
                        <option value="">Selecione...</option>
                      </select>
                    </div>
                  </div>

                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Classificação (Tipo)</label>
                      <select class="form-control obg" name="tipo_id_centro_custos" id="tipo_id_centro_custos" required style="width: 100%;">

                      </select>
                    </div>
                  </div>

                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Status</label>

                      <select class="form-control obg" name="status_id_centro_custos" id="status_id_centro_custos" required>
                      </select>

                    </div>
                  </div>
                </div>
              </div>

              <div class="card-footer text-right">
                <button type="button" class="btn btn-primary" id="btn_salvar_centro_custos" onclick="CadastrarCentroCustos('formCentroCustos')"><i class="fas fa-save mr-1"></i>Salvar centro de custos</button>
              </div>

            </form>
          </div>

          <div class="card card-outline card-dark mt-3">


            <div class="card-body border-bottom bg-white py-3">
              <div class="row justify-content-center align-items-center">

                <div class="col-auto">
                  <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Consultar Centro Custos</h5>
                </div>

                <div class="col-md-5">
                  <div class="input-group shadow-sm">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-primary border-primary">
                        <i class="fas fa-search text-white"></i>
                      </span>
                    </div>
                    <input type="text" onkeyup="FiltrarCentroCustos()" id="filtrar_centro_custos" class="form-control" placeholder="Filtrar...">
                  </div>
                </div>
              </div>
            </div>

            <div class="card-body p-0">
              <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover mb-0" id="tableResultCentroCustos">
                </table>

              </div>
            </div>
          </div>

        </div>

      </section>

    </div>


    <?php include_once 'modais/alterar_centro_custos.php'; ?>
    <?php include_once 'modais/excluir_centro_custos.php'; ?>

    <footer>
      <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>

    <script src="../../Resource/ajax/financeiro_ajax.js"></script>

    <script>
      CarregarCentroCustos()

      CarregarPessoaCentroCustos()
      CarregarTipoCentroCustos()
      CarregarStatusCentroCustos()
    </script>

  </div>
</body>

</html>