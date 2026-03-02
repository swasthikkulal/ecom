<?php
include "../config.php";
$admin =  new Admin();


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







  
 <!-- <form method="post" action="server/productUpdate.php" enctype="multipart/form-data">
        <?php
        $id = $_GET['id'];
        $ab = $admin->ret("select * from `product` where `p_id`='$id'");
        $cd = $ab->fetch(PDO::FETCH_ASSOC);
        ?>
        <label>Product Name:</label><br>
        <input type="text" name="product" value="<?php echo $cd['p_name']?>" ><br><br>

        <label>Category:</label><br>
       
            <select name="category" >
                <?php 
            $st = $admin->ret("select * from `category`");
            while($smtp = $st->fetch(PDO::FETCH_ASSOC)){?>

            <option value="<?php echo $smtp['u_id']?>"><?php echo $smtp['u_name']?></option>
            <?php }?>
        </select>
       
        <label>Product Image:</label><br>
        <input type="file" name="product_image" accept="image/*"  ><br><br>
  <input type="hidden" name="id" value="<?php echo $cd['p_id']?>" >
        <input type="submit" name="submit" value="Add Product">
    </form> -->

    <div class="container-fluid pt-4 px-4">
    <!-- <div class="row g-4">
        <div class="col-sm-12 col-xl-6">
            <div class="bg-light rounded h-100 p-4">
                <h6 class="mb-4">Update Product</h6>
                <?php
                $id = $_GET['id'];
                $ab = $admin->ret("SELECT * FROM `product` WHERE `p_id`='$id'");
                $cd = $ab->fetch(PDO::FETCH_ASSOC);
                ?>
                <form method="post" action="server/productUpdate.php" enctype="multipart/form-data">
                  
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="product" value="<?php echo $cd['p_name']; ?>" class="form-control" required>
                    </div>

                 
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select" required>
                            <?php 
                            $st = $admin->ret("SELECT * FROM `category`");
                            while($smtp = $st->fetch(PDO::FETCH_ASSOC)){ 
                                $selected = ($smtp['u_id'] == $cd['p_category']) ? 'selected' : '';
                                echo "<option value='{$smtp['u_id']}' $selected>{$smtp['u_name']}</option>";
                            } 
                            ?>
                        </select>
                    </div>

                   
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <input class="form-control" type="file" name="product_image" accept="image/*">
                       
                    </div>

               
                    <input type="hidden" name="id" value="<?php echo $cd['p_id']; ?>">

             
                    <button type="submit" name="submit" class="btn btn-primary w-100">Update Product</button>
                </form>
            </div>
        </div>
    </div> -->

    <div class="row g-4">
    <div class="col-sm-12 col-xl-6">
        <div class="bg-light rounded h-100 p-4">
            <h6 class="mb-4">Update Product</h6>
            <?php
            $id = $_GET['id'];
            $ab = $admin->ret("SELECT * FROM `product` WHERE `p_id`='$id'");
            $cd = $ab->fetch(PDO::FETCH_ASSOC);
            ?>
            <form method="post" action="server/productUpdate.php" enctype="multipart/form-data">
              
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="product" value="<?php echo $cd['p_name']; ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select" required>
                        <?php 
                        $st = $admin->ret("SELECT * FROM `category`");
                        while($smtp = $st->fetch(PDO::FETCH_ASSOC)){ 
                            $selected = ($smtp['u_id'] == $cd['p_category']) ? 'selected' : '';
                            echo "<option value='{$smtp['u_id']}' $selected>{$smtp['u_name']}</option>";
                        } 
                        ?>
                    </select>
                </div>

                <!-- NEW FIELDS -->
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="number" name="price" value="<?php echo $cd['p_price']; ?>" class="form-control" step="0.01" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" name="stock" value="<?php echo $cd['p_stock']; ?>" class="form-control" required>
                </div>

                <!-- <div class="mb-3">
                    <label class="form-label">Available</label>
                    <select name="isAvailable" required 
        style="width:100%; padding:8px; margin-top:5px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px;">
        <option value="yes">Available</option>
        <option value="no">Out of Stock</option>
    </select>
                </div> -->

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?php echo $cd['p_description']; ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Created At</label>
                    <input type="datetime-local" name="createdAt" value="<?php echo date('Y-m-d\TH:i', strtotime($cd['p_createdAt'])); ?>" class="form-control">
                </div>
                <!-- END NEW FIELDS -->

                <div class="mb-3">
                    <label class="form-label">Product Image</label>
                    <input class="form-control" type="file" name="product_image" accept="image/*">
                    <small class="text-muted">Current: <?php echo $cd['p_image']; ?></small>
                </div>

                <input type="hidden" name="id" value="<?php echo $cd['p_id']; ?>">

                <button type="submit" name="submit" class="btn btn-primary w-100">Update Product</button>
            </form>
        </div>
    </div>
</div>
</div>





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
        
      
      