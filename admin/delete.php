<?php
require("connection.php");
$id = $_REQUEST["del"];

$result = $con->query("SELECT Image FROM employee WHERE id='$id'");
if ($result && $result->num_rows > 0)
     {
    $row = $result->fetch_assoc();
    $imageName = $row['Image'];
     }
    // Folder-லிருந்து படத்தை நீக்குகிறோம்
    $imagePath = "img/" . $imageName;
    if (file_exists($imagePath)) 
        {
        unlink($imagePath);
    }

$res = $con->query("DELETE FROM employee WHERE `id` = '$id'");
     
if ($res) 
{
    header("Location: Employee/viewemployee.php");
} 
?>
