<?php
session_start();
include('db.php');

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $update_sql = "UPDATE orders SET status='$status' WHERE id='$order_id'";
    mysqli_query($conn, $update_sql);
    echo "<script>alert('Order status updated!'); window.location.href='view_orders.php';</script>";
    exit();
}

// Fetch all orders with user and product details
$sql = "SELECT 
            o.id AS order_id,
            r.name AS customer_name,
            r.number AS customer_phone,
            r.email AS customer_email,
            p.name AS product_name,
            p.price AS product_price,
            o.total_amount,
            o.order_date,
            o.status
        FROM orders o
        JOIN register r ON o.userid = r.id
        JOIN products p ON o.productid = p.id
        ORDER BY o.order_date DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Staff - View Orders</title>
<style>
    /* Reset & base */
    * { margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    body { background:#f4f4f4; color:#333; padding-bottom:50px; }

    /* Navbar */
    .nav {
        background-color: #1a3250;
        height: 70px;
        display:flex;
        align-items:center;
        justify-content: space-between;
        padding: 0 40px;
        color:white;
        box-shadow: 0 3px 6px rgba(0,0,0,0.15);
        position: sticky;
        top: 0;
        z-index: 100;
    }
    .nav h1 {
        font-size: 24px;
        font-weight:bold;
    }
    .navi {
        list-style:none;
        display:flex;
        gap:25px;
    }
    .navi li a {
        color:white;
        text-decoration:none;
        font-size:16px;
        font-weight:500;
        padding:8px 12px;
        border-radius:5px;
        transition: background 0.3s, color 0.3s;
    }
    .navi li a:hover, .navi li a.active {
        background:white;
        color: #1a3250;
    }

    /* Container */
    .container {
        max-width:1200px;
        margin:40px auto;
        padding:0 20px;
    }

    h2 {
        text-align:center;
        color:#b71c1c;
        margin-bottom:20px;
        font-size:28px;
    }

    /* Table */
    table {
        width:100%;
        border-collapse:collapse;
        background:white;
        box-shadow:0 4px 12px rgba(0,0,0,0.1);
        border-radius:8px;
        overflow:hidden;
    }
    th, td {
        padding:12px 10px;
        text-align:center;
        border-bottom:1px solid #ddd;
    }
    th {
        background: #1a3250;
        color:white;
        font-weight:600;
        text-transform: uppercase;
    }
    tr:nth-child(even) {
        background: #f9f9f9;
    }

    select, button {
        padding:6px 10px;
        border-radius:5px;
        border:1px solid #ccc;
        font-size:14px;
        outline:none;
    }
    button {
        background: #1a3250;
        color:white;
        border:none;
        cursor:pointer;
        transition:background 0.3s;
    }
    button:hover {
        background:#880e4f;
    }

    /* Responsive */
    @media(max-width: 900px){
        table, thead, tbody, th, td, tr { display:block; }
        tr { margin-bottom:15px; border:1px solid #ddd; padding:10px; border-radius:8px; }
        th { display:none; }
        td { display:flex; justify-content: space-between; padding:8px 5px; }
        td:before { font-weight:bold; }
        td:nth-of-type(1):before { content:"Order ID"; }
        td:nth-of-type(2):before { content:"Customer"; }
        td:nth-of-type(3):before { content:"Phone"; }
        td:nth-of-type(4):before { content:"Email"; }
        td:nth-of-type(5):before { content:"Product"; }
        td:nth-of-type(6):before { content:"Price"; }
        td:nth-of-type(7):before { content:"Total"; }
        td:nth-of-type(8):before { content:"Date"; }
        td:nth-of-type(9):before { content:"Status"; }
        td:nth-of-type(10):before { content:"Action"; }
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
            <li> <a href="manageproduct.php">Manage product</a></li>
            <li> <a href="manage_slots.php">Manage Slots</a></li>
            <li> <a href="manage_services.php">Manage Services</a></li>
            <li> <a href="manage_bookings.php">Manage bookings</a></li>
            <li> <a href="logout.php">Logout</a></li>

       </ul>
    </nav>

<div class="container">
    <h2>All Orders</h2>
    <table>
        <tr>
            <th>Order ID</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Product</th>
            <th>Price</th>
            <th>Total</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['order_id'] ?></td>
            <td><?= htmlspecialchars($row['customer_name']) ?></td>
            <td><?= htmlspecialchars($row['customer_phone']) ?></td>
            <td><?= htmlspecialchars($row['customer_email']) ?></td>
            <td><?= htmlspecialchars($row['product_name']) ?></td>
            <td>₹<?= number_format($row['product_price'],2) ?></td>
            <td>₹<?= number_format($row['total_amount'],2) ?></td>
            <td><?= $row['order_date'] ?></td>
            <td>
                <form method="POST">
                    <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
                    <select name="status">
                        <option value="ordered" <?= ($row['status'] == 'ordered') ? 'selected' : '' ?>>Ordered</option>
                        <option value="shipped" <?= ($row['status'] == 'shipped') ? 'selected' : '' ?>>Shipped</option>
                        <option value="out of delivery" <?= ($row['status'] == 'out of delivery') ? 'selected' : '' ?>>Out of Delivery</option>
                        <option value="delivered" <?= ($row['status'] == 'delivered') ? 'selected' : '' ?>>Delivered</option>
                        <option value="cancelled" <?= ($row['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                    </select>
            </td>
            <td>
                    <button type="submit" name="update_status">Update</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
