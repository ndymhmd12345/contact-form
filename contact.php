<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require __DIR__ . '/src/PHPMailer.php';
require __DIR__ . '/src/SMTP.php';
require __DIR__ . '/src/Exception.php';
header('Content-Type: application/json'); // JSON response
ob_start();
$response = [];
if (isset($_SERVER["REQUEST_METHOD"]) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'ibrahimmohamedeg.net@gmail.com';
        $mail->Password = 'yoltypjqgsffsuri'; // App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom('ibrahimmohamedeg.net@gmail.com', 'صفحة التواصل');
        $mail->addReplyTo($email, $name);
        $mail->addAddress('ibrahimmohamedeg.net@gmail.com');
        $mail->isHTML(false);
        $mail->Subject = 'رسالة من صفحة التواصل';
        $mail->Body    = "الاسم: $name\nالبريد: $email\nالرسالة:\n$message";
        // Debug output
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = function($str, $level) use (&$response) {
            $response['debug'][] = trim($str);
        };
        $mail->send();
        $response['success'] = true;
        $response['message'] = "تم إرسال الرسالة بنجاح ✅";
    } catch (Exception $e) {
        $response['success'] = false;
        $response['message'] = "حدث خطأ أثناء الإرسال: {$mail->ErrorInfo}";
    }
}
echo json_encode($response);
?>
