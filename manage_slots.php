<?php
include("db.php");

$message = "";

// Handle add or update
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $slot_date  = $_POST['slot_date'];  
    $from_time  = $_POST['from_time'];
    $to_time    = $_POST['to_time'];
    $num_slots  = (int)$_POST['num_slots'];
    $slot_id    = isset($_POST['slot_id']) ? (int)$_POST['slot_id'] : 0;

    $start = strtotime($from_time);
    $end   = strtotime($to_time);

    if ($end > $start && $num_slots > 0) {
        $total_minutes = ($end - $start) / 60;
        $slot_duration = floor($total_minutes / $num_slots);

        if ($slot_id > 0) {
            // Update
            $query = "UPDATE slots 
                      SET slot_date='$slot_date', from_time='$from_time', to_time='$to_time', 
                          num_slots=$num_slots, slot_duration=$slot_duration 
                      WHERE id=$slot_id";
        } else {
            // Insert
            $query = "INSERT INTO slots (slot_date, from_time, to_time, num_slots, slot_duration) 
                      VALUES ('$slot_date', '$from_time', '$to_time', $num_slots, $slot_duration)";
        }

        if (mysqli_query($conn, $query)) {
            $message = "✅ Slots saved successfully!";
        } else {
            $message = "❌ Error: " . mysqli_error($conn);
        }
    } else {
        $message = "⚠️ Invalid input. Please check times and slots.";
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    $delete_id = (int)$_GET['delete'];
    if (mysqli_query($conn, "DELETE FROM slots WHERE id=$delete_id")) {
        $message = "🗑️ Slot deleted successfully!";
    } else {
        $message = "❌ Error deleting: " . mysqli_error($conn);
    }
}

// Fetch slot for editing
$edit_slot = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $edit_slot = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM slots WHERE id=$edit_id"));
}

// Fetch all slots
$slots = mysqli_query($conn, "SELECT * FROM slots ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Slots</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, sans-serif; }
    body { background-color: #f4f4f4; color: #333; padding-bottom: 50px; }

    .nav { background-color: #1a3250; height: 80px; display:flex; justify-content:space-between; align-items:center; padding:0 40px; color:white; }
    .obj { font-size: 24px; font-weight: bold; }
    .navi { list-style:none; display:flex; gap:30px; }
    .navi li a { color:white; text-decoration:none; font-size:18px; }
    .navi li a:hover { color:#f0c040; }

    .container { padding:30px; }
    form { background:white; padding:20px; border-radius:10px; width:400px; margin-bottom:30px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
    label { display:block; margin:10px 0 5px; }
    input, select { width:100%; padding:8px; margin-bottom:15px; border:1px solid #ccc; border-radius:6px; }
    button { padding:10px 15px; background: #1a3250; color:white; border:none; border-radius:6px; cursor:pointer; }
    button:hover { background:#a52d2d; }
    .message { margin:15px 0; font-weight:bold; color:green; }

    table { width:100%; border-collapse:collapse; margin-top:20px; background:white; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
    th, td { padding:12px; border:1px solid #ddd; text-align:center; }
    th { background:#1a3250; color:white; }
    tr:nth-child(even) { background:#f9f9f9; }
    .edit-btn { background:#ffc107; color:black; padding:5px 10px; border:none; border-radius:4px; text-decoration:none; }
    .edit-btn:hover { background:#e0a800; }
    .delete-btn { background:#dc3545; color:white; padding:5px 10px; border:none; border-radius:4px; text-decoration:none; }
    .delete-btn:hover { background:#b52a37; }
  </style>
</head>
<body>
<nav class="nav">
        <h1 class="obj">Staffdashboard</h1>
        <ul class="navi">
            <li >home</li>
            <li> <a href="staffdashboard.php">Dashboard</a></li>
            <li> <a href="addproduct.php">Add Product</a></li>
            <li> <a href="manageproduct.php">Manage product</a></li>
            <li> <a href="view_orders.php">View order</a></li>
            <li> <a href="manage_services.php">Manage Services</a></li>
            <li> <a href="manage_bookings.php">Manage bookings</a></li>
            <li> <a href="logout.php">Logout</a></li>

       </ul>
    </nav>

  <div class="container">
    <h1>Manage Slots</h1>

    <form method="POST">
      <input type="hidden" name="slot_id" value="<?= $edit_slot['id'] ?? '' ?>">

      <label for="slot_date">Select Date</label>
      <input type="date" name="slot_date" required value="<?= $edit_slot['slot_date'] ?? '' ?>">

      <label for="from_time">From Time</label>
      <input type="time" name="from_time" required value="<?= $edit_slot['from_time'] ?? '' ?>">

      <label for="to_time">To Time</label>
      <input type="time" name="to_time" required value="<?= $edit_slot['to_time'] ?? '' ?>">

      <label for="num_slots">Number of Slots</label>
      <input type="number" name="num_slots" min="1" required value="<?= $edit_slot['num_slots'] ?? '' ?>">

      <button type="submit"><?= $edit_slot ? "Update Slot" : "Add Slots" ?></button>
    </form>

    <?php if ($message): ?>
      <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <h2>All Slots</h2>
    <table>
      <tr>
        <th>ID</th>
        <th>Date</th>
        <th>From</th>
        <th>To</th>
        <th>No. of Slots</th>
        <th>Slot Duration (mins)</th>
        <th>Created</th>
        <th>Action</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($slots)): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['slot_date'] ?></td>
          <td><?= $row['from_time'] ?></td>
          <td><?= $row['to_time'] ?></td>
          <td><?= $row['num_slots'] ?></td>
          <td><?= $row['slot_duration'] ?></td>
          <td><?= $row['created_at'] ?></td>
          <td>
            <a class="edit-btn" href="manage_slots.php?edit=<?= $row['id'] ?>">Edit</a>
            <a class="delete-btn" href="manage_slots.php?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this slot?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
