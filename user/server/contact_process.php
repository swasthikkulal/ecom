<?php
include "../../config.php";
$admin = new Admin();
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Simple validation
    if(empty($name) || empty($email) || empty($subject) || empty($message)) {
        header('location: ../contact.php?error=Please fill all fields');
        exit;
    }
    
    
    // Save to database
    $st = $admin->cud("INSERT INTO `contacts` (`name`, `email`, `subject`, `message`) 
                      VALUES ('$name', '$email', '$subject', '$message')", "inserted");
    
    if($st) {
        header('location: ../contact.php?message=Thank you! We will contact you soon.');
    } else {
        header('location: ../contact.php?error=Error sending message');
    }
} else {
    header('location: ../contact.php');
}
?>