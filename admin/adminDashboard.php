<?php
include "../config.php";
if(!isset($_SESSION['admin_id'])){
    header('location: login.php');
    exit;
}
$admin = new Admin();

// Get products from database
$st = $admin->ret("SELECT * FROM `product`");
$products = $st->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$totalProducts = count($products);
$inStockProducts = array_filter($products, function($product) {
    return $product['p_stock'] > 0 && $product['p_IsAvailable'] == 1;
});
$outOfStockProducts = array_filter($products, function($product) {
    return $product['p_stock'] <= 0 || $product['p_IsAvailable'] == 0;
});
$totalValue = array_sum(array_map(function($product) {
    return $product['p_price'];
}, $products));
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
        .product-card {
            transition: all 0.3s ease;
            border: 1px solid #e3e6f0;
            border-radius: 0.5rem;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 2rem 0 rgba(58, 59, 69, 0.2);
        }
        .product-image {
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #e3e6f0;
        }
        .stock-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .stock-in { background: #d4edda; color: #155724; }
        .stock-out { background: #f8d7da; color: #721c24; }
        .stock-low { background: #fff3cd; color: #856404; }
        .price-tag {
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.875rem;
        }
        .category-badge {
            background: #e9ecef;
            color: #495057;
            padding: 0.35rem 0.75rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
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
        .search-box {
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            border: 1px solid #e3e6f0;
        }
        .search-box:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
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
        <?php include "component/sidebar.php"?>
        <!-- Sidebar End -->

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <?php include "component/navbar.php"?>
            <!-- Navbar End -->

            <!-- Page Header -->
            <div class="container-fluid page-header">
                <div class="row">
                    <div class="col-12">
                        <div class="container">
                            <h1 class="display-6 mb-2">
                                <i class="fas fa-boxes me-2"></i>Product Management
                            </h1>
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

            <!-- Statistics Cards -->
            <div class="container-fluid">
                <div class="row g-4 mb-4">
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-box text-primary"></i>
                            <div class="stat-number"><?php echo $totalProducts; ?></div>
                            <div class="stat-text">Total Products</div>
                        </div>
                    </div>
                    <!-- <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-check-circle text-success"></i>
                            <div class="stat-number"><?php echo count($inStockProducts); ?></div>
                            <div class="stat-text">In Stock</div>
                        </div>
                    </div> -->
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-rupee-sign text-info"></i>
                            <div class="stat-number"><?php echo number_format($totalValue, 2); ?></div>
                            <div class="stat-text">Total Value</div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-md-6">
                        <div class="stat-card card-shadow">
                            <i class="fas fa-exclamation-triangle text-warning"></i>
                            <div class="stat-number"><?php echo count($outOfStockProducts); ?></div>
                            <div class="stat-text">Out of Stock</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Section -->
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-shadow">
                            <div class="card-header bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <h5 class="mb-0 text-primary">
                                            <i class="fas fa-list me-2"></i>All Products
                                        </h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <input type="text" 
                                                   class="form-control search-box" 
                                                   placeholder="Search products..." 
                                                   id="searchInput">
                                            <span class="input-group-text bg-transparent border-0">
                                                <i class="fas fa-search"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row" id="productsGrid">
                                    <?php if (empty($products)): ?>
                                        <div class="col-12">
                                            <div class="empty-state">
                                                <i class="fas fa-box-open"></i>
                                                <h4>No Products Found</h4>
                                                <p class="mb-4">Get started by adding your first product.</p>
                                                <a href="ProductCreate.php" class="btn btn-primary">
                                                    <i class="fas fa-plus me-2"></i>Add First Product
                                                </a>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach ($products as $product): 
                                            // Determine stock status
                                            $stock = $product['p_stock'];
                                            if ($stock > 10) {
                                                $stockClass = 'stock-in';
                                                $stockText = 'In Stock';
                                            } elseif ($stock > 0) {
                                                $stockClass = 'stock-low';
                                                $stockText = 'Low Stock';
                                            } else {
                                                $stockClass = 'stock-out';
                                                $stockText = 'Out of Stock';
                                            }
                                            
                                            // Format price
                                            $formattedPrice = number_format($product['p_price'], 2);
                                            
                                            // Truncate description
                                            $description = strlen($product['p_description']) > 100 
                                                ? substr($product['p_description'], 0, 100) . '...' 
                                                : $product['p_description'];
                                        ?>
                                        <div class="col-xl-4 col-lg-6 col-md-6 mb-4 product-card">
                                            <div class="card h-100 product-card">
                                                <div class="position-relative">
                                                    <img src="server/<?php echo $product['p_image']; ?>" 
                                                         class="card-img-top product-image" 
                                                         alt="<?php echo htmlspecialchars($product['p_name']); ?>"
                                                         onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                                                    <div class="position-absolute top-0 end-0 m-2">
                                                        <span class="price-tag">
                                                            <?php echo $formattedPrice; ?>
                                                        </span>
                                                    </div>
                                                    <div class="position-absolute top-0 start-0 m-2">
                                                        <span class="stock-badge <?php echo $stockClass; ?>">
                                                            <i class="fas fa-<?php echo $stock > 0 ? 'check' : 'times'; ?> me-1"></i>
                                                            <?php echo $stockText; ?>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="card-body d-flex flex-column">
                                                    <h5 class="card-title text-dark mb-2">
                                                        <?php echo htmlspecialchars($product['p_name']); ?>
                                                    </h5>
                                                    <p class="card-text text-muted small flex-grow-1 mb-3">
                                                        <?php echo htmlspecialchars($description); ?>
                                                    </p>
                                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                                        <div>
                                                            <span class="fw-bold text-dark">Stock:</span>
                                                            <span class="ms-1 <?php echo $stock > 0 ? 'text-success' : 'text-danger'; ?>">
                                                                <?php echo $stock; ?> units
                                                            </span>
                                                        </div>
                                                        <div class="text-end">
                                                            <span class="category-badge">
                                                                <i class="fas fa-tag me-1"></i>
                                                                <?php echo htmlspecialchars($product['p_category'] ?? 'Uncategorized'); ?>
                                                            </span>
                                                          
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php if (!empty($products)): ?>
                            <div class="card-footer bg-white py-3">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            Showing <?php echo count($products); ?> product<?php echo count($products) === 1 ? '' : 's'; ?>
                                        </small>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <!-- Pagination can be added here -->
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Your Company</a>, All Rights Reserved. 
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->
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
        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const productCards = document.querySelectorAll('.product-card');
            
            productCards.forEach(card => {
                const productName = card.querySelector('.card-title').textContent.toLowerCase();
                const productDescription = card.querySelector('.card-text').textContent.toLowerCase();
                const productCategory = card.querySelector('.category-badge').textContent.toLowerCase();
                
                const matchesSearch = productName.includes(searchTerm) || 
                                    productDescription.includes(searchTerm) ||
                                    productCategory.includes(searchTerm);
                
                card.style.display = matchesSearch ? 'block' : 'none';
            });
        });

        // Initialize tooltips
        $(function () {
            $('[data-bs-toggle="tooltip"]').tooltip();
        });
    </script>
</body>
</html>