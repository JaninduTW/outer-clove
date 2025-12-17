<?php
require_once '../../config.php';

// Handle setting time_ended and undo actions
if (isset($_GET['action']) && isset($_GET['order_id'])) {
    $action = $_GET['action'];
    $order_id = $_GET['order_id'];
    
    if ($action === 'set_time_ended') {
        $currentTime = date('Y-m-d H:i:s');
        $updateQuery = "UPDATE orders SET time_ended = '$currentTime' WHERE order_id = $order_id";
        if ($link->query($updateQuery) === TRUE) {
            header("Location: ../../panel/order-panel.php"); // Redirect back to order panel

            
        } else {
            // Error updating time_ended
            echo "Error updating time_ended: " . $link->error;
        }
        
    }
}


?>