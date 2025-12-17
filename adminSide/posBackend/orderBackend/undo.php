<?php
require_once '../../config.php';

// Select the latest record from Order
$selectQuery = "SELECT order_id FROM orders WHERE time_ended IS NOT NULL ORDER BY time_ended DESC LIMIT 1";
$result = $link->query($selectQuery);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $order_id = $row['order_id'];

    // Update the record to set time_ended as NULL
    $updateQuery = "UPDATE orders SET time_ended = NULL WHERE order_id = $order_id";
    if ($link->query($updateQuery) === TRUE) {
        // Time ended undone successfully
        header("Location: ../../panel/order-panel.php"); // Redirect back to order panel
        exit();
    } else {
        // Error undoing time_ended
        echo "Error undoing time_ended: " . $link->error;
    }
} else {
    // No records with time_ended set
    echo "No records available to undo.";
    echo '<a class="btn btn-danger" href="javascript:window.history.back();">Back</a>';
}
?>
