<?php
require("connection.php");
$name=$_REQUEST["name"];
$number=$_REQUEST["number"];
$email=$_REQUEST["email"];
$dob=$_REQUEST["dob"];
$gender=$_REQUEST["m"];
$file=$_FILES["pic"]["name"];
$res=$con->query("insert into employee(Employee_Name,Mobile_Number,Email_Address,DOB,Gender,Image)VALUES('$name','$number','$email','$dob','$gender','$file')");
$count=mysqli_affected_rows($con);
move_uploaded_file($_FILES["pic"]["tmp_name"],"customer/".$file);
header("location:dashboard.php");