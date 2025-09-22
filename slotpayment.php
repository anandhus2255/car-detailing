<?php
session_start();
include("db.php");

if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['confirm_payment'])) {
    $slot_id      = $_POST['slot_id'];
    $booking_date = $_POST['booking_date'];
    $time_from    = $_POST['time_from'];
    $time_to      = $_POST['time_to'];
    $car_details  = $_POST['car_details'];
    $service_id   = $_POST['service_id'];

    // ✅ Get logged in user id from session
    $user_id = $_SESSION['userid'];

    $query = "INSERT INTO bookings 
                (slot_id, booking_date, time_from, time_to, car_details, service_id, user_id) 
              VALUES 
                ($slot_id, '$booking_date', '$time_from', '$time_to', '$car_details', $service_id, $user_id)";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('✅ Payment successful & Slot booked!');
                window.location.href = 'book_slot.php';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error: " . mysqli_error($conn) . "');
                window.location.href = 'book_slot.php';
              </script>";
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f8f9fa; }
    .container { max-width:500px; margin:50px auto; background:#fff; padding:30px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1);}
    h1 { text-align:center; color:#dc3545; margin-bottom:20px; }
    .option { margin-bottom:20px; }
    .hidden { display:none; }
    label { display:block; margin:10px 0 5px; }
    input { width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:5px; }
    button { width:100%; padding:12px; background:#dc3545; color:white; border:none; border-radius:6px; font-size:16px; cursor:pointer; }
    button:hover { background:#b51c1c; }
    .message { text-align:center; margin-top:15px; font-weight:bold; }
  </style>
  <script>
    function togglePayment(type) {
      document.getElementById('upi').style.display = (type === 'upi') ? 'block' : 'none';
      document.getElementById('card').style.display = (type === 'card') ? 'block' : 'none';
    }
  </script>
</head>
<body>
  <div class="container">
    <h1>Payment</h1>

    <?php if(isset($message)): ?>
      <div class="message"><?= $message ?></div>
    <?php else: ?>
      <form method="POST">
        <!-- Hidden booking data -->
        <input type="hidden" name="slot_id" value="<?= $_POST['slot_id'] ?>">
        <input type="hidden" name="booking_date" value="<?= $_POST['booking_date'] ?>">
        <input type="hidden" name="time_from" value="<?= $_POST['time_from'] ?>">
        <input type="hidden" name="time_to" value="<?= $_POST['time_to'] ?>">
        <input type="hidden" name="car_details" value="<?= $_POST['car_details'] ?>">
        <input type="hidden" name="service_id" value="<?= $_POST['service_id'] ?>">

        <div class="option">
          <label><input type="radio" name="pay_method" value="upi" onclick="togglePayment('upi')" required> Pay with UPI</label>
          <label><input type="radio" name="pay_method" value="card" onclick="togglePayment('card')"> Pay with Card</label>
        </div>

        <!-- UPI -->
        <div id="upi" class="hidden">
          <label>UPI ID</label>
          <input type="text" name="upi_id" placeholder="example@upi">
        </div>

        <!-- Card -->
        <div id="card" class="hidden">
          <label>Card Number</label>
          <input type="text" name="card_number" placeholder="XXXX-XXXX-XXXX-XXXX">
          <label>Expiry Date</label>
          <input type="text" name="expiry" placeholder="MM/YY">
          <label>CVV</label>
          <input type="password" name="cvv" placeholder="123">
        </div>

        <button type="submit" name="confirm_payment">Pay & Book</button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
