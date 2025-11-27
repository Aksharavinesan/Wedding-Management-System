<!DOCTYPE html>
<html>
<head>
<title>Metro Panel Flat Bootstarp Resposive Website Template| Home :: w3layouts</title>
<link href="css/bootstrap.css" rel="stylesheet" type='text/css' />
<link href="css/style.css" rel="stylesheet" type="text/css" media="all" />
<script src="js/jquery.min.js"></script>
<link rel="stylesheet" href="css/font-awesome.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Metro Panel Responsive web template, Bootstrap Web Templates, Flat Web Templates, Andriod Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>

<body>
	<div class="total-content">
		<div class="col-md-3 side-bar">
			<div class="logo text-center">
				<a href="#"><img src="images/logo.png" alt="" /></a>
			</div>
			<div class="navigation">
				<h3>Featured</h3>
				<ul>
					<li><a href="#"><i class="chat"></i></a></li>
					<li><a href="#">Charts</a></li>
				</ul>
				<ul>
                <li><a href="#"><i class="art"></i>Employee</a>
                <ul class="submenu">
                <li><a href="Employee/addemploy.php"><i class="fa fa-user-plus"></i> Add Employee</a></li>
                <li><a href="Employee/viewemployee.php"><i class="fa fa-users"></i> View Employee</a></li>
                 </ul>
                </li>
               </ul>
               <ul>
					<li><a href="#"><i class="user"></i></a></li>
					<li><a href="#">Users</a></li>
				</ul>
				<ul>
					<li><a href="#"><i class="speed"></i>Category</a>
					<ul class="submenu">
                        <li><a href="../category/addcategory.php"><i class="fa fa-user-plus"></i>Add Category</a></li>
                        <li><a href="../category/viewcategory.php"><i class="fa fa-users"></i>View Category</a><li>
				</ul>
                </li>
                </ul>
				
				<ul>
					<li><a href="#"><i class="setting"></i></a></li>
					<li><a href="#">Settings</a></li>
				</ul>
			</div>
			<div class="navigation">
				<h3>Navigation</h3>
				<ul>
					<li><a href="#"><i class="dash"></i></a></li>
					<li><a href="dashboard.php">Dashboard</a></li>
				</ul>
				<ul>
					<li><a href="#"><i class="mail"></i></a></li>
					<li><a href="#">Emails</a></li>
				</ul>
				<ul>
					<li><a href="#"><i class="cal"></i></a></li>
					<li><a href="#">Calendar</a></li>
				</ul>
				<ul>
					<li><a href="#"><i class="page"></i></a></li>
					<li><a href="#">Pages</a></li>
				</ul>
			</div>
			<div class="navigation">
				<h3>All Others</h3>
				<ul>
					<li><a href="#"><i class="rev"></i></a></li>
					<li><a href="#">Revenue</a></li>
				</ul>
				<ul>
					<li><a href="#"><i class="pic"></i></a></li>
					<li><a href="#">Pictures</a></li>
				</ul>
				<ul>
					<li><a href="#"><i class="faq"></i></a></li>
					<li><a href="#">FAQs</a></li>
				</ul>
			</div>
		</div>
        <?php
        require("connection.php");
        $id=$_REQUEST["var"];
        $res=$con->query("select * from category where `id`=$id ");
        $count=$res->num_rows;
        if($count>0)
        {
          $row=$res->fetch_assoc();
        }
        
        ?>
        <form action=update2.php enctype="multipart/form-data" method="post" class="row g-3 needs-validation" novalidate>
            <center><h1><b>Edit Category Form</b></h1></center><br><br>
  <div class="col-md-6">
    <label for="validationCustom01" class="form-label">Category_Name </label>
	<br><br>
    <input type="text" class="form-control" id="validationCustom01" value="<?php echo $row["Category_Name"];?>" name="Category_Name" required>
  </div>
  <br><br><br><br><br>
  <div class="col-md-6">
    <img src="../customer/<?php echo $row['Category_Image']; ?>" alt="Image" width="100">
   <input type="file" name="pic" value="<?php echo $row["Category_Image"];?>">
   <input type="hidden" value="<?php echo $row["id"];?>" name="id">
  </div>
  <br><br>
  <div class="col-4">
    <input class="btn btn-primary" type="submit" value="Submit form" required>
  </div>
	</div>
</form>
</body>
</html>