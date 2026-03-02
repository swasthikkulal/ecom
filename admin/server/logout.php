<?php
include "../../config.php";
$admin = new Admin();

// session_start();
unset($_SESSION['admin_id']);
unset($_SESSION['admin_name']);
session_destroy();
echo "<script>alert('Logout');window.location.href='../login.php';</script>";
?>