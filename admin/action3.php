<?php
require("connection.php");
$name=$_REQUEST["Category_Name"];
$file=$_FILES["pic"]["name"];
$res=$con->query("INSERT into category(Category_Name,Category_Image)VALUES('$name','$file')");
$count=mysqli_affected_rows($con);
move_uploaded_file($_FILES["pic"]["tmp_name"],"customer/".$file);
header("location:dashboard.php");