<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Access-Control-Allow-Origin: http://localhost/fyp_ms/');
header('Access-Control-Allow-Methods: POST');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php';

if (empty($_POST)) {
    $_POST = json_decode(file_get_contents('php://input'), true) ? : [];
}

$data = $_POST;

header('Cache-Control: no-transform,public,max-age=300,s-maxage=900');
// treat this as json
header('Content-Type: application/json');

if (isset($data['message'],$data['to'], $data['subject'])) {
    $message = $data['message'];
    $to = $data['to'];
    $subject = $data['subject'];
    if (isset($data['from']) && !empty($data['from'])){
        echo json_encode(sendMail($to,$message,$subject,$data['from']));
        die();
    }
    echo json_encode(sendMail($to,$message,$subject));
    die();
}

function sendMail($to, $message, $subject, $from = 'PAMS', $cc='')
{
    $mail = new PHPMailer(true);
    
    try {
        // Load email config
        $emailConfig = include_once 'config/email.php';
        
        // Server settings
        $mail->isSMTP();
        $mail->Host       = $emailConfig['host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $emailConfig['username'];
        $mail->Password   = $emailConfig['password'];
        $mail->SMTPSecure = ($emailConfig['secure'] == 'ssl') ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $emailConfig['port'];
        $mail->CharSet    = 'UTF-8';

        // Recipients
        $mail->setFrom($emailConfig['from'], $emailConfig['from_name']);
        $mail->addAddress($to);
        
        if(!empty($cc)){
            $mail->addCC($cc);
        }

        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();
        
        return array(
            'sent' => true,
            'details'=> array(
                'to'=>$to,
                'from' => $from,
                'message' => 'Email sent successfully',
                'fromEmail'=> $emailConfig['from']
            )
        );
    } catch (Exception $e) {
        return array(
            'sent' => false,
            'details'=> array(
                'to'=>$to,
                'from' => $from,
                'message' => 'Email failed: ' . $mail->ErrorInfo,
                'fromEmail'=> $emailConfig['from'] ?? 'support@pams.com'
            )
        );
    }
}
