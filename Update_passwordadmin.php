<?php 
	include "DBConnect.php";
	include "navbaradmin.php";
?>

<!DOCTYPE html>
<html>
<head>
	<title>Change Password</title>
	<style type="text/css">
		body {
			height: 100vh;
			margin: 0;
			background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url("images/7.jpg");
			background-size: cover;
			background-repeat: no-repeat;
			font-family: Arial, sans-serif;
			color: #fff;
		}
		.page-content {
			display: flex;
			justify-content: center;
			align-items: center;
			height: calc(100vh - 60px); /* Adjust height for navbar */
			padding-top: 20px;
		}
		.wrapper {
			width: 400px;
			background-color: rgba(0, 0, 0, 0.85);
			padding: 30px;
			border-radius: 10px;
			box-shadow: 0 0 10px rgba(255,255,255,0.2);
		}
		h1 {
			text-align: center;
			font-size: 28px;
			color: #FFD700;
			font-family: 'Lucida Console';
			margin-bottom: 25px;
		}
		.form-control {
			width: 100%;
			padding: 10px;
			margin-bottom: 15px;
			border-radius: 5px;
			border: none;
			font-size: 16px;
		}
		.btn-default {
			background-color: #FFD700;
			color: #000;
			font-weight: bold;
			border: none;
			padding: 10px 20px;
			border-radius: 5px;
			cursor: pointer;
			width: 100%;
			transition: background 0.3s ease;
		}
		.btn-default:hover {
			background-color: #e6c200;
		}
	</style>
</head>
<body>

<div class="page-content">
	<div class="wrapper">
		<h1>Change Admin Password</h1>
		<form action="" method="post">
			<input type="text" name="admin_id" class="form-control" placeholder="Admin ID" required>
			<input type="password" name="admin_password" class="form-control" placeholder="New Password" required>
			<button class="btn btn-default" type="submit" name="submit">Update</button>
		</form>

		<?php
			if (isset($_POST['submit'])) {
				$admin_id = $_POST['admin_id'];
				$new_password = $_POST['admin_password'];

				// Use parameterized query to prevent SQL injection
				$sql = "UPDATE admin SET admin_password = $1 WHERE admin_id = $2";
				$result = pg_query_params($db, $sql, array($new_password, $admin_id));

				if ($result) {
					echo "<script>alert('The password was updated successfully.');</script>";
				} else {
					echo "<script>alert('Error updating password. Please try again.');</script>";
				}
			}
		?>
	</div>
</div>

</body>
</html>
