<?php
include_once dirname(__DIR__, 3) . '/vendor/autoload.php'
?>


<!DOCTYPE html>
<html>

<head>
    <?php
    include_once PATH . 'Template/_includes/_head.php';
    include_once PATH . 'template/_includes/_scripts.php';
    ?>

    
  <script>
   //Verify();
  </script>


</head>

<body class="hold-transition sidebar-mini  sidebar-collapse">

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
                            <h1>Consultar usuário</h1>
                        </div>
                    </div>
                </div>
            </section>


            <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Pesquisar por usuário</h3>
                            </div>

                            <div class="card-body">
                                <form id="formCad" action="consultar_usuario.php" method="POST">
                                    <div class="form-group">
                                        <label>Usuarios</label>
                                        <input onkeyup="FiltrarUsuario()" id="filtro_nome_usuario" class="form-control obg"  placeholder="Digite no min 3 caracteres para iniciar a pesquisa." name="nome_filtro">
                                    </div>

                                </form>
                            </div>

                            <!--card do resultado da pesquisa-->

                            <div class="card" id="divResultUsuario" style="display: none">

                                <div class="card-header">
                                    <h3 class="card-title">Usuarios cadastrados</h3>
                                </div>

                                <div class="card-body table-responsive p-0">

                                    <table id="tableResultUsuario" class="table table-bordered table-hover">
                                        <!-- Conteúdo será preenchido via AJAX -->
                                    </table>

                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </section>

            
        </div>

        <footer>
            <?php include_once PATH . 'Template/_includes/_footer.php' ?>
        </footer>

        <?php include_once 'modais/alterar_usuario.php' ?>

        <script src="../../Resource/js/buscar_cep.js"></script>
        <script src="../../Template/mask/jquery.mask.min.js"></script>
        <script src="../../Template/mask/mask.js"></script>
        <script src="../../Resource/ajax/usuario_ajax.js"></script>

</body>

</html>