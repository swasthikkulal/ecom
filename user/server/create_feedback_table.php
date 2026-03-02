<?php

include "../../config.php";
$admin = new Admin();

try {
    $sql = "CREATE TABLE IF NOT EXISTS order_feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        order_id INT NOT NULL,
        user_id INT NOT NULL,
        cancellation_reason VARCHAR(255) NOT NULL,
        comments TEXT,
        rating INT DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (order_id) REFERENCES orders(order_id),
        FOREIGN KEY (user_id) REFERENCES users(id)
    )";
    
    $result = $admin->cud($sql, "created");
    echo "Feedback table created successfully!";
    
} catch (Exception $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>