<?php
require("admin/connection.php");

if (isset($_POST["country_id"])) {

    $country_id = $_POST["country_id"];

    $res = $con->query("SELECT * FROM state WHERE country_id = '$country_id'");

    if ($res->num_rows > 0) {
        
        while ($row = $res->fetch_assoc())
             {
            echo '<option value="'.$row['state_id'].'">'.$row['state_name'].'</option>';
        }
    } else {
        echo '<option value="">No states available</option>';
    }
}
?>
