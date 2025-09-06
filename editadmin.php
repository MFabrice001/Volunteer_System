<?php
	include "navbaradmin.php";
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
		$sql = "SELECT * FROM admin WHERE admin_id='$_SESSION[login_user]'";
		$result = pg_query($db, $sql) or die (pg_last_error());

		while ($row = pg_fetch_assoc($result)) {
			$admin_id = $row['admin_id'];
			$admin_name = $row['admin_name'];
			$admin_email = $row['admin_email'];
			$admin_password = $row['admin_password'];
		}
	?>

	<div class="profile_info" style="text-align: center;">
		<span style="color: white;">Welcome,</span>	
		<h4 style="color: white;"><?php echo $_SESSION['login_user']; ?></h4>
	</div><br><br>

	<div class="form1">
		<form action="" method="post">

			<label><h4><b>Admin ID</b></h4></label>
			<input class="form-control" type="text" name="admin_id" value="<?php echo $admin_id; ?>">

			<label><h4><b>Name</b></h4></label>
			<input class="form-control" type="text" name="admin_name" value="<?php echo $admin_name; ?>">

			<label><h4><b>Password</b></h4></label>
			<input class="form-control" type="text" name="admin_password" value="<?php echo $admin_password; ?>">

			<label><h4><b>Email</b></h4></label>
			<input class="form-control" type="text" name="admin_email" value="<?php echo $admin_email; ?>">

			<br>
			<div style="padding-left: 100px;">
				<button class="btn btn-default" type="submit" name="submit">Save</button>
			</div>
		</form>
	</div>

	<?php 
		if (isset($_POST['submit'])) {
			$admin_id = $_POST['admin_id'];
			$admin_name = $_POST['admin_name'];
			$admin_password = $_POST['admin_password'];
			$admin_email = $_POST['admin_email'];

			$sql1 = "UPDATE admin SET 
						admin_id='$admin_id', 
						admin_name='$admin_name', 
						admin_password='$admin_password', 
						admin_email='$admin_email' 
						WHERE admin_id='".$_SESSION['login_user']."';";

			if (pg_query($db, $sql1)) {
				// Update session if ID changed
				$_SESSION['login_user'] = $admin_id;
				?>
				<script type="text/javascript">
					alert("Saved Successfully.");
					window.location = "AdminProfile.php";
				</script>
				<?php
			}
		}
	?>
</body>
</html>
