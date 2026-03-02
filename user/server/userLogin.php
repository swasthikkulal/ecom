<?php
include "../../config.php";
$admin = new Admin();

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

  
    $st = $admin->ret("SELECT * FROM `users` WHERE `user_email`='$email' AND `user_password`='$password'");
    $data = $st->fetch(PDO::FETCH_ASSOC);
    

    if ($st->rowCount() > 0) {
       
        $_SESSION['id'] = $data['user_id']; 
        $_SESSION['name'] = $data['user_name'];

        echo "<script>
        alert('Login successful');
        window.location.href='../index.php';
        </script>";
    } else {
        echo "<script>
        alert('Invalid email or password');
        window.location.href='../login.php';
        </script>";
    }
}
?>
