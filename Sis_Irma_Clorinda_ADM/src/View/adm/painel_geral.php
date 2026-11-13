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
              <h1>Painel Geral</h1>
            </div>
          </div>
        </div><!-- /.container-fluid -->
      </section>
      <!-- Main content -->
   
      <!-- /.content -->
    </div>

    <footer>
      <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>


    <?php //include_once 'modais/alterar_alocacao.php' ?>
    <?php //include_once 'modais/excluir_alocacao.php' ?>

    <!--mascaras-->
    <script src="../../resource/js/buscar_cep.js"></script>
    <script src="../../resource/js/mensagem.js"></script>
    <script src="../../template/mask/jquery.mask.min.js"></script>
    <script src="../../template/mask/mask.js"></script>

  </div>

  <script>

  </script>

</body>

</html>