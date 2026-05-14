<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once 'app/lib/PHPMailer/Exception.php';
require_once 'app/lib/PHPMailer/PHPMailer.php';
require_once 'app/lib/PHPMailer/SMTP.php';

class MailHelper {
    public static function sendOTP($toEmail, $otp) {
        $config = include 'app/config/mail.php';
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = $config['host'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $config['username'];
            $mail->Password   = $config['password'];
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = $config['port'];
            $mail->CharSet    = 'UTF-8';

            // Add this for local environments to bypass SSL certificate issues
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );

            // Recipients
            $mail->setFrom($config['from_email'], $config['from_name']);
            $mail->addAddress($toEmail);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Mã xác nhận đặt lại mật khẩu';
            $mail->Body    = "Mã xác nhận của bạn là: <b style='font-size: 24px;'>$otp</b><br>Mã này sẽ hết hạn sau 10 phút.";
            $mail->AltBody = "Mã xác nhận của bạn là: $otp. Mã này sẽ hết hạn sau 10 phút.";

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Mail Error: {$mail->ErrorInfo}");
            return false;
        }
    }
}
