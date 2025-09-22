<?php
include('db.php');

if (!isset($_GET['id'])) {
    echo "Product not found.";
    exit;
}

$id = intval($_GET['id']); // ✅ fixed
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id"); // ✅ fixed
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "Product not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title><?= $product['name'] ?> | Maison De Shine</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9f9;
      margin: 0;
      padding: 0;
    }

    .nav {
      background-color: #1a3250;
      height: 70px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 40px;
      color: white;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
    }

    .nav .logo {
      font-size: 24px;
      font-weight: bold;
    }

    .navi {
      list-style: none;
      display: flex;
      gap: 30px;
    }

    .navi li a {
      color: white;
      text-decoration: none;
      font-size: 16px;
    }

    .navi li a:hover {
      color: #f0c040;
    }

    .product-container {
      display: flex;
      max-width: 1000px;
      margin: 50px auto;
      background: white;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }

    .product-image {
      flex: 1;
    }

    .product-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .product-details {
      flex: 1;
      padding: 30px;
    }

    .product-details h2 {
      color: #1a3250;
      margin-bottom: 10px;
    }

    .product-details p {
      margin: 10px 0;
      font-size: 16px;
    }

    .product-details strong {
      color: #333;
    }

    .buttons {
      margin-top: 20px;
    }

    .btn {
      padding: 10px 20px;
      border: none;
      font-size: 16px;
      color: white;
      cursor: pointer;
      border-radius: 5px;
      margin-right: 10px;
      text-decoration: none;
    }

    .add-btn {
      background-color: #27ae60;
    }

    .buy-btn {
      background-color: #e67e22;
    }
  </style>
</head>
<body>
  <nav class="nav">
    <h1 class="logo">Maison De Shine</h1>
    <ul class="navi">
      <li><a href="index.html">Home</a></li>
      <li><a href="userdashboard.php">Dashboard</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <div class="product-container">
    <div class="product-image">
      <img src="<?= $product['image'] ?>" alt="Product Image">
    </div>
    <div class="product-details">
      <h2><?= $product['name'] ?></h2>
      <p><strong>Brand:</strong> <?= $product['brand'] ?></p>
      <p><strong>Price:</strong> ₹<?= $product['price'] ?></p>
      <p><strong>Available Quantity:</strong> <?= $product['quantity'] ?></p>
      <p><strong>Description:</strong> <?= $product['detail'] ?></p>

      <div class="buttons">
        <a href="addtocart.php?id=<?= $product['id'] ?>" class="btn add-btn">Add to Cart</a>
        <a href="buynow.php?id=<?= $product['id'] ?>" class="btn buy-btn">Buy Now</a>
      </div>
    </div>
  </div>

</body>
</html>
