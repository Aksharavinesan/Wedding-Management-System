<!DOCTYPE html>
<html>
<head>
	<style>
		/* Sidebar submenu core styles */
.navigation .main-menu,
.navigation .main-menu ul {
  list-style: none;
  margin: 0;
  padding: 0;
}

.navigation .main-menu > li {
  position: relative;
}

/* submenu hidden by default */
.navigation .submenu {
  display: none;
  padding-left: 18px;
  margin-top: 4px;
  background: transparent;
}

/* submenu items */
.navigation .submenu li a {
  display: block;
  padding: 8px 10px;
  font-size: 14px;
  color: #cfcfcf;
  text-decoration: none;
}

.navigation .submenu li a:hover {
  background: #180537ff;
  color: #fff;
}

/* small helper for icon float */
.float-right { float: right; }

/* If your theme forcibly hides .submenu, this makes sure it can be toggled */
.navigation .submenu.open {
  display: block !important;
}
.side-bar {
  width: 200px ;
  min-height: 50px ; 
  overflow-y: auto ;
  overflow-x: hidden;
  background: #1C445F;
  color: white;
  padding: 15px;
  flex: 0 0 auto ;
}

/* Bootstrap’s col-md-3 makes it full height, override that */
.col-md-3.side-bar {
  min-height: 400px ;
}
</style>
<title>Metro Panel Flat Bootstarp Resposive Website Template| Home :: w3layouts</title>
<link href="../css/bootstrap.css" rel="stylesheet" type="text/css" />
<link href="../css/style.css" rel="stylesheet" type="text/css" media="all" />
<script src="../js/jquery.min.js"></script>
<link rel="stylesheet" href="../css/font-awesome.css">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Metro Panel Responsive web template, Bootstrap Web Templates, Flat Web Templates, Andriod Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<link href='http://fonts.googleapis.com/css?family=Open+Sans:300italic,400italic,600italic,700italic,800italic,400,300,600,700,800' rel='stylesheet' type='text/css'>
  </head>
<body>
<div class="total-content" style="display: flex;">
		<div class="col-md-3 side-bar">
			<div class="logo text-center">
				<a href="#"><img src="../images/logo.png" alt="" /></a>
			</div>
			<div class="navigation">
				<h3>Featured</h3>
				<ul>
					<li><a href="#"><i class="chat"></i></a></li>
					<li><a href="../viewregister.php">View Registers</a></li>
				</ul>
				<ul>
					<li><a href="#"><i class="user"></i></a></li>
					<li><a href="#">Users</a></li>
				</ul>
				<ul>
                <li><a href="#"><i class="art"></i>Employee</a>
                <ul class="submenu">
                <li><a href="addemploy.php"><i class="fa fa-user-plus"></i> Add Employee</a></li>
                <li><a href="viewemployee.php"><i class="fa fa-users"></i> View Employee</a></li>
                 </ul>
                </li>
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
					<li><a href="../dashboard.php">Dashboard</a></li>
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
<div class="main-content" style="flex: 1; padding: 20px;" >
<?php
require("../connection.php");
$res=$con->query("select * from employee");
$count=$res->num_rows;
?>

<table class="table table-bordered table-dark">
  <thead>
    <tr>
	  <th scope="col">S_no</th>
      <th scope="col">Employee_Name</th>
      <th scope="col">Mobile_Number</th>
      <th scope="col">Email_Address</th>
	  <th scope="col">DOB</th>
	  <th scope="col">Gender</th>
	  <th scope="col">Image</th>
	  <th scope="col">Edit</th>
	  <th scope="col">Delete</th>
    </tr>
  </thead>
<?php
if($count>0)
{
	$sn=1;
	while($row=$res->fetch_assoc())
	{
		?>
		<tbody>
		<tr>
			<td><?php echo $sn++; ?></td>
		<td><?php echo $row["Employee_Name"];?></td>
		<td><?php echo $row["Mobile_Number"];?></td>
		<td><?php echo $row["Email_Address"];?></td>
		<td><?php echo $row["DOB"];?></td>
		<td><?php echo $row["Gender"];?></td>
		<td><img src="../customer/<?php echo $row['Image']; ?>" alt="Image" width="100"></td>
		<td><a href="../edit.php?var=<?php echo $row["id"];?>"><button class="btn btn-primary">Edit</button></a></td>
		<td><a href="../delete.php?del=<?php echo $row["id"];?>"onclick="return confirm('Are you sure you want to delete this record?');"><button class="btn btn-danger">Delete</button></a></td>
		</tbody>
		<?php
	}
}
?>
</table>
</div>
</div>
<script>
$(document).ready(function() {
  $('.navigation li > a').click(function(e) {
    var submenu = $(this).next('.submenu');
    if (submenu.length) {
      e.preventDefault();
      submenu.toggleClass('open');
    }
  });
});
</script>

</body>
</html>