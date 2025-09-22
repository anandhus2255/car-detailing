<?php
include("db.php");

$message = "";

// Delete Booking
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM bookings WHERE id=$id");
    $message = "🗑️ Booking deleted!";
}

// Fetch Bookings with Join
$query = "SELECT b.*, s.service_name, s.price 
          FROM bookings b 
          LEFT JOIN services s ON b.service_id = s.id 
          ORDER BY b.booking_date DESC, b.time_from ASC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Bookings</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      /* padding: 30px; */
      background: #f4f6fa;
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
      margin-bottom: 30px;
    }
    .nav h1 { color: white; font-size: 22px; }
    .nav ul { display: flex; list-style: none; }
    .nav ul li { margin-left: 20px; }
    .nav ul li a {
      color: white; text-decoration: none; font-size: 16px;
    }
    .nav ul li a:hover { color: #ffd43b; }

    h2 { color: #1a3250; text-align: center; margin-bottom: 20px; }

    .message {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .table-box {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }
    table th, table td {
      padding: 12px;
      border: 1px solid #ddd;
      text-align: center;
    }
    table th {
      background: #1a3250;
      color: white;
    }
    a.btn {
      padding: 6px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-size: 14px;
      margin: 0 3px;
    }
    .delete { background: #1a3250; color: white; }
  </style>
</head>
<body>

<nav class="nav">
        <h1 class="obj">Admindashboard</h1>
        <ul class="navi">
            <li > <a href="admindashboard.php">Dashboard</a></li>
            <li > <a href="manageuser.php">Manage user</a></li>
            <li> <a href="managestaff.php">Manage staff</a></li>
            <li> <a href="admin_manage_slots.php">Manage Slots</a></li>
            <li> <a href="admin_manage_services.php">Manage Services</a></li>
            <!-- <li> <a href="admin_manage_bookings.php">Manage Bookings</a></li> -->
            <li> <a href="logout.php">Logout</a></li>

       </ul>
    </nav>

  <div class="container">
    <h2>All Bookings</h2>

    <?php if ($message): ?>
      <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <div class="table-box">
      <table>
        <tr>
          <th>ID</th>
          <th>Date</th>
          <th>Time</th>
          <th>Car Details</th>
          <th>Service</th>
          <th>Price</th>
          <th>Actions</th>
        </tr>
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['booking_date'] ?></td>
              <td><?= $row['time_from'] ?> - <?= $row['time_to'] ?></td>
              <td><?= htmlspecialchars($row['car_details']) ?></td>
              <td><?= $row['service_name'] ?></td>
              <td>₹<?= $row['price'] ?></td>
              <td>
                <a href="?delete=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Delete this booking?')">Delete</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="7">No bookings found.</td></tr>
        <?php endif; ?>
      </table>
    </div>
  </div>

</body>
</html>
