<?php
session_start();
include('db.php');

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['userid'];

// Fetch user data
$sql = "SELECT * FROM register WHERE id = '$userid'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      background: #f4f6fa;
      color: #333;
      background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('./pic1.jpg');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      background-attachment: fixed;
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

    /* Welcome Box */
    .welcome-box {
      background: linear-gradient(135deg, rgba(26, 50, 80, 0.9) 0%, rgba(44, 82, 130, 0.9) 100%);
      color: white;
      padding: 30px;
      border-radius: 12px;
      margin: 20px auto;
      max-width: 1200px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      text-align: center;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .welcome-box h2 {
      font-size: 28px;
      margin-bottom: 10px;
      font-weight: 600;
    }

    .welcome-box p {
      font-size: 16px;
      opacity: 0.9;
    }

    .welcome-icon {
      font-size: 48px;
      margin-bottom: 15px;
    }

    /* Hero Section */
    .hero {
      height: calc(100vh - 70px);
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      width: 80%;
      max-width: 900px;
    }

    .card {
      background: rgba(255, 255, 255, 0.95);
      border-radius: 12px;
      padding: 40px;
      text-align: center;
      box-shadow: 0 8px 25px rgba(0,0,0,0.3);
      cursor: pointer;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .shop-card-img {
      width: 100%;
      height:400px;
      margin-bottom:10px;
      background: #1a3250;
      display:flex;
      align-items:center;
      justify-content:center;
      object-fit:contain;
      border-radius:15px;
    }
    .shop-card-img img {
      width: 80%;
      height: 80%;
      /* background: green; */
    }
    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 30px rgba(0,0,0,0.4);
      background: rgba(255, 255, 255, 1);
    }
    .card h2 {
      font-size: 22px;
      margin-bottom: 10px;
      color: #051b6c;
    }
    .card p {
      font-size: 15px;
      color: #666;
    }
  </style>
</head>
<body>
  <!-- Navigation -->
  <nav class="nav">
    <h1>User Dashboard</h1>
    <ul>
      <li><a href="product.php">Shop</a></li>
      <li><a href="book_slot.php">Book Slot</a></li>
      <li><a href="my_bookings.php">View Bookings</a></li>
      <li><a href="user_profile.php">Profile</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <!-- Welcome Box -->
  <div class="welcome-box">
    <div class="welcome-icon">👋</div>
    <h2>Welcome back, <?php echo htmlspecialchars($user['name']); ?>!</h2>
    <p>Manage your account, shop for products, and book your service slots</p>
  </div>

  <!-- Hero Section -->
  <section class="hero">
    <div class="grid">
      <div class="card" onclick="window.location.href='product.php'">
        <div class="shop-card-img">
          <img src="img (1).png" alt="">
        </div>
        <h2>🛒 Shop</h2>
        <p>Browse and purchase your favorite products.</p>
      </div>
      <div class="card" onclick="window.location.href='book_slot.php'">
        <div class="shop-card-img">
          <img src="img (2).png" alt="">
        </div>
        <h2>📅 Book Slot</h2>
        <p>Schedule your time slot quickly and easily.</p>
      </div>
    </div>
  </section>
</body>
</html>
