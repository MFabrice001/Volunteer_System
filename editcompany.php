<?php
  session_start();
  include "navbarcompany.php";
  include "DBConnect.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Profile</title>
  <style type="text/css">
    .form-control {
      width: 250px;
      height: 38px;
    }
    .form1 {
      margin: 0 540px;
    }
    label {
      color: white;
    }
  </style>
</head>
<body style="background-color: #004528;">

  <h2 style="text-align: center; color: #fff;">Edit Information</h2>

  <?php
    // Fetch current company data
    $sql = "SELECT * FROM company WHERE company_id = $1";
    $result = pg_query_params($db, $sql, array($_SESSION['login_user'])) or die(pg_last_error());

    $company = pg_fetch_assoc($result);
  ?>

  <div class="profile_info" style="text-align: center;">
    <span style="color: white;">Welcome,</span>  
    <h4 style="color: white;"><?php echo htmlspecialchars($_SESSION['login_user']); ?></h4>
  </div>
  <br><br>

  <div class="form1">
    <form action="" method="post" enctype="multipart/form-data">

      <label><h4><b>Company ID:</b></h4></label>
      <!-- Make company_id readonly to avoid accidental changes -->
      <input class="form-control" type="text" name="Company_ID" value="<?php echo htmlspecialchars($company['company_id']); ?>" readonly>

      <label><h4><b>Company Name:</b></h4></label>
      <input class="form-control" type="text" name="Company_Name" value="<?php echo htmlspecialchars($company['company_name']); ?>" required>

      <label><h4><b>Password:</b></h4></label>
      <input class="form-control" type="text" name="Company_Password" value="<?php echo htmlspecialchars($company['company_password']); ?>" required>

      <label><h4><b>Email:</b></h4></label>
      <input class="form-control" type="email" name="company_email" value="<?php echo htmlspecialchars($company['company_email']); ?>" required>

      <br>
      <div style="padding-left: 100px;">
        <button class="btn btn-default" type="submit" name="submit">Save</button>
      </div>
    </form>
  </div>

  <?php 
    if (isset($_POST['submit'])) {
      // Update company info
      $company_name = $_POST['Company_Name'];
      $company_password = $_POST['Company_Password'];
      $company_email = $_POST['company_email'];
      $company_id = $_SESSION['login_user']; // Use session company_id to update

      $update_sql = "UPDATE company SET company_name = $1, company_password = $2, company_email = $3 WHERE company_id = $4";
      $params = array($company_name, $company_password, $company_email, $company_id);

      if (pg_query_params($db, $update_sql, $params)) {
        echo '<script type="text/javascript">
                alert("Saved Successfully.");
                window.location = "CompanyProfile.php";
              </script>';
      } else {
        echo '<script type="text/javascript">
                alert("Error updating profile. Please try again.");
              </script>';
      }
    }
  ?>
</body>
</html>
