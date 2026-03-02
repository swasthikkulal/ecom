<?php

include "../../config.php";
$admin = new Admin();

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
  
    // Simple admin authentication
    if($username == 'admin' && $password == 'admin123') {
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_name'] = 'Administrator';
        header('location: ../orders.php');
        exit;
    } else {
        $error = "Invalid credentials!";
    }
}
?>