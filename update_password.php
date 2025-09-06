<?php 
	include "DBConnect.php";
	include "navbar.php";
?>

<!DOCTYPE html>
<html>
<head>
	<title>Change Password</title>
	<style type="text/css">
		body {
			margin: 0;
			padding: 0;
			min-height: 100vh;
			background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url("images/7.jpg");
			background-size: cover;
			background-repeat: no-repeat;
			font-family: Arial, sans-serif;
		}
		.main-content {
			display: flex;
			justify-content: center;
			align-items: center;
			height: calc(100vh - 70px); /* Adjust if navbar height differs */
		}
		.wrapper {
			width: 400px;
			background-color: rgba(0, 0, 0, 0.8);
			padding: 30px 25px;
			border-radius: 10px;
			box-shadow: 0 0 15px rgba(0,0,0,0.5);
			color: white;
		}
		h1 {
			text-align: center;
			font-size: 28px;
			color: #FFD700;
			margin-bottom: 25px;
			font-family: 'Lucida Console';
		}
		.form-control {
			width: 100%;
			padding: 10px;
			margin-bottom: 15px;
			border-radius: 5px;
			border: none;
			outline: none;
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
			transition: background 0.3s ease;
		}
		.btn-default:hover {
			background-color: #e6c200;
		}
	</style>
</head>
<body>

<!-- NAVBAR included at the top automatically from navbar.php -->

<div class="main-content">
	<div class="wrapper">
		<h1>Change Your Password</h1>
		<form action="" method="post">
			<input type="text" name="volunteer_id" class="form-control" placeholder="Volunteer ID" required>
			<input type="password" name="password" class="form-control" placeholder="New Password" required>
			<button class="btn btn-default" type="submit" name="submit">Update</button>
		</form>

		<?php
			if (isset($_POST['submit'])) {
				$volunteer_id = $_POST['volunteer_id'];
				$new_password = $_POST['password'];

				$sql = "UPDATE volunteer SET password = $1 WHERE volunteer_id = $2";
				$result = pg_query_params($db, $sql, array($new_password, $volunteer_id));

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
