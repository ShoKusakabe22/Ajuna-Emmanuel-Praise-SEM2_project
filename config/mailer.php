<?php
/**
 * Vitora Holdings - Email Notification Helper (PHPMailer + Composer Autoload)
 * Sends contact inquiry notifications to Admin via PHPMailer SMTP,
 * with graceful local audit logging when SMTP credentials are not configured.
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}

function sendContactNotification($name, $email, $phone, $subject, $service, $message) {
    $adminEmail = ADMIN_EMAIL;
    $emailSubject = "[New Inquiry - Vitora Holdings] " . $subject;

    // Clean HTML Body
    $htmlBody = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='utf-8'>
        <style>
            body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
            .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 4px solid #C8973A; }
            .header { background: #0D1B2A; color: #ffffff; padding: 25px; text-align: center; }
            .header h1 { margin: 0; font-size: 20px; font-weight: 600; letter-spacing: 1px; color: #C8973A; }
            .content { padding: 30px; }
            .field-row { margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
            .field-label { font-size: 12px; text-transform: uppercase; color: #777; font-weight: bold; }
            .field-value { font-size: 15px; color: #111; margin-top: 4px; }
            .message-box { background: #fafafa; border-left: 3px solid #C8973A; padding: 15px; margin-top: 15px; border-radius: 4px; line-height: 1.6; }
            .footer { background: #f0f2f5; text-align: center; padding: 15px; font-size: 12px; color: #888; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>VITORA HOLDINGS</h1>
                <p style='margin: 5px 0 0; color: #ddd; font-size: 13px;'>Dynamic Website Contact Submission</p>
            </div>
            <div class='content'>
                <h3 style='margin-top:0; color:#0D1B2A;'>New Inquiry Received</h3>
                <div class='field-row'>
                    <div class='field-label'>Sender Name</div>
                    <div class='field-value'>" . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</div>
                </div>
                <div class='field-row'>
                    <div class='field-label'>Email Address</div>
                    <div class='field-value'><a href='mailto:" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</a></div>
                </div>
                <div class='field-row'>
                    <div class='field-label'>Phone Number</div>
                    <div class='field-value'>" . (!empty($phone) ? htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') : "Not Provided") . "</div>
                </div>
                <div class='field-row'>
                    <div class='field-label'>Service Interest</div>
                    <div class='field-value'>" . htmlspecialchars($service, ENT_QUOTES, 'UTF-8') . "</div>
                </div>
                <div class='field-row'>
                    <div class='field-label'>Subject</div>
                    <div class='field-value'>" . htmlspecialchars($subject, ENT_QUOTES, 'UTF-8') . "</div>
                </div>
                <div class='field-row' style='border:none;'>
                    <div class='field-label'>Inquiry Message</div>
                    <div class='message-box'>" . nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')) . "</div>
                </div>
            </div>
            <div class='footer'>
                This notification was automatically triggered by the Vitora Holdings Dynamic Web Platform.<br>
                Database record logged at: " . date('Y-m-d H:i:s') . "
            </div>
        </div>
    </body>
    </html>
    ";

    $statusText = "Logged locally (SMTP_ENABLED=false demo mode)";

    if (defined('SMTP_ENABLED') && SMTP_ENABLED && class_exists(PHPMailer::class)) {
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = (SMTP_PORT == 465) ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = SMTP_PORT;

            $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
            $mail->addAddress($adminEmail, 'Vitora Advisory Admin');
            $mail->addReplyTo($email, $name);

            $mail->isHTML(true);
            $mail->Subject = $emailSubject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = "New inquiry from $name ($email)\nService: $service\nSubject: $subject\n\n$message";

            $mail->send();
            $statusText = "Sent via PHPMailer SMTP (" . SMTP_HOST . ")";
        } catch (Exception $e) {
            error_log("PHPMailer Error: " . $mail->ErrorInfo);
            $statusText = "PHPMailer SMTP failed (" . $mail->ErrorInfo . "); logged locally";
        }
    }

    // Write audit log for local verification & academic demo
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0777, true);
    }

    $logEntry = "[" . date('Y-m-d H:i:s') . "] EMAIL NOTIFICATION\n"
              . "To: $adminEmail\n"
              . "Subject: $emailSubject\n"
              . "From: $name <$email>\n"
              . "Service: $service\n"
              . "Message Preview: " . substr(strip_tags($message), 0, 100) . "\n"
              . "Status: $statusText\n"
              . "------------------------------------------------------------\n";

    @file_put_contents($logDir . '/email_notifications.log', $logEntry, FILE_APPEND);

    return true;
}
