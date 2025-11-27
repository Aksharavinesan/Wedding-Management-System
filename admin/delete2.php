<?php
require("connection.php");
$id = $_REQUEST["del"];

$result = $con->query("SELECT Category_Image FROM category WHERE id='$id'");
if ($result && $result->num_rows > 0)
     {
    $row = $result->fetch_assoc();
    $imageName = $row['Category_Image'];
     }
    // Folder-லிருந்து படத்தை நீக்குகிறோம்
    $imagePath = "img/" . $imageName;
    if (file_exists($imagePath)) 
        {
        unlink($imagePath);
    }

$res = $con->query("DELETE FROM category WHERE `id` = '$id'");
     
if ($res) 
{
    header("Location: category/viewcategory.php");
} 
?>
