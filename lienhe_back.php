<?php
// File: lienhe_back.php - Xử lý form liên hệ
session_start();
require_once 'model/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sendcontact'])) {
    // Lấy dữ liệu từ form
    $namect = trim($_POST['contact-name'] ?? '');
    $emailct = trim($_POST['contact-email'] ?? '');
    $subject = trim($_POST['contact-subject'] ?? '');
    $contentct = trim($_POST['contact-content'] ?? '');
    
    // Validate dữ liệu
    $errors = [];
    
    if (empty($namect)) {
        $errors[] = "Vui lòng nhập họ tên";
    }
    
    if (empty($emailct) || !filter_var($emailct, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Vui lòng nhập email hợp lệ";
    }
    
    if (empty($subject)) {
        $errors[] = "Vui lòng nhập tiêu đề";
    }
    
    if (empty($contentct)) {
        $errors[] = "Vui lòng nhập nội dung";
    }
    
    // Nếu có lỗi
    if (!empty($errors)) {
        $_SESSION['contact_errors'] = $errors;
        header("Location: lienhe.php?cf=validation_error");
        exit();
    }
    
    try {
        // Sử dụng PDO Prepared Statement
        $sql = "INSERT INTO contacts(name, email, title, contents, created) 
                VALUES(:name, :email, :title, :contents, NOW())";
        
        $stmt = $conn->prepare($sql);
        
        // Bind parameters
        $stmt->bindParam(':name', $namect, PDO::PARAM_STR);
        $stmt->bindParam(':email', $emailct, PDO::PARAM_STR);
        $stmt->bindParam(':title', $subject, PDO::PARAM_STR);
        $stmt->bindParam(':contents', $contentct, PDO::PARAM_STR);
        
        // Execute query
        $result = $stmt->execute();
        
        if ($result) {
            // Gửi email thông báo (nếu cần)
            // sendContactEmail($namect, $emailct, $subject, $contentct);
            
            // Chuyển hướng với thông báo thành công
            header("Location: lienhe.php?cs=success");
            exit();
        } else {
            header("Location: lienhe.php?cf=failed");
            exit();
        }
        
    } catch (PDOException $e) {
        // Log lỗi (trong môi trường production)
        error_log("Contact form error: " . $e->getMessage());
        
        // Hiển thị thông báo lỗi an toàn
        header("Location: lienhe.php?cf=database_error");
        exit();
    }
} else {
    // Nếu không phải POST request, quay về trang liên hệ
    header("Location: lienhe.php");
    exit();
}

// Hàm gửi email (tùy chọn)
function sendContactEmail($name, $email, $subject, $content) {
    $to = "admin@mylishop.com"; // Email admin
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    $message = "<h3>Thông tin liên hệ mới</h3>";
    $message .= "<p><strong>Họ tên:</strong> $name</p>";
    $message .= "<p><strong>Email:</strong> $email</p>";
    $message .= "<p><strong>Tiêu đề:</strong> $subject</p>";
    $message .= "<p><strong>Nội dung:</strong></p>";
    $message .= "<p>" . nl2br(htmlspecialchars($content)) . "</p>";
    
    mail($to, "Liên hệ từ website: " . $subject, $message, $headers);
}
?>