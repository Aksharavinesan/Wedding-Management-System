<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Form</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <div class="wrapper">
    <h2>Registration</h2>

    <?php require("admin/connection.php"); ?>

    <form action="action2.php" enctype="multipart/form-data" method="post">
      <div class="input-box">
        <input type="text" placeholder="Enter your name" name="username" required>
      </div>

      <div class="input-box">
        <input type="email" placeholder="Enter your email" name="email" required>
      </div>

      <div class="input-box">
        <input type="text" placeholder="Enter your mobile number" name="number" required>
      </div>

      <!-- ✅ Country Dropdown -->
      <div class="input-box">
        <select name="country" id="country" required>
          <option value="">Select your country</option>
          <?php
          require("admin/connection.php");
          $res=$con->query("SELECT * FROM country");
          if($res->num_rows>0)
            {
              while($row=$res->fetch_assoc())
                {
                ?>
                <option value="<?php echo $row['country_id'];?>">
                  <?php echo $row['country_name'];?>
                </option>
                <?php
              }
          }
          ?>
        </select>
      </div>

      <!-- ✅ State Dropdown -->
      <div class="input-box">
        <select name="state" id="state" required>
          <option value="">Select your state</option>
        </select>
      </div>

      <div class="input-box">
        <input type="password" placeholder="Create password" name="ctpswd" required>
      </div>

      <div class="input-box">
        <input type="password" placeholder="Confirm password" name="conpswd" required>
      </div>

      <div class="policy">
        <input type="checkbox" required>
        <h3>I accept all terms & conditions</h3>
      </div>

      <div class="input-box button">
        <input type="submit" value="Register Now">
      </div>

      <div class="text">
        <h3>Already have an account? <a href="loginform.php">Login now</a></h3>
      </div>
    </form>
  </div>

  <!-- ✅ Embedded CSS -->
  <style>
    *{
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }
    body{
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #4070f4;
    }
    .wrapper{
      position: relative;
      max-width: 430px;
      width: 100%;
      background: #fff;
      padding: 34px;
      border-radius: 6px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.2);
    }
    .wrapper h2{
      position: relative;
      font-size: 22px;
      font-weight: 600;
      color: #a40f0f;
    }
    .wrapper h2::before{
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      height: 3px;
      width: 28px;
      border-radius: 12px;
      background: #4070f4;
    }
    .wrapper form{
      margin-top: 30px;
    }
    .wrapper form .input-box{
      height: 52px;
      margin: 18px 0;
    }
    form .input-box input,
    form .input-box select {
      height: 100%;
      width: 100%;
      outline: none;
      padding: 0 15px;
      font-size: 17px;
      font-weight: 400;
      color: #6f6e6e;
      border: 1.5px solid #C7BEBE;
      border-bottom-width: 2.5px;
      border-radius: 6px;
      transition: all 0.3s ease;
      background: #fff;
    }
    .input-box input:focus,
    .input-box select:focus {
      border-color: #4070f4;
    }
    form .policy{
      display: flex;
      align-items: center;
    }
    form h3{
      color: #707070;
      font-size: 14px;
      font-weight: 500;
      margin-left: 10px;
    }
    .input-box.button input{
      color: #fff;
      letter-spacing: 1px;
      border: none;
      background: #4070f4;
      cursor: pointer;
    }
    .input-box.button input:hover{
      background: #0e4bf1;
    }
    form .text h3{
      color: #333;
      width: 100%;
      text-align: center;
    }
    form .text h3 a{
      color: #4070f4;
      text-decoration: none;
    }
    form .text h3 a:hover{
      text-decoration: underline;
    }
  </style>
    

<script>
$(document).ready(function ()
 {
    $("#country").change(function ()
     {
        var country_id = $(this).val();

       $.ajax({
      url: "st_search.php",
      type: "POST",
      data: { country_id: country_id },
      success: function (data){

        $("#state").html(data);
        
         }
       });
    });

   });
</script>
</body>
</html>
