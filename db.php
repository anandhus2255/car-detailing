<?php
$conn=mysqli_connect("localhost","root","","mds");
if(!$conn)
{
    echo"database is not connected";
}