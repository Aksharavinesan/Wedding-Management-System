<?php
session_start();
require("connection.php");
$name=$_REQUEST["username"];
$pswd=$_REQUEST["password"];
$res=$con->query("select * from admin where `username`='$name' AND `password`='$pswd'");
$count=$res->num_rows;

if($count>0)
{
    $_SESSION["username"]=$name;
    header("location:dashboard.php");
}
else 
{
    $_SESSION['error'] = "Invalid username or password";
    header("location:index.php");
}
?>