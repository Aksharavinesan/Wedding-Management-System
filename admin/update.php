<?php
require("connection.php");

$name   = $_REQUEST["name"];
$number = $_REQUEST["number"];
$email  = $_REQUEST["email"];
$dob    = $_REQUEST["dob"];
$gender = $_REQUEST["m"];
$id     = $_REQUEST["id"];
$file   = $_FILES["pic"]["name"];

if (empty($file))
     {
    // Update without changing the image
    $res = $con->query("UPDATE employee 
                        SET Employee_Name='$name',
                            Mobile_Number='$number',
                            Email_Address='$email',
                            DOB='$dob',
                            Gender='$gender'
                        WHERE id='$id'");
    
        header("Location:Employee/viewemployee.php");

} else {
    // Update with new image
    $res = $con->query("UPDATE employee 
                        SET Employee_Name='$name',
                            Mobile_Number='$number',
                            Email_Address='$email',
                            DOB='$dob',
                            Gender='$gender',
                            Image='$file'
                        WHERE id='$id'");
    
    
        move_uploaded_file($_FILES["pic"]["tmp_name"], "customer/" . $file);
        header("Location: Employee/addemploy.php");
       
}
?>
