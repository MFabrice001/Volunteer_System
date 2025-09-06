<?php 
	include "DBConnect.php";
	include "navbaradmin.php";
 ?>
 <!DOCTYPE html>
 <html>
 <head>
 	<title>Profile</title>
 	<style type="text/css">
 		* {
 			margin: 0;
 			padding: 0;
 			box-sizing: border-box;
 		}

 		body {
 			background: linear-gradient(135deg, #004528 0%, #006B3C 50%, #004528 100%);
 			min-height: 100vh;
 			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
 			color: white;
 		}

 		.container {
 			padding: 40px 20px;
 			min-height: 100vh;
 		}

 		.profile-card {
 			max-width: 500px;
 			margin: 0 auto;
 			background: rgba(255, 255, 255, 0.1);
 			backdrop-filter: blur(10px);
 			border-radius: 20px;
 			padding: 40px;
 			box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
 			border: 1px solid rgba(255, 255, 255, 0.2);
 			position: relative;
 			overflow: hidden;
 		}

 		.profile-card::before {
 			content: '';
 			position: absolute;
 			top: 0;
 			left: 0;
 			right: 0;
 			height: 4px;
 			background: linear-gradient(90deg, #00ff88, #00cc6a, #00ff88);
 			animation: shimmer 2s ease-in-out infinite;
 		}

 		@keyframes shimmer {
 			0%, 100% { opacity: 1; }
 			50% { opacity: 0.7; }
 		}

 		.edit-btn-container {
 			text-align: right;
 			margin-bottom: 30px;
 		}

 		.edit-btn {
 			background: linear-gradient(45deg, #00ff88, #00cc6a);
 			border: none;
 			padding: 12px 24px;
 			border-radius: 25px;
 			color: #004528;
 			font-weight: bold;
 			cursor: pointer;
 			transition: all 0.3s ease;
 			box-shadow: 0 4px 15px rgba(0, 255, 136, 0.3);
 			text-transform: uppercase;
 			letter-spacing: 1px;
 		}

 		.edit-btn:hover {
 			transform: translateY(-2px);
 			box-shadow: 0 8px 25px rgba(0, 255, 136, 0.4);
 			background: linear-gradient(45deg, #00cc6a, #00ff88);
 		}

 		.profile-header {
 			text-align: center;
 			margin-bottom: 40px;
 		}

 		.profile-title {
 			font-size: 2.5em;
 			margin-bottom: 10px;
 			background: linear-gradient(45deg, #ffffff, #00ff88);
 			-webkit-background-clip: text;
 			-webkit-text-fill-color: transparent;
 			background-clip: text;
 			font-weight: 300;
 		}

 		.welcome-section {
 			text-align: center;
 			margin-bottom: 40px;
 			padding: 20px;
 			background: rgba(255, 255, 255, 0.05);
 			border-radius: 15px;
 			border-left: 4px solid #00ff88;
 		}

 		.welcome-text {
 			font-size: 1.2em;
 			margin-bottom: 10px;
 			opacity: 0.9;
 		}

 		.username {
 			font-size: 1.8em;
 			color: #00ff88;
 			font-weight: 600;
 			text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
 		}

 		.profile-table {
 			width: 100%;
 			border-collapse: collapse;
 			margin-top: 20px;
 			background: rgba(255, 255, 255, 0.05);
 			border-radius: 15px;
 			overflow: hidden;
 			box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
 		}

 		.profile-table tr {
 			border-bottom: 1px solid rgba(255, 255, 255, 0.1);
 			transition: background-color 0.3s ease;
 		}

 		.profile-table tr:hover {
 			background: rgba(255, 255, 255, 0.08);
 		}

 		.profile-table tr:last-child {
 			border-bottom: none;
 		}

 		.profile-table td {
 			padding: 20px;
 			vertical-align: middle;
 		}

 		.profile-table td:first-child {
 			font-weight: 600;
 			color: #00ff88;
 			width: 35%;
 			border-right: 1px solid rgba(255, 255, 255, 0.1);
 		}

 		.profile-table td:last-child {
 			color: #ffffff;
 			font-size: 1.1em;
 		}

 		/* Responsive design */
 		@media (max-width: 768px) {
 			.container {
 				padding: 20px 10px;
 			}
 			
 			.profile-card {
 				padding: 30px 20px;
 				margin: 10px;
 			}

 			.profile-title {
 				font-size: 2em;
 			}

 			.profile-table td {
 				padding: 15px;
 				font-size: 0.9em;
 			}

 			.profile-table td:first-child {
 				width: 40%;
 			}
 		}

 		/* Loading animation */
 		.profile-card {
 			animation: fadeInUp 0.8s ease-out;
 		}

 		@keyframes fadeInUp {
 			from {
 				opacity: 0;
 				transform: translateY(30px);
 			}
 			to {
 				opacity: 1;
 				transform: translateY(0);
 			}
 		}
 	</style>
 </head>
 <body>
 	<div class="container">
 		<div class="profile-card">
 			<form action="" method="post">
 				<div class="edit-btn-container">
 					<button class="edit-btn" name="submit1" type="submit">✏️ Edit</button>
 				</div>
 			</form>

 			<?php
 			if (isset($_POST['submit1'])) {
 				echo "<script type='text/javascript'>window.location='editadmin.php'</script>";
 			}

 			$q = pg_query($db, "SELECT * FROM admin WHERE admin_id='$_SESSION[login_user]';");
 			$row = pg_fetch_assoc($q);
 			?>

 			<div class="profile-header">
 				<h2 class="profile-title">My Profile</h2>
 			</div>

 			<div class="welcome-section">
 				<div class="welcome-text"><b>Welcome back,</b></div>
 				<div class="username"><?php echo $_SESSION['login_user']; ?></div>
 			</div>

 			<?php
 			echo "<table class='profile-table'>";
 				echo "<tr><td><b>Admin ID:</b></td><td>" . $row['admin_id'] . "</td></tr>";
 				echo "<tr><td><b>Name:</b></td><td>" . $row['admin_name'] . "</td></tr>";
 				echo "<tr><td><b>Email:</b></td><td>" . $row['admin_email'] . "</td></tr>";
 				echo "<tr><td><b>Password:</b></td><td>" . $row['admin_password'] . "</td></tr>";
 			echo "</table>";
 			?>
 		</div>
 	</div>
 </body>
 </html>