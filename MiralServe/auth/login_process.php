<?php
session_start();
require_once '../classes/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $_SESSION['login_error'] = "All fields are required.";
        header('Location: ../join_us.php');
        exit;
    }
    
    // Initialize User class
    $user = new User();
    
    try {
        // Attempt login
        $user_data = $user->login($email, $password);
        
        if ($user_data) {
            // Set session variables
            $_SESSION['user_id'] = $user_data['id'];
            $_SESSION['first_name'] = $user_data['first_name'];
            $_SESSION['last_name'] = $user_data['last_name'];
            $_SESSION['email'] = $user_data['email'];
            $_SESSION['role'] = $user_data['role'];
            $_SESSION['is_pwd'] = $user_data['is_pwd'];
            
            // Redirect based on role
            if ($user_data['role'] === 'admin') {
                header('Location: ../admin/index.php');
            } else {
                header('Location: ../user/index.php');
            }
            exit;
        } else {
            $_SESSION['login_error'] = "Invalid email or password.";
            header('Location: ../join_us.php');
            exit;
        }
    } catch (Exception $e) {
        $_SESSION['login_error'] = "Login failed: " . $e->getMessage();
        header('Location: ../join_us.php');
        exit;
    }
}

// If not POST request, redirect to login page
header('Location: ../join_us.php');
exit;
?>