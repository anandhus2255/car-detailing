<?php
include("db.php");

$message = "";

// Add Service
if (isset($_POST['add_service'])) {
    $name = $_POST['service_name'];
    $price = $_POST['price'];

    $query = "INSERT INTO services (service_name,  price) 
              VALUES ('$name', $price)";
    if (mysqli_query($conn, $query)) {
        $message = "✅ Service added successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Update Service
if (isset($_POST['update_service'])) {
    $id    = $_POST['id'];
    $name  = $_POST['service_name'];
    $desc  = $_POST['description'];
    $price = $_POST['price'];

    $query = "UPDATE services 
              SET service_name='$name', description='$desc', price=$price 
              WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        $message = "✅ Service updated successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

// Delete Service
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM services WHERE id=$id");
    $message = "🗑️ Service deleted!";
}

// Fetch all services
$result = mysqli_query($conn, "SELECT * FROM services");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Services</title>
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

    h2 { color: #051b6c; text-align: center; }

    .message {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
    }

    .form-box, .table-box {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    form input, form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }

    form button {
      padding: 10px 20px;
      background: #1a3250;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    form button:hover { background: #234d81; }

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
    .edit { background: #ffc107; color: black; }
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
            <!-- <li> <a href="admin_manage_services.php">Manage Services</a></li> -->
            <li> <a href="admin_manage_bookings.php">Manage Bookings</a></li>
            <li> <a href="logout.php">Logout</a></li>

       </ul>
    </nav>

  <div class="container">
    <h2>Manage Services</h2>

    <?php if ($message): ?>
      <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <!-- Add Service Form -->
    <div class="form-box">
      <h3>Add New Service</h3>
      <form method="POST">
        <input type="text" name="service_name" placeholder="Service Name" required>
        <input type="number" name="price" placeholder="Price" required>
        <button type="submit" name="add_service">Add Service</button>
      </form>
    </div>

    <!-- Service List -->
    <div class="table-box">
      <h3>All Services</h3>
      <table>
        <tr>
          <th>ID</th>
          <th>Service Name</th>
          <th>Price (₹)</th>
          <th>Actions</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <form method="POST">
              <td><?= $row['id'] ?><input type="hidden" name="id" value="<?= $row['id'] ?>"></td>
              <td><input type="text" name="service_name" value="<?= $row['service_name'] ?>" required></td>
              <td><input type="number" name="price" value="<?= $row['price'] ?>" required></td>
              <td>
                <button type="submit" name="update_service" class="btn edit">Update</button>
                <a href="?delete=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Delete this service?')">Delete</a>
              </td>
            </form>
          </tr>
        <?php endwhile; ?>
      </table>
    </div>
  </div>

</body>
</html>
