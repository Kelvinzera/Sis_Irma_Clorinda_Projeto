<?php
include_once(dirname(__DIR__, 3) . '/vendor/autoload.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <?php include_once PATH . 'Template/_includes/_head.php' ?>
    <style>
        
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo mb-4">
            <b>Gestão clínica</b><br>
            <span style="font-size: 1.1rem; color: #6c757d;">Painel do Administrador</span>
        </div>

        <div class="card">
            <div class="card-body login-card-body p-4">
                <p class="login-box-msg">Acesse sua conta para continuar</p>

                <form id="formLOG" method="post">
                    <div class="input-group mb-4 shadow-sm">
                        <input id="login_usuario" name="login_usuario" id="login_usuario" class="form-control obg" placeholder="Usuário (CPF)">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-4 shadow-sm">
                        <input id="senha_usuario" name="senha_usuario" id="senha_usuario"  type="password" class="form-control obg" placeholder="Sua senha">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-4">
                        <div class="col-12">
                            <!-- Seu botão original com a regra do RETURN intacta -->
                            <button type="button" name="btn_logar" onclick="Logar('formLOG')" class="btn btn-primary btn-block shadow">
                                <i class="fas fa-sign-in-alt mr-2"></i> Acessar Painel
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Link para a tela de recuperar senha -->
                <a href="recuperar_senha.php" class="link-recuperar">Esqueceu sua senha?</a>
            </div>
        </div>
    </div>

    <?php
    include_once PATH . 'Template/_includes/_scripts.php';
    include_once PATH . 'Template/_includes/_msg.php';
    ?>
    <script src="../../Resource/js/buscar_cep.js"></script>
    <script src="../../Template/mask/jquery.mask.min.js"></script>
    <script src="../../Template/mask/mask.js"></script>
    <script src="../../Resource/ajax/usuario_ajax.js"></script>
</body>
</html>