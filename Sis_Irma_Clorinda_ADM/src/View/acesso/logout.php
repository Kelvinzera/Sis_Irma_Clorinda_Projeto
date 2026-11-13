<?php
// 1. Destrói a sessão no PHP (caso utilize $_SESSION no servidor)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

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
            <span style="font-size: 1.1rem; color: #6c757d;">Painel do Administrador</span>
        </div>

        <div class="card">
            <div class="card-body login-card-body p-4 text-center">
                <!-- Ícone de sucesso e mensagem de saída -->
                <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                <h5 class="font-weight-bold">Sessão Encerrada</h5>
                <p class="login-box-msg mb-4">Você saiu do sistema com segurança.</p>

                <div class="row">
                    <div class="col-12">
                        <!-- Altere 'login.php' caso sua página inicial de login tenha outro nome (ex: index.php) -->
                        <a href="login.php" class="btn btn-primary btn-block shadow">
                            <i class="fas fa-sign-in-alt mr-2"></i> Fazer Login Novamente
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    include_once PATH . 'Template/_includes/_scripts.php';
    ?>

    <script>
        // 2. Limpa o token armazenado no navegador assim que a página carrega
        localStorage.removeItem('token_usuario');
        
        // Se quiser limpar qualquer outro dado salvo no LocalStorage, descomente a linha abaixo:
        // localStorage.clear();

        // OPCIONAL: Se quiser redirecionar automaticamente para o login após 3 segundos,
        // basta descomentar o bloco abaixo:
        /*
        setTimeout(function() {
            window.location.href = "login.php";
        }, 3000);
        */
    </script>
</body>
</html>