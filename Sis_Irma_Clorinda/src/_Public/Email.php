<?php
namespace Src\_Public;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Se o autoload do vendor não estiver global, inclua aqui o caminho relativo correto:
// require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

class Email {

    public static function EnviarEmailRecuperacao($emailDestino, $nomeDestino, $token) {
        $mail = new PHPMailer(true);

        try {
            // 1. Configurações do Servidor
            $mail->isSMTP();
            $mail->Host       = 'sandbox.smtp.mailtrap.io'; 
            $mail->SMTPAuth   = true;
            $mail->Port       = 2525;
            $mail->Username   = '7791f27b388fbd'; // Copie do Mailtrap
            $mail->Password   = 'a23a3b23438e33';    // Copie do Mailtrap
            $mail->CharSet    = 'UTF-8';

            // 2. Remetente e Destinatário
            $mail->setFrom('suporte@sua.clinica.com.br', 'Gestão Clínica');
            $mail->addAddress($emailDestino, $nomeDestino);

            // 3. Conteúdo
            $mail->isHTML(true);
            $mail->Subject = 'Recuperação de Senha - Gestão Clínica';

            // URL apontando para a tela de redefinição de senha
            $link = "http://localhost/Sis_Irma_Clorinda_ADM/src/View/acesso/redefinir_senha.php?token=" . $token;

            $mail->Body = "
                <div style='font-family: Arial, sans-serif; padding: 20px; color: #333;'>
                    <h2>Olá, {$nomeDestino}!</h2>
                    <p>Recebemos uma solicitação para redefinir a senha da sua conta.</p>
                    <p>Para prosseguir e cadastrar uma nova senha, clique no botão abaixo:</p>
                    <p style='margin: 20px 0;'>
                        <a href='{$link}' style='background-color: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Redefinir Minha Senha</a>
                    </p>
                    <p><small>* Este link é válido por <strong>1 hora</strong>. Se não solicitou, ignore esta mensagem.</small></p>
                </div>
            ";

            $mail->send();
            return true;

        } catch (Exception $e) {
            // Para depuração: error_log($mail->ErrorInfo);
            return "Erro SMTP: " . $mail->ErrorInfo;
        }
    }
}