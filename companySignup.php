<?php
  session_start();
  include "DBConnect.php";
  include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>

  <title>Company Registration</title>
  <link rel="stylesheet" type="text/css" href="style.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> 

  <style type="text/css">
    section {
      margin-top: -20px;
    }
  </style>   
</head>
<body>

<section>
  <div class="reg_img">

    <div class="box2">
        <h1 style="text-align: center; font-size: 35px; font-family: Lucida Console;">Volunteer Management System</h1>
        <h1 style="text-align: center; font-size: 25px;">Company Registration Form</h1>

      <form name="Registration" action="" method="post">
        
        <div class="login">
          <input class="form-control" type="text" name="company_id" placeholder="Company ID" required> <br>
          <input class="form-control" type="text" name="company_name" placeholder="Company Name" required> <br>
          <input class="form-control" type="email" name="company_email" placeholder="Company Email" required> <br>
          <input class="form-control" type="password" name="company_password" placeholder="Password" required><br>

          <input class="btn btn-default" type="submit" name="submit" value="Sign Up" style="color: black; width: 70px; height: 30px"> 
        </div>
      </form>
    </div>
  </div>
</section>

<?php
if (isset($_POST['submit'])) {
    $company_id = trim($_POST['company_id']);
    $company_name = trim($_POST['company_name']);
    $company_email = trim($_POST['company_email']);
    $company_password = trim($_POST['company_password']);

    // Check if company_id already exists safely
    $checkStmt = pg_prepare($db, "check_company", 'SELECT company_id FROM company WHERE company_id = $1');
    $checkRes = pg_execute($db, "check_company", array($company_id));

    if (pg_num_rows($checkRes) > 0) {
        echo '<script>alert("The company ID already exists.");</script>';
    } else {
        // Insert new company using prepared statement
        $insertStmt = pg_prepare($db, "insert_company", 'INSERT INTO company (company_id, company_name, company_email, company_password) VALUES ($1, $2, $3, $4)');
        $insertRes = pg_execute($db, "insert_company", array($company_id, $company_name, $company_email, $company_password));

        if ($insertRes) {
            echo '<script>alert("Registration successful.");</script>';
        } else {
            echo '<script>alert("Registration failed. Please try again.");</script>';
        }
    }
}
?>

</body>
</html>
