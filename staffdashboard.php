<?php
session_start();
include('db.php');

// Check if staff is logged in
if (!isset($_SESSION['staffid'])) {
    header("Location: login.php");
    exit();
}

$staffid = $_SESSION['staffid'];

// Fetch staff data
$sql = "SELECT * FROM staff WHERE id = '$staffid'";
$result = mysqli_query($conn, $sql);
$staff = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admindashboard.css">
    <title>Staff Dashboard | Maison De Shine</title>
<style>
     body{
             background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('./pic1.jpg');
             background-size: cover;
             background-position: center;
             background-repeat: no-repeat;
             background-attachment: fixed;
             background-color: #000;
             color: #fff;
             font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
</style>
<body>

    <nav class="nav">
        <h1 class="obj">Staff Dashboard</h1>
        <ul class="navi">
            <li><a href="staffdashboard.php">Home</a></li>
            <li><a href="addproduct.php">Add Product</a></li>
            <li><a href="manageproduct.php">Manage Products</a></li>
            <li><a href="view_orders.php">View Orders</a></li>
            <li><a href="manage_slots.php">Manage Slots</a></li>
            <li><a href="manage_services.php">Manage Services</a></li>
            <li><a href="manage_bookings.php">Manage Bookings</a></li>
            <li><a href="staff_profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
       </ul>
    </nav>

    <!-- Welcome Box -->
    <div class="welcome-box">
        <div class="welcome-icon">👨‍💼</div>
        <h2>Welcome back, <?php echo htmlspecialchars($staff['name']); ?>!</h2>
        <p>Manage products, orders, bookings, and services for Maison De Shine</p>
    </div>

 

</body>
</html>