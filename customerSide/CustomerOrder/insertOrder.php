<?php
// reservation.php
require_once 'config.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    // Get the values from the form
    $item_id = $_POST["item_id"];
    $item_name = $_POST["item_name"];
    $quantity = $_POST["quantity"];
    $customer_name = $_POST["customer_name"];
    $customer_address = $_POST["customer_address"];
    $customer_contact = $_POST["customer_contact"];


    


        // Prepare the SQL query for insertion
        $insert_query = "INSERT INTO orders (item_id, item_name, quantity, customer_name, address, contact) 
                        VALUES ('$item_id','$item_name','$quantity','$customer_name', '$customer_address', '$customer_contact');";
        
        mysqli_query($link, $insert_query);

        $_SESSION['customer_name'] = $customer_name;
        header("Location: OrderPage.php?order=success&order_id=$order_id");
    } else {
        // Handle the case where the query failed
        echo "Error : " . mysqli_error($link);
    }

?>
