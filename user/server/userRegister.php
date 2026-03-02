<?php
include "../../config.php";
$admin = new Admin();

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

  
    $checkEmail = $admin->ret("SELECT * FROM `users` WHERE `user_email`='$email'");
    $row = $checkEmail->fetch(PDO::FETCH_ASSOC);

    if ($row) {
       
        echo "<script>
        alert('Email already exists');
        window.location.href='../register.php';
        </script>";
    } else {
        $sec_password = password_hash($password, PASSWORD_BCRYPT);
        
        $st = $admin->cud("INSERT INTO `users`(`user_name`, `user_email`, `user_password`) VALUES('$name', '$email', '$password')", "success");

        if ($st) {
            echo "<script>
            alert('Registration successful');
            window.location.href='../login.php';
            </script>";
        } else {
            echo "Failed to register";
        }
    }
}
?>
