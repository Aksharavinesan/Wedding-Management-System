<?php
require("connection.php");

$name = $_REQUEST["Category_Name"];
$id   = $_REQUEST["id"];
$file = $_FILES["pic"]["name"];

if (empty($file)) {
    // Update without changing the image
    $res = $con->query("UPDATE category 
                        SET Category_Name='$name'
                        WHERE id='$id'");

    if ($res) {
        header("Location: category/viewcategory.php");
    } else {
        echo "Error updating category: " . $con->error;
    }

} else {
    // Update with new image
    $res = $con->query("UPDATE category 
                        SET Category_Name='$name',
                            Category_Image='$file'
                        WHERE id='$id'");

    if ($res) {
        move_uploaded_file($_FILES["pic"]["tmp_name"], "customer/" . $file);
        header("Location: category/viewcategory.php");
    } else {
        echo "Error updating category: " . $con->error;
    }
}
?>
