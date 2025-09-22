<?php
session_start();
include('db.php');

// ✅ Ensure user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['userid'];

// Fetch all orders for this user
$sql = "SELECT o.*, p.name, p.image, p.brand 
        FROM orders o
        JOIN products p ON o.productid = p.id
        WHERE o.userid = '$userid'
        ORDER BY o.order_date DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Orders | Maison De Shine</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            margin: 0;
            padding: 0;
        }
        .nav {
            background: #1a3250;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navi {
            list-style: none;
            display: flex;
            gap: 20px;
        }
        .navi li a {
            color: white;
            text-decoration: none;
        }
        .orders-container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }
        .order-card {
            background: white;
            display: flex;
            gap: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 15px;
        }
        .order-card img {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            object-fit: cover;
        }
        .order-details {
            flex: 1;
        }
        .order-details h3 {
            margin: 0;
            color: #1a3250;
        }
        .order-details p {
            margin: 5px 0;
            color: #555;
        }
        .empty-message {
            text-align: center;
            font-size: 20px;
            color: #777;
            margin-top: 50px;
        }
    </style>
</head>
<body>

<nav class="nav">
    <h1>Maison De Shine</h1>
    <ul class="navi">
        <li><a href="userdashboard.php">Dashboard</a></li>
        <li><a href="viewcart.php">My Cart</a></li>
        <li><a href="orders.php">My Orders</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="orders-container">
    <h2>My Orders</h2>
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <div class="order-card">
                <img src="<?= $row['image'] ?>" alt="Product">
                <div class="order-details">
                    <h3><?= $row['name'] ?></h3>
                    <p><strong>Brand:</strong> <?= $row['brand'] ?></p>
                    <p><strong>Price:</strong> ₹<?= $row['total_amount'] ?></p>
                    <p><strong>Order Date:</strong> <?= $row['order_date'] ?></p>
                    <p><strong>Order Status:</strong> <?= $row['status'] ?></p>
                    <?php if (!empty($row['payment_method'])): ?>
                        <p><strong>Payment Method:</strong> <?= ucfirst($row['payment_method']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php } ?>
    <?php else: ?>
        <p class="empty-message">You haven't ordered anything yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
