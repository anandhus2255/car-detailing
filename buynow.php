<?php
session_start();
include('db.php');

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['userid'];

// Fetch cart items
$sql = "SELECT p.*, a.id as cart_id 
        FROM cart a 
        JOIN products p ON a.productid = p.id 
        WHERE a.userid = '$userid'";
$result = mysqli_query($conn, $sql);

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buy Now | Maison De Shine</title>
    <style>
        /* Reset & base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f5f5f5;
            color: #333;
        }

        /* Container */
        .container {
            max-width: 800px;
            margin: 50px auto;
            background: #fff;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #1a3250;
            margin-bottom: 30px;
            font-size: 32px;
        }

        /* Cart list */
        ul.cart-list {
            list-style: none;
            margin-bottom: 20px;
        }

        ul.cart-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 15px;
            margin-bottom: 10px;
            border-radius: 8px;
            background: #f8f8f8;
            transition: background 0.2s;
        }
        ul.cart-list li:hover {
            background: #f1f1f1;
        }

        /* Total */
        .total {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 25px;
            color: #1a3250;
        }

        /* Button */
        .btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 14px;
            background: #1a3250;
            color: #fff;
            font-size: 18px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s;
            text-decoration: none;
        }
        .btn:hover {
            background: #234d81;
        }

        /* Empty cart message */
        .empty-msg {
            text-align: center;
            font-size: 18px;
            color: #666;
            padding: 20px;
        }

        /* Responsive */
        @media(max-width:600px){
            .container {
                padding: 20px;
                margin: 20px;
            }
            h1 {
                font-size: 26px;
            }
            ul.cart-list li {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Your Cart</h1>
    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <ul class="cart-list">
            <?php while ($row = mysqli_fetch_assoc($result)) { 
                $total += $row['price']; ?>
                <li>
                    <span><?= htmlspecialchars($row['name']) ?></span>
                    <span>₹<?= number_format($row['price'], 2) ?></span>
                </li>
            <?php } ?>
        </ul>
        <div class="total">Total: ₹<?= number_format($total, 2) ?></div>

        <!-- Send to payment gateway -->
        <form action="payment.php" method="POST">
            <input type="hidden" name="total" value="<?= $total ?>">
            <button type="submit" class="btn">Proceed to Payment</button>
        </form>

    <?php else: ?>
        <div class="empty-msg">Your cart is empty.</div>
    <?php endif; ?>
</div>
</body>
</html>
