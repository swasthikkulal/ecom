<?php
include "../../config.php";
$admin = new Admin();
$id = $_GET['id'];

$st = $admin->cud("delete from `category` where `u_id`='$id'", "deleted");
if ($st) {
   echo "<script>
   alert('success');
   window.location.href = '../categoryTable.php';
   </script>; ";
}else{
    echo "error found";
}

?>
