<?php
include "../config.php";
if(!isset($_SESSION['admin_id'])){
    die('Unauthorized access');
}
$admin = new Admin();

if(isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];
    
    // Get order details
    $order_stmt = $admin->ret("SELECT * FROM orders WHERE order_id = '$order_id'");
    
    if($order_stmt->rowCount() > 0) {
        $order = $order_stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get order items
        $items_stmt = $admin->ret("
            SELECT oi.*, p.p_name, p.p_image, p.p_price 
            FROM order_items oi 
            LEFT JOIN product p ON oi.product_id = p.p_id 
            WHERE oi.order_id = '$order_id'
        ");
        
        echo '
        <div class="row">
            <div class="col-md-6">
                <div class="order-detail-item">
                    <h6><i class="fas fa-info-circle me-2 text-primary"></i>Order Information</h6>
                    <p class="mb-1"><strong>Order ID:</strong> #'.htmlspecialchars($order['order_id']).'</p>
                    <p class="mb-1"><strong>Reference:</strong> '.htmlspecialchars($order['order_ref'] ?? 'N/A').'</p>
                    <p class="mb-1"><strong>Status:</strong> <span class="badge bg-'.getStatusColor($order['status']).'">'.ucfirst($order['status'] ?? 'Unknown').'</span></p>
                    <p class="mb-1"><strong>Date:</strong> '.date('M j, Y g:i A', strtotime($order['created_at'])).'</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="order-detail-item">
                    <h6><i class="fas fa-user me-2 text-primary"></i>Customer Information</h6>
                    <p class="mb-1"><strong>Name:</strong> '.htmlspecialchars(($order['first_name'] ?? '') . ' ' . ($order['last_name'] ?? '')).'</p>
                    <p class="mb-1"><strong>Email:</strong> '.htmlspecialchars($order['email'] ?? 'N/A').'</p>
                    <p class="mb-1"><strong>Phone:</strong> '.htmlspecialchars($order['phone'] ?? 'N/A').'</p>
                </div>
            </div>
        </div>';
        
        // Shipping Address Section - Only show if we have address data
        $hasAddress = !empty($order['address']) || !empty($order['city']) || !empty($order['state']) || !empty($order['zip_code']) || !empty($order['country']);
        
        if ($hasAddress) {
            echo '
            <div class="order-detail-item">
                <h6><i class="fas fa-map-marker-alt me-2 text-primary"></i>Shipping Address</h6>';
            
            if (!empty($order['address'])) {
                echo '<p class="mb-1">'.htmlspecialchars($order['address']).'</p>';
            }
            
            $cityStateZip = [];
            if (!empty($order['city'])) $cityStateZip[] = htmlspecialchars($order['city']);
            if (!empty($order['state'])) $cityStateZip[] = htmlspecialchars($order['state']);
            if (!empty($order['zip_code'])) $cityStateZip[] = htmlspecialchars($order['zip_code']);
            
            if (!empty($cityStateZip)) {
                echo '<p class="mb-1">'.implode(', ', $cityStateZip).'</p>';
            }
            
            if (!empty($order['country'])) {
                echo '<p class="mb-0">'.htmlspecialchars($order['country']).'</p>';
            }
            
            echo '</div>';
        }
        
        echo '
        <div class="order-detail-item">
            <h6><i class="fas fa-shopping-bag me-2 text-primary"></i>Order Items</h6>
            <div class="table-responsive">';
        
        if($items_stmt->rowCount() > 0) {
            echo '<table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>';
            
            $total = 0;
            while($item = $items_stmt->fetch(PDO::FETCH_ASSOC)) {
                $itemTotal = $item['price'] * $item['quantity'];
                $total += $itemTotal;
                
                // Handle product name and image
                $productName = !empty($item['p_name']) ? htmlspecialchars($item['p_name']) : 'Product ID: ' . $item['product_id'];
                $productImage = !empty($item['p_image']) ? '../admin/server/'.htmlspecialchars($item['p_image']) : 'https://via.placeholder.com/80x80?text=No+Image';
                
                // Handle size and color
                $size = !empty($item['size']) ? htmlspecialchars($item['size']) : 'N/A';
                $color = !empty($item['color']) ? htmlspecialchars($item['color']) : 'N/A';
                
                echo '<tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="'.$productImage.'" 
                                     class="product-image-modal me-2" 
                                     alt="'.$productName.'"
                                     onerror="this.src=\'https://via.placeholder.com/80x80?text=No+Image\'">
                                <div>
                                    <div class="fw-bold">'.$productName.'</div>
                                    <small class="text-muted">Size: '.$size.' | Color: '.$color.'</small>
                                </div>
                            </div>
                        </td>
                        <td>$'.number_format($item['price'], 2).'</td>
                        <td>'.$item['quantity'].'</td>
                        <td>$'.number_format($itemTotal, 2).'</td>
                    </tr>';
            }
            
            echo '</tbody>
                </table>
                <div class="row mt-3">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>$'.number_format($order['subtotal'] ?? $total, 2).'</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span>$'.number_format($order['shipping'] ?? 0, 2).'</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>Total:</span>
                            <span>$'.number_format($order['total'] ?? ($total + ($order['shipping'] ?? 0)), 2).'</span>
                        </div>
                    </div>
                </div>';
        } else {
            echo '<p class="text-muted">No items found for this order.</p>';
        }
        
        echo '</div>
        </div>
        
        <div class="order-detail-item">
            <h6><i class="fas fa-credit-card me-2 text-primary"></i>Payment Information</h6>
            <p class="mb-1"><strong>Method:</strong> '.($order['payment_method'] == 'cash_on_delivery' ? 'Cash on Delivery' : 'Online Payment').'</p>
            <p class="mb-0"><strong>Reference:</strong> '.((!empty($order['reference_number'])) ? htmlspecialchars($order['reference_number']) : 'N/A').'</p>
        </div>';
        
    } else {
        echo '<div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Order not found.
            </div>';
    }
} else {
    echo '<div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Invalid request.
        </div>';
}

function getStatusColor($status) {
    if (empty($status)) return 'secondary';
    
    switch($status) {
        case 'pending': return 'warning';
        case 'confirmed': return 'info';
        case 'shipped': return 'primary';
        case 'delivered': return 'success';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}
?>