<?php
session_start();
require_once '../classes/User.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $is_pwd = isset($_POST['is_pwd']) ? true : false;
    
    // Validate input
    if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $_SESSION['reg_error'] = "All required fields must be filled out.";
        header('Location: ../join_us.php');
        exit;
    }
    
    if ($password !== $confirm_password) {
        $_SESSION['reg_error'] = "Passwords do not match.";
        header('Location: ../join_us.php');
        exit;
    }
    
    // Initialize User class
    $user = new User();
    
    // Set user properties
    $user->first_name = $first_name;
    $user->last_name = $last_name;
    $user->email = $email;
    $user->phone = $phone;
    $user->password = $password;
    $user->is_pwd = $is_pwd;
    $user->role = 'user'; // Default role
    
    try {
        // Create new user
        if ($user->create()) {
            $_SESSION['reg_success'] = "Registration successful! You can now login.";
            header('Location: ../join_us.php');
            exit;
        } else {
            $_SESSION['reg_error'] = "Registration failed. Please try again.";
            header('Location: ../join_us.php');
            exit;
        }
    } catch (Exception $e) {
        $_SESSION['reg_error'] = "Registration failed: " . $e->getMessage();
        header('Location: ../join_us.php');
        exit;
    }
}

// If not POST request, redirect to register page
header('Location: ../join_us.php');
exit;
?>