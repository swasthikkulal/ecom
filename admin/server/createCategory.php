<?php
include "../../config.php";

$admin = new Admin();

if (isset($_POST['submit'])) {
$name= $_POST['cat_name'];
$description= $_POST['cat_description'];

$st= $admin->cud("INSERT INTO `category`( `u_name`, `u_description`) VALUES ('$name','$description')","success");

if ($st) {
   echo "<script>
   alert('success');
   window.location.href = '../categoryTable.php';
   </script>; ";
}else{
    echo "error found";
}

}
?>