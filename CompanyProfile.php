<?php 
  session_start();
  include "DBConnect.php";
  include "navbarcompany.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Profile</title>
  <style type="text/css">
    .wrapper {
      width: 300px;
      margin: 0 auto;
      color: white;
    }
  </style>
</head>
<body style="background-color: #004528;">
  <div class="container">
    <form action="" method="post">
      <button class="btn btn-default" style="float: right; width: 70px;" name="submit1" type="submit">Edit</button>
    </form>

    <div class="wrapper">
      <?php
      if (isset($_POST['submit1'])) {
        echo '<script type="text/javascript">window.location="editcompany.php";</script>';
      }

      // Query company details based on logged-in user
      $q = pg_query_params($db, "SELECT * FROM company WHERE company_id = $1", array($_SESSION['login_user']));
      $row = pg_fetch_assoc($q);
      ?>

      <h2 style="text-align: center;">My Profile</h2>
      <br>

      <div style="text-align: center;">
        <b>Welcome, </b>
        <h4><?php echo htmlspecialchars($_SESSION['login_user']); ?></h4>
      </div>

      <b>
        <table class="table table-bordered" style="color: white;">
          <tr>
            <td><b>Company ID:</b></td>
            <td><?php echo htmlspecialchars($row['company_id']); ?></td>
          </tr>
          <tr>
            <td><b>Company Name:</b></td>
            <td><?php echo htmlspecialchars($row['company_name']); ?></td>
          </tr>
          <tr>
            <td><b>Email:</b></td>
            <td><?php echo htmlspecialchars($row['company_email']); ?></td>
          </tr>
          <tr>
            <td><b>Password:</b></td>
            <td><?php echo htmlspecialchars($row['company_password']); ?></td>
          </tr>
        </table>
      </b>
    </div>
  </div>
</body>
</html>
