<?php
require_once 'config.php';

function registerUser($username, $email, $password, $full_name) {
    global $pdo;
    
    // Check if username already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() > 0) {
        return ['success' => false, 'message' => 'Username already exists'];
    }
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        return ['success' => false, 'message' => 'Email already exists'];
    }
    
    // Validate password strength
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters long'];
    }
    
    try {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, user_type, status, created_at) VALUES (?, ?, ?, ?, 'user', 'active', NOW())");
        $stmt->execute([$username, $email, $hashedPassword, $full_name]);
        
        return ['success' => true, 'message' => 'Registration successful! You can now login.'];
        
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

// Handle registration form submission
if ($_POST && isset($_POST['action']) && $_POST['action'] === 'register') {
    $result = registerUser($_POST['username'], $_POST['email'], $_POST['password'], $_POST['full_name']);
    
    // Redirect back to login with result
    session_start();
    $_SESSION['registration_result'] = $result;
    header('Location: login.php?tab=register');
    exit;
}
?>