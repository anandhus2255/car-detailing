<?php
include('db.php');

if (isset($_GET['id'])) {
    $cart_id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM cart WHERE id = '$cart_id'");
    header("Location: viewcart.php");
    exit();
} else {
    echo "Invalid request";
}
