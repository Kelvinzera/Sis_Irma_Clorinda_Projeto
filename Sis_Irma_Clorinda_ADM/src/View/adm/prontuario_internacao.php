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
  <link rel="stylesheet" href="../../resource/css/custom.css">
</head>

<body class="hold-transition sidebar-mini sidebar-collapse">
  <div class="wrapper">

    <?php
    include_once PATH . 'Template/_includes/_topo.php';
    include_once PATH . 'Template/_includes/_menu.php';
    ?>

    <div class="content-wrapper p-4">
      <div class="container-fluid">

        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h3 class="mb-0">Gestão de Internações</h3>
          <a href="prontuario_admissao.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nova Internação
          </a>
        </div>

        <!-- Filtros -->
        <div class="card-custom p-3 mb-3">

          <div class="row">
            <div class="col-md-6 mb-2">
              <label for="lst_nome_filtro" class="form-label">Buscar por paciente</label>
              <input type="text"
                id="lst_nome_filtro"
                class="form-control"
                placeholder="Digite parte do nome..."
                autocomplete="off"
                oninput="Internacoes_Filtrar()">
            </div>

            <div class="col-md-6 mb-2">
              <label for="status_internacao" class="form-label">Status</label>
              <select id="status_internacao"
                class="form-control"
                onchange="Internacoes_Filtrar()">
                
              </select>
            </div>

          </div>

        </div>

        <!-- Tabela -->
        <div class="card-custom p-4">
          <div class="table-responsive">
            <table class="table table-hover mb-0">
              <thead>
                <tr>
                  <th>#ID</th>
                  <th>Paciente</th>
                  <th>Responsável</th>
                  <th>Entrada</th>
                  <th>Dias</th>
                  <th>Status</th>
                  <th class="text-right">Ações</th>
                </tr>
              </thead>
              <tbody id="lst_tabela_internacoes">
                <tr>
                  <td colspan="7" class="text-center text-muted py-4">
                    Carregando internações...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>

    <footer>
      <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>

    <script src="../../resource/js/mensagem.js"></script>
    <script src="../../resource/ajax/internacao_ajax.js"></script>

    <script>
      ListarInternacoes()
      SelecionarStatusInternacao()
    </script>


  </div>
</body>

</html>