<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/PHPMailer-master/src/Exception.php';
require_once __DIR__ . '/PHPMailer-master/src/PHPMailer.php';
require_once __DIR__ . '/PHPMailer-master/src/SMTP.php';

function sendRegistrationEmail($toEmail, $toName, $username) {
    $mail = new PHPMailer(true);
    
    try {
        // Cấu hình SMTP Gmail
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ngan.hoang27@student.passerellesnumeriques.org';// Email của bạn
        $mail->Password   = 'clqr avxn jbhb cdyo';     // App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // Dùng SSL/TLS
        $mail->Port       = 465;// Port cho SSL
        
        // Bật debug nếu cần
        // $mail->SMTPDebug = 2; 
        
        // Người gửi/nhận - SỬA DÒNG NÀY!
        $mail->setFrom('ngan.hoang27@student.passerellesnumeriques.org', 'LilyFashionShop');
        $mail->addAddress($toEmail, $toName);
        $mail->addReplyTo('ngan.hoang27@student.passerellesnumeriques.org', 'Bộ phận hỗ trợ');
        
        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = 'Đăng ký tài khoản thành công - Lily Fashion Shop';
        
        $emailBody = "
            <h2>Chào mừng $toName đến với Lily Fashion Shop!</h2>
            <p>Cảm ơn bạn đã đăng ký tài khoản.</p>
            <p><strong>Thông tin tài khoản:</strong></p>
            <ul>
                <li>Tên đăng nhập: $username</li>
                <li>Email: $toEmail</li>
                <li>Ngày đăng ký: " . date('d/m/Y') . "</li>
            </ul>
            <p>Vui lòng <a href='http://localhost/DEMOPROJECT/user/login.php'>đăng nhập</a> để bắt đầu mua sắm.</p>
            <hr>
            <p><em>Đây là email tự động, vui lòng không trả lời.</em></p>
        ";
        
        $mail->Body = $emailBody;
        
        // Gửi email
        if ($mail->send()) {
            return ['success' => true, 'message' => 'Email đã gửi thành công!'];
        } else {
            return ['success' => false, 'message' => 'Lỗi gửi email: ' . $mail->ErrorInfo];
        }
        
    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Lỗi: ' . $e->getMessage()];
    }
}