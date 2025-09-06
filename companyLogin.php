<?php
  session_start();
  include "DBconnect.php";
  include "navbarcompany.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Company Login</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <style type="text/css">
    section {
      margin-top: -20px;
    }
  </style>   
</head>
<body>

<section>
  <div class="log_img">
   <br>
    <div class="box1">
        <h1 style="text-align: center; font-size: 35px;font-family: Lucida Console;">Volunteer Management System</h1>
        <h1 style="text-align: center; font-size: 25px;">User Login Form</h1><br>
      <form name="login" action="" method="post">
        
        <div class="login">
          <input class="form-control" type="text" name="company_id" placeholder="Company ID" required> <br>
          <input class="form-control" type="password" name="company_password" placeholder="Password" required> <br>
          <input class="btn btn-default" type="submit" name="submit" value="Login" style="color: black; width: 70px; height: 30px"> 
        </div>
      
      <p style="color: white; padding-left: 15px;">
        <br><br>
        <a style="color:yellow;text-decoration: none;" href="update_passwordcompany.php">Forgot password?</a> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        New to this website? <a style="color: yellow; text-decoration: none;" href="companySignup.php">&nbsp;Sign Up</a>
      </p>
    </form>
    </div>
  </div>
</section>

<?php
  if (isset($_POST['submit'])) {
    $company_id = $_POST['company_id'];
    $company_password = $_POST['company_password'];

    // Prepare the query to prevent SQL injection
    $result = pg_prepare($db, "login_query", 'SELECT * FROM company WHERE company_id = $1 AND company_password = $2');
    $res = pg_execute($db, "login_query", array($company_id, $company_password));

    if (!$res) {
      echo "<div class='alert alert-danger' style='width: 600px; margin-left: 370px; background-color: #de1313; color: white'>
              <strong>Database error occurred.</strong>
            </div>";
    } else {
      $count = pg_num_rows($res);

      if ($count == 0) {
        echo "<div class='alert alert-danger' style='width: 600px; margin-left: 370px; background-color: #de1313; color: white'>
                <strong>The username and password don't match.</strong>
              </div>";
      } else {
        $row = pg_fetch_assoc($res);
        $_SESSION['login_user'] = $row['company_id'];
        $_SESSION['company_name'] = $row['company_name'];
        // Redirect to company profile page after successful login
        echo "<script>window.location='CompanyProfile.php';</script>";
      }
    }
  }
?>

</body>
</html>
