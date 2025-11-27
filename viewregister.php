<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration Records</title>

<!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
    body{
        background: #e4dbe4ff;
        height: 100vh;
        display: flex;
    }
    .main-content{
        margin-right: 50px;
        padding: 30px;
        width: 100%;
        margin-top:90px;
    }

    .table-container{
        background: #1b7899ff;
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0px 0px 12px rgba(0,0,0,0.1);
    }

    h2{
        font-weight: 600;
    }
</style>

</head>
<body>



<!-- Main Content -->
<div class="main-content">

    <div class="table-container">

        <h2 class="mb-4">Registration Records</h2>

        <?php
require("admin/connection.php");

$res = $con->query("
    SELECT r.*, c.country_name, s.state_name 
    FROM registration r
    LEFT JOIN country c ON r.Country = c.country_id
    LEFT JOIN state s ON r.State = s.state_id
");

$count = $res->num_rows;
?>


        <div class="table-responsive">
        <table class="table table-striped table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>S.No</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Mobile Number</th>
                    <th>Create Password</th>
                    <th>Confirm Password</th>
                    <th>Country</th>
                    <th>State</th>
                </tr>
            </thead>

            <tbody>
            <?php
            if($count > 0){
                $sn = 1;
                while($row = $res->fetch_assoc()){
            ?>
                <tr>
                    <td><?php echo $sn++; ?></td>
                    <td><?php echo $row["username"]; ?></td>
                    <td><?php echo $row["email"]; ?></td>
                    <td><?php echo $row["number"]; ?></td>
                    <td><?php echo $row["create_password"]; ?></td>
                    <td><?php echo $row["confirm_password"]; ?></td>
                    <td><?php echo $row["country_name"]; ?></td>
                    <td><?php echo $row["state_name"]; ?></td>
                </tr>
            <?php
                }
            }
            ?>
            </tbody>
        </table>
        </div>

    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
