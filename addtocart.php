<?php
session_start();
include('db.php');

$userid = $_SESSION['userid'];
$productid = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($productid > 0) {
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE userid = $userid AND productid = $productid");

    if (mysqli_num_rows($check) == 0) {
        $insert = mysqli_query($conn, "INSERT INTO cart (userid, productid) VALUES ($userid, $productid)");
        if ($insert) {
            echo "<script>alert('Product added to cart!'); window.location.href = 'userdashboard.php';</script>";
        } else {
            echo "<script>alert('Failed to add product to cart.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Product is already in your cart.'); window.location.href = 'userdashboard.php';</script>";
    }
} else {
    echo "<script>alert('Invalid product ID'); window.history.back();</script>";
}
?>
