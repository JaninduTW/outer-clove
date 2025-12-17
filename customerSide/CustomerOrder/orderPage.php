<?php
require_once 'config.php';

// Start the session
session_start();



if (!isset($_SESSION['loggedin']) || !isset($_SESSION['loggedin'])) {
	$_SESSION['msg'] = "You must Log In First to Place a order!";
	header('location: ../home/home.php');
	exit();
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


    <title>Customer Order </title>
    <style>
        /* Apply background image to the body */
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: rgb(37, 42, 52);    
            display: flex;
            color: white;
            justify-content: center; /* Center the container horizontally */
            align-items: center; /* Center the container vertically */
            height: 100vh; /* Ensure the container takes up the full viewport height */
        }
        .reserve-container {
            max-width: 36.4em;
        }
        .column {
            padding: 10px;
            text-align: left;
            width: 36.4em;
            flex-basis: 50%; /* Adjust the width of the columns as needed */
           
        }

            
    </style>
</head>
<body>
    <?php
        $orderStatus = $_GET['order'] ?? null;
        $message = '';
        if ($orderStatus === 'success') {
            $message = "Order successful";
            $order_id = $_GET['order_id'] ?? null;
            echo '<a class="nav-link" href="../home/home.php#hero">' .
            '<span class="sr-only"></span></a>';
            echo '<script>alert("Order Successful. ");</script>';

        }
        // $head_count = $_GET['head_count'] ?? 1;
    ?>
    <div class="member-info"></div>
    <div class="reserve-container">
        <a class="nav-link" href="../home/home.php#hero">
            <h1 class="text-center" style="font-family: Copperplate; color: whitesmoke;">Order</h1>
            <span class="sr-only"></span>
        </a>

        <div class="row">
            <div class="column">
                <div id="Search Table">
                    <h2 style=" color:white;">Select Food</h2>
                 
                    <form id="reservation-form" method="POST" action="insertOrder.php"><br>
                        <div class="form-group">

                        <div class="form-group">
                            <label for="item_id_reserve" style="">Food ID</label>
                            <select class="form-control" name="item_id" id="item_id_reserve" style="width:10em;" required>
                                <option value="" selected disabled>Select an Item</option>
                                <?php
                                $items_id_list = $_GET['reserved_items_id'];
                                $select_query_items = "SELECT * FROM menu WHERE item_id >= '$items_id_list'";
                                
                                
                                $result_items = mysqli_query($link, $select_query_items);
                                $resultCheckitems = mysqli_num_rows($result_items);
                                
                                    while ($row = mysqli_fetch_assoc($result_items)) {
                                        echo '<option value="' . $row['item_id'] . '"> Type: ' . $row['item_type'] .' Food: ' . $row['item_name'] . ' (Food Id: ' . $row['item_id'] . ')</option>';
                                    }
                                
                                ?>
                            </select>
                            
                        </div>

                        <div class="form-group">
                            <label for="quantity" style="">Quantity</label><br>
                            <input class="form-control" type="INTEGER" id="quantity" name="quantity" placeholder="1" required>
                        </div>

                    
                </div>
            </div>

            <div class="column right-column">
                <div id="insert-reservation-into-table">
                    <h2 style=" color:white;">Make Order</h2>
                    
                        <br>
                        <div class="form-group">
                            <label for="customer_name" style="">Customer Name</label><br>
                            <input class="form-control" type="text" id="customer_name" name="customer_name" required>
                        </div>

                        <div class="form-group">
                            <label for="customer_address" style="">Customer Address</label><br>
                            <input class="form-control" type="text" id="customer_address" name="customer_address" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="customer_contact" style="">Customer Contact</label><br>
                            <input class="form-control" type="text" id="customer_contact" name="customer_contact" required>
                        </div>
                        
                            <button type="submit" style="background-color: black; color: rgb(234, 234, 234); " class="btn" type="submit" name="submit">Make Order</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- 
    <script>
        const viewDateInput = document.getElementById("reservation_date");
        const makeDateInput = document.getElementById("reservation_date");

        viewDateInput.addEventListener("change", function () {
            makeDateInput.value = this.value;
        });
    </script> -->
</body>

</html>
