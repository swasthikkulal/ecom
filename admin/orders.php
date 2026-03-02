<?php
include "../config.php";
if(!isset($_SESSION['admin_id'])){
    header('location: login.php');
    exit;
}
$admin = new Admin();

// Update order status if form is submitted
if(isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    
    // Prevent updating cancelled orders
    $check_order = $admin->ret("SELECT status FROM orders WHERE order_id = '$order_id'");
    if($check_order->rowCount() > 0) {
        $current_status = $check_order->fetch(PDO::FETCH_ASSOC)['status'];
        
        if($current_status == 'cancelled') {
            $error = "Cannot update cancelled orders!";
        } else {
            $st = $admin->cud("UPDATE `orders` SET `status` = '$status' WHERE `order_id` = '$order_id'", "updated");
            
            if($st) {
                $message = "Order status updated successfully!";
            } else {
                $error = "Error updating order status!";
            }
        }
    } else {
        $error = "Order not found!";
    }
}

// Get statistics
$total_orders = $admin->ret("SELECT COUNT(*) as total FROM orders")->fetch(PDO::FETCH_ASSOC)['total'];
$total_revenue = $admin->ret("SELECT SUM(total) as revenue FROM orders WHERE status != 'cancelled'")->fetch(PDO::FETCH_ASSOC)['revenue'];
$cancelled_orders = $admin->ret("SELECT COUNT(*) as cancelled FROM orders WHERE status='cancelled'")->fetch(PDO::FETCH_ASSOC)['cancelled'];
$pending_orders = $admin->ret("SELECT COUNT(*) as pending FROM orders WHERE status='pending'")->fetch(PDO::FETCH_ASSOC)['pending'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Order Management - Admin Panel</title>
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
    
    <style>
        .card-shadow {
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            border: 1px solid #e3e6f0;
            border-radius: 0.5rem;
        }
        .page-header {
            background: gray;
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 15px 15px;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            border-left: 4px solid #4e73df;
            transition: transform 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-card i {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #2c3e50;
        }
        .stat-text {
            color: #6c757d;
            font-weight: 500;
        }
        .table th {
            font-weight: 600;
            color: #4e73df;
            border-bottom: 2px solid #e3e6f0;
            padding: 1rem 0.75rem;
        }
        .table td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
        }
        .order-ref {
            background: gray;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-family: 'Courier New', monospace;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .product-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e3e6f0;
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-confirmed { background: #d1ecf1; color: #0c5460; }
        .status-shipped { background: #d4edda; color: #155724; }
        .status-delivered { background: #c3e6cb; color: #155724; }
        .status-cancelled { background: #f8d7da; color: #721c24; }
        .table-hover tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
        }
        .cancelled-row {
            opacity: 0.7;
            background-color: #f8f9fa;
        }
        .action-form {
            min-width: 180px;
        }
        .customer-info {
            min-width: 200px;
        }
        .address-info {
            min-width: 250px;
            max-width: 300px;
        }
        .empty-state {
            padding: 3rem 1rem;
            text-align: center;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        .form-select:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        .btn-primary {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #3a56c4, #1a3bb8);
        }
        .address-text {
            font-size: 0.875rem;
            line-height: 1.4;
        }
    </style>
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

            <!-- Page Header -->
            <div class="container-fluid page-header">
                <div class="row">
                    <div class="col-12">
                        <div class="container">
                            <h1 class="display-6 mb-2">
                                <i class="fas fa-shopping-cart me-2"></i>Order Management
                            </h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#" class="text-white">Dashboard</a></li>
                                    <li class="breadcrumb-item active text-white-50" aria-current="page">Orders</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="container-fluid">
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-chart-line text-primary"></i>
                            <div class="stat-number"><?php echo number_format($total_revenue ?? 0, 2); ?></div>
                            <div class="stat-text">Total Revenue</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-shopping-cart text-success"></i>
                            <div class="stat-number"><?php echo $total_orders; ?></div>
                            <div class="stat-text">Total Orders</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-clock text-warning"></i>
                            <div class="stat-number"><?php echo $pending_orders; ?></div>
                            <div class="stat-text">Pending Orders</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-times-circle text-danger"></i>
                            <div class="stat-number"><?php echo $cancelled_orders; ?></div>
                            <div class="stat-text">Cancelled Orders</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-shadow">
                            <div class="card-header bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5 class="mb-0 text-primary">
                                            <i class="fas fa-list me-2"></i>All Orders
                                        </h5>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <span class="text-muted">
                                            Last updated: <?php echo date('M j, Y g:i A'); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <?php if(isset($message)): ?>
                                    <div class="alert alert-success alert-dismissible fade show m-4" role="alert">
                                        <i class="fa fa-check-circle me-2"></i><?php echo $message; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if(isset($error)): ?>
                                    <div class="alert alert-danger alert-dismissible fade show m-4" role="alert">
                                        <i class="fa fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-4">Order</th>
                                                <th class="px-4">Customer</th>
                                                <th class="px-4">Address</th>
                                                <th class="px-4">Products</th>
                                                <th class="px-4 text-center">Amount</th>
                                                <th class="px-4 text-center">Payment</th>
                                                <th class="px-4 text-center">Status</th>
                                                <th class="px-4 text-center">Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            try {
                                                $orders = $admin->ret("SELECT * FROM `orders` ORDER BY `created_at` DESC");
                                                
                                                if($orders->rowCount() > 0) {
                                                    while($order = $orders->fetch(PDO::FETCH_ASSOC)) {
                                                        $is_cancelled = $order['status'] == 'cancelled';
                                                        ?>
                                                        <tr class="<?php echo $is_cancelled ? 'cancelled-row' : ''; ?>">
                                                            <td class="px-4">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="ms-3">
                                                                        <div class="order-ref mt-1">
                                                                            <?php echo htmlspecialchars($order['order_ref']); ?>
                                                                        </div>
                                                                        <?php if($is_cancelled): ?>
                                                                            <small class="text-danger mt-1 d-block">
                                                                                <i class="fa fa-ban me-1"></i>Cancelled
                                                                            </small>
                                                                        <?php endif; ?>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="px-4 customer-info">
                                                                <div>
                                                                    <strong class="text-dark"><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></strong>
                                                                    <div class="text-muted small mt-1">
                                                                        <i class="fa fa-envelope me-1"></i><?php echo htmlspecialchars($order['email']); ?>
                                                                    </div>
                                                                    <div class="text-muted small">
                                                                        <i class="fa fa-phone me-1"></i><?php echo htmlspecialchars($order['phone']); ?>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="px-4 address-info">
                                                                <div class="address-text">
                                                                    <div class="fw-medium text-dark mb-1">
                                                                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                                                                        Shipping Address
                                                                    </div>
                                                                    <?php if(!empty($order['address']) || !empty($order['city']) || !empty($order['state']) || !empty($order['zip_code'])): ?>
                                                                        <div class="text-muted">
                                                                            <?php if(!empty($order['address'])): ?>
                                                                                <div><?php echo htmlspecialchars($order['address']); ?></div>
                                                                            <?php endif; ?>
                                                                            <?php if(!empty($order['city']) || !empty($order['state']) || !empty($order['zip_code'])): ?>
                                                                                <div>
                                                                                    <?php 
                                                                                    $cityStateZip = [];
                                                                                    if(!empty($order['city'])) $cityStateZip[] = htmlspecialchars($order['city']);
                                                                                    if(!empty($order['state'])) $cityStateZip[] = htmlspecialchars($order['state']);
                                                                                    if(!empty($order['zip_code'])) $cityStateZip[] = htmlspecialchars($order['zip_code']);
                                                                                    echo implode(', ', $cityStateZip);
                                                                                    ?>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                            <?php if(!empty($order['country'])): ?>
                                                                                <div><?php echo htmlspecialchars($order['country']); ?></div>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    <?php else: ?>
                                                                        <span class="text-muted fst-italic">No address provided</span>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </td>
                                                            <td class="px-4">
                                                                <?php
                                                                $items_result = $admin->ret("
                                                                    SELECT oi.*, p.p_name as product_name, p.p_image as product_image 
                                                                    FROM order_items oi 
                                                                    LEFT JOIN product p ON oi.product_id = p.p_id 
                                                                    WHERE oi.order_id = '{$order['order_id']}'
                                                                ");
                                                                
                                                                if($items_result->rowCount() > 0) {
                                                                    $item = $items_result->fetch(PDO::FETCH_ASSOC);
                                                                    ?>
                                                                    <div class="d-flex align-items-center">
                                                                        <div>
                                                                            <div class="fw-bold text-primary">
                                                                                <?php 
                                                                                if(!empty($item['product_name'])) {
                                                                                    echo htmlspecialchars($item['product_name']);
                                                                                } else {
                                                                                    echo "Product ID: " . $item['product_id'];
                                                                                }
                                                                                ?>
                                                                            </div>
                                                                            <div class="text-muted small">
                                                                                Qty: <?php echo $item['quantity']; ?> × <?php echo number_format($item['price'], 2); ?>
                                                                            </div>
                                                                            <?php if($items_result->rowCount() > 1): ?>
                                                                                <small class="text-primary">
                                                                                    +<?php echo $items_result->rowCount() - 1; ?> more items
                                                                                </small>
                                                                            <?php endif; ?>
                                                                        </div>
                                                                    </div>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </td>
                                                            <td class="px-4 text-center">
                                                                <strong class="text-success fs-5"><?php echo number_format($order['total'], 2); ?></strong>
                                                                <div class="text-muted small">
                                                                    Subtotal: $<?php echo number_format($order['subtotal'], 2); ?>
                                                                </div>
                                                            </td>
                                                            <td class="px-4 text-center">
                                                                <?php 
                                                                if($order['payment_method'] == 'cash_on_delivery') {
                                                                    echo '<span class="badge bg-warning py-2"><i class="fa fa-money-bill-wave me-1"></i>COD</span>';
                                                                } else {
                                                                    echo '<span class="badge bg-success py-2"><i class="fa fa-credit-card me-1"></i>Online</span>';
                                                                }
                                                                ?>
                                                            </td>
                                                            <td class="px-4 text-center">
                                                                <?php if($is_cancelled): ?>
                                                                    <div class="action-form">
                                                                        <span class="status-badge status-cancelled">
                                                                            <i class="fa fa-ban me-1"></i>Cancelled
                                                                        </span>
                                                                        <div class="text-muted small mt-1">
                                                                            Cannot update
                                                                        </div>
                                                                    </div>
                                                                <?php else: ?>
                                                                    <form method="post" class="action-form">
                                                                        <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                                                        <div class="input-group input-group-sm">
                                                                            <select name="status" class="form-select">
                                                                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                                                <option value="confirmed" <?php echo $order['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                                                <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                                                                <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                                            </select>
                                                                            <button type="submit" name="update_status" class="btn btn-primary">
                                                                                <i class="fa fa-save"></i>
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td class="px-4 text-center">
                                                                <div class="fw-medium text-dark">
                                                                    <?php echo date('M j, Y', strtotime($order['created_at'])); ?>
                                                                </div>
                                                                <div class="small text-muted">
                                                                    <?php echo date('g:i A', strtotime($order['created_at'])); ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                } else {
                                                    echo '<tr><td colspan="8" class="text-center py-5"><div class="empty-state"><i class="fa fa-inbox"></i><h4>No orders found</h4><p class="mb-0">No orders have been placed yet.</p></div></td></tr>';
                                                }
                                            } catch (Exception $e) {
                                                echo '<tr><td colspan="8" class="text-center py-4 text-danger"><i class="fa fa-exclamation-triangle me-2"></i>Error loading orders</td></tr>';
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
            <i class="bi bi-arrow-up"></i>
        </a>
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

    <script>
        // Initialize tooltips
        $(function () {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });

        // Auto-dismiss alerts after 5 seconds
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>
</body>
</html>