<?php
include('db.php');

// Handle delete action
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    echo "<script>alert('Product deleted successfully'); window.location='manageproduct.php';</script>";
}

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

        .nav {
            background-color: #1a3250;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .navi {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .navi li a {
            text-decoration: none;
            color: white;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navi li a:hover {
            color: #ffcb05;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            padding: 20px;
        }

        .card {
            background-color: white;
            width: 300px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .card h3 {
            color: #9b2525;
            margin-bottom: 5px;
        }

        .card p {
            font-size: 14px;
            margin: 5px 0;
        }

        .btn {
            display: inline-block;
            margin: 10px 5px 0;
            padding: 8px 12px;
            font-size: 14px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }

        .edit-btn {
            background-color: #2980b9;
        }

        .delete-btn {
            background-color: #c0392b;
        }

        .edit-btn:hover, .delete-btn:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>
<nav class="nav">
        <h1 class="obj">Staffdashboard</h1>
        <ul class="navi">
            <li >home</li>
            <li> <a href="staffdashboard.php">Dashboard</a></li>
            <li> <a href="addproduct.php">Add Product</a></li>
            <li> <a href="view_orders.php">View order</a></li>
            <li> <a href="manage_slots.php">Manage Slots</a></li>
            <li> <a href="manage_services.php">Manage Services</a></li>
            <li> <a href="manage_bookings.php">Manage bookings</a></li>
            <li> <a href="logout.php">Logout</a></li>

       </ul>
    </nav>

    <h2>Manage Products</h2>

    <div class="card-container">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="card">
            <img src="<?= $row['image'] ?>" alt="Product Image">
            <h3><?= $row['name'] ?></h3>
            <p><strong>Brand:</strong> <?= $row['brand'] ?></p>
            <p><strong>Price:</strong> ₹<?= $row['price'] ?></p>
            <p><strong>Quantity:</strong> <?= $row['quantity'] ?></p>
            <p><?= $row['detail'] ?></p>
            <a class="btn edit-btn" href="editproduct.php?id=<?= $row['id'] ?>">Edit</a>
            <a class="btn delete-btn" href="manageproduct.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure to delete this product?');">Delete</a>
        </div>
        <?php } ?>
    </div>

</body>
</html>
