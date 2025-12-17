<?php
session_start(); // Ensure session is started
?>
<?php
include '../inc/dashHeader.php';
require_once '../config.php';
$query = "SELECT * FROM orders WHERE time_ended IS NULL";
$result = mysqli_query($link, $query);
?>

    <link href="../css/pos.css" rel="stylesheet" />
    <meta http-equiv="refresh" content="5">

<div class="wrapper" style="width: 1300px; padding-left: 200px; padding-top: 20px">
    <div class="container-fluid pt-5 pl-600 mt-5">
          <div class="">
            <div class="col" style="text-align: left; display: flex; justify-content: space-between;">
                <h2 class="">Delivery Orders</h2>
                <a href="../posBackend/orderBackend/undo.php?UndoUnshow=true" class="btn btn-warning mb-2">Undo</a>
            </div>
          </div>

        <table class="table table-bordered ">
            <thead>
                
                <tr>
                    <th>Order ID</th>
                    <th>Item ID</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Customer Name</th>
                    <th>Address</th>
                    <th>Contact</th>
                    <th>Time Submitted</th>
                    <th>Time Ended</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $order_id = $row['order_id'];
                        $item_id = $row['item_id'];
                        $item_name = $row['item_name'];
                        $quantity = $row['quantity'];
                        $customer_name = $row['customer_name'];
                        $address = $row['address'];
                        $contact = $row['contact'];
                        $timestamp = $row['timestamp'];
                        $time_ended = $row['time_ended'];

                        // Get item name from Menu table
                        $itemQuery = "SELECT item_name FROM Menu WHERE item_id = '$item_id'";
                        $itemResult = mysqli_query($link, $itemQuery);
                        $itemRow = mysqli_fetch_assoc($itemResult);
                        $item_name = $itemRow['item_name']??"Deleted";

                        echo '<tr>';
                        echo '<td>' . $order_id . '</td>';
                        echo '<td>' . $item_id . '</td>';
                        echo '<td>' . $item_name . '</td>';
                        echo '<td>' . $quantity . '</td>';
                        echo '<td>' . $customer_name . '</td>';
                        echo '<td>' . $address . '</td>';
                        echo '<td>' . $contact . '</td>';
                        echo '<td>' . $timestamp . '</td>';
                        echo '<td>' . ($time_ended ?: 'Not Ended') . '</td>';
                        echo '<td>';
                        if (!$time_ended) {
                            echo '<a href="../posBackend/orderBackend/order-panel-back.php?action=set_time_ended&order_id=' . $order_id . '" class="btn btn-danger">Done</a>';
                        }
                        
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="7">No records in the Order table.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>


