<?php
include "../config.php";
if(!isset($_SESSION['admin_id'])){
    header('location: login.php');
    exit;
}
$admin = new Admin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DASHMIN - Bootstrap Admin Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
      <?php include 'component/sidebar.php';?>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
      <?php include 'component/navbar.php';?>
            <!-- Navbar End -->
    <h2>Add Product</h2>

    <!-- <form method="post" action="server/createProduct.php" enctype="multipart/form-data">
        <label>Product Name:</label><br>
        <input type="text" name="product" required><br><br>

        <label>Category:</label><br>
       
            <select name="category" >
                <?php 
            $st = $admin->ret("select * from `category`");
            while($smtp = $st->fetch(PDO::FETCH_ASSOC)){?>

            <option value="<?php echo $smtp['u_id']?>"><?php echo $smtp['u_name']?></option>
            <?php }?>
        </select>

         <label>availability:</label><br>
        <input type="text" name="isAvailable" required><br><br>

        <label>Product Image:</label><br>
        <input type="file" name="product_image" accept="image/*" required><br><br>

        <input type="submit" name="submit" value="Add Product">
    </form> -->
<form method="post" action="server/createProduct.php" enctype="multipart/form-data" 
style="
    width: 420px;
    margin: 40px auto;
    background: #f8f9fa;
    border-radius: 12px;
    padding: 25px 30px;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
    font-family: 'Poppins', sans-serif;
">
    <h2 style="text-align:center; color:#333; margin-bottom:20px;">Add Product</h2>

    <!-- Product Name -->
    <label style="font-weight:600;">Product Name:</label><br>
    <input type="text" name="product" required 
        style="width:100%; padding:8px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;"><br>

    <!-- Category -->
    <label style="font-weight:600;">Category:</label><br>
    <select name="category" required
        style="width:100%; padding:8px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;">
        <?php 
        $st = $admin->ret("SELECT * FROM `category`");
        while($smtp = $st->fetch(PDO::FETCH_ASSOC)){ ?>
            <option value="<?php echo $smtp['u_id']?>"><?php echo $smtp['u_name']?></option>
        <?php } ?>
    </select><br>

    <!-- Availability -->
    <!-- <label style="font-weight:600;">Availability:</label><br>
    <select name="isAvailable" required 
        style="width:100%; padding:8px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;">
        <option value="yes">Available</option>
        <option value="no">Out of Stock</option>
    </select><br> -->

    <!-- Price -->
    <label style="font-weight:600;">Price (₹):</label><br>
    <input type="number" name="price" min="1" required 
        style="width:100%; padding:8px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;"><br>

    <!-- Description -->
    <label style="font-weight:600;">Description:</label><br>
    <textarea name="description" rows="3" required 
        style="width:100%; padding:8px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px; resize:none;"></textarea><br>

    <!-- Stock -->
    <label style="font-weight:600;">Stock Quantity:</label><br>
    <input type="number" name="stock" min="0" required 
        style="width:100%; padding:8px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;"><br>

    <!-- Date -->
    <label style="font-weight:600;">Date Added:</label><br>
    <input type="date" name="createdAt" required 
        style="width:100%; padding:8px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;"><br>

    <!-- Image -->
    <label style="font-weight:600;">Product Image:</label><br>
    <input type="file" name="product_image" accept="image/*" required 
        style="width:100%; margin-top:5px; margin-bottom:20px;"><br>

    <!-- Submit -->
    <input type="submit" name="submit" value="Add Product"
        style="width:100%; background:#007bff; color:white; border:none; padding:10px; border-radius:6px; font-size:16px; cursor:pointer; transition:0.3s;">
</form>


<script>
    document.querySelector('input[type="submit"]').addEventListener('mouseover', function(){
        this.style.background = '#0056b3';
    });
    document.querySelector('input[type="submit"]').addEventListener('mouseout', function(){
        this.style.background = '#007bff';
    });
</script>


            <!-- Footer Start -->
<?php include 'component/footer.php';?>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>