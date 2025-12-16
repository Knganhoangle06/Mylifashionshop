<?php
    session_start();
    error_reporting(E_ALL ^ E_DEPRECATED);
    require_once '../model/connect.php';

    if (isset($_POST['submit']))
    {
        if (isset($_POST['fullname'])) {
            $fullname = $_POST['fullname'];
        }

        if (isset($_POST['username'])) {
            $username = $_POST['username'];
        }

        if (isset($_POST['password'])) {
            $password = $_POST['password'];
        }

        if (isset($_POST['email'])) {
            $email = $_POST['email'];
        }

        if (isset($_POST['address'])) {
            $address = $_POST['address'];
        }

        if (isset($_POST['phone'])) {
            $phone = $_POST['phone'];
        }

        $sql = "INSERT INTO users (fullname, username, password, email, phone, address, role)
                VALUES (:fullname, :username, md5(:password), :email, :phone, :address, 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bindValue(':fullname', $fullname);
        $stmt->bindValue(':username', $username);
        $stmt->bindValue(':password', $password);
        $stmt->bindValue(':email', $email);
        $stmt->bindValue(':phone', $phone);
        $stmt->bindValue(':address', $address);
        $res = $stmt->execute();
        
        if ($res) 
        {
            header("location:login.php?rs=success");
            exit();
        }
        else 
        {
            header("location:login.php?rf=fail");
            exit();
        }
    }
?>