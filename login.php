<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login | Maison De Shine</title>
  <link rel="stylesheet" href="login.css" />
</head>
<body>
  <nav class="nav">
    <h1 class="logo">Maison De Shine</h1>
    <ul class="navi">
      <li><a href="index.html">Home</a></li>
      <li><a href="login.php">Login</a></li>
      <li><a href="register.php">Register</a></li>
    </ul>
  </nav>
  
  <div class="img-container">
  <div class="main">
    
    <form class="regform" method="POST">
      <h1 class="reg">LOGIN PAGE</h1>
      <input class="box" type="text" placeholder="Enter your email" name="email" required />
      <input class="box" type="password" placeholder="Enter your password" name="password" required />
      <input class="sbmt" type="submit" name="submit" value="Login" />
    </form>
    
    <img src="2dfadb9552ad416f91d17372576a15e6.HD-720p-4.5Mbps-15165019.gif" alt="">
    </div>
    
  </div>
</body>
</html>

<?php
session_start();
include('db.php');

if (isset($_POST['submit'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM login WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);

        if ($data['usertype'] == 'user') {
            $sqluser = "SELECT * FROM register WHERE email='$email' AND password='$password'";
            $resultuser = mysqli_query($conn, $sqluser);
            $datauser = mysqli_fetch_assoc($resultuser);

            if ($datauser['status'] == 'active') {
              $_SESSION['userid'] = $datauser['id'];
                header("Location: userdashboard.php");
                exit();
            } else {
                echo "<script>alert('User restricted');</script>";
            }
        } elseif ($data['usertype'] == 'staff') {
            $sqlstaff = "SELECT * FROM staff WHERE email='$email' AND password='$password'";
            $resultstaff = mysqli_query($conn, $sqlstaff);
            $datastaff = mysqli_fetch_assoc($resultstaff);
            
            if ($datastaff['status'] == 'active') {
                $_SESSION['staffid'] = $datastaff['id'];
                header("Location: staffdashboard.php");
                exit();
            } else {
                echo "<script>alert('Staff account restricted');</script>";
            }
        } else {
            header("Location: admindashboard.php");
            exit();
        }
    } else {
        echo "<script>alert('Invalid credentials');</script>";
    }
}
?>
