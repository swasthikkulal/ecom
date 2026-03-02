<?php 
include "../config.php";
$admin = new Admin();

if(!isset($_SESSION['id'])){
    header('location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
    <!-- Mobile Specific Meta -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon-->
    <link rel="shortcut icon" href="img/fav.png">
    <!-- Author Meta -->
    <meta name="author" content="CodePixar">
    <!-- Meta Description -->
    <meta name="description" content="">
    <!-- Meta Keyword -->
    <meta name="keywords" content="">
    <!-- meta character set -->
    <meta charset="UTF-8">
    <!-- Site Title -->
    <title>Karma Shop</title>

    <!--
            CSS
            ============================================= -->
    <link rel="stylesheet" href="css/linearicons.css">
    <link rel="stylesheet" href="css/owl.carousel.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/themify-icons.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/nouislider.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/main.css">
    <style>
        .product_count {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .qty {
            width: 60px;
            text-align: center;
            border: 1px solid #ddd;
            padding: 5px;
        }
        .items-count {
            background: #f8f9fa;
            border: 1px solid #ddd;
            padding: 5px 10px;
            cursor: pointer;
            border-radius: 3px;
        }
        .items-count:hover {
            background: #e9ecef;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
        }
        .delete-btn:hover {
            background: #c82333;
        }
    </style>
</head>

<body>

    <!-- Start Header Area -->
	<header class="header_area sticky-header">
		<div class="main_menu">
		<?php include 'components/navbar.php'?>
		</div>
		<div class="search_input" id="search_input_box">
			<div class="container">
				<form class="d-flex justify-content-between">
					<input type="text" class="form-control" id="search_input" placeholder="Search Here">
					<button type="submit" class="btn"></button>
					<span class="lnr lnr-cross" id="close_search" title="Close Search"></span>
				</form>
			</div>
		</div>
	</header>
	<!-- End Header Area -->

    <!-- Start Banner Area -->
    <section class="banner-area organic-breadcrumb">
        <div class="container">
            <div class="breadcrumb-banner d-flex flex-wrap align-items-center justify-content-end">
                <div class="col-first">
                    <h1>Shopping Cart</h1>
                    <nav class="d-flex align-items-center">
                        <a href="index.php">Home<span class="lnr lnr-arrow-right"></span></a>
                        <a href="category.php">Cart</a>
                    </nav>
                </div>
            </div>
        </div>
    </section>
    <!-- End Banner Area -->

    <!--================Cart Area =================-->
    <section class="cart_area">
        <div class="container">
            <div class="cart_inner">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Product</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Total</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
<?php 
$id = $_SESSION['id'];
$subtotal = 0;

$prQuery = $admin->ret("SELECT `product_id`, `quantity` FROM `cart` WHERE `user_id`='$id'");

$cartItems = [];
while ($row = $prQuery->fetch(PDO::FETCH_ASSOC)) {
    $cartItems[$row['product_id']] = $row['quantity'];
}

if (!empty($cartItems)) {
    $ids = implode(',', array_keys($cartItems));
    $data = $admin->ret("SELECT * FROM `product` WHERE `p_id` IN ($ids)");

    while ($item = $data->fetch(PDO::FETCH_ASSOC)) { 
        $quantity = $cartItems[$item['p_id']];
        $itemTotal = $item['p_price'] * $quantity;
        $subtotal += $itemTotal;
        ?>
        <tr id="cart-item-<?php echo $item['p_id']; ?>">
            <td>
                <div class="media">
                    <div class="d-flex">
                        <img src="../admin/server/<?php echo $item['p_image']?>" width="100" alt="<?php echo $item['p_name']; ?>">
                    </div>
                    <div class="media-body">
                        <p><?php echo $item['p_name']; ?></p>
                    </div>
                </div>
            </td>
            <td>
                <h5>₹<?php echo number_format($item['p_price'], 2); ?></h5>
            </td>
            <td>
                <div class="product_count">
                    <input type="text" name="qty[<?php echo $item['p_id']; ?>]" 
                           id="sst<?php echo $item['p_id']; ?>" maxlength="12" 
                           value="<?php echo $quantity; ?>" title="Quantity:" 
                           class="input-text qty" data-id="<?php echo $item['p_id']; ?>" readonly>
                    <button class="increase items-count" type="button" data-id="<?php echo $item['p_id']; ?>">
                        <i class="lnr lnr-chevron-up"></i>
                    </button>
                    <button class="reduced items-count" type="button" data-id="<?php echo $item['p_id']; ?>">
                        <i class="lnr lnr-chevron-down"></i>
                    </button>
                </div>
            </td>
            <td>
                <h5>₹<?php echo number_format($itemTotal, 2); ?></h5>
            </td>
            <td>
                <button class="delete-btn" onclick="removeFromCart(<?php echo $item['p_id']; ?>)">
                    <i class="fa fa-trash"></i> Remove
                </button>
            </td>
        </tr>
<?php 
    } 
} else {
    echo "<tr><td colspan='5' class='text-center'>Your cart is empty.</td></tr>";
}
?>

                            <tr>
                                <td></td>
                                <td></td>
                                <td>
                                    <h5>Subtotal</h5>
                                </td>
                                <td>
                                    <h5 id="cart-subtotal">₹<?php echo number_format($subtotal, 2); ?></h5>
                                </td>
                                <td></td>
                            </tr>
                          
                            <tr class="out_button_area">
                                <td></td>
                                <td></td>
                                <td></td>
                                <td>
                                    <div class="checkout_btn_inner d-flex align-items-center">
                                        <a class="gray_btn" href="index.php">Continue Shopping</a>
                                        <a class="primary-btn" href="checkout.php">Proceed to checkout</a>
                                    </div>
                                </td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <!--================End Cart Area =================-->

    <!-- start footer Area -->
    <?php include 'components/footer.php'?>
    <!-- End footer Area -->

    <script src="js/vendor/jquery-2.2.4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js" integrity="sha384-b/U6ypiBEHpOf/4+1nzFpr53nxSS+GLCkfwBdFNTxtclqqenISfwAzpKaMNFNmj4" crossorigin="anonymous"></script>
    <script src="js/vendor/bootstrap.min.js"></script>
    <script src="js/jquery.ajaxchimp.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/nouislider.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    
    <script>
    $(document).ready(function() {
        $('.increase, .reduced').click(function() {
            var button = $(this);
            var productId = button.data('id');
            var input = $('#sst' + productId);
            var quantity = parseInt(input.val());

            if (button.hasClass('increase')) {
                quantity++;
            } else if (button.hasClass('reduced') && quantity > 1) {
                quantity--;
            }

            input.val(quantity);

            // Simple AJAX call that works
            $.ajax({
                url: 'server/update_cart.php',
                type: 'POST',
                data: {
                    product_id: productId,
                    quantity: quantity
                },
                success: function(response) {
                    // Reload the page to show updated totals
                    location.reload();
                },
                error: function() {
                    // If error, still reload to show current state
                    location.reload();
                }
            });
        });
    });

    function removeFromCart(productId) {
        if(confirm('Are you sure you want to remove this item from your cart?')) {
            $.ajax({
                url: 'server/delete_cart.php',
                type: 'POST',
                data: {
                    product_id: productId
                },
                success: function(response) {
                    if(response === 'success') {
                        // Remove the item row from table
                        $('#cart-item-' + productId).remove();
                        
                        // Reload page to update totals
                        location.reload();
                    } else {
                        alert('Error removing item from cart.');
                    }
                },
                error: function() {
                    alert('Error removing item from cart.');
                    location.reload();
                }
            });
        }
    }
    </script>
</body>
</html>