<?php
include('db.php');

// Fetch brand options
$brandResult = mysqli_query($conn, "SELECT DISTINCT brand FROM products");

// Get search and brand filter input
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filterBrand = isset($_GET['brand']) ? mysqli_real_escape_string($conn, $_GET['brand']) : '';

// Build product query with filters
$query = "SELECT * FROM products WHERE 1";

if (!empty($search)) {
    $query .= " AND name LIKE '%$search%'";
}

if (!empty($filterBrand)) {
    $query .= " AND brand = '$filterBrand'";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Dashboard | Maison De Shine</title>
  <style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
  background-color: #f4f4f4;
  color: #333;
}

.nav {
  background-color: #1a3250;
  height: 70px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 40px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}
    nav h1 {
      font-size: 22px;
      color: white;
    }
    nav ul {
      display: flex;
      list-style: none;
    }
    nav ul li {
      margin-left: 20px;
    }
    nav ul li a {
      color: white;
      text-decoration: none;
      font-size: 16px;
      transition: 0.3s;
    }
    nav ul li a:hover {
      color: #ffd43b;
    }

.logo {
  color: white;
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
  transition: color 0.3s ease;
}

.navi li a:hover {
  color: #f0c040;
}

.dashboard {
  padding: 50px 20px 20px;
  text-align: center;
}

.dashboard h1 {
  font-size: 36px;
  color: #1a3250;
  margin-bottom: 10px;
}

.dashboard p {
  font-size: 18px;
  color: #555;
}

.filter-form {
  text-align: center;
  margin-bottom: 30px;
}

.filter-form input,
.filter-form select {
  padding: 8px;
  margin-right: 10px;
  border-radius: 5px;
  border: 1px solid #ccc;
  font-size: 14px;
}

.filter-form button {
  padding: 8px 16px;
  font-size: 14px;
  background-color: #2980b9;
  border: none;
  border-radius: 5px;
  color: white;
  cursor: pointer;
}

.filter-form button:hover {
  background-color: #1c5d8c;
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
  transition: transform 0.2s ease;
}

.card:hover {
  transform: translateY(-5px);
}

.card img {
  width: 100%;
  height: 180px;
  object-fit: cover;
  border-radius: 6px;
  margin-bottom: 10px;
}

.card h3 {
  color: #1a3250;
  margin-bottom: 5px;
}

.card p {
  font-size: 14px;
  margin: 5px 0;
  color: #555;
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
  transition: background-color 0.3s ease;
}

.edit-btn {
  background-color: #2980b9;
}

.edit-btn:hover {
  background-color: #1c5d8c;
}
  </style>
</head>
<body>
<nav class="nav">
    <h1>User Dashboard</h1>
    <ul>
      <li><a href="userdashboard.php">Home</a></li>
      <li><a href="book_slot.php">Book Slot</a></li>
      <li><a href="my_bookings.php">View Bookings</a></li>
      <li><a href="user_profile.php">Profile</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <div class="dashboard">
    <h1>Welcome to User Dashboard</h1>
    <p>Manage your bookings, view history, and explore services!</p>
  </div>

  <!-- Search and Filter Form -->
  <div class="filter-form">
    <form method="GET">
      <input type="text" name="search" placeholder="Search by product name" value="<?= htmlspecialchars($search) ?>">
      <select name="brand">
        <option value="">All Brands</option>
        <?php while ($brand = mysqli_fetch_assoc($brandResult)) { ?>
          <option value="<?= $brand['brand'] ?>" <?= $filterBrand == $brand['brand'] ? 'selected' : '' ?>>
            <?= $brand['brand'] ?>
          </option>
        <?php } ?>
      </select>
      <button type="submit">Filter</button>
    </form>
  </div>

  <div class="card-container">
    <?php if (mysqli_num_rows($result) > 0): ?>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
      <div class="card">
          <img src="<?= $row['image'] ?>" alt="Product Image">
          <h3><?= $row['name'] ?></h3>
          <p><strong>Brand:</strong> <?= $row['brand'] ?></p>
          <p><strong>Price:</strong> ₹<?= $row['price'] ?></p>
          <p><strong>Quantity:</strong> <?= $row['quantity'] ?></p>
          <p><?= $row['detail'] ?></p>
          <a class="btn edit-btn" href="viewproduct.php?id=<?= $row['id'] ?>">View</a>
      </div>
      <?php } ?>
    <?php else: ?>
      <p style="text-align:center; color: #777;">No products found matching your criteria.</p>
    <?php endif; ?>
  </div>
</body>
</html>
