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


<body class="hold-transition sidebar-mini  sidebar-collapse">
  <!-- Site wrapper -->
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
              <h1>Consultar Pessoas</h1>
            </div>
            <div class="col-sm-6 text-right">
              <a href="cadastro_pessoa.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Novo Cadastro
              </a>
            </div>
          </div>
        </div>
      </section>

      <section class="content">
        <div class="container-fluid">

          <div class="card card-default">
           
            <div class="card-body">
              <form action="consulta_pessoas.php" method="GET">

                <div class="card-header bg-white py-3">
                  <div class="row justify-content-center align-items-center">
                    <div class="col-auto">
                      <h5 class="text-muted mb-0"><i class="fas fa-list mr-2"></i>Pessoas</h5>
                    </div>
                    <div class="col-md-5">
                      
                      <div class="input-group shadow-sm">
                        <div class="input-group-prepend">
                          <span class="input-group-text bg-primary border-primary">
                            <i class="fas fa-search text-white"></i>
                          </span>
                        </div>
                        <input onkeyup="FiltrarPessoa()" id="filtrar_pessoa" class="form-control" placeholder="Filtrar...">
                      </div>

                    </div>
                  </div>
                </div>
                
              </form>

            </div>
            
          </div>

          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Listagem de pessoas registradas</h3>
            </div>
            <div class="card-body">

              <table id="tabela_pessoa" class="table table-bordered table-striped table-hover">

              </table>
            </div>
          </div>
        </div>
      </section>
    </div>


    <footer>
      <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>


    <?php include_once 'modais/alterar_pessoa.php' ?>
    <?php include_once 'modais/excluir_pessoa.php' ?>

    <!--mascaras-->
    <script src="../../resource/js/buscar_cep.js"></script>
    <script src="../../resource/js/buscar_cep_modal.js"></script>
    <script src="../../resource/js/mensagem.js"></script>
    <script src="../../template/mask/jquery.mask.min.js"></script>
    <script src="../../template/mask/mask.js"></script>

    <script src="../../Resource/ajax/pessoa_ajax.js"></script>

    <script>
      CarregarPessoa()
    </script>

  </div>

  <script>

  </script>

</body>

</html>