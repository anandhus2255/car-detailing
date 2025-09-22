<?php
session_start();
include('db.php');

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['userid'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['total'])) {

    // Get cart items
    $cart_items = mysqli_query($conn, "SELECT * FROM cart WHERE userid = '$userid'");

    while ($item = mysqli_fetch_assoc($cart_items)) {
        $product_id = $item['productid'];

        $product_data = mysqli_fetch_assoc(
            mysqli_query($conn, "SELECT * FROM products WHERE id = '$product_id'")
        );

        if ($product_data && $product_data['quantity'] > 0) {
            $price = $product_data['price'];

            // Insert into orders table
            mysqli_query($conn, "
                INSERT INTO orders (userid, productid, total_amount, order_date)
                VALUES ('$userid', '$product_id', '$price', NOW())
            ");

            // Reduce stock
            mysqli_query($conn, "
                UPDATE products 
                SET quantity = quantity - 1 
                WHERE id = '$product_id'
            ");
        }
    }

    // Clear cart
    mysqli_query($conn, "DELETE FROM cart WHERE userid = '$userid'");

    echo "<script>alert('Payment Successful! Order placed.'); window.location='userdashboard.php';</script>";
    exit();
} else {
    header("Location: buynow.php");
    exit();
}
