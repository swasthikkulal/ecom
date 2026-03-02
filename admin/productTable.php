<?php
include "../config.php";
if(!isset($_SESSION['admin_id'])){
    header('location: login.php');
    exit;
}
$admin =  new Admin();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Product Management - Admin Dashboard</title>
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
        }
        .table th {
            font-weight: 600;
            color: #4e73df;
            border-bottom: 2px solid #e3e6f0;
        }
        .product-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #e3e6f0;
        }
        .status-badge {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }
        .action-btns .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            margin: 0 2px;
        }
        .description-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .table-responsive {
            border-radius: 8px;
        }
        .page-header {
            background: gray;
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 15px 15px;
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
                            <h1 class="display-6 mb-2">Product Management</h1>
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#" class="text-white">Dashboard</a></li>
                                    <li class="breadcrumb-item active text-white-50" aria-current="page">Products</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-shadow">
                            <div class="card-header bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5 class="mb-0 text-primary">
                                            <i class="fas fa-boxes me-2"></i>Product List
                                        </h5>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <a href="ProductCreate.php" class="btn btn-primary">
                                            <i class="fas fa-plus me-1"></i>Add New Product
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="px-3">Product</th>
                                                <th class="px-3">Category</th>
                                                <th class="px-3">Price</th>
                                                <th class="px-3">Stock</th>
                                                <!-- <th class="px-3">Status</th> -->
                                                <th class="px-3">Description</th>
                                                <th class="px-3">Created</th>
                                                <th class="px-3 text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $st = $admin->ret("SELECT * FROM `product` INNER JOIN `category` ON `category`.`u_id` = `product`.`p_category` ORDER BY `p_createdAt` DESC");
                                            while ($row = $st->fetch(PDO::FETCH_ASSOC)) {
                                                // Determine status
                                                $isAvailable = $row['p_IsAvailable'] == 1;
                                                $hasStock = $row['p_stock'] > 0;
                                                
                                                if ($isAvailable && $hasStock) {
                                                    $statusClass = 'bg-success';
                                                    $statusText = 'Active';
                                                } elseif (!$isAvailable) {
                                                    $statusClass = 'bg-secondary';
                                                    $statusText = 'Inactive';
                                                } else {
                                                    $statusClass = 'bg-danger';
                                                    $statusText = 'Out of Stock';
                                                }
                                            ?>
                                                <tr>
                                                    <td class="px-3">
                                                        <div class="d-flex align-items-center">
                                                            <img src="server/<?php echo $row['p_image']; ?>" 
                                                                 alt="<?php echo htmlspecialchars($row['p_name']); ?>" 
                                                                 class="product-img me-3"
                                                                 onerror="this.src='https://via.placeholder.com/60x60?text=No+Image'">
                                                            <div>
                                                                <strong class="text-dark"><?php echo htmlspecialchars($row['p_name']); ?></strong>
                                                                <br>
                                                                <!-- <small class="text-muted">ID: <?php echo $row['p_id']; ?></small> -->
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-3">
                                                        <span class="badge bg-light text-dark border">
                                                            <?php echo htmlspecialchars($row['u_name']); ?>
                                                        </span>
                                                    </td>
                                                    <td class="px-3">
                                                        <strong class="text-success">₹<?php echo number_format($row['p_price'], 2); ?></strong>
                                                    </td>
                                                    <td class="px-3">
                                                        <span class="badge <?php echo $row['p_stock'] > 10 ? 'bg-success' : ($row['p_stock'] > 0 ? 'bg-warning' : 'bg-danger'); ?> status-badge">
                                                            <?php echo $row['p_stock']; ?> units
                                                        </span>
                                                    </td>
                                                    <!-- <td class="px-3">
                                                        <span class="badge <?php echo $statusClass; ?> status-badge">
                                                            <?php echo $statusText; ?>
                                                        </span>
                                                    </td> -->
                                                    <td class="px-3 description-cell" title="<?php echo htmlspecialchars($row['p_description']); ?>">
                                                        <?php 
                                                        $description = $row['p_description'];
                                                        echo htmlspecialchars(strlen($description) > 50 ? substr($description, 0, 50) . '...' : $description);
                                                        ?>
                                                    </td>
                                                    <td class="px-3">
                                                        <small class="text-muted">
                                                            <?php echo date('M j, Y', strtotime($row['p_createdAt'])); ?>
                                                        </small>
                                                    </td>
                                                    <td class="px-3 text-center">
                                                        <div class="action-btns">
                                                            <a href="productUpdateForm.php?id=<?php echo $row['p_id']; ?>" 
                                                               class="btn btn-sm btn-outline-primary"
                                                               data-bs-toggle="tooltip" 
                                                               title="Edit Product">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <a href="server/ProductDelete.php?id=<?php echo $row['p_id']; ?>" 
                                                               class="btn btn-sm btn-outline-danger"
                                                               data-bs-toggle="tooltip"
                                                               title="Delete Product"
                                                               onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($row['p_name']); ?>?')">
                                                                <i class="fas fa-trash"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            Showing all products
                                        </small>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <!-- Pagination can be added here if needed -->
                                    </div>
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

        // Add hover effects
        document.querySelectorAll('tbody tr').forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f8f9fa';
            });
            row.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });
    </script>
</body>
</html>