<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <?php include_once PATH . 'Template/_includes/_head.php' ?>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo mb-4">
            <b>Gestão clínica</b><br>
        </div>

        <div class="card">
            <div class="card-body login-card-body p-4">
                <p class="login-box-msg">
                    <b>Esqueceu sua senha?</b><br>
                    <small>Digite seu e-mail cadastrado e enviaremos um link para você criar uma nova.</small>
                </p>

                <!-- Adicione a rota correta no action ou mantenha o JS lidando com isso -->
                <form id="formREC">
                    <div class="input-group mb-4 shadow-sm">
                        <input name="email_recuperacao" id="email_recuperacao" type="email" class="form-control obg" placeholder="Seu e-mail completo">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-envelope"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <!-- Se for usar AJAX, troque o type para button e chame a função -->
                            <button type="button" name="btn_recuperar" onclick="SolicitarRecuperacao('formREC')" class="btn btn-primary btn-block shadow">
                                <i class="fas fa-paper-plane mr-2"></i> Enviar Link
                            </button>
                        </div>
                    </div>
                </form>

                <a href="login.php" class="link-voltar"><i class="fas fa-arrow-left mr-1"></i> Voltar ao Login</a>
            </div>
        </div>
    </div>

    <?php
    include_once PATH . 'Template/_includes/_scripts.php';
    include_once PATH . 'Template/_includes/_msg.php';
    ?>

    <script src="../../Resource/ajax/usuario_ajax.js"></script>

</body>

</html>