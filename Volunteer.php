<?php 
	include "DBconnect.php";
	include "navbar.php";
 ?>
 <?php
      $profpic = "images/index3.jpg";
?>
<!DOCTYPE html>
<html>
<head>
	<title>Volunteer Profile</title>
	<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
	<style type="text/css">
		* {
			box-sizing: border-box;
		}
		
		body {
			background: linear-gradient(135deg, #8B4513, #A0522D, #CD853F);
			min-height: 100vh;
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			margin: 0;
			padding: 20px;
		}
		
		.container {
			max-width: 800px;
			margin: 0 auto;
			position: relative;
		}
		
		.edit-btn {
			position: absolute;
			top: 20px;
			right: 20px;
			background: linear-gradient(45deg, #4CAF50, #45a049);
			color: white;
			border: none;
			padding: 12px 24px;
			border-radius: 25px;
			cursor: pointer;
			font-weight: bold;
			transition: all 0.3s ease;
			box-shadow: 0 4px 15px rgba(0,0,0,0.2);
			z-index: 10;
		}
		
		.edit-btn:hover {
			transform: translateY(-2px);
			box-shadow: 0 6px 20px rgba(0,0,0,0.3);
			background: linear-gradient(45deg, #45a049, #4CAF50);
		}
		
		.profile-card {
			background: rgba(255, 255, 255, 0.95);
			backdrop-filter: blur(10px);
			border-radius: 20px;
			box-shadow: 0 20px 40px rgba(0,0,0,0.1);
			overflow: hidden;
			margin-top: 60px;
		}
		
		.profile-header {
			background: linear-gradient(135deg, #FF6B35, #F7931E);
			color: white;
			text-align: center;
			padding: 40px 20px;
			position: relative;
		}
		
		.profile-header::before {
			content: '';
			position: absolute;
			top: 0;
			left: 0;
			right: 0;
			bottom: 0;
			background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/><circle cx="20" cy="80" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
		}
		
		.logo img {
			width: 80px;
			height: 80px;
			border-radius: 50%;
			border: 4px solid rgba(255,255,255,0.3);
			margin-bottom: 20px;
			position: relative;
			z-index: 2;
		}
		
		.profile-title {
			font-size: 2.5em;
			margin: 0;
			font-weight: 300;
			text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
			position: relative;
			z-index: 2;
		}
		
		.profile-avatar {
			margin: 30px 0;
			position: relative;
			z-index: 2;
		}
		
		.profile-img {
			width: 140px;
			height: 140px;
			border-radius: 50%;
			border: 6px solid rgba(255,255,255,0.9);
			box-shadow: 0 10px 30px rgba(0,0,0,0.2);
			transition: transform 0.3s ease;
		}
		
		.profile-img:hover {
			transform: scale(1.05);
		}
		
		.welcome-text {
			font-size: 1.2em;
			margin: 20px 0 10px 0;
			font-weight: 300;
			position: relative;
			z-index: 2;
		}
		
		.username {
			font-size: 1.8em;
			margin: 0;
			font-weight: 600;
			position: relative;
			z-index: 2;
		}
		
		.profile-details {
			padding: 40px;
		}
		
		.details-table {
			width: 100%;
			border-collapse: separate;
			border-spacing: 0;
			background: white;
			border-radius: 15px;
			overflow: hidden;
			box-shadow: 0 10px 25px rgba(0,0,0,0.1);
		}
		
		.details-table tr:nth-child(even) {
			background: rgba(248, 249, 250, 0.8);
		}
		
		.details-table tr:hover {
			background: rgba(255, 193, 7, 0.1);
			transform: scale(1.01);
			transition: all 0.2s ease;
		}
		
		.details-table td {
			padding: 20px;
			border-bottom: 1px solid rgba(0,0,0,0.05);
			font-size: 1.1em;
			vertical-align: middle;
		}
		
		.details-table tr:last-child td {
			border-bottom: none;
		}
		
		.label-cell {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			font-weight: 600;
			width: 40%;
			position: relative;
		}
		
		.label-cell::before {
			content: '';
			position: absolute;
			left: 15px;
			top: 50%;
			transform: translateY(-50%);
			width: 4px;
			height: 20px;
			background: rgba(255,255,255,0.5);
			border-radius: 2px;
		}
		
		.value-cell {
			color: #2c3e50;
			font-weight: 500;
			text-align: left;
		}
		
		/* Icon styling for different fields */
		.label-cell[data-field="id"]::after { content: "🆔"; }
		.label-cell[data-field="name"]::after { content: "👤"; }
		.label-cell[data-field="dob"]::after { content: "🎂"; }
		.label-cell[data-field="password"]::after { content: "🔒"; }
		.label-cell[data-field="interest"]::after { content: "💡"; }
		.label-cell[data-field="location"]::after { content: "📍"; }
		.label-cell[data-field="contact"]::after { content: "📞"; }
		
		.label-cell::after {
			position: absolute;
			right: 15px;
			top: 50%;
			transform: translateY(-50%);
			font-size: 1.2em;
		}
		
		@media (max-width: 768px) {
			.container {
				margin: 10px;
				padding: 0;
			}
			
			.profile-card {
				margin-top: 80px;
				border-radius: 15px;
			}
			
			.profile-details {
				padding: 20px;
			}
			
			.details-table {
				font-size: 0.9em;
			}
			
			.details-table td {
				padding: 15px 10px;
			}
			
			.profile-title {
				font-size: 2em;
			}
			
			.edit-btn {
				top: 10px;
				right: 10px;
				padding: 10px 20px;
			}
		}
	</style>
</head>
<body>
	<div class="container">
		<form action="" method="post">
			<button class="btn btn-default edit-btn" name="submit1">
				<i class="fas fa-edit"></i> Edit Profile
			</button>
		</form>
		
		<div class="profile-card">
			<?php
				if(isset($_POST['submit1']))
				{
					?>
						<script type="text/javascript">
							window.location="edit.php"
						</script>
					<?php
				}
				$q=pg_query($db,"SELECT * FROM volunteer WHERE volunteer_id='$_SESSION[login_user]';");
			?>
			
			<div class="profile-header">
				<div class="logo">
					<img src="images/volunteer.png" alt="Volunteer Logo">
				</div>
				<h1 class="profile-title">Volunteer Profile</h1>
				
				<?php
					$row=pg_fetch_assoc($q);
					echo "<div class='profile-avatar'>
						<img class='profile-img' src='images/login.jpg".$_SESSION['pic']."' alt='Profile Picture'>
					</div>";
				?>
				
				<div class="welcome-text">Welcome,</div>
				<h4 class="username">
					<?php echo $_SESSION['login_user']; ?>
				</h4>
			</div>
			
			<div class="profile-details">
				<?php
					echo "<table class='details-table'>";
						echo "<tr>";
							echo "<td class='label-cell' data-field='id'>";
								echo "<b>Volunteer ID</b>";
							echo "</td>";
							echo "<td class='value-cell'>";
								echo $row['volunteer_id'];
							echo "</td>";
						echo "</tr>";

						echo "<tr>";
							echo "<td class='label-cell' data-field='name'>";
								echo "<b>Name</b>";
							echo "</td>";
							echo "<td class='value-cell'>";
								echo $row['name'];
							echo "</td>";
						echo "</tr>";

						echo "<tr>";
							echo "<td class='label-cell' data-field='dob'>";
								echo "<b>Date of Birth</b>";
							echo "</td>";
							echo "<td class='value-cell'>";
								echo $row['date_of_birth'];
							echo "</td>";
						echo "</tr>";

						echo "<tr>";
							echo "<td class='label-cell' data-field='password'>";
								echo "<b>Password</b>";
							echo "</td>";
							echo "<td class='value-cell'>";
								echo $row['password'];
							echo "</td>";
						echo "</tr>";

						echo "<tr>";
							echo "<td class='label-cell' data-field='interest'>";
								echo "<b>Interest</b>";
							echo "</td>";
							echo "<td class='value-cell'>";
								echo $row['interest'];
							echo "</td>";
						echo "</tr>";

						echo "<tr>";
							echo "<td class='label-cell' data-field='location'>";
								echo "<b>Location</b>";
							echo "</td>";
							echo "<td class='value-cell'>";
								echo $row['location'];
							echo "</td>";
						echo "</tr>";
                        
						echo "<tr>";
							echo "<td class='label-cell' data-field='contact'>";
								echo "<b>Contact</b>";
							echo "</td>";
							echo "<td class='value-cell'>";
								echo $row['contact'];
							echo "</td>";
						echo "</tr>";
					echo "</table>";
				?>
			</div>
		</div>
	</div>
</body>
</html>