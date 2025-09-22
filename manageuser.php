<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Manage Users | Maison De Shine</title>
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
      align-items: center;
      justify-content: space-between;
      padding: 0 40px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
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

    h1 {
      margin: 30px;
      text-align: center;
      color: #1a3250;
    }

    table {
      width: 90%;
      margin: 0 auto 50px;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    th, td {
      padding: 12px;
      text-align: center;
      border: 1px solid #ddd;
    }

    th {
      background-color: #1a3250;
      color: white;
    }

    button {
      padding: 6px 12px;
      border: none;
      border-radius: 4px;
      color: white;
      cursor: pointer;
    }

    button[name="block"] {
      background-color: #1a3250;
    }

    button[name="unblock"] {
      background-color: #5cb85c;
    }

    button:hover {
      opacity: 0.9;
    }

    form {
      display: inline;
    }
  </style>
</head>
<body>

<nav class="nav">
        <h1 class="obj">Admindashboard</h1>
        <ul class="navi">
            <li > <a href="admindashboard.php">Dashboard</a></li>
            <!-- <li > <a href="manageuser.php">Manage user</a></li> -->
            <li> <a href="managestaff.php">Manage staff</a></li>
            <li> <a href="admin_manage_slots.php">Manage Slots</a></li>
            <li> <a href="admin_manage_services.php">Manage Services</a></li>
            <li> <a href="admin_manage_bookings.php">Manage Bookings</a></li>
            <li> <a href="logout.php">Logout</a></li>

       </ul>
    </nav>

  <h1>Manage Users</h1>

  <table>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Number</th>
      <th>Password</th>
      <th>Status</th>
      <th>Action</th>
    </tr>

    <?php
    include('db.php');
    $sql = "SELECT * FROM register";
    $result = mysqli_query($conn, $sql);

    while ($data = mysqli_fetch_assoc($result)) {
        $id = $data['id'];
        echo "<tr>
          <td>{$data['id']}</td>
          <td>{$data['name']}</td>
          <td>{$data['email']}</td>
          <td>{$data['number']}</td>
          <td>{$data['password']}</td>
          <td>{$data['status']}</td>
          <td>
            <form method='POST'>
              <button type='submit' name='block' value='$id'>Block</button>
            </form>
            <form method='POST'>
              <button type='submit' name='unblock' value='$id'>Unblock</button>
            </form>
          </td>
        </tr>";
    }
    ?>
  </table>

</body>
</html>

<?php
include('db.php');

if (isset($_POST['block'])) {
    $id = $_POST['block'];
    $sql = "UPDATE `register` SET `status`='blocked' WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "<script>alert('User blocked successfully'); window.location.href='manageuser.php';</script>";
    }
}

if (isset($_POST['unblock'])) {
    $id = $_POST['unblock'];
    $sql = "UPDATE `register` SET `status`='active' WHERE id='$id'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo "<script>alert('User unblocked successfully'); window.location.href='manageuser.php';</script>";
    }
}
?>
