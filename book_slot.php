<?php
include("db.php");

// Fetch services
$services_list = mysqli_query($conn, "SELECT * FROM services");

// Generate slots for selected date
$slots_output = [];
if (isset($_GET['date'])) {
    $date = $_GET['date'];

    // Fetch slots for the selected date
    $slot_data = mysqli_query($conn, "SELECT * FROM slots WHERE slot_date='$date'");
    if (!$slot_data) {
        die("Error fetching slots: " . mysqli_error($conn));
    }

    while ($slot = mysqli_fetch_assoc($slot_data)) {
        $start = strtotime($slot['from_time']);
        $end   = strtotime($slot['to_time']);
        $slot_duration = $slot['slot_duration'];

        while ($start < $end) {
            $from_time = date("H:i", $start);
            $to_time   = date("H:i", $start + $slot_duration*60);

            // Check if booked
            $booked = mysqli_query($conn, "SELECT * FROM bookings 
                                           WHERE slot_id={$slot['id']} 
                                           AND booking_date='$date' 
                                           AND time_from='$from_time' 
                                           AND time_to='$to_time'");
            $is_booked = mysqli_num_rows($booked) > 0;

            $slots_output[] = [
                "slot_id" => $slot['id'],
                "from" => $from_time,
                "to" => $to_time,
                "is_booked" => $is_booked
            ];

            $start += $slot_duration*60;
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book Slot</title>
  <style>
    body {
      background:#f4f6fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin:0; padding:0;
      background-image: url('./shutterstock_2287564617.jpg');
      background-repeat: no-repeat;
      background-size: cover;
    }

    /* Navbar */
    .nav {
      background: #1a3250;
      padding:15px 40px;
      display:flex;
      justify-content:space-between;
      align-items:center;
      color:white;
      box-shadow:0 3px 6px rgba(0,0,0,0.15);
    }
    .nav h1 { font-size:22px; margin:0; color: #ffffff}
    .nav ul { list-style:none; display:flex; gap:25px; margin:0; padding:0; }
    .nav ul li a { color: white; text-decoration:none; font-weight:500; transition:0.3s; }
    .nav ul li a:hover { color: #ffe082; }

    /* Container */
    .container { max-width:1200px; margin:40px auto; padding:0 20px; }
    h1 { text-align:center; color: #1a3250; margin-bottom:25px; font-size:28px; }

    /* Date Form */
    .date-form { display:flex; justify-content:center; gap:10px; margin-bottom:30px; }
    .date-form input, .date-form button {
      padding:10px 14px; border-radius:6px; border:1px solid #ccc; font-size:15px;
    }
    .date-form button {
      background: #1a3250; color:white; border:none; cursor:pointer; transition:0.3s;
    }
    .date-form button:hover { background: #234d81; }

    /* Slots */
    .slots {
      display:grid;
      grid-template-columns:repeat(auto-fill, minmax(280px,1fr));
      gap:25px;
    }
    .slot {
      background:white; padding:20px; border-radius:12px;
      box-shadow:0 4px 10px rgba(0,0,0,0.08); transition:transform 0.2s;
    }
    .slot:hover { transform:translateY(-5px); }
    .slot h3 { margin:0 0 12px; font-size:18px; color:#333; }

    /* Booked Slot */
    .booked { background: #f8d7da; color: #1a3250; text-align:center; font-weight:bold; }

    /* Forms inside slot */
    .slot form { display:flex; flex-direction:column; gap:12px; }
    .slot label { font-size:14px; color:#555; }
    .slot input, .slot select { padding:10px; border:1px solid #ccc; border-radius:6px; font-size:14px; }
    .slot button {
      padding:12px; background:#b71c1c; color:white; border:none;
      border-radius:6px; cursor:pointer; font-weight:600; transition:0.3s;
    }
    .slot button:hover { background: #234d81; }
  </style>
</head>
<body>
<nav class="nav">
    <h1>User Dashboard</h1>
    <ul>
      <li><a href="userdashboard.php">Home</a></li>
      <li><a href="product.php">Shop</a></li>
      <li><a href="my_bookings.php">View Bookings</a></li>
      <li><a href="user_profile.php">Profile</a></li>
      <li><a href="logout.php">Logout</a></li>
    </ul>
  </nav>

  <div class="container">
    <h1>Book a Slot</h1>
    <form method="GET" class="date-form">
      <input type="date" name="date" required value="<?= isset($_GET['date']) ? $_GET['date'] : '' ?>">
      <button type="submit">Show Slots</button>
    </form>

    <?php if (!empty($slots_output)): ?>
      <h2 style="text-align:center;margin-bottom:25px;">Available Slots on <?= htmlspecialchars($_GET['date']) ?></h2>
      <div class="slots">
        <?php foreach ($slots_output as $s): ?>
          <div class="slot <?= $s['is_booked'] ? 'booked' : '' ?>">
            <h3><?= $s['from'] ?> - <?= $s['to'] ?></h3>
            <?php if (!$s['is_booked']): ?>
              <form method="POST" action="slotpayment.php">
                <input type="hidden" name="slot_id" value="<?= $s['slot_id'] ?>">
                <input type="hidden" name="booking_date" value="<?= $_GET['date'] ?>">
                <input type="hidden" name="time_from" value="<?= $s['from'] ?>">
                <input type="hidden" name="time_to" value="<?= $s['to'] ?>">

                <label>Car Details</label>
                <input type="text" name="car_details" required>

                <label>Service</label>
                <select name="service_id" required>
                  <?php
                    mysqli_data_seek($services_list, 0);
                    while ($svc = mysqli_fetch_assoc($services_list)): ?>
                      <option value="<?= $svc['id'] ?>"><?= $svc['service_name'] ?> (₹<?= $svc['price'] ?>)</option>
                  <?php endwhile; ?>
                </select>

                <button type="submit">Proceed to Payment</button>
              </form>
            <?php else: ?>
              <p>Already Booked</p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    <?php elseif (isset($_GET['date'])): ?>
      <p style="text-align:center;">No slots available for this date.</p>
    <?php endif; ?>
  </div>
</body>
</html>
