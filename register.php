<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="stylesheet" href="login.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        
        <form class="regform" method="post">
            <h1  class="reg">REGISTRATION FORM</h1>

           <input class="box" type="text" placeholder="enter your name " name="name" >
            <input class="box" type="text" placeholder="enter your email " name="email" >
          <input class="box" type="text" placeholder="enter your number " name="number">
       <input class="box" type="password" placeholder="enter your password " name="password">
            <input class="sbmt" type="submit" name="submit">

        </form>
    <img src="2dfadb9552ad416f91d17372576a15e6.HD-720p-4.5Mbps-15165019.gif" alt="">

    </div>
    </div>

</body>

</html>
<?php
include('db.php');
if(isset($_POST['submit']))
{
    $name=$_POST['name'];
    $email=$_POST['email'];
    $number=$_POST['number'];
    $password=$_POST['password'];

$sql="INSERT INTO `register`(`name`, `email`, `number`, `password`) VALUES ('$name','$email','$number','$password')";
$result=mysqli_query($conn,$sql);
$loginsql="INSERT INTO `login`(`password`, `email`, `usertype`) VALUES ('$password','$email','user')";
$resultlogin=mysqli_query($conn,$loginsql);
if($result && $resultlogin)
{
    echo"<script>alert('registration successful')</script>";
}
}
?>
