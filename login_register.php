<?php
session_start();
require_once 'config.php';


if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $_SESSION['register_error'] = 'All fields are required';
        $_SESSION['active_form'] = 'register';
        header("Location: index.php");
        exit();
    }
    
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();
    
    if ($checkStmt->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered';
        $_SESSION['active_form'] = 'register';
        $checkStmt->close();
    } else {
        $checkStmt->close();
        
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $insertStmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $insertStmt->bind_param("ssss", $name, $email, $hashed_password, $role);
        
        if ($insertStmt->execute()) {
            $_SESSION['register_error'] = 'Registration successful! Please login.';
            $_SESSION['active_form'] = 'login';
        } else {
            $_SESSION['register_error'] = 'Registration failed. Try again.';
            $_SESSION['active_form'] = 'register';
        }
        $insertStmt->close();
    }
    
    header("Location: index.php");
    exit();
}


if (isset($_POST['login'])) {
    $name = trim($_POST['name']);  
    $password = $_POST['password'];
    
    if (empty($name) || empty($password)) {
        $_SESSION['login_error'] = 'Please enter username and password';
        $_SESSION['active_form'] = 'login';
        header("Location: index.php");
        exit();
    }
    
    
    $stmt = $conn->prepare("SELECT * FROM users WHERE name = ?");
    $stmt->bind_param("s", $name);  
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            switch ($user['role']) {
                case 'admin':
                    header("Location: admin_page.php");
                    break;
                case 'organiser':
                    header("Location: organiser_page.php");
                    break;
                case 'auditor':  // NEW
                    header("Location: auditor_page.php");
                    break;
                case 'member':
                default:
                    header("Location: member_page.php");
                    break;
            }
            exit();
        } else {
            $_SESSION['login_error'] = 'Incorrect password';
        }
    } else {
        $_SESSION['login_error'] = 'Username not found';  
    }
    
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}
?>