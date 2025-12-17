<?php
require_once "../config.php";

// Check if 'id' is set and not empty
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $menu_id = $_GET['id'];
} else {
    header("Location: ../panel/menu-panel.php");
    exit(); // Make sure to exit after redirect
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // User-provided input
    $provided_confirm_id = $_POST['confirm_id']; // Replace with your admin account ID
    $provided_confirm_password = $_POST['confirm_password']; // Replace with your admin account password
    $uniqueString = $provided_confirm_id . $provided_confirm_password;

    // Replace the following condition with your admin Confirmation logic
    if ($uniqueString == "9999912345") {
        // Admin Confirmation successful
        header("Location: ../menuCrud/updateItem.php?id=" . $menu_id);
    } else {
        echo '<script>alert("Incorrect ID or Password!")</script>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirmation</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="../css/verifyAdmin.css" rel="stylesheet" />

</head>
<body>
    <div class="login-container">
        <div class="login_wrapper">
            <div class="wrapper">
                <h2 style="text-align: center;">Admin Confirmation</h2>
                <h5>Admin Confirmation is needed to Edit Item</h5>
                <form class="mt-2" action="" method="post">
                    <div class="form-group">
                        <label>confirmation Id</label>
                        <input type="number" name="confirm_id" class="form-control" placeholder="Enter Confirmation ID" required>
                    </div>

                    <div class="form-group">
                        <label>Confirmation Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Enter Confirmation Password" required>
                    </div>

                    <button class="btn btn-light" type="submit" name="submit" value="submit">Confirm</button>
                    <a class="btn btn-danger" href="../panel/menu-panel.php" >Cancel</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
