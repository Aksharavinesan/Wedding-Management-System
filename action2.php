<?php
require("admin/connection.php");
$name=$_REQUEST["username"];
$email=$_REQUEST["email"];
$mobile_number=$_REQUEST["number"];
$country=$_REQUEST["country"];
$state=$_REQUEST["state"];
$create_pswd=$_REQUEST["ctpswd"];
$confirm_pswd=$_REQUEST["conpswd"];
$res=$con->query("INSERT into registration(username,email,number,country,state,create_password,confirm_password)VALUES('$name','$email','$mobile_number','$country','$state','$create_pswd','$confirm_pswd')");
$count=mysqli_affected_rows($con);
header("location:loginform.php");