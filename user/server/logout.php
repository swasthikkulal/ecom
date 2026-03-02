<?php
include "../../config.php";
$admin = new Admin();

// session_start();
unset($_SESSION['id']);
unset($_SESSION['name']);
session_destroy();
echo "<script>alert('Logout');window.location.href='../index.php';</script>";
?>