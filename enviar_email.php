<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

function enviarEmailRecuperacao($destinatario, $token) {
    $mail = new PHPMailer(true);

    try {
        // Configurações do SMTP do Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'lojaalpha.recuperacao@gmail.com'; // ou substitua pelo seu email de recuperação
        $mail->Password   = 'qsnnqfvjujlmzall'; // lembrar de adicionar a senha nesse carai
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // TLS
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        // Remetente e Destinatário
        $mail->setFrom('lojaalpha.recuperacao@gmail.com', 'Loja Alpha');
        $mail->addAddress($destinatario);

        // Conteúdo
        $mail->isHTML(true);
        $mail->Subject = 'Recuperacao de Senha - Loja Alpha';
        $mail->Body = "
            <<div style='background-color: #0a0a0a; padding: 50px 20px; font-family: Arial, Helvetica, sans-serif;'>
                <div style='max-width: 600px; margin: 0 auto; background-color: #141414; border: 1px solid #262626; border-top: 4px solid #e50914; border-radius: 12px; padding: 40px; text-align: center;'>
                    
                    <!-- Logo / Nome -->
                    <h1 style='color: #ffffff; font-family: Arial, sans-serif; font-size: 28px; font-weight: bold; letter-spacing: 8px; margin: 0 0 30px 0;'>
                        ALPHA
                    </h1>

                    <h2 style='color: #e50914; font-size: 22px; font-weight: bold; margin: 0 0 20px 0; text-transform: uppercase; letter-spacing: 2px;'>
                        Recuperação de Senha
                    </h2>

                    <p style='color: #a3a3a3; font-size: 16px; line-height: 1.6; margin: 0 0 30px 0;'>
                        Olá! Recebemos um pedido de recuperação de senha para a sua conta na Loja Alpha.
                    </p>

                    <!-- Bloco do Código -->
                    <div style='background-color: #1a1a1a; border: 1px solid #333333; border-radius: 10px; padding: 25px; margin: 0 0 30px 0;'>
                        <p style='color: #a3a3a3; font-size: 12px; text-transform: uppercase; letter-spacing: 2px; margin: 0 0 15px 0;'>
                            Seu código de verificação
                        </p>
                        <span style='color: #e50914; font-size: 40px; font-weight: bold; letter-spacing: 8px; font-family: monospace;'>
                            $token
                        </span>
                    </div>

                    <p style='color: #a3a3a3; font-size: 15px; margin: 0 0 30px 0;'>
                        Insira este código no site para criar uma nova senha.
                    </p>

                    <hr style='border: 0; border-top: 1px solid #262626; margin: 30px 0;'>

                    <p style='color: #6e6e6e; font-size: 12px; margin: 0 0 10px 0;'>
                        Se você não solicitou a recuperação, ignore este e-mail.
                    </p>
                    <p style='color: #6e6e6e; font-size: 12px; margin: 0;'>
                        Alpha © " . date('Y') . " - Projeto Integrador
                    </p>
                </div>
            </div>
        ";
        
        $mail->AltBody = "Ola! Seu codigo de recuperacao e: $token. Insira no site para criar uma nova senha.";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log('Erro PHPMailer: ' . $mail->ErrorInfo);  
        echo 'Falha no envio. Consulte o log do PHP.'; 
    }
}
?>