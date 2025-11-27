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
  background: #3a3a3a;
  color: #fff;
}

.float-right { float: right; }

.navigation .submenu.open {
  display: block !important;
}

/* ✅ Sidebar Fix */
.side-bar {
  width: 220px;
  min-height: 80px;   /* sidebar height control */
  overflow-y: auto;
  overflow-x: hidden;
  background: #1C445F;
  color: white;
  padding: 15px;
  flex-shrink: 0;      /* prevent shrinking */
  border-radius: 8px;
}

/* ✅ Remove col-md-3 height override */
.col-md-3.side-bar {
  min-height: auto;
}

/* ✅ Main content alignment fix */
.main-content {
  flex: 1;
  padding: 30px;
  background: #c5a9a9ff;
  border-radius: 8px;
  box-shadow: 0 0 10px rgba(0,0,0,0.1);
  margin-left: 5px;   /* space between sidebar and content */
}

/* ✅ Flex container align properly */
.total-content {
  display: flex;
  align-items: flex-start;
  gap: 20px;
}
</style>
<title>Metro Panel Flat Bootstarp Resposive Website Template| Home :: w3layouts</title>
<link href="../css/bootstrap.css" rel="stylesheet" type='text/css' />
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
	<div class="total-content">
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
        <div class="main-content">
        <form action="../action.php" method="post" enctype="multipart/form-data" class="row g-3 needs-validation" novalidate>
            <center><h1><b>Employee Form</b></h1></center><br><br>
  <div class="col-md-6"> 
    <label for="validationCustom01" class="form-label">Employee Name </label><br><br>
    <input type="text" class="form-control" id="validationCustom01" value="" name="name" required>
   </div> 
    <div class="col-md-6"> 
      <label for="validationCustom03" class="form-label">Mobile Number</label> <br><br>
       <input type="text" class="form-control" id="validationCustom03" name="number" required> 
      </div> 
      <div class="col-md-6">
         <label for="validationCustom04" class="form-label">Employee Email Address</label> <br><br> 
      <input type="email" class="form-control" id="validationCustom03" name="email" required> </div> <br><br>
       <div class="col-md-6"> 
        <label for="validationCustom03" class="form-label">Date Of Birth</label> <br><br>
        <input type="date" class="form-control" id="validationCustom03" name="dob" required> </div>
         <br><br><br>
         <div class="col-md-6">
           <label for="validationCustom03" class="form-label">Gender</label> <br><br>
          Male <input type="radio" name="m" value="male" required> 
          Female <input type="radio" name="m" value="female" required></div>
           <br><br>
           <div class="col-md-6">
             <label for="validationCustom03" class="form-group"> </label>
              <input type="file" class="form-control" id="pic" name="pic"></div>
               
               <div class="col-md-6">
                 <div class="form-check">
                   <input class="form-check-input" type="checkbox" value="" id="invalidCheck" required> 
                 <label class="form-check-label" for="invalidCheck"> Agree to terms and conditions </label> 
                 <div class="invalid-feedback"> You must agree before submitting. </div> 
                </div>
                 </div> <br><br><br> 
                 <div class="col-4">
                   <input class="btn btn-primary" type="submit" value="Submit form" required>
                   </div>
                  </form> 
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
