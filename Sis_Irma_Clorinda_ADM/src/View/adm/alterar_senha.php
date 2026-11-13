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
        include_once PATH   . 'Template/_includes/_menu.php';
        ?>
        <div class="content-wrapper">

            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Mudar Senha</h1>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-12">

                        <section class="content">
                            <div class="card">

                                <div class="card-header">
                                    <h3 class="card-title">Altere sua senha aqui</h3>
                                </div>

                                <div class="card-body">

                                    <!-- FORMULÁRIO 1: Senha Atual -->
                                    <form id="formSenhaAtual" method="POST">
                                        <div class="card card-outline card-secondary">
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <label>Senha atual</label>
                                                    <div class="input-group">
                                                        <input type="password" class="form-control obg" placeholder="Digite sua senha..." name="senha_usuario" id="senha_usuario">
                                                        <div class="input-group-append" style="cursor: pointer;" onclick="MostrarOcultarSenha('senha_usuario', this)">
                                                            <span class="input-group-text">
                                                                <i class="fas fa-eye"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="button" onclick="VerificarSenhaAtual()" class="btn btn-success" name="btnVerificar">Verificar senha atual</button>
                                    </form>

                                    <!-- FORMULÁRIO 2: Nova Senha (Inicia Oculto) -->
                                    <form id="formNovaSenha" class="d-none" method="POST">
                                        <div class="card card-outline card-secondary">
                                            <div class="card-body">

                                                <div class="form-group">
                                                    <label>Nova senha</label>
                                                    <div class="input-group">
                                                        <input type="password" class="form-control obg" placeholder="Digite aqui..." name="novaSenha" id="novaSenha">
                                                        <div class="input-group-append" style="cursor: pointer;" onclick="MostrarOcultarSenha('novaSenha', this)">
                                                            <span class="input-group-text">
                                                                <i class="fas fa-eye"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label>Repetir senha</label>
                                                    <div class="input-group">
                                                        <input type="password" class="form-control obg" placeholder="Digite aqui..." name="repSenha" id="repSenha">
                                                        <div class="input-group-append" style="cursor: pointer;" onclick="MostrarOcultarSenha('repSenha', this)">
                                                            <span class="input-group-text">
                                                                <i class="fas fa-eye"></i>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <button type="button" onclick="MudarSenha()" class="btn btn-success" name="btnGravar">Gravar nova senha</button>
                                    </form>

                                </div>

                            </div>
                        </section>

                    </div>
                </div>
            </section>
        </div>
    </div>
    <footer>
        <?php include_once PATH . 'template/_includes/_footer.php' ?>
    </footer>

    <script src="../../Resource/ajax/usuario_ajax.js"></script>


</body>

</html>