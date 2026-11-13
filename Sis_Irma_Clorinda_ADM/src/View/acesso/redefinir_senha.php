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
                    <b>Criar Nova Senha</b><br>
                    <small>Digite e confirme a sua nova senha de acesso.</small>
                </p>

                <form id="formRedefinirSenha">
                    <!-- Campo: Nova Senha -->
                    <div class="input-group mb-4 shadow-sm">
                        <input id="nova_senha" name="nova_senha" id="nova_senha" type="password" class="form-control obg" placeholder="Nova senha">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Campo: Confirmar Nova Senha -->
                    <div class="input-group mb-4 shadow-sm">
                        <input id="rep_nova_senha" name="rep_nova_senha" id="rep_nova_senha" type="password" class="form-control obg" placeholder="Repita a nova senha">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock"></span>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <button type="button" id="btn_salvar_senha" name="btn_salvar_senha" onclick="RedefinirSenha('formRedefinirSenha')" class="btn btn-primary btn-block shadow">
                                <i class="fas fa-save mr-2"></i> Salvar Nova Senha
                            </button>
                        </div>
                    </div>
                </form>

                <a href="login.php" class="link-voltar mt-3 d-block text-center">
                    <i class="fas fa-arrow-left mr-1"></i> Voltar ao Login
                </a>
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