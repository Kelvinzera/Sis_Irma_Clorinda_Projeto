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

<body class="hold-transition sidebar-mini">
    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Content Wrapper. Contains page content -->
        <?php include_once PATH . 'Template/_includes/_topo.php';
        include_once PATH . 'Template/_includes/_menu.php';
        ?>
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Novo Usuário</h1>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </section>
            <!-- Main content -->
            <section class="content">
                <!-- Default box -->
                <div class="card">

                    <div class="card-header">
                        <h3 class="card-title">Cadastre um novo usuário</h3>
                    </div>

                    <div class="card-body">

                        <form id="form_cadastro_usuario" action="novo_usuario.php" method="POST">

                            <!-- ============================================================================== -->
                            <!-- BLOCO 2: SELEÇÃO DO TIPO DE USUÁRIO ("tipo")                               -->
                            <!-- Este bloco define qual perfil o novo usuário terá.                        -->
                            <!-- ============================================================================== -->
                            <div class="card card-outline card-secondary "> <!-- "Retângulo cinza" visual via AdminLTE -->
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Escolha o tipo de usuário</label>
                                        <select class="form-control obg" name="tipo_usuario" id="tipo_usuario" onchange="CarregarCamposUsuario(this.value, 'formAltUsuario')">
                                            <option value="">Selecione</option>
                                            <option value="<?= USUARIO_ADM ?>">Administrador</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Este ID controla a visibilidade de todo o conteúdo abaixo -->
                            <div id="divDadosUsuario" style="display: none;">

                                <!-- ============================================================================== -->
                                <!-- BLOCO 3: DADOS PESSOAIS DO USUÁRIO ("dados")                               -->
                                <!-- Inclui Nome, Telefone, CPF e E-mail.                                      -->
                                <!-- ============================================================================== -->
                                <div class="card card-outline card-secondary mb-3"> <!-- "Retângulo cinza" visual via AdminLTE -->
                                    <div class="card-header">
                                        <h4 class="card-title text-secondary">Dados Pessoais</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="form-group col-md-9">
                                                <label>Nome</label>
                                                <input class="form-control obg" placeholder="Digite aqui..." name="nome_usuario" id="nome_usuario">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label>Telefone</label>
                                                <input class="form-control num cel obg" placeholder="Digite aqui..." name="telefone_usuario" id="telefone_usuario">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label>CPF</label>
                                                <input class="form-control cpf num obg" onblur="validarCpf(this)" placeholder="Digite aqui..." name="cpf_cnpj_usuario" id="cpf_cnpj_usuario">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>E-mail</label>
                                                <input class="form-control obg" onblur="VerificarEmailDuplicado(this)" placeholder="Digite aqui..." name="email_usuario" id="email_usuario">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIM DO BLOCO: DADOS -->


                                <!-- ============================================================================== -->
                                <!-- BLOCO 4: ENDEREÇO DO USUÁRIO ("endereços")                                  -->
                                <!-- Inclui CEP, Rua, Bairro, Estado e Cidade.                                 -->
                                <!-- ============================================================================== -->
                                <div class="card card-outline card-secondary mb-3"> <!-- "Retângulo cinza" visual via AdminLTE -->
                                    <div class="card-header">
                                        <h4 class="card-title text-secondary">Endereço</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label>CEP</label>
                                            <input class="form-control obg" onchange="pesquisaCep(this.value)" placeholder="Digite aqui..." name="cep" id="cep">
                                        </div>

                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label>Rua</label>
                                                <input class="form-control obg" placeholder="Digite aqui..." name="rua" id="rua">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Bairro</label>
                                                <input class="form-control obg" placeholder="Digite aqui..." name="bairro" id="bairro">
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label>Estado</label>
                                                <input class="form-control obg" placeholder="Digite aqui..." name="estado" id="estado">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label>Cidade</label>
                                                <input class="form-control obg" placeholder="Digite aqui..." name="cidade" id="cidade">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- FIM DO BLOCO: ENDEREÇO -->

                            </div> <!-- FIM DA DIV: divDadosUsuario -->

                            <div class="row mt-4">
                                <div class="col-12 text-right">
                                    <button type="button"
                                        id="btn_cadastrar"
                                        onclick="CadastrarUsuario('form_cadastro_usuario')"
                                        class="btn btn-success btn-lg shadow-sm">
                                        <i class="fas fa-save mr-1"></i> Salvar Usuário
                                    </button>
                                </div>
                            </div>

                        </form>

                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </section>
            <!-- /.content -->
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
                                        <input onkeyup="FiltrarUsuario()" id="filtro_nome_usuario" class="form-control obg" placeholder="Digite no min 3 caracteres para iniciar a pesquisa." name="nome_filtro">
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
        <?php include_once 'modais/excluir_usuario.php' ?>

    </div>
    <?php
    include_once PATH . 'Template/_includes/_scripts.php';
    include_once PATH . 'Template/_includes/_msg.php';
    ?>

    <script src="../../Resource/js/buscar_cep.js"></script>
    <script src="../../Resource/js/buscar_cep_modal.js"></script>
    <script src="../../Template/mask/jquery.mask.min.js"></script>
    <script src="../../Template/mask/mask.js"></script>
    <script src="../../Resource/ajax/usuario_ajax.js"></script>

    
    <script src="../../Resource/ajax/usuario_ajax.js"></script>

    <script>
        FiltrarUsuario()
        CarregarTipoUsuario()
    </script>
</body>

</html>