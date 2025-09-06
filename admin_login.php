<?php
  include "DBconnect.php";
  include "navbaradmin.php";
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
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
      <h1 style="text-align: center; font-size: 35px; font-family: Lucida Console;">Volunteer Management System</h1>
      <h1 style="text-align: center; font-size: 25px;">Admin Login Form</h1><br>
      <form name="login" action="" method="post">
        <div class="login">
          <input class="form-control" type="text" name="admin_id" placeholder="Admin ID" required=""> <br>
          <input class="form-control" type="password" name="admin_password" placeholder="Password" required=""> <br>
          <input class="btn btn-default" type="submit" name="submit" value="Login" style="color: black; width: 70px; height: 30px"> 
        </div>

        <p style="color: white; padding-left: 15px;">
          <br><br>
          <a style="color: yellow; text-decoration: none;" href="update_passwordadmin.php">Forgot password?</a>
        </p>
      </form>
    </div>
  </div>
</section>

<?php
  if (isset($_POST['submit'])) {
    $admin_id = $_POST['admin_id'];
    $admin_password = $_POST['admin_password'];

    $res = pg_query($db, "SELECT * FROM admin WHERE admin_id = '$admin_id' AND admin_password = '$admin_password';");

    if (pg_num_rows($res) == 0) {
      echo '<div class="alert alert-danger" style="width: 600px; margin-left: 370px; background-color: #de1313; color: white">
              <strong>The username and password don\'t match</strong>
            </div>';
    } else {
      $_SESSION['login_user'] = $admin_id;
      echo '<script type="text/javascript"> window.location="AdminProfile.php"; </script>';
    }
  }
?>
</body>
</html>
