<?php
session_start();
include('db.php');


$userid = $_SESSION['userid'];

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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Your Cart | Maison De Shine</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      color: #333;
      margin: 0;
      padding: 0;
    }

    .nav {
      background-color: #1a3250;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      color: white;
    }

    .navi {
      list-style: none;
      display: flex;
      gap: 25px;
    }

    .navi li a {
      color: white;
      text-decoration: none;
    }

    .cart-container {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
      padding: 40px;
    }

    .cart-card {
      width: 300px;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
    }

    .cart-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 6px;
      margin-bottom: 10px;
    }

    .cart-card h3 {
      color: #1a3250;
      margin: 10px 0 5px;
    }

    .cart-card p {
      margin: 5px 0;
      color: #555;
    }

    .remove-btn {
      background-color: #1a3250;
      color: white;
      padding: 8px 14px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-top: 10px;
      text-decoration: none;
      display: inline-block;
    }

    .remove-btn:hover {
      background-color: #234d81;
    }

    .total-box {
      text-align: center;
      width: 100%;
      margin-top: 40px;
    }

    .total-box h2 {
      margin-bottom: 20px;
    }

    .buy-btn {
      padding: 12px 30px;
      font-size: 16px;
      background-color: #27ae60;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    .buy-btn:hover {
      background-color: #219150;
    }

    .empty-message {
      font-size: 20px;
      text-align: center;
      padding: 40px;
    }
  </style>
</head>
<body>

  <nav class="nav">
    <h1>Maison De Shine</h1>
    <ul class="navi">
      <li><a href="userdashboard.php">Dashboard</a></li>
      <li><a href="viewcart.php">My Cart</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <div class="cart-container">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)) { 
        $total += $row['price'];
      ?>
        <div class="cart-card">
          <img src="<?= $row['image'] ?>" alt="Product Image">
          <h3><?= $row['name'] ?></h3>
          <p><strong>Brand:</strong> <?= $row['brand'] ?></p>
          <p><strong>Price:</strong> ₹<?= $row['price'] ?></p>
          <a class="remove-btn" href="removefromcart.php?id=<?= $row['cart_id'] ?>" onclick="return confirm('Are you sure to remove this item?');">Remove</a>
        </div>
      <?php } ?>
      <div class="total-box">
        <h2>Total: ₹<?= $total ?></h2>
        <form action="buynow.php" method="POST">
          <input type="hidden" name="total" value="<?= $total ?>">
          <button type="submit" class="buy-btn">Buy Now</button>
        </form>
      </div>
    <?php else: ?>
      <p class="empty-message">Your cart is empty!</p>
    <?php endif; ?>
  </div>

</body>
</html>
