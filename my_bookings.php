<?php
session_start();
include("db.php");

// Make sure user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['userid'];

$sql = "SELECT b.id, b.booking_date, b.time_from, b.time_to, 
               b.car_details, b.service_id, b.created_at
        FROM bookings b
        INNER JOIN register r ON b.user_id = r.id
        WHERE r.id = '$userid'
        ORDER BY b.booking_date DESC";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>
    <style>
      *{
        margin: 0;
        padding: 0;
      }
        body { font-family: Arial, sans-serif; background:#f4f4f9; }
        .container { width: 90%; margin: 30px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align:center; margin-bottom:20px; }
        table { width:100%; border-collapse: collapse; }
        th, td { border:1px solid #ddd; padding:10px; text-align:center; }
        th { background:#007BFF; color:#fff; }
        tr:nth-child(even) { background:#f9f9f9; }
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
    </style>
</head>
<body>
<nav class="nav">
    <h1>User Dashboard</h1>
    <ul>
      <li><a href="userdashboard.php">Home</a></li>
      <li><a href="product.php">Shop</a></li>
      <li><a href="book_slot.php">Book Slot</a></li>
      <li><a href="user_profile.php">Profile</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>
<div class="container">
    <h2>My Bookings</h2>
    <?php if (mysqli_num_rows($result) > 0) { ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Time</th>
                <th>Car Details</th>
                <th>Service ID</th>
                <th>Created At</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo date("d M Y", strtotime($row['booking_date'])); ?></td>
                    <td><?php echo $row['time_from'] . " - " . $row['time_to']; ?></td>
                    <td><?php echo htmlspecialchars($row['car_details']); ?></td>
                    <td><?php echo $row['service_id']; ?></td>
                    <td><?php echo date("d M Y H:i", strtotime($row['created_at'])); ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <p style="text-align:center; color:#777;">No bookings found.</p>
    <?php } ?>
</div>
</body>
</html>
